@extends('layouts.app')
@section('title', $item->exists ? 'Modifier la filière' : 'Nouvelle filière')
@section('content')
  <x-page-header :title="$item->exists ? 'Modifier la filière' : 'Nouvelle filière'" kicker="Scolarité">
    <x-btn :href="route('filieres.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-3xl p-6">
    <form method="POST" action="{{ $item->exists ? route('filieres.update', $item) : route('filieres.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      @if ($item->exists) @method('PUT') @endif
      <x-field name="code" label="Code" :value="$item->code" placeholder="GI" required />
      <x-field name="name" label="Intitulé" :value="$item->name" required />
      <x-field name="department_id" label="Département" :value="$item->department_id" :options="$departments" empty="— Choisir —" required />
      <x-field name="cycle" label="Cycle" :value="$item->cycle" :options="array_combine(config('university.cycles'), config('university.cycles'))" required />
      <x-field name="capacity" type="number" label="Capacité d'accueil" :value="$item->capacity" min="1" required />
      <x-field name="status" label="Statut" :value="$item->status" :options="['actif' => 'Actif', 'inactif' => 'Inactif']" required />
      <x-field name="description" type="textarea" label="Description" :value="$item->description" class="sm:col-span-2" />
      <div class="flex justify-end gap-3 sm:col-span-2">
        <x-btn :href="route('filieres.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </div>
    </form>
  </x-card>
@endsection
