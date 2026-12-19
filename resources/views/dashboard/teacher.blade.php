@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
  <x-page-header :title="'Bonjour, '.($teacher?->display_name ?? auth()->user()->name)" :subtitle="'Espace enseignant — '.($teacher?->department?->name ?? 'aucun département')" kicker="Aperçu général">
    <x-btn :href="route('grades.entry')" icon="edit_note">Saisir des notes</x-btn>
  </x-page-header>

  <div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
      <x-card>
        <div class="border-b border-slate-100 px-6 py-4"><h2 class="text-lg font-bold">Mes matières</h2></div>
        <div class="divide-y divide-slate-100">
          @forelse ($matieres as $m)
            <a href="{{ route('grades.entry.show', $m) }}" class="flex items-center justify-between gap-3 px-6 py-3 hover:bg-slate-50">
              <div class="min-w-0"><p class="truncate font-semibold">{{ $m->name }}</p><p class="truncate text-xs text-slate-500">{{ $m->code }} · {{ $m->module->filiere->name }} · {{ $m->module->semester }}</p></div>
              <div class="flex items-center gap-3">
                @if (($pendingByMatiere[$m->id] ?? 0) > 0)<span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700">{{ $pendingByMatiere[$m->id] }} en attente</span>@endif
                <span class="material-symbols-outlined text-slate-400">chevron_right</span>
              </div>
            </a>
          @empty
            <p class="px-6 py-10 text-center text-sm text-slate-400">Aucune matière ne vous est encore affectée. Contactez l'administration.</p>
          @endforelse
        </div>
      </x-card>
    </div>
    <div class="space-y-6">
      <x-card class="p-6">
        <h2 class="mb-3 text-lg font-bold">Mes cours aujourd'hui</h2>
        @forelse ($slots as $s)
          <div class="mb-2 rounded-lg bg-blue-50 p-3 text-sm"><p class="font-bold text-primary">{{ $s->timeRange() }} · {{ $s->room }}</p><p>{{ $s->matiere->name }} <span class="text-xs text-slate-500">({{ $s->type }})</span></p></div>
        @empty
          <p class="text-sm text-slate-400">Pas de cours prévu aujourd'hui.</p>
        @endforelse
        <a href="{{ route('timetable.index') }}" class="mt-2 inline-block text-sm font-semibold text-primary">Voir l'emploi du temps</a>
      </x-card>
      @include('dashboard._announcements')
    </div>
  </div>
@endsection
