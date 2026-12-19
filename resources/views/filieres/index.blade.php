@extends('layouts.app')
@section('title', 'Filières')
@section('content')
  <x-page-header title="Filières" subtitle="Cycles de formation rattachés aux départements." kicker="Scolarité">
    <x-btn :href="route('filieres.create')" icon="add">Nouvelle filière</x-btn>
  </x-page-header>

  <x-filters :reset="route('filieres.index')">
    <x-field name="q" label="Recherche" :value="request('q')" placeholder="Code ou nom…" class="min-w-[220px] flex-1" />
    <x-field name="department_id" label="Département" :value="request('department_id')" :options="$departments" empty="Tous" class="min-w-[200px]" />
    <x-field name="status" label="Statut" :value="request('status')" :options="['actif' => 'Actif', 'inactif' => 'Inactif']" empty="Tous" class="min-w-[140px]" />
  </x-filters>

  <x-card class="overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500">
          <tr><th class="px-5 py-3">Code</th><th class="px-3 py-3">Filière</th><th class="px-3 py-3">Département</th><th class="px-3 py-3">Cycle</th><th class="px-3 py-3">Étudiants / capacité</th><th class="px-3 py-3">Modules</th><th class="px-3 py-3">Statut</th><th class="px-5 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($items as $f)
            <tr class="hover:bg-slate-50/60">
              <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $f->code }}</td>
              <td class="px-3 py-3"><a href="{{ route('filieres.show', $f) }}" class="font-semibold hover:text-primary">{{ $f->name }}</a></td>
              <td class="px-3 py-3">{{ $f->department->name }}</td>
              <td class="px-3 py-3">{{ $f->cycle }}</td>
              <td class="px-3 py-3">{{ $f->students_count }} / {{ $f->capacity }}</td>
              <td class="px-3 py-3">{{ $f->modules_count }}</td>
              <td class="px-3 py-3"><x-badge :status="$f->status" /></td>
              <td class="px-5 py-3 text-right whitespace-nowrap">
                <a href="{{ route('filieres.show', $f) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Voir"><span class="material-symbols-outlined text-xl">visibility</span></a>
                <a href="{{ route('filieres.edit', $f) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-xl">edit</span></a>
                <x-delete-form :action="route('filieres.destroy', $f)" message="Supprimer cette filière ?" />
              </td>
            </tr>
          @empty
            <x-empty :cols="8" text="Aucune filière." />
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($items->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $items->links() }}</div>@endif
  </x-card>
@endsection
