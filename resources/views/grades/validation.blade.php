@extends('layouts.app')
@section('title', 'Validation des notes')
@section('content')
  <x-page-header title="Consultation et validation des notes" :subtitle="'Année '.$year.' — vérifiez puis validez ou rejetez les notes saisies.'" kicker="Évaluations">
    <x-btn :href="route('export.grades')" variant="light" icon="download">Exporter</x-btn>
    <x-btn :href="route('grades.entry')" icon="edit_note">Saisir des notes</x-btn>
  </x-page-header>

  <section class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <x-stat label="En attente" :value="$stats['pending']" icon="pending_actions" tone="amber" />
    <x-stat label="Validées" :value="$stats['validated']" icon="check_circle" tone="green" />
    <x-stat label="Rejetées" :value="$stats['rejected']" icon="cancel" tone="red" />
    <x-stat label="Étudiants actifs" :value="$stats['students']" icon="groups" />
  </section>

  <x-filters :reset="route('grades.validation')">
    <x-field name="q" label="Étudiant" :value="request('q')" placeholder="Nom ou matricule…" class="min-w-[200px] flex-1" />
    <x-field name="filiere_id" label="Filière" :value="request('filiere_id')" :options="$filieres" empty="Toutes" class="min-w-[200px]" />
    <x-field name="matiere_id" label="Matière" :value="request('matiere_id')" :options="$matieres" empty="Toutes" class="min-w-[220px]" />
    <x-field name="status" label="Statut" :value="request('status')" :options="['en_attente' => 'En attente', 'valide' => 'Validé', 'rejete' => 'Rejeté']" empty="Tous" class="min-w-[140px]" />
  </x-filters>

  <form method="POST" action="{{ route('grades.validation.apply') }}">
    @csrf
    <x-card class="overflow-hidden">
      <div class="flex flex-wrap items-center gap-3 border-b border-slate-200 bg-slate-50/70 px-5 py-3">
        <span class="text-sm font-semibold text-slate-600">Pour la sélection :</span>
        <button name="action" value="validate" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-sm font-bold text-white hover:bg-emerald-700"><span class="material-symbols-outlined text-lg">check</span>Valider</button>
        <button name="action" value="reject" class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3 py-1.5 text-sm font-bold text-white hover:bg-red-700"><span class="material-symbols-outlined text-lg">close</span>Rejeter</button>
        <button name="action" value="reopen" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-bold text-slate-700 hover:bg-slate-50"><span class="material-symbols-outlined text-lg">undo</span>Remettre en attente</button>
        <input type="text" name="comment" placeholder="Motif du rejet (facultatif)" class="min-w-[220px] flex-1 rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-slate-200 text-xs uppercase text-slate-500"><tr>
            <th class="w-10 px-5 py-3"><input type="checkbox" id="select-all" class="rounded border-slate-300 text-primary focus:ring-primary"></th>
            <th class="px-3 py-3">Étudiant</th><th class="px-3 py-3">Matière</th><th class="px-3 py-3">CC</th><th class="px-3 py-3">Examen</th><th class="px-3 py-3">Moyenne</th><th class="px-3 py-3">Statut</th><th class="px-5 py-3 text-right">Édition</th></tr></thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($items as $g)
              <tr class="hover:bg-slate-50/60">
                <td class="px-5 py-3"><input type="checkbox" name="ids[]" value="{{ $g->id }}" class="row-check rounded border-slate-300 text-primary focus:ring-primary"></td>
                <td class="px-3 py-3"><p class="font-semibold">{{ $g->student->full_name }}</p><p class="text-xs text-slate-500">{{ $g->student->matricule }} · {{ $g->student->filiere->code }}</p></td>
                <td class="px-3 py-3"><p>{{ $g->matiere->name }}</p><p class="text-xs text-slate-500">{{ $g->matiere->module->semester }}</p></td>
                <td class="px-3 py-3">{{ fmt_note($g->cc) }}</td>
                <td class="px-3 py-3">{{ fmt_note($g->exam) }}</td>
                <td class="px-3 py-3 font-bold {{ $g->average !== null && $g->average < 10 ? 'text-red-600' : '' }}">{{ fmt_note($g->average) }}</td>
                <td class="px-3 py-3"><x-badge :status="$g->status" />@if ($g->comment)<p class="mt-1 max-w-[200px] text-xs text-red-600">{{ $g->comment }}</p>@endif</td>
                <td class="px-5 py-3 text-right"><a href="{{ route('grades.entry.show', $g->matiere_id) }}" class="font-semibold text-primary">Modifier</a></td>
              </tr>
            @empty
              <x-empty :cols="8" text="Aucune note ne correspond aux filtres." />
            @endforelse
          </tbody>
        </table>
      </div>
      @if ($items->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $items->links() }}</div>@endif
    </x-card>
  </form>
@endsection

@push('scripts')
<script>
  document.getElementById('select-all').addEventListener('change', function (e) {
    document.querySelectorAll('.row-check').forEach(function (c) { c.checked = e.target.checked; });
  });
</script>
@endpush
