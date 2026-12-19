<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FiliereController extends Controller
{
    public function index(Request $request)
    {
        $items = Filiere::with('department')->withCount(['students', 'modules'])
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('code', 'like', "%$v%")))
            ->when($request->department_id, fn ($q, $v) => $q->where('department_id', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('filieres.index', [
            'items' => $items,
            'departments' => Department::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function create()
    {
        return view('filieres.form', ['item' => new Filiere(['status' => 'actif', 'capacity' => 100, 'cycle' => 'Licence']), 'departments' => $this->departments()]);
    }

    public function store(Request $request)
    {
        $filiere = Filiere::create($this->validated($request));

        return redirect()->route('filieres.show', $filiere)->with('success', 'Filière créée.');
    }

    public function show(Filiere $filiere)
    {
        $filiere->load('department');
        $modules = $filiere->modules()->with(['teacher', 'matieres'])->orderBy('semester')->orderBy('code')->get();
        $byLevel = $filiere->students()->selectRaw('level, count(*) as n')->groupBy('level')->pluck('n', 'level');

        return view('filieres.show', compact('filiere', 'modules', 'byLevel'));
    }

    public function edit(Filiere $filiere)
    {
        return view('filieres.form', ['item' => $filiere, 'departments' => $this->departments()]);
    }

    public function update(Request $request, Filiere $filiere)
    {
        $filiere->update($this->validated($request, $filiere));

        return redirect()->route('filieres.show', $filiere)->with('success', 'Filière modifiée.');
    }

    public function destroy(Filiere $filiere)
    {
        if ($filiere->students()->exists() || $filiere->modules()->exists()) {
            return back()->with('error', 'Suppression impossible : des étudiants ou des modules sont rattachés à cette filière.');
        }
        $filiere->delete();

        return redirect()->route('filieres.index')->with('success', 'Filière supprimée.');
    }

    private function departments()
    {
        return Department::orderBy('name')->pluck('name', 'id');
    }

    private function validated(Request $request, ?Filiere $f = null): array
    {
        return $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'code' => ['required', 'string', 'max:20', Rule::unique('filieres', 'code')->ignore($f)],
            'name' => ['required', 'string', 'max:190'],
            'cycle' => ['required', Rule::in(config('university.cycles'))],
            'capacity' => ['required', 'integer', 'min:1', 'max:5000'],
            'status' => ['required', Rule::in(['actif', 'inactif'])],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
