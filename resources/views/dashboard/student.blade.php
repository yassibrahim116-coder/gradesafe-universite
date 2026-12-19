@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
  <x-page-header :title="'Bonjour, '.auth()->user()->name" :subtitle="$student ? $student->filiere->name.' — '.$student->levelLabel().' — Matricule '.$student->matricule : 'Aucune fiche étudiant n’est rattachée à ce compte.'" kicker="Mon espace">
    @if ($student)<x-btn :href="route('documents.index')" icon="description">Mes documents</x-btn>@endif
  </x-page-header>

  @if ($student)
    <section class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
      <x-stat label="Moyenne générale" :value="$overall !== null ? fmt_note($overall) : '—'" icon="grade" tone="green" hint="Semestres complets validés" />
      <x-stat label="Niveau" :value="$student->level" icon="school" />
      <x-stat label="Absences non justifiées" :value="$absenceHours.' h'" icon="event_busy" tone="amber" />
      <x-stat label="Statut" :value="ucfirst($student->status)" icon="verified" tone="violet" />
    </section>

    <div class="grid gap-6 lg:grid-cols-3">
      <div class="space-y-6 lg:col-span-2">
        <x-card>
          <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4"><h2 class="text-lg font-bold">Mes semestres</h2><a href="{{ route('grades.mine') }}" class="text-sm font-semibold text-primary">Détail des notes</a></div>
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-6 py-3">Semestre</th><th class="px-3 py-3">Moyenne</th><th class="px-3 py-3">Crédits</th><th class="px-3 py-3">Décision</th><th class="px-6 py-3 text-right">Bulletin</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
              @foreach ($semesters as $t)
                <tr>
                  <td class="px-6 py-3 font-semibold">{{ $t['semester'] }}</td>
                  <td class="px-3 py-3">{{ $t['average'] !== null ? fmt_note($t['average']) : ($t['provisional'] !== null ? fmt_note($t['provisional']).' (provisoire)' : '—') }}</td>
                  <td class="px-3 py-3">{{ $t['credits_earned'] }} / {{ $t['credits_total'] }}</td>
                  <td class="px-3 py-3"><span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $t['decision'] === 'Admis' ? 'bg-emerald-50 text-emerald-700' : ($t['decision'] === 'Ajourné' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $t['decision'] }}</span></td>
                  <td class="px-6 py-3 text-right"><a href="{{ route('documents.bulletin', [$student, 'semester' => $t['semester']]) }}" class="font-semibold text-primary">Voir</a></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </x-card>

        <x-card>
          <div class="border-b border-slate-100 px-6 py-4"><h2 class="text-lg font-bold">Dernières notes validées</h2></div>
          <ul class="divide-y divide-slate-100">
            @forelse ($recent as $g)
              <li class="flex items-center justify-between px-6 py-3 text-sm"><span>{{ $g->matiere->name }}</span><span class="font-bold">{{ fmt_note($g->average) }} / 20</span></li>
            @empty
              <li class="px-6 py-8 text-center text-sm text-slate-400">Aucune note validée pour le moment.</li>
            @endforelse
          </ul>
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
          <a href="{{ route('timetable.index') }}" class="mt-2 inline-block text-sm font-semibold text-primary">Emploi du temps complet</a>
        </x-card>
        @include('dashboard._announcements')
      </div>
    </div>
  @else
    <x-card class="p-10 text-center text-slate-500">Votre compte n'est lié à aucune fiche étudiant. Contactez la scolarité.</x-card>
  @endif
@endsection
