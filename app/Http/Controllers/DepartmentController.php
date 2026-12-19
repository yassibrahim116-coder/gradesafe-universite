<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $items = Department::withCount(['filieres', 'teachers'])->with('head')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('code', 'like', "%$v%")))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('departments.index', compact('items'));
    }

    public function create()
    {
        return view('departments.form', ['item' => new Department, 'teachers' => $this->teachers()]);
    }

    public function store(Request $request)
    {
        Department::create($this->validated($request));

        return redirect()->route('departments.index')->with('success', 'Département créé.');
    }

    public function edit(Department $department)
    {
        return view('departments.form', ['item' => $department, 'teachers' => $this->teachers()]);
    }

    public function update(Request $request, Department $department)
    {
        $department->update($this->validated($request, $department));

        return redirect()->route('departments.index')->with('success', 'Département modifié.');
    }

    public function destroy(Department $department)
    {
        if ($department->filieres()->exists() || $department->teachers()->exists()) {
            return back()->with('error', 'Suppression impossible : des filières ou des enseignants sont rattachés à ce département.');
        }
        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Département supprimé.');
    }

    private function teachers()
    {
        return Teacher::orderBy('last_name')->get()->mapWithKeys(fn ($t) => [$t->id => $t->display_name]);
    }

    private function validated(Request $request, ?Department $d = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('departments', 'code')->ignore($d)],
            'name' => ['required', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:2000'],
            'head_id' => ['nullable', 'exists:teachers,id'],
        ]);
    }
}
