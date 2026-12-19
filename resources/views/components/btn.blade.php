@props(['href' => null, 'variant' => 'primary', 'icon' => null, 'type' => 'button'])
@php
  $variants = [
    'primary' => 'bg-primary text-white shadow-lg shadow-blue-500/20 hover:bg-blue-700',
    'light' => 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50',
    'danger' => 'bg-red-600 text-white hover:bg-red-700',
    'soft-danger' => 'bg-red-50 text-red-700 hover:bg-red-100',
    'soft' => 'bg-blue-50 text-primary hover:bg-blue-100',
  ];
  $base = 'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-bold transition '.($variants[$variant] ?? $variants['primary']);
@endphp
@if ($href)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $base]) }}>@if ($icon)<span class="material-symbols-outlined text-xl">{{ $icon }}</span>@endif{{ $slot }}</a>
@else
  <button type="{{ $type }}" {{ $attributes->merge(['class' => $base]) }}>@if ($icon)<span class="material-symbols-outlined text-xl">{{ $icon }}</span>@endif{{ $slot }}</button>
@endif
