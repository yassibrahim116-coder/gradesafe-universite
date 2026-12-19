@extends('layouts.app')
@section('title', 'Journal d’audit')
@section('content')
  <x-page-header title="Journal d'audit" subtitle="Traçabilité des créations, modifications et suppressions." kicker="Administration" />
  <x-filters :reset="route('audit.index')">
    <x-field name="q" label="Recherche" :value="request('q')" placeholder="Objet ou libellé…" class="min-w-[220px] flex-1" />
    <x-field name="action" label="Action" :value="request('action')" :options="['création' => 'Création', 'modification' => 'Modification', 'suppression' => 'Suppression']" empty="Toutes" class="min-w-[160px]" />
  </x-filters>
  <x-card class="overflow-hidden">
    <table class="w-full text-left text-sm">
      <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Date</th><th class="px-3 py-3">Utilisateur</th><th class="px-3 py-3">Action</th><th class="px-3 py-3">Objet</th><th class="px-3 py-3">Détail</th></tr></thead>
      <tbody class="divide-y divide-slate-100">
        @forelse ($items as $l)
          <tr>
            <td class="px-5 py-2.5 whitespace-nowrap text-xs text-slate-500">{{ $l->created_at->translatedFormat('d/m/Y H:i') }}</td>
            <td class="px-3 py-2.5">{{ $l->user?->name ?? 'Système' }}</td>
            <td class="px-3 py-2.5"><span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ ['création' => 'bg-emerald-50 text-emerald-700', 'modification' => 'bg-blue-50 text-blue-700', 'suppression' => 'bg-red-50 text-red-700'][$l->action] ?? 'bg-slate-100' }}">{{ $l->action }}</span></td>
            <td class="px-3 py-2.5">{{ $l->model }} #{{ $l->model_id }}</td>
            <td class="px-3 py-2.5 text-slate-600">{{ $l->label }}</td>
          </tr>
        @empty
          <x-empty :cols="5" text="Aucune entrée." />
        @endforelse
      </tbody>
    </table>
    @if ($items->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $items->links() }}</div>@endif
  </x-card>
@endsection
