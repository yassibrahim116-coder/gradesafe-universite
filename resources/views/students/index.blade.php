@extends('layouts.app')
@section('title', 'Étudiants')
@section('content')
  @php $levelOptions = collect(config('university.levels'))->map(fn ($l) => $l['label']); @endphp
  <x-page-header title="Étudiants" subtitle="Ajoutez, recherchez, modifiez et éditez les documents des étudiants." kicker="Base académique">
    <x-btn :href="route('export.students', request()->query())" variant="light" icon="download">Exporter CSV</x-btn>
    <x-btn :href="route('students.create')" icon="person_add">Nouvel étudiant</x-btn>
  </x-page-header>

  <section class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <x-stat label="Étudiants" :value="$stats['total']" icon="groups" />
    <x-stat label="Actifs" :value="$stats['active']" icon="check_circle" tone="green" />
    <x-stat label="Filières" :value="$stats['filieres']" icon="account_tree" tone="violet" />
    <x-stat label="Capacité d'accueil" :value="$stats['capacity']" icon="meeting_room" tone="amber" />
  </section>

  <x-filters :reset="route('students.index')">
    <x-field name="q" label="Recherche" :value="request('q')" placeholder="Nom, matricule, e-mail…" class="min-w-[220px] flex-1" />
    <x-field name="filiere_id" label="Filière" :value="request('filiere_id')" :options="$filieres" empty="Toutes" class="min-w-[200px]" />
    <x-field name="level" label="Niveau" :value="request('level')" :options="$levelOptions" empty="Tous" class="min-w-[130px]" />
    <x-field name="status" label="Statut" :value="request('status')" :options="['actif' => 'Actif', 'inactif' => 'Inactif', 'diplome' => 'Diplômé']" empty="Tous" class="min-w-[130px]" />
  </x-filters>

  <x-card class="overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500">
          <tr><th class="px-5 py-3">Étudiant</th><th class="px-3 py-3">Matricule</th><th class="px-3 py-3">Filière</th><th class="px-3 py-3">Niveau</th><th class="px-3 py-3">Téléphone</th><th class="px-3 py-3">Statut</th><th class="px-5 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($items as $s)
            <tr class="hover:bg-slate-50/60">
              <td class="px-5 py-3"><a href="{{ route('students.show', $s) }}" class="flex items-center gap-3"><x-avatar :name="$s->full_name" :photo="$s->photo_url" /><div><p class="font-semibold hover:text-primary">{{ $s->last_name }} {{ $s->first_name }}</p><p class="text-xs text-slate-500">{{ $s->email }}</p></div></a></td>
              <td class="px-3 py-3 font-mono text-xs text-slate-500">{{ $s->matricule }}</td>
              <td class="px-3 py-3">{{ $s->filiere->name }}</td>
              <td class="px-3 py-3">{{ $s->levelLabel() }}</td>
              <td class="px-3 py-3">{{ $s->phone ?? '—' }}</td>
              <td class="px-3 py-3"><x-badge :status="$s->status" /></td>
              <td class="px-5 py-3 text-right whitespace-nowrap">
                <a href="{{ route('students.show', $s) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Voir / documents"><span class="material-symbols-outlined text-xl">visibility</span></a>
                <a href="{{ route('students.edit', $s) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-xl">edit</span></a>
                <x-delete-form :action="route('students.destroy', $s)" message="Supprimer cet étudiant ? Ses notes et absences seront aussi supprimées." />
              </td>
            </tr>
          @empty
            <x-empty :cols="7" text="Aucun étudiant ne correspond à votre recherche." />
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="flex items-center justify-between border-t border-slate-200 px-5 py-3 text-xs text-slate-500">
      <span>{{ $items->total() }} étudiant(s)</span>{{ $items->links() }}
    </div>
  </x-card>
@endsection
