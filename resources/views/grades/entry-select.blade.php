@extends('layouts.app')
@section('title', 'Saisie des notes')
@section('content')
  <x-page-header title="Saisie des notes" :subtitle="'Choisissez une matière — année '.$year" kicker="Évaluations">
    <x-btn :href="route('grades.import')" variant="light" icon="upload_file">Import / Scan</x-btn>
  </x-page-header>

  <x-filters :reset="route('grades.entry')">
    <x-field name="q" label="Recherche" :value="request('q')" placeholder="Code ou nom de matière…" class="min-w-[220px] flex-1" />
    @if (auth()->user()->isStaff())
      <x-field name="filiere_id" label="Filière" :value="request('filiere_id')" :options="$filieres" empty="Toutes" class="min-w-[220px]" />
    @endif
  </x-filters>

  <x-card class="overflow-hidden">
    <table class="w-full text-left text-sm">
      <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Matière</th><th class="px-3 py-3">Filière</th><th class="px-3 py-3">Semestre</th><th class="px-3 py-3">Enseignant</th><th class="px-5 py-3 text-right"></th></tr></thead>
      <tbody class="divide-y divide-slate-100">
        @forelse ($matieres as $m)
          <tr class="hover:bg-slate-50/60">
            <td class="px-5 py-3"><p class="font-semibold">{{ $m->name }}</p><p class="font-mono text-xs text-slate-500">{{ $m->code }}</p></td>
            <td class="px-3 py-3">{{ $m->module->filiere->name }}</td>
            <td class="px-3 py-3">{{ $m->module->semester }}</td>
            <td class="px-3 py-3">{{ $m->teacher?->display_name ?? '—' }}</td>
            <td class="px-5 py-3 text-right"><x-btn :href="route('grades.entry.show', $m)" variant="soft" icon="edit_note">Saisir</x-btn></td>
          </tr>
        @empty
          <x-empty :cols="5" text="Aucune matière ne vous est affectée." />
        @endforelse
      </tbody>
    </table>
    @if ($matieres->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $matieres->links() }}</div>@endif
  </x-card>
@endsection
