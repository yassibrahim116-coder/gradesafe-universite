@extends('layouts.print')
@section('title', 'Bulletin '.$t['semester'].' — '.$student->full_name)
@section('toolbar')
  <form method="GET" class="flex items-center gap-2 text-sm">
    <label for="semester" class="font-semibold text-slate-600">Semestre</label>
    <select id="semester" name="semester" onchange="this.form.submit()" class="rounded-lg border-slate-300 py-1.5 text-sm">
      @foreach ($semesters as $s)<option value="{{ $s }}" @selected($s === $t['semester'])>{{ $s }}</option>@endforeach
    </select>
  </form>
@endsection
@section('content')
  <article class="sheet mx-auto max-w-[210mm] rounded-lg bg-white p-10 shadow-xl">
    @include('documents._header', ['year' => $t['year']])

    <h1 class="mt-6 text-center text-2xl font-bold uppercase tracking-wide">Bulletin de notes</h1>
    <p class="text-center text-sm text-slate-500">Semestre {{ $t['semester'] }} — Année universitaire {{ $t['year'] }}</p>

    <dl class="mt-6 grid grid-cols-2 gap-x-8 gap-y-1.5 rounded-lg border border-slate-300 p-4 text-sm">
      <div class="flex justify-between"><dt class="text-slate-500">Nom et prénom</dt><dd class="font-bold">{{ strtoupper($student->last_name) }} {{ $student->first_name }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Matricule</dt><dd class="font-bold">{{ $student->matricule }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Né(e) le</dt><dd>{{ $student->birth_date?->translatedFormat('d F Y') ?? '—' }}{{ $student->birth_place ? ' à '.$student->birth_place : '' }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Niveau</dt><dd>{{ $student->levelLabel() }}</dd></div>
      <div class="col-span-2 flex justify-between"><dt class="text-slate-500">Filière</dt><dd>{{ $student->filiere->name }} — {{ $student->filiere->department->name }}</dd></div>
    </dl>

    <table class="mt-6 w-full border-collapse text-sm">
      <thead>
        <tr class="bg-slate-800 text-left text-xs uppercase text-white">
          <th class="border border-slate-800 px-3 py-2">Module / matière</th><th class="border border-slate-800 px-2 py-2 text-center">Coef.</th><th class="border border-slate-800 px-2 py-2 text-center">CC</th><th class="border border-slate-800 px-2 py-2 text-center">Examen</th><th class="border border-slate-800 px-2 py-2 text-center">Moyenne</th><th class="border border-slate-800 px-2 py-2 text-center">Crédits</th><th class="border border-slate-800 px-2 py-2 text-center">Résultat</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($t['rows'] as $row)
          <tr class="bg-slate-100 font-bold">
            <td class="border border-slate-300 px-3 py-1.5">{{ $row['module']->code }} — {{ $row['module']->name }}</td>
            <td class="border border-slate-300"></td><td class="border border-slate-300"></td><td class="border border-slate-300"></td>
            <td class="border border-slate-300 px-2 text-center">{{ fmt_note($row['average']) }}</td>
            <td class="border border-slate-300 px-2 text-center">{{ $row['validated'] ? $row['module']->credits : 0 }}/{{ $row['module']->credits }}</td>
            <td class="border border-slate-300 px-2 text-center">{{ $row['average'] === null ? '—' : ($row['validated'] ? 'Validé' : 'Non validé') }}</td>
          </tr>
          @foreach ($row['lines'] as $line)
            <tr>
              <td class="border border-slate-300 px-3 py-1 pl-8">{{ $line['matiere']->name }}</td>
              <td class="border border-slate-300 px-2 text-center">{{ rtrim(rtrim(number_format($line['matiere']->coefficient, 2, ',', ''), '0'), ',') }}</td>
              <td class="border border-slate-300 px-2 text-center">{{ fmt_note($line['cc']) }}</td>
              <td class="border border-slate-300 px-2 text-center">{{ fmt_note($line['exam']) }}</td>
              <td class="border border-slate-300 px-2 text-center">{{ fmt_note($line['average']) }}</td>
              <td class="border border-slate-300"></td><td class="border border-slate-300"></td>
            </tr>
          @endforeach
        @empty
          <tr><td colspan="7" class="border border-slate-300 px-3 py-6 text-center text-slate-400">Aucun module défini pour ce semestre.</td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-6 grid grid-cols-4 gap-3 text-center text-sm">
      <div class="rounded-lg border border-slate-300 p-3"><p class="text-xs uppercase text-slate-500">Moyenne du semestre</p><p class="text-2xl font-bold">{{ $t['average'] !== null ? fmt_note($t['average']) : '—' }}<span class="text-sm font-normal"> / 20</span></p></div>
      <div class="rounded-lg border border-slate-300 p-3"><p class="text-xs uppercase text-slate-500">Crédits acquis</p><p class="text-2xl font-bold">{{ $t['credits_earned'] }}<span class="text-sm font-normal"> / {{ $t['credits_total'] }}</span></p></div>
      <div class="rounded-lg border border-slate-300 p-3"><p class="text-xs uppercase text-slate-500">Mention</p><p class="text-lg font-bold">{{ $t['mention'] ?? '—' }}</p></div>
      <div class="rounded-lg border-2 p-3 {{ $t['decision'] === 'Admis' ? 'border-emerald-600 text-emerald-700' : ($t['decision'] === 'Ajourné' ? 'border-red-600 text-red-700' : 'border-amber-500 text-amber-700') }}"><p class="text-xs uppercase">Décision</p><p class="text-lg font-bold">{{ $t['decision'] }}</p></div>
    </div>
    @if (! $t['complete'])
      <p class="mt-3 text-xs italic text-slate-500">Bulletin provisoire : certaines notes ne sont pas encore saisies ou validées. Moyenne provisoire : {{ $t['provisional'] !== null ? fmt_note($t['provisional']) : '—' }}.</p>
    @endif

    <div class="mt-10 grid grid-cols-2 gap-8 text-sm">
      <div><p class="text-slate-500">Le Chef de la Scolarité</p><p class="mt-12 font-semibold">{{ setting('registrar_name') }}</p></div>
      <div class="text-right"><p class="text-slate-500">Fait à {{ setting('city') }}, le {{ now()->translatedFormat('d F Y') }}</p><p class="mt-1 text-slate-500">{{ setting('director_title') }}</p><p class="mt-10 font-semibold">{{ setting('director_name') }}</p></div>
    </div>

    <p class="mt-8 border-t border-slate-200 pt-3 text-[11px] text-slate-400">Seules les notes validées sont prises en compte. Vérification d'authenticité : {{ route('documents.verify', $student->verification_token) }}</p>
  </article>
@endsection
