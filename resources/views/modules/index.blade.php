@extends('layouts.app')
@section('title', 'Modules')
@section('content')
  <x-page-header title="Modules" subtitle="Unités d'enseignement par filière et par semestre." kicker="Configuration académique">
    <x-btn :href="route('matieres.index')" variant="light" icon="menu_book">Matières</x-btn>
    <x-btn :href="route('modules.create')" icon="add">Nouveau module</x-btn>
  </x-page-header>

  <x-filters :reset="route('modules.index')">
    <x-field name="q" label="Recherche" :value="request('q')" placeholder="Code ou nom…" class="min-w-[200px] flex-1" />
    <x-field name="filiere_id" label="Filière" :value="request('filiere_id')" :options="$filieres" empty="Toutes" class="min-w-[200px]" />
    <x-field name="semester" label="Semestre" :value="request('semester')" :options="array_combine(config('university.semesters'), config('university.semesters'))" empty="Tous" class="min-w-[120px]" />
    <x-field name="status" label="Statut" :value="request('status')" :options="['actif' => 'Actif', 'en_attente' => 'En attente', 'archive' => 'Archivé']" empty="Tous" class="min-w-[140px]" />
  </x-filters>

  <x-card class="overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500">
          <tr><th class="px-5 py-3">Code</th><th class="px-3 py-3">Module</th><th class="px-3 py-3">Responsable</th><th class="px-3 py-3">Semestre</th><th class="px-3 py-3">Crédits</th><th class="px-3 py-3">Matières</th><th class="px-3 py-3">Statut</th><th class="px-5 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($items as $m)
            <tr class="hover:bg-slate-50/60">
              <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $m->code }}</td>
              <td class="px-3 py-3"><p class="font-semibold">{{ $m->name }}</p><p class="text-xs text-primary">{{ $m->filiere->name }}</p></td>
              <td class="px-3 py-3">{{ $m->teacher?->display_name ?? 'Non assigné' }}</td>
              <td class="px-3 py-3"><span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-bold">{{ $m->semester }}</span></td>
              <td class="px-3 py-3">{{ $m->credits }}</td>
              <td class="px-3 py-3"><a href="{{ route('matieres.index', ['module_id' => $m->id]) }}" class="font-semibold text-primary">{{ $m->matieres_count }}</a></td>
              <td class="px-3 py-3"><x-badge :status="$m->status" /></td>
              <td class="px-5 py-3 text-right whitespace-nowrap">
                <a href="{{ route('modules.edit', $m) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-xl">edit</span></a>
                <x-delete-form :action="route('modules.destroy', $m)" message="Supprimer ce module ?" />
              </td>
            </tr>
          @empty
            <x-empty :cols="8" text="Aucun module." />
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($items->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $items->links() }}</div>@endif
  </x-card>
@endsection
