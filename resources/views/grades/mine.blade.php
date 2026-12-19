@extends('layouts.app')
@section('title', 'Mes notes')
@section('content')
  <x-page-header title="Mes notes" :subtitle="$student->filiere->name.' — '.$student->levelLabel().' — '.$student->academic_year" kicker="Espace étudiant">
    <x-btn :href="route('documents.index')" icon="description">Mes documents</x-btn>
  </x-page-header>

  <div class="space-y-6">
    @foreach ($semesters as $t)
      <x-card class="overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
          <h2 class="text-lg font-bold">Semestre {{ $t['semester'] }}</h2>
          <div class="flex items-center gap-4 text-sm">
            <span>Moyenne : <b>{{ $t['average'] !== null ? fmt_note($t['average']) : ($t['provisional'] !== null ? fmt_note($t['provisional']).' (provisoire)' : '—') }}</b></span>
            <span>Crédits : <b>{{ $t['credits_earned'] }}/{{ $t['credits_total'] }}</b></span>
            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $t['decision'] === 'Admis' ? 'bg-emerald-50 text-emerald-700' : ($t['decision'] === 'Ajourné' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $t['decision'] }}</span>
            <a href="{{ route('documents.bulletin', [$student, 'semester' => $t['semester']]) }}" target="_blank" class="font-bold text-primary">Bulletin</a>
          </div>
        </div>
        <table class="w-full text-left text-sm">
          <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-6 py-2">Module / matière</th><th class="px-3 py-2">Coef.</th><th class="px-3 py-2">CC</th><th class="px-3 py-2">Examen</th><th class="px-3 py-2">Moyenne</th></tr></thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($t['rows'] as $row)
              <tr class="bg-slate-50/50"><td class="px-6 py-2 font-bold" colspan="4">{{ $row['module']->code }} — {{ $row['module']->name }} <span class="font-normal text-slate-400">({{ $row['module']->credits }} crédits)</span></td><td class="px-3 py-2 font-bold {{ $row['validated'] ? 'text-emerald-600' : 'text-slate-700' }}">{{ fmt_note($row['average']) }}</td></tr>
              @foreach ($row['lines'] as $line)
                <tr><td class="px-6 py-2 pl-10">{{ $line['matiere']->name }}</td><td class="px-3 py-2">{{ rtrim(rtrim(number_format($line['matiere']->coefficient, 2, ',', ''), '0'), ',') }}</td><td class="px-3 py-2">{{ fmt_note($line['cc']) }}</td><td class="px-3 py-2">{{ fmt_note($line['exam']) }}</td><td class="px-3 py-2">{{ fmt_note($line['average']) }}</td></tr>
              @endforeach
            @empty
              <x-empty :cols="5" text="Aucun module pour ce semestre." />
            @endforelse
          </tbody>
        </table>
      </x-card>
    @endforeach
    <p class="text-xs text-slate-400">Seules les notes validées par l'administration apparaissent ici.</p>
  </div>
@endsection
