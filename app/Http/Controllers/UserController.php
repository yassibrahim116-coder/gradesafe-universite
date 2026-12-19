<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $items = User::query()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('email', 'like', "%$v%")))
            ->when($request->role, fn ($q, $v) => $q->where('role', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByRaw("case status when 'en_attente' then 0 else 1 end")->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('users.index', compact('items'));
    }

    public function create()
    {
        return view('users.form', ['item' => new User(['role' => 'scolarite', 'status' => 'actif'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', Rule::in(['admin', 'scolarite'])],
        ]);
        $password = Str::password(10, symbols: false);
        User::create($data + ['status' => 'actif', 'password' => $password]);

        return redirect()->route('users.index')->with('success', 'Compte créé.')
            ->with('generated_password', ['email' => $data['email'], 'password' => $password]);
    }

    public function edit(User $user)
    {
        return view('users.form', ['item' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $staffRole = in_array($user->role, ['admin', 'scolarite'], true);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => [$staffRole ? 'required' : 'nullable', Rule::in(['admin', 'scolarite'])],
            'status' => ['required', Rule::in(['actif', 'en_attente', 'suspendu'])],
            'password' => ['nullable', Password::min(8)->letters()->numbers()],
        ]);

        if ($user->id === $request->user()->id && ($data['status'] !== 'actif' || ($data['role'] ?? $user->role) !== 'admin')) {
            return back()->withInput()->with('error', 'Vous ne pouvez pas suspendre votre propre compte ni retirer votre rôle administrateur.');
        }
        if (! $staffRole) {
            unset($data['role']);
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Compte modifié.');
    }

    public function status(Request $request, User $user)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['actif', 'suspendu'])]]);
        abort_if($user->id === $request->user()->id, 403, 'Action impossible sur votre propre compte.');
        $user->update($data);

        return back()->with('success', $data['status'] === 'actif' ? 'Compte activé.' : 'Compte suspendu.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Impossible de supprimer le dernier administrateur.');
        }
        // Les fiches étudiant/enseignant sont conservées (user_id passe à NULL).
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Compte supprimé.');
    }
}
