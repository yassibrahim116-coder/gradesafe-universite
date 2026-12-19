<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Module;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatiereController extends Controller
{
    public function index(Request $request)
    {
        $items = Matiere::with(['module.filiere', 'teacher'])
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('code', 'like', "%$v%")))
            ->when($request->module_id, fn ($q, $v) => $q->where('module_id', $v))
            ->when($request->filiere_id, fn ($q, $v) => $q->whereHas('module', fn ($m) => $m->where('filiere_id', $v)))
            ->orderBy('code')->paginate(15)->withQueryString();

        return view('matieres.index', [
            'items' => $items,
            'filieres' => Filiere::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function create(Request $request)
    {
        return view('matieres.form', $this->formData(new Matiere(['coefficient' => 1, 'module_id' => $request->query('module_id')])));
    }

    public function store(Request $request)
    {
        Matiere::create($this->validated($request));

        return redirect()->route('matieres.index')->with('success', 'Matière créée.');
    }

    public function edit(Matiere $matiere)
    {
        return view('matieres.form', $this->formData($matiere));
    }

    public function update(Request $request, Matiere $matiere)
    {
        $matiere->update($this->validated($request, $matiere));

        return redirect()->route('matieres.index')->with('success', 'Matière modifiée.');
    }

    public function destroy(Matiere $matiere)
    {
        if ($matiere->grades()->exists()) {
            return back()->with('error', 'Suppression impossible : des notes sont enregistrées pour cette matière.');
        }
        $matiere->delete();

        return redirect()->route('matieres.index')->with('success', 'Matière supprimée.');
    }

    private function formData(Matiere $item): array
    {
        return [
            'item' => $item,
            'modules' => Module::with('filiere')->orderBy('code')->get()->mapWithKeys(fn ($m) => [$m->id => $m->code.' — '.$m->name.' ('.$m->semester.')']),
            'teachers' => Teacher::orderBy('last_name')->get()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]),
        ];
    }

    private function validated(Request $request, ?Matiere $m = null): array
    {
        return $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'code' => ['required', 'string', 'max:40', Rule::unique('matieres', 'code')->ignore($m)],
            'name' => ['required', 'string', 'max:190'],
            'coefficient' => ['required', 'numeric', 'min:0.25', 'max:20'],
            'hours_cm' => ['required', 'integer', 'min:0', 'max:500'],
            'hours_td' => ['required', 'integer', 'min:0', 'max:500'],
            'hours_tp' => ['required', 'integer', 'min:0', 'max:500'],
        ]);
    }
}
