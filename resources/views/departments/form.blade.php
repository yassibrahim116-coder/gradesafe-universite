@extends('layouts.app')
@section('title', $item->exists ? 'Modifier le département' : 'Nouveau département')
@section('content')
  <x-page-header :title="$item->exists ? 'Modifier le département' : 'Nouveau département'" kicker="Scolarité">
    <x-btn :href="route('departments.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-3xl p-6">
    <form method="POST" action="{{ $item->exists ? route('departments.update', $item) : route('departments.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      @if ($item->exists) @method('PUT') @endif
      <x-field name="code" label="Code" :value="$item->code" placeholder="INFO" required />
      <x-field name="name" label="Nom du département" :value="$item->name" required />
      <x-field name="head_id" label="Responsable (chef de département)" :value="$item->head_id" :options="$teachers" empty="— Aucun —" class="sm:col-span-2" />
      <x-field name="description" type="textarea" label="Description" :value="$item->description" class="sm:col-span-2" />
      <div class="flex justify-end gap-3 sm:col-span-2">
        <x-btn :href="route('departments.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </div>
    </form>
  </x-card>
@endsection
