@extends('layouts.app')
@section('title', $item->exists ? 'Modifier la matière' : 'Nouvelle matière')
@section('content')
  <x-page-header :title="$item->exists ? 'Modifier la matière '.$item->code : 'Nouvelle matière'" kicker="Configuration académique">
    <x-btn :href="route('matieres.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-3xl p-6">
    <form method="POST" action="{{ $item->exists ? route('matieres.update', $item) : route('matieres.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      @if ($item->exists) @method('PUT') @endif
      <x-field name="code" label="Code" :value="$item->code" placeholder="GI-101-A" required />
      <x-field name="coefficient" type="number" step="0.25" min="0.25" label="Coefficient" :value="$item->coefficient" required />
      <x-field name="name" label="Intitulé de la matière" :value="$item->name" class="sm:col-span-2" required />
      <x-field name="module_id" label="Module" :value="$item->module_id" :options="$modules" empty="— Choisir —" class="sm:col-span-2" required />
      <x-field name="teacher_id" label="Enseignant" :value="$item->teacher_id" :options="$teachers" empty="— Non assigné —" class="sm:col-span-2" />
      <x-field name="hours_cm" type="number" min="0" label="Heures de cours (CM)" :value="$item->hours_cm ?? 0" required />
      <x-field name="hours_td" type="number" min="0" label="Heures de TD" :value="$item->hours_td ?? 0" required />
      <x-field name="hours_tp" type="number" min="0" label="Heures de TP" :value="$item->hours_tp ?? 0" required />
      <div class="flex items-end justify-end gap-3">
        <x-btn :href="route('matieres.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </div>
    </form>
  </x-card>
@endsection
