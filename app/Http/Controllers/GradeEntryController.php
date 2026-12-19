<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Grade;
use App\Models\Matiere;
use App\Services\TranscriptService;
use Illuminate\Http\Request;

class GradeEntryController extends Controller
{
    /** Liste des matières que l'utilisateur peut noter. */
    public function index(Request $request)
    {
        $user = $request->user();
        $matieres = Matiere::with(['module.filiere', 'teacher'])
            ->when(! $user->isStaff(), fn ($q) => $q->where(fn ($w) => $w
                ->where('teacher_id', $user->teacher?->id)
                ->orWhereHas('module', fn ($m) => $m->where('teacher_id', $user->teacher?->id))))
            ->when($request->filiere_id, fn ($q, $v) => $q->whereHas('module', fn ($m) => $m->where('filiere_id', $v)))
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('code', 'like', "%$v%")))
            ->orderBy('code')->paginate(20)->withQueryString();

        return view('grades.entry-select', [
            'matieres' => $matieres,
            'filieres' => Filiere::orderBy('name')->pluck('name', 'id'),
            'year' => setting('academic_year'),
        ]);
    }

    public function show(Request $request, Matiere $matiere)
    {
        $this->authorizeMatiere($request, $matiere);
        $matiere->load('module.filiere', 'teacher');
        $year = setting('academic_year');
        $students = $matiere->enrolledStudents()->get();
        $grades = Grade::where('matiere_id', $matiere->id)->where('academic_year', $year)->get()->keyBy('student_id');

        return view('grades.entry', compact('matiere', 'students', 'grades', 'year'));
    }

    public function save(Request $request, Matiere $matiere)
    {
        $this->authorizeMatiere($request, $matiere);
        $request->validate([
            'grades' => ['required', 'array'],
            'grades.*.cc' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'grades.*.exam' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'action' => ['required', 'in:save,validate'],
        ]);

        $user = $request->user();
        $year = setting('academic_year');
        $allowed = $matiere->enrolledStudents()->pluck('id')->all();
        $validate = $request->input('action') === 'validate' && $user->isStaff();
        $saved = 0;
        $locked = 0;

        foreach ($request->input('grades') as $studentId => $row) {
            if (! in_array((int) $studentId, $allowed, true)) {
                continue;
            }
            $cc = ($row['cc'] ?? '') === '' ? null : (float) $row['cc'];
            $exam = ($row['exam'] ?? '') === '' ? null : (float) $row['exam'];

            $grade = Grade::where(['student_id' => $studentId, 'matiere_id' => $matiere->id, 'academic_year' => $year])->first();
            if (! $grade && $cc === null && $exam === null) {
                continue;
            }
            if ($grade && $grade->status === 'valide' && ! $user->isStaff()) {
                $locked++;

                continue;
            }
            if ($grade && $grade->cc === $cc && $grade->exam === $exam && ! $validate) {
                continue; // inchangée
            }

            $grade ??= new Grade(['student_id' => $studentId, 'matiere_id' => $matiere->id, 'academic_year' => $year]);
            $grade->cc = $cc;
            $grade->exam = $exam;
            $grade->entered_by = $user->id;
            $grade->comment = null;
            if ($validate && $grade->cc !== null && $grade->exam !== null) {
                $grade->status = 'valide';
                $grade->validated_by = $user->id;
                $grade->validated_at = now();
            } else {
                $grade->status = 'en_attente';
                $grade->validated_by = null;
                $grade->validated_at = null;
            }
            $grade->save();
            $saved++;
        }

        $msg = $saved.' note(s) enregistrée(s)'.($validate ? ' et validée(s).' : ' — en attente de validation.');
        if ($locked) {
            $msg .= " {$locked} note(s) déjà validée(s) n'ont pas été modifiées (verrouillées).";
        }

        return redirect()->route('grades.entry.show', $matiere)->with('success', $msg);
    }

    /** Espace étudiant : bulletin de ses notes validées. */
    public function mine(Request $request, TranscriptService $transcripts)
    {
        $student = $request->user()->student;
        abort_unless($student, 404, 'Aucune fiche étudiant n\'est associée à ce compte.');
        $semesters = array_map(fn ($s) => $transcripts->build($student, $s), $student->semesters());

        return view('grades.mine', compact('student', 'semesters'));
    }

    public static function canGrade($user, Matiere $matiere): bool
    {
        if ($user->isStaff()) {
            return true;
        }
        $teacherId = $user->teacher?->id;

        return $teacherId && ($matiere->teacher_id === $teacherId || $matiere->module->teacher_id === $teacherId);
    }

    private function authorizeMatiere(Request $request, Matiere $matiere): void
    {
        abort_unless(static::canGrade($request->user(), $matiere), 403, 'Vous n\'enseignez pas cette matière.');
    }
}
