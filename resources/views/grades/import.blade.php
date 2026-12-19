@extends('layouts.app')
@section('title', 'Import et numérisation')
@section('content')
  <x-page-header title="Importation et numérisation des notes" subtitle="Importez un fichier CSV de notes ou archivez la feuille de notes scannée." kicker="Évaluations" />

  <div class="grid gap-6 lg:grid-cols-2">
    <x-card class="p-6">
      <h2 class="mb-1 text-lg font-bold">Importer un fichier CSV</h2>
      <p class="mb-4 text-sm text-slate-500">Colonnes : <code>matricule;cc;examen</code> (séparateur « ; » ou « , »). Téléchargez le modèle pré-rempli depuis la page de saisie de la matière.</p>
      <form method="POST" action="{{ route('grades.import.csv') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <x-field name="matiere_id" label="Matière" :options="$matieres" empty="— Choisir —" required />
        <div>
          <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500" for="file">Fichier CSV</label>
          <input id="file" type="file" name="file" accept=".csv,.txt" class="mt-1 block w-full text-sm" required>
        </div>
        <x-btn type="submit" icon="upload">Importer les notes</x-btn>
      </form>
    </x-card>

    <x-card class="p-6">
      <h2 class="mb-1 text-lg font-bold">Archiver une feuille scannée</h2>
      <p class="mb-4 text-sm text-slate-500">PDF, JPG ou PNG (10 Mo max). La feuille est conservée comme pièce justificative ; la reconnaissance automatique (OCR) n'est pas incluse, saisissez ou importez ensuite les notes.</p>
      <form method="POST" action="{{ route('grades.import.scan') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <x-field name="matiere_id" label="Matière" :options="$matieres" empty="— Choisir —" required />
        <div>
          <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500" for="sheet">Feuille de notes</label>
          <input id="sheet" type="file" name="sheet" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm" required>
        </div>
        <x-field name="note" label="Remarque (facultatif)" />
        <x-btn type="submit" icon="cloud_upload">Archiver la feuille</x-btn>
      </form>
    </x-card>
  </div>

  <x-card class="mt-6 overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-4"><h2 class="text-lg font-bold">Feuilles archivées récemment</h2></div>
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-6 py-2">Fichier</th><th class="px-3 py-2">Matière</th><th class="px-3 py-2">Déposé par</th><th class="px-3 py-2">Date</th><th class="px-6 py-2 text-right"></th></tr></thead>
      <tbody class="divide-y divide-slate-100">
        @forelse ($sheets as $s)
          <tr><td class="px-6 py-3"><p class="font-semibold">{{ $s->original_name }}</p><p class="text-xs text-slate-500">{{ number_format($s->size / 1024, 0, ',', ' ') }} Ko {{ $s->note ? '· '.$s->note : '' }}</p></td><td class="px-3 py-3">{{ $s->matiere->name }}</td><td class="px-3 py-3">{{ $s->uploader?->name ?? '—' }}</td><td class="px-3 py-3">{{ $s->created_at->translatedFormat('d F Y H:i') }}</td><td class="px-6 py-3 text-right"><a href="{{ route('grades.sheets.download', $s) }}" class="font-semibold text-primary">Télécharger</a></td></tr>
        @empty
          <x-empty :cols="5" text="Aucune feuille archivée." />
        @endforelse
      </tbody>
    </table>
  </x-card>
@endsection
