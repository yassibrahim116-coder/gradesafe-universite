<x-card class="p-6">
  <div class="mb-3 flex items-center justify-between"><h2 class="text-lg font-bold">Annonces</h2><a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-primary">Tout voir</a></div>
  <div class="space-y-3">
    @forelse ($announcements as $a)
      <div class="rounded-lg bg-slate-50 p-3">
        <p class="flex items-center gap-1 text-sm font-bold">@if ($a->pinned)<span class="material-symbols-outlined text-base text-amber-500">push_pin</span>@endif{{ $a->title }}</p>
        <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ $a->body }}</p>
        <p class="mt-1 text-[11px] text-slate-400">{{ $a->created_at->translatedFormat('d F Y') }}</p>
      </div>
    @empty
      <p class="text-sm text-slate-400">Aucune annonce.</p>
    @endforelse
  </div>
</x-card>
