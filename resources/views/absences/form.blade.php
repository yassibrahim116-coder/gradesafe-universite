@extends('layouts.app')
@section('title', 'Enregistrer une absence')
@section('content')
  <x-page-header title="Enregistrer une absence" kicker="Vie universitaire">
    <x-btn :href="route('absences.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-2xl p-6">
    <form method="POST" action="{{ route('absences.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      <x-field name="matricule" label="Matricule de l'étudiant" placeholder="2026-0001" class="sm:col-span-2" required />
      <x-field name="matiere_id" label="Matière" :options="$matieres" empty="— Choisir —" class="sm:col-span-2" required />
      <x-field name="date" type="date" label="Date" :value="now()->toDateString()" required />
      <x-field name="hours" type="number" min="1" max="12" label="Durée (heures)" :value="2" required />
      <x-field name="reason" label="Motif (facultatif)" class="sm:col-span-2" />
      <label class="flex items-center gap-2 text-sm text-slate-600 sm:col-span-2"><input type="checkbox" name="justified" value="1" class="rounded border-slate-300 text-primary focus:ring-primary" @checked(old('justified'))> Absence justifiée</label>
      <div class="flex justify-end gap-3 sm:col-span-2">
        <x-btn :href="route('absences.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </div>
    </form>
  </x-card>
@endsection
