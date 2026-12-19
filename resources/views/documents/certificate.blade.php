@extends('layouts.print')
@section('title', 'Attestation de scolarité — '.$student->full_name)
@section('content')
  <article class="sheet mx-auto min-h-[270mm] max-w-[210mm] rounded-lg bg-white p-12 shadow-xl">
    @include('documents._header')

    <p class="mt-8 text-right text-sm text-slate-500">Réf. : <b class="font-mono">{{ $reference }}</b></p>

    <h1 class="mt-8 text-center text-3xl font-bold uppercase tracking-wide">Attestation de scolarité</h1>
    <div class="mx-auto mt-2 h-1 w-24 rounded bg-primary"></div>

    <div class="mt-12 space-y-5 text-justify text-base leading-8">
      <p>{{ setting('director_title') }} de {{ setting('university_name') }} soussigné(e), atteste que :</p>
      <p class="text-center text-xl font-bold">{{ $student->gender === 'F' ? 'Mademoiselle / Madame' : 'Monsieur' }} {{ strtoupper($student->last_name) }} {{ $student->first_name }}</p>
      <p>
        né(e) le <b>{{ $student->birth_date?->translatedFormat('d F Y') ?? '—' }}</b>@if ($student->birth_place) à <b>{{ $student->birth_place }}</b>@endif,
        titulaire du matricule <b>{{ $student->matricule }}</b>, est régulièrement inscrit(e) en
        <b>{{ $student->levelLabel() }}</b>, filière <b>{{ $student->filiere->name }}</b>
        ({{ $student->filiere->department->name }}), au titre de l'année universitaire <b>{{ $student->academic_year }}</b>.
      </p>
      <p>La présente attestation est délivrée à l'intéressé(e) pour servir et valoir ce que de droit.</p>
    </div>

    <div class="mt-16 grid grid-cols-2 gap-8 text-sm">
      <div><p class="text-slate-500">Cachet de l'université</p><div class="mt-3 size-28 rounded-full border-2 border-dashed border-slate-300"></div></div>
      <div class="text-right"><p>Fait à {{ setting('city') }}, le {{ now()->translatedFormat('d F Y') }}</p><p class="mt-1 text-slate-500">{{ setting('registrar_title') }}</p><p class="mt-12 font-semibold">{{ setting('registrar_name') }}</p></div>
    </div>

    <p class="mt-16 border-t border-slate-200 pt-3 text-[11px] text-slate-400">Authenticité vérifiable sur : {{ route('documents.verify', $student->verification_token) }}</p>
  </article>
@endsection
