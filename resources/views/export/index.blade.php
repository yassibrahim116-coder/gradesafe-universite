@extends('layouts.app')
@section('title', 'Exportation')
@section('content')
  @php $levelOptions = collect(config('university.levels'))->map(fn ($l) => $l['label']); @endphp
  <x-page-header title="Exportation des données" subtitle="Fichiers CSV (séparateur « ; », encodage UTF-8) à ouvrir dans Excel ou LibreOffice." kicker="Rapports" />
  <div class="grid gap-6 lg:grid-cols-2">
    <x-card class="p-6">
      <div class="flex items-center gap-3"><span class="material-symbols-outlined rounded-xl bg-blue-50 p-3 text-primary">groups</span><div><h2 class="text-lg font-bold">Liste des étudiants</h2><p class="text-xs text-slate-500">{{ $counts['students'] }} étudiant(s) au total</p></div></div>
      <form method="GET" action="{{ route('export.students') }}" class="mt-5 space-y-4">
        <x-field name="filiere_id" label="Filière" :options="$filieres" empty="Toutes les filières" />
        <x-field name="level" label="Niveau" :options="$levelOptions" empty="Tous les niveaux" />
        <x-field name="status" label="Statut" :options="['actif' => 'Actif', 'inactif' => 'Inactif', 'diplome' => 'Diplômé']" empty="Tous" />
        <x-btn type="submit" icon="download">Télécharger le CSV</x-btn>
      </form>
    </x-card>
    <x-card class="p-6">
      <div class="flex items-center gap-3"><span class="material-symbols-outlined rounded-xl bg-emerald-50 p-3 text-emerald-600">grade</span><div><h2 class="text-lg font-bold">Relevé des notes</h2><p class="text-xs text-slate-500">{{ $counts['grades'] }} note(s) enregistrée(s) · année {{ setting('academic_year') }}</p></div></div>
      <form method="GET" action="{{ route('export.grades') }}" class="mt-5 space-y-4">
        <x-field name="filiere_id" label="Filière" :options="$filieres" empty="Toutes les filières" />
        <x-field name="status" label="Statut des notes" :options="['valide' => 'Validées (par défaut)', 'en_attente' => 'En attente', 'rejete' => 'Rejetées']" />
        <x-btn type="submit" icon="download">Télécharger le CSV</x-btn>
      </form>
    </x-card>
  </div>
@endsection
