<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Module;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        $items = Module::with(['filiere', 'teacher'])->withCount('matieres')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('code', 'like', "%$v%")))
            ->when($request->filiere_id, fn ($q, $v) => $q->where('filiere_id', $v))
            ->when($request->semester, fn ($q, $v) => $q->where('semester', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('code')->paginate(15)->withQueryString();

        return view('modules.index', ['items' => $items, 'filieres' => Filiere::orderBy('name')->pluck('name', 'id')]);
    }

    public function create(Request $request)
    {
        return view('modules.form', $this->formData(new Module([
            'status' => 'actif', 'credits' => 6, 'filiere_id' => $request->query('filiere_id'),
        ])));
    }

    public function store(Request $request)
    {
        Module::create($this->validated($request));

        return redirect()->route('modules.index')->with('success', 'Module créé.');
    }

    public function edit(Module $module)
    {
        return view('modules.form', $this->formData($module));
    }

    public function update(Request $request, Module $module)
    {
        $module->update($this->validated($request, $module));

        return redirect()->route('modules.index')->with('success', 'Module modifié.');
    }

    public function destroy(Module $module)
    {
        if ($module->matieres()->exists()) {
            return back()->with('error', 'Suppression impossible : des matières sont rattachées à ce module. Supprimez-les d\'abord ou archivez le module.');
        }
        $module->delete();

        return redirect()->route('modules.index')->with('success', 'Module supprimé.');
    }

    private function formData(Module $item): array
    {
        return [
            'item' => $item,
            'filieres' => Filiere::orderBy('name')->pluck('name', 'id'),
            'teachers' => Teacher::orderBy('last_name')->get()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]),
        ];
    }

    private function validated(Request $request, ?Module $m = null): array
    {
        return $request->validate([
            'filiere_id' => ['required', 'exists:filieres,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'code' => ['required', 'string', 'max:30', Rule::unique('modules', 'code')->ignore($m)],
            'name' => ['required', 'string', 'max:190'],
            'semester' => ['required', Rule::in(config('university.semesters'))],
            'credits' => ['required', 'integer', 'min:1', 'max:30'],
            'status' => ['required', Rule::in(['actif', 'en_attente', 'archive'])],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
