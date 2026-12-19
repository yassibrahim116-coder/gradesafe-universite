@extends('layouts.app')
@section('title', 'Paramètres')
@section('content')
  <x-page-header title="Paramètres de l'université" subtitle="Ces informations apparaissent sur les bulletins, cartes et attestations." kicker="Administration" />
  <x-card class="max-w-4xl p-6">
    <form method="POST" action="{{ route('settings.update') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf @method('PUT')
      <x-field name="university_name" label="Nom de l'université" :value="$values['university_name']" class="sm:col-span-2" required />
      <x-field name="university_short" label="Sigle" :value="$values['university_short']" required />
      <x-field name="academic_year" label="Année universitaire courante" :value="$values['academic_year']" placeholder="2026-2027" hint="Utilisée pour la saisie des notes, les bulletins et les nouvelles inscriptions." required />
      <x-field name="address" label="Adresse" :value="$values['address']" />
      <x-field name="city" label="Ville (signature des documents)" :value="$values['city']" required />
      <x-field name="phone" label="Téléphone" :value="$values['phone']" />
      <x-field name="email" type="email" label="E-mail de la scolarité" :value="$values['email']" />
      <x-field name="director_title" label="Titre du signataire principal" :value="$values['director_title']" />
      <x-field name="director_name" label="Nom du signataire principal" :value="$values['director_name']" />
      <x-field name="registrar_title" label="Titre du chef de scolarité" :value="$values['registrar_title']" />
      <x-field name="registrar_name" label="Nom du chef de scolarité" :value="$values['registrar_name']" />
      <div class="flex justify-end sm:col-span-2"><x-btn type="submit" icon="save">Enregistrer les paramètres</x-btn></div>
    </form>
  </x-card>
@endsection
