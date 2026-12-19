@extends('layouts.app')
@section('title', 'Annonces')
@section('content')
  <x-page-header title="Annonces" subtitle="Informations officielles de l'université." kicker="Communication">
    @if (auth()->user()->isStaff())<x-btn :href="route('announcements.create')" icon="add">Nouvelle annonce</x-btn>@endif
  </x-page-header>

  <div class="space-y-4">
    @forelse ($items as $a)
      <x-card class="p-6">
        <div class="flex items-start justify-between gap-4">
          <div>
            <h2 class="flex items-center gap-2 text-lg font-bold">@if ($a->pinned)<span class="material-symbols-outlined text-amber-500" title="Épinglée">push_pin</span>@endif{{ $a->title }}</h2>
            <p class="mt-1 text-xs text-slate-400">{{ $a->created_at->translatedFormat('d F Y à H:i') }} · {{ $a->author?->name ?? 'Administration' }} · Public : {{ ['tous' => 'Tous', 'etudiant' => 'Étudiants', 'enseignant' => 'Enseignants'][$a->audience] }}</p>
          </div>
          @if (auth()->user()->isStaff())
            <div class="whitespace-nowrap">
              <a href="{{ route('announcements.edit', $a) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-xl">edit</span></a>
              <x-delete-form :action="route('announcements.destroy', $a)" message="Supprimer cette annonce ?" />
            </div>
          @endif
        </div>
        <p class="mt-3 whitespace-pre-line text-sm text-slate-700">{{ $a->body }}</p>
      </x-card>
    @empty
      <x-card class="p-10 text-center text-slate-400">Aucune annonce pour le moment.</x-card>
    @endforelse
  </div>
  <div class="mt-5">{{ $items->links() }}</div>
@endsection
