@props(['name', 'photo' => null, 'size' => 'size-9'])
@php
  $parts = preg_split('/\s+/', trim((string) $name));
  $ini = mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
@endphp
@if ($photo)
  <img src="{{ $photo }}" alt="" class="{{ $size }} shrink-0 rounded-full object-cover">
@else
  <span class="{{ $size }} inline-flex shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary">{{ $ini }}</span>
@endif
