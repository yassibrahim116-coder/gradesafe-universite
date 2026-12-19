@extends('layouts.app')
@section('title', 'Départements')
@section('content')
  <x-page-header title="Départements" subtitle="Structure de l'université : chaque département regroupe des filières et des enseignants." kicker="Scolarité">
    <x-btn :href="route('departments.create')" icon="add">Nouveau département</x-btn>
  </x-page-header>

  <x-filters :reset="route('departments.index')">
    <x-field name="q" label="Recherche" :value="request('q')" placeholder="Code ou nom…" class="min-w-[240px] flex-1" />
  </x-filters>

  <x-card class="overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500">
          <tr><th class="px-5 py-3">Code</th><th class="px-3 py-3">Département</th><th class="px-3 py-3">Responsable</th><th class="px-3 py-3">Filières</th><th class="px-3 py-3">Enseignants</th><th class="px-5 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($items as $d)
            <tr class="hover:bg-slate-50/60">
              <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $d->code }}</td>
              <td class="px-3 py-3"><p class="font-semibold">{{ $d->name }}</p><p class="line-clamp-1 text-xs text-slate-500">{{ $d->description }}</p></td>
              <td class="px-3 py-3">{{ $d->head?->display_name ?? '—' }}</td>
              <td class="px-3 py-3">{{ $d->filieres_count }}</td>
              <td class="px-3 py-3">{{ $d->teachers_count }}</td>
              <td class="px-5 py-3 text-right whitespace-nowrap">
                <a href="{{ route('departments.edit', $d) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-xl">edit</span></a>
                <x-delete-form :action="route('departments.destroy', $d)" message="Supprimer ce département ?" />
              </td>
            </tr>
          @empty
            <x-empty :cols="6" text="Aucun département." />
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($items->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $items->links() }}</div>@endif
  </x-card>
@endsection
