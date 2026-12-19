@extends('layouts.guest')
@section('title', 'Inscription')
@section('width', 'max-w-2xl')
@section('content')
  @php
    $adminHint = $adminExists
      ? 'Code fourni par l’administration (variable ADMIN_REGISTRATION_CODE).'
      : 'Aucun administrateur n’existe encore : ce champ est facultatif pour le premier compte.';
    $levelOptions = collect(config('university.levels'))->map(fn ($l) => $l['label']);
    $titleOptions = array_combine(config('university.titles'), config('university.titles'));
  @endphp
  <div class="mb-6 text-center">
    <h1 class="text-2xl font-bold">Créer un compte</h1>
    <p class="mt-2 text-sm text-slate-500">Choisissez votre profil puis renseignez vos informations.</p>
  </div>

  <form method="POST" action="{{ route('register.store') }}" class="space-y-6" id="register-form">
    @csrf
    <div class="grid grid-cols-3 gap-3">
      @foreach (['admin' => ['admin_panel_settings', 'Administrateur'], 'enseignant' => ['school', 'Enseignant'], 'etudiant' => ['person', 'Étudiant']] as $value => [$icon, $label])
        <label class="cursor-pointer">
          <input type="radio" name="role" value="{{ $value }}" class="peer sr-only" @checked($role === $value)>
          <span class="flex flex-col items-center gap-1 rounded-xl border-2 border-slate-200 p-3 text-center text-sm font-semibold text-slate-600 transition peer-checked:border-primary peer-checked:bg-blue-50 peer-checked:text-primary">
            <span class="material-symbols-outlined text-3xl">{{ $icon }}</span>{{ $label }}
          </span>
        </label>
      @endforeach
    </div>
    @error('role')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

    <div class="grid gap-4 sm:grid-cols-2">
      <x-field name="first_name" label="Prénom" required />
      <x-field name="last_name" label="Nom" required />
      <x-field name="email" type="email" label="Adresse e-mail" required />
      <x-field name="phone" label="Téléphone" placeholder="+221 77 000 00 00" />
    </div>

    <div data-role="admin" class="grid gap-4">
      <x-field name="admin_code" label="Code d'inscription administrateur" :hint="$adminHint" />
    </div>

    <div data-role="enseignant" class="grid gap-4 sm:grid-cols-2">
      <x-field name="title" label="Titre" :options="$titleOptions" value="Dr." />
      <x-field name="department_id" label="Département" :options="$departments" empty="— Choisir —" />
      <x-field name="speciality" label="Spécialité" class="sm:col-span-2" />
    </div>

    <div data-role="etudiant" class="grid gap-4 sm:grid-cols-2">
      <x-field name="filiere_id" label="Filière" :options="$filieres" empty="— Choisir —" />
      <x-field name="level" label="Niveau" :options="$levelOptions" />
      <x-field name="gender" label="Sexe" :options="['M' => 'Masculin', 'F' => 'Féminin']" empty="—" />
      <x-field name="birth_date" type="date" label="Date de naissance" />
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
      <x-field name="password" type="password" label="Mot de passe" hint="8 caractères minimum, avec lettres et chiffres." required />
      <x-field name="password_confirmation" type="password" label="Confirmer le mot de passe" required />
    </div>

    @if (! config('university.auto_approve'))
      <p class="rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">Les comptes enseignant et étudiant sont activés après validation par l'administration.</p>
    @endif

    <button type="submit" class="w-full rounded-lg bg-primary px-4 py-3 text-sm font-bold text-white shadow-md hover:bg-blue-700">Créer mon compte</button>
  </form>
  <p class="mt-6 text-center text-sm text-slate-500">Déjà inscrit ? <a href="{{ route('login') }}" class="font-bold text-primary">Se connecter</a></p>
@endsection

@push('scripts')
<script>
  (function () {
    var form = document.getElementById('register-form');
    function sync() {
      var checked = form.querySelector('input[name=role]:checked');
      var role = checked ? checked.value : 'etudiant';
      form.querySelectorAll('[data-role]').forEach(function (block) {
        var on = block.dataset.role === role;
        block.classList.toggle('hidden', !on);
        block.querySelectorAll('input,select,textarea').forEach(function (el) { el.disabled = !on; });
      });
    }
    form.querySelectorAll('input[name=role]').forEach(function (r) { r.addEventListener('change', sync); });
    sync();
  })();
</script>
@endpush
