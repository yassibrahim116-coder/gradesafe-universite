@extends('layouts.app')
@section('title', 'Matières')
@section('content')
  <x-page-header title="Matières" subtitle="Éléments constitutifs des modules : coefficient, volumes horaires et enseignant." kicker="Configuration académique">
    <x-btn :href="route('matieres.create')" icon="add">Nouvelle matière</x-btn>
  </x-page-header>

  <x-filters :reset="route('matieres.index')">
    <x-field name="q" label="Recherche" :value="request('q')" placeholder="Code ou nom…" class="min-w-[200px] flex-1" />
    <x-field name="filiere_id" label="Filière" :value="request('filiere_id')" :options="$filieres" empty="Toutes" class="min-w-[220px]" />
    @if (request('module_id'))<input type="hidden" name="module_id" value="{{ request('module_id') }}">@endif
  </x-filters>

  <x-card class="overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500">
          <tr><th class="px-5 py-3">Code</th><th class="px-3 py-3">Matière</th><th class="px-3 py-3">Module</th><th class="px-3 py-3">Enseignant</th><th class="px-3 py-3">Coef.</th><th class="px-3 py-3">CM / TD / TP</th><th class="px-5 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($items as $m)
            <tr class="hover:bg-slate-50/60">
              <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $m->code }}</td>
              <td class="px-3 py-3 font-semibold">{{ $m->name }}</td>
              <td class="px-3 py-3"><p>{{ $m->module->name }}</p><p class="text-xs text-primary">{{ $m->module->filiere->name }} · {{ $m->module->semester }}</p></td>
              <td class="px-3 py-3">{{ $m->teacher?->display_name ?? '—' }}</td>
              <td class="px-3 py-3">{{ rtrim(rtrim(number_format($m->coefficient, 2, ',', ''), '0'), ',') }}</td>
              <td class="px-3 py-3 text-xs">{{ $m->hours_cm }} / {{ $m->hours_td }} / {{ $m->hours_tp }} h</td>
              <td class="px-5 py-3 text-right whitespace-nowrap">
                <a href="{{ route('matieres.edit', $m) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-xl">edit</span></a>
                <x-delete-form :action="route('matieres.destroy', $m)" message="Supprimer cette matière ?" />
              </td>
            </tr>
          @empty
            <x-empty :cols="7" text="Aucune matière." />
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($items->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $items->links() }}</div>@endif
  </x-card>
@endsection
