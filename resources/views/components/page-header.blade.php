@props(['title', 'subtitle' => null, 'kicker' => null])
<div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    @if ($kicker)<p class="mb-1 text-sm font-semibold text-primary">{{ $kicker }}</p>@endif
    <h1 class="text-3xl font-bold tracking-tight">{{ $title }}</h1>
    @if ($subtitle)<p class="mt-2 text-sm text-slate-500">{{ $subtitle }}</p>@endif
  </div>
  <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
</div>
