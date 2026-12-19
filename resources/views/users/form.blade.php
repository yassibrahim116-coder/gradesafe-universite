@extends('layouts.app')
@section('title', $item->exists ? 'Modifier le compte' : 'Nouveau compte')
@section('content')
  @php $staffRole = in_array($item->role, ['admin', 'scolarite'], true); @endphp
  <x-page-header :title="$item->exists ? 'Modifier '.$item->name : 'Nouveau compte de gestion'" kicker="Administration">
    <x-btn :href="route('users.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-3xl p-6">
    <form method="POST" action="{{ $item->exists ? route('users.update', $item) : route('users.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      @if ($item->exists) @method('PUT') @endif
      <x-field name="name" label="Nom complet" :value="$item->name" required />
      <x-field name="email" type="email" label="E-mail" :value="$item->email" required />
      <x-field name="phone" label="Téléphone" :value="$item->phone" />
      @if (! $item->exists || $staffRole)
        <x-field name="role" label="Rôle" :value="$item->role" :options="['admin' => 'Administrateur', 'scolarite' => 'Scolarité']" required />
      @else
        <div><p class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Rôle</p><p class="mt-2 text-sm font-semibold">{{ $item->roleLabel() }}</p></div>
      @endif
      @if ($item->exists)
        <x-field name="status" label="Statut" :value="$item->status" :options="['actif' => 'Actif', 'en_attente' => 'En attente', 'suspendu' => 'Suspendu']" required />
        <x-field name="password" type="password" label="Nouveau mot de passe" hint="Laisser vide pour ne pas changer." />
      @else
        <p class="text-xs text-slate-500 sm:col-span-2">Un mot de passe temporaire sera généré et affiché une seule fois. Les comptes enseignants et étudiants se créent depuis leurs pages respectives.</p>
      @endif
      <div class="flex justify-end gap-3 sm:col-span-2">
        <x-btn :href="route('users.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </div>
    </form>
  </x-card>
@endsection
