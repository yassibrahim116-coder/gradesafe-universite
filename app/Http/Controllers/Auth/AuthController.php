<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Filiere;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Adresse e-mail ou mot de passe incorrect.']);
        }

        $user = Auth::user();
        if ($user->status !== 'actif') {
            Auth::logout();
            $message = $user->status === 'en_attente'
                ? 'Votre compte est en attente de validation par l\'administration.'
                : 'Votre compte est suspendu. Contactez l\'administration.';
            throw ValidationException::withMessages(['email' => $message]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(Request $request)
    {
        return view('auth.register', [
            'role' => old('role', $request->query('role', 'etudiant')),
            'departments' => Department::orderBy('name')->pluck('name', 'id'),
            'filieres' => Filiere::where('status', 'actif')->orderBy('name')->pluck('name', 'id'),
            'adminExists' => User::where('role', 'admin')->exists(),
        ]);
    }

    public function register(Request $request)
    {
        $role = $request->input('role');
        $rules = [
            'role' => ['required', Rule::in(['admin', 'enseignant', 'etudiant'])],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
        if ($role === 'enseignant') {
            $rules += [
                'department_id' => ['required', 'exists:departments,id'],
                'title' => ['required', Rule::in(config('university.titles'))],
                'speciality' => ['nullable', 'string', 'max:190'],
            ];
        } elseif ($role === 'etudiant') {
            $rules += [
                'filiere_id' => ['required', 'exists:filieres,id'],
                'level' => ['required', Rule::in(array_keys(config('university.levels')))],
                'gender' => ['nullable', Rule::in(['M', 'F'])],
                'birth_date' => ['nullable', 'date', 'before:today'],
            ];
        }
        $data = $request->validate($rules);

        if ($role === 'admin' && User::where('role', 'admin')->exists()
            && ! hash_equals((string) config('university.admin_registration_code'), (string) $request->input('admin_code'))) {
            throw ValidationException::withMessages(['admin_code' => 'Code d\'inscription administrateur invalide.']);
        }

        $status = ($role === 'admin' || config('university.auto_approve')) ? 'actif' : 'en_attente';

        $user = DB::transaction(function () use ($data, $role, $status) {
            $user = User::create([
                'name' => $data['first_name'].' '.$data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => $role,
                'status' => $status,
                'password' => $data['password'],
            ]);

            if ($role === 'enseignant') {
                Teacher::create([
                    'user_id' => $user->id,
                    'department_id' => $data['department_id'],
                    'matricule' => Teacher::nextMatricule(),
                    'title' => $data['title'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'speciality' => $data['speciality'] ?? null,
                ]);
            } elseif ($role === 'etudiant') {
                Student::create([
                    'user_id' => $user->id,
                    'filiere_id' => $data['filiere_id'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'gender' => $data['gender'] ?? null,
                    'birth_date' => $data['birth_date'] ?? null,
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'level' => $data['level'],
                ]);
            }

            return $user;
        });

        if ($status === 'actif') {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('dashboard')->with('success', 'Bienvenue ! Votre compte a été créé.');
        }

        return redirect()->route('login')->with('success', 'Compte créé. Il sera utilisable après validation par l\'administration.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
