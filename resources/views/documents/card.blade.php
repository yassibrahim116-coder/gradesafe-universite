@extends('layouts.print')
@section('title', 'Carte d’étudiant — '.$student->full_name)
@section('content')
  <div class="mx-auto flex max-w-3xl flex-col items-center gap-8 py-6 md:flex-row md:items-start md:justify-center">
    {{-- Recto (format carte 85,6 × 54 mm ≈ 324 × 204 px) --}}
    <div class="sheet relative h-[204px] w-[324px] shrink-0 overflow-hidden rounded-xl bg-white shadow-xl ring-1 ring-slate-300">
      <div class="flex h-10 items-center gap-2 bg-primary px-3 text-white">
        <span class="material-symbols-outlined text-2xl">account_balance</span>
        <div class="min-w-0"><p class="truncate text-[11px] font-bold uppercase leading-tight">{{ setting('university_name') }}</p><p class="text-[9px] opacity-80">Carte d'étudiant · {{ $student->academic_year }}</p></div>
      </div>
      <div class="flex gap-3 p-3">
        @if ($student->photo_url)
          <img src="{{ $student->photo_url }}" alt="" class="h-[88px] w-[70px] rounded object-cover ring-1 ring-slate-300">
        @else
          <div class="flex h-[88px] w-[70px] items-center justify-center rounded bg-slate-100 text-2xl font-bold text-slate-400 ring-1 ring-slate-300">{{ $student->initials }}</div>
        @endif
        <div class="min-w-0 text-[11px] leading-snug">
          <p class="truncate text-sm font-bold uppercase">{{ $student->last_name }}</p>
          <p class="truncate text-sm font-semibold">{{ $student->first_name }}</p>
          <p class="mt-1 text-slate-500">Né(e) le {{ $student->birth_date?->format('d/m/Y') ?? '—' }}</p>
          <p class="truncate text-slate-500">{{ $student->filiere->name }}</p>
          <p class="text-slate-500">{{ $student->levelLabel() }}</p>
        </div>
      </div>
      <div class="absolute inset-x-0 bottom-0 flex items-center justify-between bg-slate-100 px-3 py-1.5 text-[10px]">
        <span>N° <b class="font-mono text-xs">{{ $student->matricule }}</b></span>
        <span class="text-slate-500">Valable jusqu'au 31/10/{{ (int) substr($student->academic_year, 5, 4) }}</span>
      </div>
    </div>

    {{-- Verso --}}
    <div class="sheet relative flex h-[204px] w-[324px] shrink-0 flex-col justify-between overflow-hidden rounded-xl bg-white p-4 shadow-xl ring-1 ring-slate-300">
      <div class="text-[10px] leading-snug text-slate-600">
        <p class="font-bold uppercase text-slate-800">Cette carte est strictement personnelle</p>
        <p class="mt-1">Elle doit être présentée à toute demande des services de l'université (bibliothèque, examens, scolarité). En cas de perte, prévenir immédiatement la scolarité.</p>
        <p class="mt-2">{{ $student->filiere->department->name }}<br>{{ setting('address') }}</p>
      </div>
      <div>
        <div class="flex h-9 items-end gap-[2px]" aria-hidden="true">
          @foreach (str_split(md5($student->matricule), 2) as $i => $pair)
            <span class="bg-slate-800" style="width: {{ 1 + (hexdec($pair) % 3) }}px; height: {{ 60 + (hexdec($pair) % 40) }}%"></span><span style="width: {{ 1 + ($i % 2) }}px"></span>
          @endforeach
        </div>
        <p class="mt-1 break-all text-[8px] text-slate-400">Vérification : {{ route('documents.verify', $student->verification_token) }}</p>
      </div>
    </div>
  </div>
  <p class="no-print mt-6 text-center text-sm text-slate-500">Astuce : à l'impression, choisissez « Échelle 100 % » pour respecter le format carte.</p>
@endsection
