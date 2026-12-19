@extends('layouts.app')
@section('title', 'Emploi du temps')
@section('content')
  @php $staff = auth()->user()->isStaff(); @endphp
  <x-page-header title="Emploi du temps" :subtitle="$scope ?: 'Planning hebdomadaire des cours.'" kicker="Planning">
    @if ($staff)<x-btn :href="route('timetable.create')" icon="add">Nouveau créneau</x-btn>@endif
  </x-page-header>

  @if ($staff)
    <x-filters :reset="route('timetable.index')">
      <x-field name="filiere_id" label="Filière" :value="request('filiere_id')" :options="$filieres" empty="Toutes" class="min-w-[240px]" />
      <x-field name="semester" label="Semestre" :value="request('semester')" :options="array_combine(config('university.semesters'), config('university.semesters'))" empty="Tous" class="min-w-[120px]" />
    </x-filters>
  @endif

  <div class="space-y-4">
    @foreach (config('university.days') as $n => $dayName)
      @php $slots = $byDay->get($n, collect()); @endphp
      @if ($slots->isNotEmpty() || $n <= 5)
        <x-card class="overflow-hidden">
          <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-5 py-2.5"><h2 class="font-bold">{{ $dayName }}</h2><span class="text-xs text-slate-400">{{ $slots->count() }} cours</span></div>
          @forelse ($slots as $s)
            <div class="flex flex-wrap items-center gap-4 border-b border-slate-100 px-5 py-3 text-sm last:border-0">
              <span class="w-32 font-bold text-primary">{{ $s->timeRange() }}</span>
              <div class="min-w-[220px] flex-1"><p class="font-semibold">{{ $s->matiere->name }}</p><p class="text-xs text-slate-500">{{ $s->matiere->module->filiere->code }} · {{ $s->matiere->module->semester }} · {{ $s->matiere->teacher?->display_name ?? 'Enseignant non assigné' }}</p></div>
              <span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-bold">{{ $s->type }}</span>
              <span class="flex items-center gap-1 text-slate-600"><span class="material-symbols-outlined text-base">meeting_room</span>{{ $s->room }}</span>
              @if ($staff)
                <span class="whitespace-nowrap">
                  <a href="{{ route('timetable.edit', $s) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-xl">edit</span></a>
                  <x-delete-form :action="route('timetable.destroy', $s)" message="Supprimer ce créneau ?" />
                </span>
              @endif
            </div>
          @empty
            <p class="px-5 py-4 text-sm text-slate-400">Aucun cours.</p>
          @endforelse
        </x-card>
      @endif
    @endforeach
  </div>
@endsection
