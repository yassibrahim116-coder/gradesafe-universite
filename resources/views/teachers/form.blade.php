@extends('layouts.app')
@section('title', $item->exists ? 'Modifier l’enseignant' : 'Nouvel enseignant')
@section('content')
  <x-page-header :title="$item->exists ? 'Modifier l’enseignant' : 'Nouvel enseignant'" kicker="Scolarité">
    <x-btn :href="route('teachers.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-3xl p-6">
    <form method="POST" action="{{ $item->exists ? route('teachers.update', $item) : route('teachers.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      @if ($item->exists) @method('PUT') @endif
      <x-field name="title" label="Titre" :value="$item->title" :options="array_combine(config('university.titles'), config('university.titles'))" required />
      <x-field name="department_id" label="Département" :value="$item->department_id" :options="$departments" empty="— Aucun —" />
      <x-field name="first_name" label="Prénom" :value="$item->first_name" required />
      <x-field name="last_name" label="Nom" :value="$item->last_name" required />
      <x-field name="email" type="email" label="E-mail" :value="$item->email" />
      <x-field name="phone" label="Téléphone" :value="$item->phone" />
      <x-field name="speciality" label="Spécialité" :value="$item->speciality" />
      <x-field name="status" label="Statut" :value="$item->status" :options="['actif' => 'Actif', 'inactif' => 'Inactif']" required />
      @unless ($item->exists)
        <label class="flex items-start gap-2 text-sm text-slate-600 sm:col-span-2">
          <input type="checkbox" name="create_account" value="1" class="mt-0.5 rounded border-slate-300 text-primary focus:ring-primary" @checked(old('create_account'))>
          <span>Créer un compte de connexion (l'e-mail est alors obligatoire — un mot de passe temporaire sera généré et affiché une fois).</span>
        </label>
      @endunless
      <div class="flex justify-end gap-3 sm:col-span-2">
        <x-btn :href="route('teachers.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </div>
    </form>
  </x-card>
@endsection
