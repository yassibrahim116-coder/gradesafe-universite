@extends('layouts.app')
@section('title', $item->exists ? 'Modifier le créneau' : 'Nouveau créneau')
@section('content')
  <x-page-header :title="$item->exists ? 'Modifier le créneau' : 'Nouveau créneau'" kicker="Planning">
    <x-btn :href="route('timetable.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-3xl p-6">
    <form method="POST" action="{{ $item->exists ? route('timetable.update', $item) : route('timetable.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      @if ($item->exists) @method('PUT') @endif
      <x-field name="matiere_id" label="Matière" :value="$item->matiere_id" :options="$matieres" empty="— Choisir —" class="sm:col-span-2" required />
      <x-field name="day" label="Jour" :value="$item->day" :options="config('university.days')" required />
      <x-field name="type" label="Type" :value="$item->type" :options="config('university.slot_types')" required />
      <x-field name="start_time" type="time" label="Début" :value="$item->start_time" required />
      <x-field name="end_time" type="time" label="Fin" :value="$item->end_time" required />
      <x-field name="room" label="Salle" :value="$item->room" placeholder="Amphi A" class="sm:col-span-2" required />
      <p class="text-xs text-slate-400 sm:col-span-2">Les conflits de salle et d'enseignant sont détectés automatiquement.</p>
      <div class="flex justify-end gap-3 sm:col-span-2">
        <x-btn :href="route('timetable.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </div>
    </form>
  </x-card>
@endsection
