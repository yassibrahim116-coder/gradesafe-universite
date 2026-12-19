@props(['label', 'value', 'icon' => null, 'tone' => 'blue', 'hint' => null])
@php
  $tones = ['blue' => 'bg-blue-50 text-primary', 'green' => 'bg-emerald-50 text-emerald-600', 'amber' => 'bg-amber-50 text-amber-600', 'red' => 'bg-red-50 text-red-600', 'violet' => 'bg-violet-50 text-violet-600'];
@endphp
<div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
  <div class="flex items-start justify-between">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
    @if ($icon)<span class="material-symbols-outlined rounded-lg p-2 {{ $tones[$tone] ?? $tones['blue'] }}">{{ $icon }}</span>@endif
  </div>
  <p class="mt-2 text-3xl font-bold">{{ $value }}</p>
  @if ($hint)<p class="mt-1 text-xs text-slate-400">{{ $hint }}</p>@endif
</div>
