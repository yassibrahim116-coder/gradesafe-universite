@extends('layouts.app')
@section('title', $filiere->name)
@section('content')
  <x-page-header :title="$filiere->name" :subtitle="$filiere->department->name.' · Cycle '.$filiere->cycle" :kicker="'Filière '.$filiere->code">
    <x-btn :href="route('filieres.index')" variant="light" icon="arrow_back">Retour</x-btn>
    <x-btn :href="route('modules.create', ['filiere_id' => $filiere->id])" variant="soft" icon="add">Ajouter un module</x-btn>
    <x-btn :href="route('filieres.edit', $filiere)" icon="edit">Modifier</x-btn>
  </x-page-header>

  <section class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <x-stat label="Étudiants" :value="$byLevel->sum()" icon="groups" :hint="'Capacité : '.$filiere->capacity" />
    <x-stat label="Modules" :value="$modules->count()" icon="view_module" tone="violet" />
    <x-stat label="Matières" :value="$modules->sum(fn ($m) => $m->matieres->count())" icon="menu_book" tone="green" />
    <x-stat label="Statut" :value="ucfirst($filiere->status)" icon="verified" tone="amber" />
  </section>

  @if ($filiere->description)<p class="mb-6 text-sm text-slate-600">{{ $filiere->description }}</p>@endif
  @if ($byLevel->isNotEmpty())
    <div class="mb-6 flex flex-wrap gap-2 text-sm">
      @foreach ($byLevel as $level => $n)<a href="{{ route('students.index', ['filiere_id' => $filiere->id, 'level' => $level]) }}" class="rounded-full bg-white px-3 py-1 font-semibold ring-1 ring-slate-200 hover:ring-primary">{{ $level }} : {{ $n }} étudiant(s)</a>@endforeach
    </div>
  @endif

  <x-card class="overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-4"><h2 class="text-lg font-bold">Programme (modules et matières)</h2></div>
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-6 py-3">Semestre</th><th class="px-3 py-3">Module</th><th class="px-3 py-3">Responsable</th><th class="px-3 py-3">Crédits</th><th class="px-3 py-3">Matières</th><th class="px-3 py-3">Statut</th><th class="px-6 py-3 text-right"></th></tr></thead>
      <tbody class="divide-y divide-slate-100">
        @forelse ($modules as $m)
          <tr class="align-top">
            <td class="px-6 py-3"><span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-bold">{{ $m->semester }}</span></td>
            <td class="px-3 py-3"><p class="font-semibold">{{ $m->name }}</p><p class="font-mono text-xs text-slate-500">{{ $m->code }}</p></td>
            <td class="px-3 py-3">{{ $m->teacher?->display_name ?? 'Non assigné' }}</td>
            <td class="px-3 py-3">{{ $m->credits }}</td>
            <td class="px-3 py-3 text-xs text-slate-600">@foreach ($m->matieres as $mat)<p>{{ $mat->name }} <span class="text-slate-400">(coef. {{ rtrim(rtrim(number_format($mat->coefficient, 2, ',', ''), '0'), ',') }})</span></p>@endforeach</td>
            <td class="px-3 py-3"><x-badge :status="$m->status" /></td>
            <td class="px-6 py-3 text-right"><a href="{{ route('modules.edit', $m) }}" class="font-semibold text-primary">Modifier</a></td>
          </tr>
        @empty
          <x-empty :cols="7" text="Aucun module pour cette filière." />
        @endforelse
      </tbody>
    </table>
  </x-card>
@endsection
