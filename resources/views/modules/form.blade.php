@extends('layouts.app')
@section('title', $item->exists ? 'Modifier le module' : 'Nouveau module')
@section('content')
  <x-page-header :title="$item->exists ? 'Modifier le module '.$item->code : 'Nouveau module'" kicker="Configuration académique">
    <x-btn :href="route('modules.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-3xl p-6">
    <form method="POST" action="{{ $item->exists ? route('modules.update', $item) : route('modules.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      @if ($item->exists) @method('PUT') @endif
      <x-field name="code" label="Code" :value="$item->code" placeholder="GI-101" required />
      <x-field name="semester" label="Semestre" :value="$item->semester" :options="array_combine(config('university.semesters'), config('university.semesters'))" empty="— Choisir —" required />
      <x-field name="name" label="Intitulé du module" :value="$item->name" class="sm:col-span-2" required />
      <x-field name="filiere_id" label="Filière de rattachement" :value="$item->filiere_id" :options="$filieres" empty="— Choisir —" required />
      <x-field name="teacher_id" label="Responsable" :value="$item->teacher_id" :options="$teachers" empty="— Non assigné —" />
      <x-field name="credits" type="number" label="Crédits (ECTS)" :value="$item->credits" min="1" max="30" required />
      <x-field name="status" label="Statut" :value="$item->status" :options="['actif' => 'Actif (visible)', 'en_attente' => 'En attente', 'archive' => 'Archivé']" required />
      <x-field name="description" type="textarea" label="Description" :value="$item->description" class="sm:col-span-2" />
      <div class="flex justify-end gap-3 sm:col-span-2">
        <x-btn :href="route('modules.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </div>
    </form>
  </x-card>
@endsection
