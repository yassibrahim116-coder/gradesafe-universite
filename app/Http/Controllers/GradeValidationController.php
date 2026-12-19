<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Grade;
use App\Models\Matiere;
use App\Models\Student;
use Illuminate\Http\Request;

class GradeValidationController extends Controller
{
    public function index(Request $request)
    {
        $year = setting('academic_year');
        $query = Grade::with(['student.filiere', 'matiere.module'])->where('academic_year', $year)
            ->when($request->filiere_id, fn ($q, $v) => $q->whereHas('student', fn ($s) => $s->where('filiere_id', $v)))
            ->when($request->matiere_id, fn ($q, $v) => $q->where('matiere_id', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->q, fn ($q, $v) => $q->whereHas('student', fn ($s) => $s
                ->where('last_name', 'like', "%$v%")->orWhere('first_name', 'like', "%$v%")->orWhere('matricule', 'like', "%$v%")));

        $items = $query->orderByRaw("case status when 'en_attente' then 0 when 'rejete' then 1 else 2 end")
            ->latest('updated_at')->paginate(25)->withQueryString();

        $base = Grade::where('academic_year', $year);

        return view('grades.validation', [
            'items' => $items,
            'filieres' => Filiere::orderBy('name')->pluck('name', 'id'),
            'matieres' => Matiere::orderBy('code')->get()->mapWithKeys(fn ($m) => [$m->id => $m->code.' — '.$m->name]),
            'stats' => [
                'pending' => (clone $base)->where('status', 'en_attente')->count(),
                'validated' => (clone $base)->where('status', 'valide')->count(),
                'rejected' => (clone $base)->where('status', 'rejete')->count(),
                'students' => Student::where('status', 'actif')->count(),
            ],
            'year' => $year,
        ]);
    }

    public function apply(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:grades,id'],
            'action' => ['required', 'in:validate,reject,reopen'],
            'comment' => ['nullable', 'string', 'max:190'],
        ], ['ids.required' => 'Sélectionnez au moins une note.', 'ids.min' => 'Sélectionnez au moins une note.']);

        $user = $request->user();
        $count = 0;
        foreach (Grade::whereIn('id', $data['ids'])->get() as $grade) {
            if ($data['action'] === 'validate') {
                if ($grade->average === null) {
                    continue; // une note incomplète (CC ou examen manquant) ne peut pas être validée
                }
                $grade->update(['status' => 'valide', 'validated_by' => $user->id, 'validated_at' => now(), 'comment' => null]);
            } elseif ($data['action'] === 'reject') {
                $grade->update(['status' => 'rejete', 'validated_by' => $user->id, 'validated_at' => now(), 'comment' => $data['comment'] ?? null]);
            } else {
                $grade->update(['status' => 'en_attente', 'validated_by' => null, 'validated_at' => null]);
            }
            $count++;
        }

        $skipped = count($data['ids']) - $count;
        $label = ['validate' => 'validée(s)', 'reject' => 'rejetée(s)', 'reopen' => 'remise(s) en attente'][$data['action']];

        return back()->with('success', "{$count} note(s) {$label}.".($skipped ? " {$skipped} note(s) incomplète(s) ignorée(s)." : ''));
    }
}
