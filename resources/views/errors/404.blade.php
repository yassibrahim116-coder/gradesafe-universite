@extends('layouts.guest')
@section('title', 'Page introuvable')
@section('content')
  <div class="text-center">
    <p class="text-6xl font-bold text-primary">404</p>
    <h1 class="mt-3 text-2xl font-bold">Page introuvable</h1>
    <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">La page demandée n’existe pas ou a été déplacée.</p>
    <a href="{{ route('home') }}" class="mt-6 inline-flex rounded-lg bg-primary px-5 py-3 text-sm font-bold text-white hover:bg-blue-700">Retour à l’accueil</a>
  </div>
@endsection
