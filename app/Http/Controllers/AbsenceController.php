<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Student;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Absence::with(['student.filiere', 'matiere']);

        if ($user->role === 'etudiant') {
            $query->where('student_id', $user->student?->id);
        } elseif ($user->role === 'enseignant') {
            $query->whereHas('matiere', fn ($q) => $q->where('teacher_id', $user->teacher?->id));
        }

        $items = $query
            ->when($request->q, fn ($q, $v) => $q->whereHas('student', fn ($s) => $s
                ->where('last_name', 'like', "%$v%")->orWhere('first_name', 'like', "%$v%")->orWhere('matricule', 'like', "%$v%")))
            ->when($request->filiere_id, fn ($q, $v) => $q->whereHas('student', fn ($s) => $s->where('filiere_id', $v)))
            ->when($request->justified !== null && $request->justified !== '', fn ($q) => $q->where('justified', (bool) $request->justified))
            ->latest('date')->paginate(15)->withQueryString();

        return view('absences.index', ['items' => $items, 'filieres' => Filiere::orderBy('name')->pluck('name', 'id')]);
    }

    public function create(Request $request)
    {
        return view('absences.form', ['matieres' => $this->allowedMatieres($request)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'matricule' => ['required', 'exists:students,matricule'],
            'matiere_id' => ['required', 'exists:matieres,id'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'hours' => ['required', 'integer', 'min:1', 'max:12'],
            'reason' => ['nullable', 'string', 'max:190'],
        ]);
        abort_unless($this->allowedMatieres($request)->has($data['matiere_id']), 403);

        Absence::create([
            'student_id' => Student::where('matricule', $data['matricule'])->value('id'),
            'matiere_id' => $data['matiere_id'],
            'recorded_by' => $request->user()->id,
            'date' => $data['date'],
            'hours' => $data['hours'],
            'justified' => $request->boolean('justified'),
            'reason' => $data['reason'] ?? null,
        ]);

        return redirect()->route('absences.index')->with('success', 'Absence enregistrée.');
    }

    public function justify(Request $request, Absence $absence)
    {
        $this->authorizeAbsence($request, $absence);
        $absence->update(['justified' => ! $absence->justified]);

        return back()->with('success', 'Statut de l\'absence mis à jour.');
    }

    public function destroy(Request $request, Absence $absence)
    {
        $this->authorizeAbsence($request, $absence);
        $absence->delete();

        return back()->with('success', 'Absence supprimée.');
    }

    private function authorizeAbsence(Request $request, Absence $absence): void
    {
        $user = $request->user();
        abort_unless($user->isStaff() || $absence->matiere->teacher_id === $user->teacher?->id, 403);
    }

    private function allowedMatieres(Request $request)
    {
        $q = Matiere::orderBy('code');
        if ($request->user()->role === 'enseignant') {
            $q->where('teacher_id', $request->user()->teacher?->id);
        }

        return $q->get()->mapWithKeys(fn ($m) => [$m->id => $m->code.' — '.$m->name]);
    }
}
