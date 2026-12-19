@extends('layouts.guest')
@section('title', 'Connexion')
@section('content')
  <div class="mb-7 text-center">
    <h1 class="text-2xl font-bold">Connexion à votre espace</h1>
    <p class="mt-2 text-sm text-slate-500">Administrateur, enseignant ou étudiant.</p>
  </div>
  <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
    @csrf
    <x-field name="email" type="email" label="Adresse e-mail" placeholder="nom@universite.sn" required />
    <div>
      <x-field name="password" type="password" label="Mot de passe" required />
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-primary focus:ring-primary"> Se souvenir de moi</label>
    <button type="submit" class="w-full rounded-lg bg-primary px-4 py-3 text-sm font-bold text-white shadow-md transition hover:bg-blue-700">Se connecter</button>
  </form>
  <p class="mt-6 text-center text-sm text-slate-500">Pas encore de compte ? <a href="{{ route('register') }}" class="font-bold text-primary">S'inscrire</a></p>

  @if (app()->environment('local'))
    <aside class="mt-6 rounded-lg border border-blue-100 bg-blue-50 p-4 text-xs text-blue-900">
      <p class="font-bold">Comptes de démonstration (après <code>php artisan migrate --seed</code>)</p>
      <p class="mt-1">Admin : <code>admin@gradesafe.local</code> / <code>GradeSafe2026!</code></p>
      <p>Scolarité : <code>scolarite@gradesafe.local</code> / <code>Scolarite2026!</code></p>
      <p>Enseignant : <code>enseignant@gradesafe.local</code> / <code>Enseignant2026!</code></p>
      <p>Étudiant : <code>etudiant@gradesafe.local</code> / <code>Etudiant2026!</code></p>
    </aside>
  @endif
@endsection
