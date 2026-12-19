<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function index()
    {
        return view('export.index', [
            'filieres' => Filiere::orderBy('name')->pluck('name', 'id'),
            'counts' => ['students' => Student::count(), 'grades' => Grade::count()],
        ]);
    }

    public function students(Request $request)
    {
        $rows = Student::with('filiere.department')
            ->when($request->filiere_id, fn ($q, $v) => $q->where('filiere_id', $v))
            ->when($request->level, fn ($q, $v) => $q->where('level', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('last_name')->get();

        return $this->csv('etudiants-'.date('Y-m-d').'.csv',
            ['Matricule', 'Nom', 'Prénom', 'Sexe', 'Date de naissance', 'Lieu de naissance', 'E-mail', 'Téléphone', 'Département', 'Filière', 'Niveau', 'Année', 'Statut'],
            $rows->map(fn ($s) => [
                $s->matricule, $s->last_name, $s->first_name, $s->gender, $s->birth_date?->format('d/m/Y'), $s->birth_place,
                $s->email, $s->phone, $s->filiere->department->name, $s->filiere->name, $s->level, $s->academic_year, $s->status,
            ]));
    }

    public function grades(Request $request)
    {
        $rows = Grade::with(['student.filiere', 'matiere.module'])
            ->where('academic_year', setting('academic_year'))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v), fn ($q) => $q->where('status', 'valide'))
            ->when($request->filiere_id, fn ($q, $v) => $q->whereHas('student', fn ($s) => $s->where('filiere_id', $v)))
            ->get()->sortBy(fn ($g) => $g->student->last_name.$g->matiere->code);

        return $this->csv('notes-'.date('Y-m-d').'.csv',
            ['Matricule', 'Nom', 'Prénom', 'Filière', 'Niveau', 'Semestre', 'Module', 'Matière', 'CC', 'Examen', 'Moyenne', 'Statut'],
            $rows->map(fn ($g) => [
                $g->student->matricule, $g->student->last_name, $g->student->first_name, $g->student->filiere->name, $g->student->level,
                $g->matiere->module->semester, $g->matiere->module->code, $g->matiere->name,
                $this->n($g->cc), $this->n($g->exam), $this->n($g->average), $g->status,
            ]));
    }

    private function n($v): string
    {
        return $v === null ? '' : number_format((float) $v, 2, ',', '');
    }

    private function csv(string $name, array $header, $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM : accents corrects dans Excel
            fputcsv($out, $header, ';');
            foreach ($rows as $row) {
                fputcsv($out, $row, ';');
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
