@extends('layouts.guest')
@section('title', 'Erreur serveur')
@section('content')
  <div class="text-center">
    <p class="text-6xl font-bold text-red-500">500</p>
    <h1 class="mt-3 text-2xl font-bold">Une erreur est survenue</h1>
    <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">Le service est temporairement indisponible. Vous pouvez réessayer dans un instant.</p>
    <a href="{{ route('home') }}" class="mt-6 inline-flex rounded-lg bg-primary px-5 py-3 text-sm font-bold text-white hover:bg-blue-700">Retour à l’accueil</a>
  </div>
@endsection
