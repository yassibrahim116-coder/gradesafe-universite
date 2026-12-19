<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $items = Teacher::with('department')->withCount('matieres')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('first_name', 'like', "%$v%")->orWhere('last_name', 'like', "%$v%")
                ->orWhere('matricule', 'like', "%$v%")->orWhere('speciality', 'like', "%$v%")))
            ->when($request->department_id, fn ($q, $v) => $q->where('department_id', $v))
            ->orderBy('last_name')->paginate(15)->withQueryString();

        return view('teachers.index', ['items' => $items, 'departments' => Department::orderBy('name')->pluck('name', 'id')]);
    }

    public function create()
    {
        return view('teachers.form', ['item' => new Teacher(['title' => 'Dr.', 'status' => 'actif']), 'departments' => Department::orderBy('name')->pluck('name', 'id')]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $password = null;

        $teacher = DB::transaction(function () use ($data, $request, &$password) {
            $teacher = new Teacher($data);
            $teacher->matricule = Teacher::nextMatricule();
            if ($request->boolean('create_account')) {
                $password = Str::password(10, symbols: false);
                $user = User::create([
                    'name' => $data['first_name'].' '.$data['last_name'], 'email' => $data['email'],
                    'phone' => $data['phone'] ?? null, 'role' => 'enseignant', 'status' => 'actif', 'password' => $password,
                ]);
                $teacher->user_id = $user->id;
            }
            $teacher->save();

            return $teacher;
        });

        $redirect = redirect()->route('teachers.index')->with('success', 'Enseignant ajouté ('.$teacher->matricule.').');
        if ($password) {
            $redirect->with('generated_password', ['email' => $teacher->email, 'password' => $password]);
        }

        return $redirect;
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.form', ['item' => $teacher, 'departments' => Department::orderBy('name')->pluck('name', 'id')]);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $teacher->update($this->validated($request, $teacher));
        $teacher->user?->update(['name' => $teacher->full_name, 'phone' => $teacher->phone]);

        return redirect()->route('teachers.index')->with('success', 'Enseignant modifié.');
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->matieres()->exists() || $teacher->modules()->exists()) {
            return back()->with('error', 'Suppression impossible : cet enseignant est responsable de modules ou de matières. Réaffectez-les d\'abord.');
        }
        Department::where('head_id', $teacher->id)->update(['head_id' => null]);
        $user = $teacher->user;
        $teacher->delete();
        $user?->delete();

        return redirect()->route('teachers.index')->with('success', 'Enseignant supprimé.');
    }

    private function validated(Request $request, ?Teacher $t = null): array
    {
        $account = ! $t && $request->boolean('create_account');

        return $request->validate([
            'title' => ['required', Rule::in(config('university.titles'))],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => array_filter([$account ? 'required' : 'nullable', 'email', 'max:190', $account ? 'unique:users,email' : null]),
            'phone' => ['nullable', 'string', 'max:40'],
            'speciality' => ['nullable', 'string', 'max:190'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'status' => ['required', Rule::in(['actif', 'inactif'])],
        ]);
    }
}
