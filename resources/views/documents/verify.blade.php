@extends('layouts.guest')
@section('title', 'Vérification de document')
@section('content')
  @if ($student)
    <div class="text-center">
      <span class="material-symbols-outlined rounded-full bg-emerald-50 p-3 text-5xl text-emerald-600">verified</span>
      <h1 class="mt-4 text-xl font-bold">Document authentique</h1>
      <p class="mt-1 text-sm text-slate-500">Ce document a bien été émis par {{ setting('university_name') }}.</p>
    </div>
    <dl class="mt-6 space-y-2 text-sm">
      <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Étudiant</dt><dd class="font-semibold">{{ $student->full_name }}</dd></div>
      <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Matricule</dt><dd class="font-mono">{{ $student->matricule }}</dd></div>
      <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Filière</dt><dd>{{ $student->filiere->name }}</dd></div>
      <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Année</dt><dd>{{ $student->academic_year }}</dd></div>
      <div class="flex justify-between"><dt class="text-slate-500">Inscription</dt><dd><x-badge :status="$student->status" /></dd></div>
    </dl>
  @else
    <div class="text-center">
      <span class="material-symbols-outlined rounded-full bg-red-50 p-3 text-5xl text-red-600">gpp_bad</span>
      <h1 class="mt-4 text-xl font-bold">Document non reconnu</h1>
      <p class="mt-1 text-sm text-slate-500">Aucun étudiant ne correspond à ce code de vérification. Le document est peut-être falsifié.</p>
    </div>
  @endif
@endsection
