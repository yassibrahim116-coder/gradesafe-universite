@extends('layouts.app')
@section('title', 'Mon profil')
@section('content')
  <x-page-header title="Mon profil" :subtitle="role_label($user->role).' — compte '.$user->status" kicker="Compte" />
  <div class="grid max-w-5xl gap-6 lg:grid-cols-2">
    <x-card class="p-6">
      <h2 class="mb-4 text-lg font-bold">Informations personnelles</h2>
      <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf @method('PUT')
        <x-field name="name" label="Nom complet" :value="$user->name" required />
        <x-field name="email" type="email" label="E-mail" :value="$user->email" required />
        <x-field name="phone" label="Téléphone" :value="$user->phone" />
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </form>
    </x-card>
    <x-card class="p-6">
      <h2 class="mb-4 text-lg font-bold">Changer le mot de passe</h2>
      <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
        @csrf @method('PUT')
        <x-field name="current_password" type="password" label="Mot de passe actuel" required />
        <x-field name="password" type="password" label="Nouveau mot de passe" hint="8 caractères minimum, avec lettres et chiffres." required />
        <x-field name="password_confirmation" type="password" label="Confirmer le nouveau mot de passe" required />
        <x-btn type="submit" icon="lock_reset">Changer le mot de passe</x-btn>
      </form>
    </x-card>
  </div>
@endsection
