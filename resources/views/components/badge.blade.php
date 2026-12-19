@props(['status'])
@php
  $map = [
    'actif' => ['Actif', 'emerald'], 'inactif' => ['Inactif', 'slate'], 'en_attente' => ['En attente', 'amber'],
    'valide' => ['Validé', 'emerald'], 'rejete' => ['Rejeté', 'red'], 'archive' => ['Archivé', 'slate'],
    'suspendu' => ['Suspendu', 'red'], 'diplome' => ['Diplômé', 'blue'],
  ];
  [$label, $color] = $map[$status] ?? [ucfirst((string) $status), 'slate'];
  $colors = [
    'emerald' => 'bg-emerald-50 text-emerald-700', 'amber' => 'bg-amber-50 text-amber-700',
    'red' => 'bg-red-50 text-red-700', 'slate' => 'bg-slate-100 text-slate-600', 'blue' => 'bg-blue-50 text-blue-700',
  ];
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $colors[$color] }}"><span class="size-1.5 rounded-full bg-current"></span>{{ $label }}</span>
