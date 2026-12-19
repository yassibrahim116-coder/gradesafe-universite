<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Filiere;
use App\Models\Student;
use App\Models\User;
use App\Services\TranscriptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $items = Student::with('filiere')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('first_name', 'like', "%$v%")->orWhere('last_name', 'like', "%$v%")
                ->orWhere('matricule', 'like', "%$v%")->orWhere('email', 'like', "%$v%")))
            ->when($request->filiere_id, fn ($q, $v) => $q->where('filiere_id', $v))
            ->when($request->level, fn ($q, $v) => $q->where('level', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('last_name')->orderBy('first_name')->paginate(15)->withQueryString();

        return view('students.index', [
            'items' => $items,
            'filieres' => Filiere::orderBy('name')->pluck('name', 'id'),
            'stats' => [
                'total' => Student::count(),
                'active' => Student::where('status', 'actif')->count(),
                'filieres' => Filiere::count(),
                'capacity' => Filiere::where('status', 'actif')->sum('capacity'),
            ],
        ]);
    }

    public function create()
    {
        return view('students.form', [
            'item' => new Student(['status' => 'actif', 'level' => 'L1', 'academic_year' => setting('academic_year'), 'nationality' => 'Sénégalaise']),
            'filieres' => Filiere::where('status', 'actif')->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $createAccount = $request->boolean('create_account');
        $password = null;

        $student = DB::transaction(function () use ($data, $request, $createAccount, &$password) {
            unset($data['photo']);
            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('students', 'public');
            }
            $student = new Student($data);

            if ($createAccount) {
                $password = Str::password(10, symbols: false);
                $user = User::create([
                    'name' => $data['first_name'].' '.$data['last_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'role' => 'etudiant',
                    'status' => 'actif',
                    'password' => $password,
                ]);
                $student->user_id = $user->id;
            }
            $student->save();

            return $student;
        });

        $redirect = redirect()->route('students.show', $student)->with('success', 'Étudiant ajouté (matricule '.$student->matricule.').');
        if ($password) {
            $redirect->with('generated_password', ['email' => $student->email, 'password' => $password]);
        }

        return $redirect;
    }

    public function show(Student $student, TranscriptService $transcripts)
    {
        $student->load(['filiere.department', 'user']);
        $semesters = array_map(fn ($s) => $transcripts->build($student, $s), $student->semesters());
        $absences = Absence::with('matiere')->where('student_id', $student->id)->latest('date')->limit(10)->get();

        return view('students.show', compact('student', 'semesters', 'absences'));
    }

    public function edit(Student $student)
    {
        return view('students.form', [
            'item' => $student,
            'filieres' => Filiere::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->validated($request, $student);
        unset($data['photo']);
        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }
        $student->update($data);

        if ($student->user) {
            $student->user->update(['name' => $student->full_name, 'email' => $student->email ?? $student->user->email]);
        }

        return redirect()->route('students.show', $student)->with('success', 'Étudiant modifié.');
    }

    public function destroy(Student $student)
    {
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        $user = $student->user;
        $student->delete();
        $user?->delete();

        return redirect()->route('students.index')->with('success', 'Étudiant supprimé (notes et absences incluses).');
    }

    private function validated(Request $request, ?Student $s = null): array
    {
        $accountEmail = ! $s && $request->boolean('create_account');

        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['M', 'F'])],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'birth_place' => ['nullable', 'string', 'max:190'],
            'nationality' => ['nullable', 'string', 'max:60'],
            'email' => array_filter([
                $accountEmail ? 'required' : 'nullable', 'email', 'max:190',
                Rule::unique('students', 'email')->ignore($s),
                $accountEmail ? 'unique:users,email' : null,
            ]),
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:190'],
            'filiere_id' => ['required', 'exists:filieres,id'],
            'level' => ['required', Rule::in(array_keys(config('university.levels')))],
            'academic_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'status' => ['required', Rule::in(['actif', 'inactif', 'diplome'])],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
