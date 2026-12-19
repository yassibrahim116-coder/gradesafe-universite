<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Module;
use App\Models\TimetableSlot;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TimetableController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = TimetableSlot::with(['matiere.module.filiere', 'matiere.teacher']);
        $filieres = collect();
        $scope = '';

        if ($user->role === 'etudiant') {
            $student = $user->student;
            $ids = $student ? $student->matieresQuery()->pluck('id') : collect();
            $query->whereIn('matiere_id', $ids);
            $scope = $student ? $student->filiere->name.' — '.$student->levelLabel() : '';
        } elseif ($user->role === 'enseignant') {
            $query->whereHas('matiere', fn ($q) => $q->where('teacher_id', $user->teacher?->id));
            $scope = 'Mes enseignements';
        } else {
            $filieres = Filiere::orderBy('name')->pluck('name', 'id');
            $query->when($request->filiere_id, fn ($q, $v) => $q->whereHas('matiere.module', fn ($m) => $m->where('filiere_id', $v)))
                ->when($request->semester, fn ($q, $v) => $q->whereHas('matiere.module', fn ($m) => $m->where('semester', $v)));
        }

        $byDay = $query->orderBy('day')->orderBy('start_time')->get()->groupBy('day');

        return view('timetable.index', compact('byDay', 'filieres', 'scope'));
    }

    public function create()
    {
        return view('timetable.form', $this->formData(new TimetableSlot(['type' => 'CM', 'day' => 1])));
    }

    public function store(Request $request)
    {
        TimetableSlot::create($this->validated($request));

        return redirect()->route('timetable.index')->with('success', 'Créneau ajouté.');
    }

    public function edit(TimetableSlot $slot)
    {
        return view('timetable.form', $this->formData($slot));
    }

    public function update(Request $request, TimetableSlot $slot)
    {
        $slot->update($this->validated($request, $slot));

        return redirect()->route('timetable.index')->with('success', 'Créneau modifié.');
    }

    public function destroy(TimetableSlot $slot)
    {
        $slot->delete();

        return redirect()->route('timetable.index')->with('success', 'Créneau supprimé.');
    }

    private function formData(TimetableSlot $item): array
    {
        return [
            'item' => $item,
            'matieres' => Matiere::with('module')->orderBy('code')->get()
                ->mapWithKeys(fn ($m) => [$m->id => $m->code.' — '.$m->name.' ('.$m->module->semester.')']),
        ];
    }

    private function validated(Request $request, ?TimetableSlot $slot = null): array
    {
        $data = $request->validate([
            'matiere_id' => ['required', 'exists:matieres,id'],
            'day' => ['required', Rule::in(array_keys(config('university.days')))],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['required', 'string', 'max:60'],
            'type' => ['required', Rule::in(array_keys(config('university.slot_types')))],
        ]);
        $data['start_time'] .= ':00';
        $data['end_time'] .= ':00';

        $overlap = TimetableSlot::where('day', $data['day'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->when($slot, fn ($q) => $q->where('id', '!=', $slot->id));

        if ((clone $overlap)->where('room', $data['room'])->exists()) {
            throw ValidationException::withMessages(['room' => 'Cette salle est déjà occupée sur ce créneau.']);
        }
        $teacherId = Matiere::find($data['matiere_id'])?->teacher_id;
        if ($teacherId && (clone $overlap)->whereHas('matiere', fn ($q) => $q->where('teacher_id', $teacherId))->exists()) {
            throw ValidationException::withMessages(['matiere_id' => 'L\'enseignant de cette matière a déjà un cours sur ce créneau.']);
        }

        return $data;
    }
}
