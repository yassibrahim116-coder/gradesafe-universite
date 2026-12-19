<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\TranscriptService;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /** Page « Mes documents » de l'étudiant. */
    public function index(Request $request)
    {
        $student = $request->user()->student;
        abort_unless($student, 404, 'Aucune fiche étudiant n\'est associée à ce compte.');
        $student->load('filiere');

        return view('documents.index', compact('student'));
    }

    public function bulletin(Request $request, Student $student, TranscriptService $transcripts)
    {
        $this->authorizeStudent($request, $student);
        $student->load('filiere.department');

        $semesters = $student->semesters() ?: ['S1'];
        $semester = $request->query('semester', $semesters[0]);
        abort_unless(in_array($semester, config('university.semesters'), true), 404);

        return view('documents.bulletin', [
            'student' => $student,
            'semesters' => $semesters,
            't' => $transcripts->build($student, $semester, $student->academic_year),
        ]);
    }

    public function card(Request $request, Student $student)
    {
        $this->authorizeStudent($request, $student);
        $student->load('filiere.department');

        return view('documents.card', compact('student'));
    }

    public function certificate(Request $request, Student $student)
    {
        $this->authorizeStudent($request, $student);
        $student->load('filiere.department');
        abort_if($student->status === 'inactif', 403, 'Attestation indisponible : l\'inscription de cet étudiant est inactive.');

        $reference = 'ATT-'.substr($student->academic_year, 0, 4).'-'.str_pad((string) $student->id, 5, '0', STR_PAD_LEFT);

        return view('documents.certificate', compact('student', 'reference'));
    }

    /** Vérification publique d'authenticité d'un document (lien imprimé sur le document). */
    public function verify(string $token)
    {
        $student = Student::with('filiere')->where('verification_token', $token)->first();

        return view('documents.verify', compact('student'));
    }

    private function authorizeStudent(Request $request, Student $student): void
    {
        $user = $request->user();
        abort_unless($user->isStaff() || ($user->role === 'etudiant' && $user->student?->id === $student->id), 403);
    }
}
