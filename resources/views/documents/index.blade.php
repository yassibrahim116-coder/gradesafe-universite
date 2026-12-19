@extends('layouts.app')
@section('title', 'Mes documents')
@section('content')
  <x-page-header title="Mes documents" subtitle="Documents officiels générés par la plateforme. Imprimez-les ou enregistrez-les en PDF." kicker="Espace étudiant" />
  <div class="grid gap-5 md:grid-cols-3">
    <x-card class="p-6">
      <span class="material-symbols-outlined rounded-xl bg-blue-50 p-3 text-3xl text-primary">badge</span>
      <h2 class="mt-4 text-lg font-bold">Carte d'étudiant</h2>
      <p class="mt-1 text-sm text-slate-500">Carte avec photo, matricule et année universitaire {{ $student->academic_year }}.</p>
      <x-btn :href="route('documents.card', $student)" target="_blank" class="mt-5" icon="open_in_new">Ouvrir</x-btn>
    </x-card>
    <x-card class="p-6">
      <span class="material-symbols-outlined rounded-xl bg-emerald-50 p-3 text-3xl text-emerald-600">workspace_premium</span>
      <h2 class="mt-4 text-lg font-bold">Attestation de scolarité</h2>
      <p class="mt-1 text-sm text-slate-500">Atteste votre inscription régulière pour l'année {{ $student->academic_year }}.</p>
      <x-btn :href="route('documents.certificate', $student)" target="_blank" class="mt-5" icon="open_in_new">Ouvrir</x-btn>
    </x-card>
    <x-card class="p-6">
      <span class="material-symbols-outlined rounded-xl bg-violet-50 p-3 text-3xl text-violet-600">description</span>
      <h2 class="mt-4 text-lg font-bold">Bulletins de notes</h2>
      <p class="mt-1 text-sm text-slate-500">Un bulletin par semestre (notes validées uniquement).</p>
      <div class="mt-5 flex flex-wrap gap-2">
        @foreach ($student->semesters() as $sem)
          <x-btn :href="route('documents.bulletin', [$student, 'semester' => $sem])" target="_blank" variant="soft">Semestre {{ $sem }}</x-btn>
        @endforeach
      </div>
    </x-card>
  </div>
@endsection
