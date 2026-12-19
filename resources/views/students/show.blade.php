@extends('layouts.app')
@section('title', $student->full_name)
@section('content')
  <x-page-header :title="$student->full_name" :subtitle="$student->filiere->name.' — '.$student->levelLabel().' — '.$student->academic_year" :kicker="'Matricule '.$student->matricule">
    <x-btn :href="route('students.index')" variant="light" icon="arrow_back">Retour</x-btn>
    <x-btn :href="route('students.edit', $student)" icon="edit">Modifier</x-btn>
  </x-page-header>

  <div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6">
      <x-card class="p-6 text-center">
        <div class="flex justify-center"><x-avatar :name="$student->full_name" :photo="$student->photo_url" size="size-24" /></div>
        <p class="mt-3 text-lg font-bold">{{ $student->full_name }}</p>
        <div class="mt-1"><x-badge :status="$student->status" /></div>
        <dl class="mt-5 space-y-2 text-left text-sm">
          @foreach ([
            'E-mail' => $student->email, 'Téléphone' => $student->phone, 'Sexe' => $student->gender === 'F' ? 'Féminin' : ($student->gender === 'M' ? 'Masculin' : null),
            'Né(e) le' => $student->birth_date?->translatedFormat('d F Y'), 'Lieu de naissance' => $student->birth_place,
            'Nationalité' => $student->nationality, 'Adresse' => $student->address, 'Département' => $student->filiere->department->name,
            'Compte' => $student->user ? 'Oui ('.$student->user->email.')' : 'Aucun compte',
          ] as $k => $v)
            <div class="flex justify-between gap-3 border-b border-slate-100 pb-2"><dt class="text-slate-500">{{ $k }}</dt><dd class="text-right font-medium">{{ $v ?: '—' }}</dd></div>
          @endforeach
        </dl>
      </x-card>

      <x-card class="p-6">
        <h2 class="mb-3 text-lg font-bold">Documents officiels</h2>
        <div class="space-y-2">
          <a href="{{ route('documents.card', $student) }}" target="_blank" class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:border-primary"><span class="material-symbols-outlined text-primary">badge</span>Carte d'étudiant</a>
          <a href="{{ route('documents.certificate', $student) }}" target="_blank" class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:border-primary"><span class="material-symbols-outlined text-primary">workspace_premium</span>Attestation de scolarité</a>
          @foreach ($student->semesters() as $sem)
            <a href="{{ route('documents.bulletin', [$student, 'semester' => $sem]) }}" target="_blank" class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:border-primary"><span class="material-symbols-outlined text-primary">description</span>Bulletin de notes — {{ $sem }}</a>
          @endforeach
        </div>
      </x-card>
    </div>

    <div class="space-y-6 lg:col-span-2">
      @foreach ($semesters as $t)
        <x-card class="overflow-hidden">
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-4">
            <h2 class="text-lg font-bold">Semestre {{ $t['semester'] }}</h2>
            <div class="text-sm">Moyenne : <b>{{ $t['average'] !== null ? fmt_note($t['average']) : ($t['provisional'] !== null ? fmt_note($t['provisional']).' (provisoire)' : '—') }}</b> · {{ $t['decision'] }}</div>
          </div>
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-6 py-2">Module / matière</th><th class="px-3 py-2">CC</th><th class="px-3 py-2">Examen</th><th class="px-3 py-2">Moyenne</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
              @forelse ($t['rows'] as $row)
                <tr class="bg-slate-50/50"><td class="px-6 py-2 font-bold" colspan="3">{{ $row['module']->code }} — {{ $row['module']->name }}</td><td class="px-3 py-2 font-bold">{{ fmt_note($row['average']) }}</td></tr>
                @foreach ($row['lines'] as $line)
                  <tr><td class="px-6 py-2 pl-10">{{ $line['matiere']->name }}</td><td class="px-3 py-2">{{ fmt_note($line['cc']) }}</td><td class="px-3 py-2">{{ fmt_note($line['exam']) }}</td><td class="px-3 py-2">{{ fmt_note($line['average']) }}</td></tr>
                @endforeach
              @empty
                <x-empty :cols="4" text="Aucun module pour ce semestre." />
              @endforelse
            </tbody>
          </table>
          <p class="border-t border-slate-100 px-6 py-2 text-xs text-slate-400">Seules les notes validées sont affichées.</p>
        </x-card>
      @endforeach

      <x-card>
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4"><h2 class="text-lg font-bold">Dernières absences</h2><a href="{{ route('absences.create') }}" class="text-sm font-semibold text-primary">Enregistrer une absence</a></div>
        <ul class="divide-y divide-slate-100 text-sm">
          @forelse ($absences as $a)
            <li class="flex items-center justify-between px-6 py-3"><span>{{ $a->date->translatedFormat('d F Y') }} — {{ $a->matiere->name }} ({{ $a->hours }} h)</span><span class="{{ $a->justified ? 'text-emerald-600' : 'text-red-600' }} text-xs font-semibold">{{ $a->justified ? 'Justifiée' : 'Non justifiée' }}</span></li>
          @empty
            <li class="px-6 py-6 text-center text-slate-400">Aucune absence.</li>
          @endforelse
        </ul>
      </x-card>
    </div>
  </div>
@endsection
