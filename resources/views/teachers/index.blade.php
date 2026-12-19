@extends('layouts.app')
@section('title', 'Enseignants')
@section('content')
  <x-page-header title="Enseignants" subtitle="Corps enseignant, départements et matières affectées." kicker="Scolarité">
    <x-btn :href="route('teachers.create')" icon="person_add">Nouvel enseignant</x-btn>
  </x-page-header>

  <x-filters :reset="route('teachers.index')">
    <x-field name="q" label="Recherche" :value="request('q')" placeholder="Nom, matricule, spécialité…" class="min-w-[220px] flex-1" />
    <x-field name="department_id" label="Département" :value="request('department_id')" :options="$departments" empty="Tous" class="min-w-[220px]" />
  </x-filters>

  <x-card class="overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500">
          <tr><th class="px-5 py-3">Enseignant</th><th class="px-3 py-3">Matricule</th><th class="px-3 py-3">Département</th><th class="px-3 py-3">Spécialité</th><th class="px-3 py-3">Matières</th><th class="px-3 py-3">Statut</th><th class="px-5 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($items as $t)
            <tr class="hover:bg-slate-50/60">
              <td class="px-5 py-3"><div class="flex items-center gap-3"><x-avatar :name="$t->full_name" /><div><p class="font-semibold">{{ $t->display_name }}</p><p class="text-xs text-slate-500">{{ $t->email }}</p></div></div></td>
              <td class="px-3 py-3 font-mono text-xs text-slate-500">{{ $t->matricule }}</td>
              <td class="px-3 py-3">{{ $t->department?->name ?? '—' }}</td>
              <td class="px-3 py-3">{{ $t->speciality ?? '—' }}</td>
              <td class="px-3 py-3">{{ $t->matieres_count }}</td>
              <td class="px-3 py-3"><x-badge :status="$t->status" /></td>
              <td class="px-5 py-3 text-right whitespace-nowrap">
                <a href="{{ route('teachers.edit', $t) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-xl">edit</span></a>
                <x-delete-form :action="route('teachers.destroy', $t)" message="Supprimer cet enseignant (et son compte) ?" />
              </td>
            </tr>
          @empty
            <x-empty :cols="7" text="Aucun enseignant." />
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($items->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $items->links() }}</div>@endif
  </x-card>
@endsection
