@extends('layouts.app')
@section('title', $item->exists ? 'Modifier l’annonce' : 'Nouvelle annonce')
@section('content')
  <x-page-header :title="$item->exists ? 'Modifier l’annonce' : 'Nouvelle annonce'" kicker="Communication">
    <x-btn :href="route('announcements.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-3xl p-6">
    <form method="POST" action="{{ $item->exists ? route('announcements.update', $item) : route('announcements.store') }}" class="grid gap-4">
      @csrf
      @if ($item->exists) @method('PUT') @endif
      <x-field name="title" label="Titre" :value="$item->title" required />
      <x-field name="body" type="textarea" :rows="6" label="Contenu" :value="$item->body" required />
      <x-field name="audience" label="Public concerné" :value="$item->audience" :options="['tous' => 'Tout le monde', 'etudiant' => 'Étudiants', 'enseignant' => 'Enseignants']" required />
      <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="checkbox" name="pinned" value="1" class="rounded border-slate-300 text-primary focus:ring-primary" @checked(old('pinned', $item->pinned))> Épingler en haut de la liste
      </label>
      <div class="flex justify-end gap-3">
        <x-btn :href="route('announcements.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="campaign">Publier</x-btn>
      </div>
    </form>
  </x-card>
@endsection
