@extends('layouts.app')
@section('title', 'Notes — '.$matiere->name)
@section('content')
  @php $staff = auth()->user()->isStaff(); @endphp
  <x-page-header :title="$matiere->name" :subtitle="$matiere->code.' · '.$matiere->module->filiere->name.' · '.$matiere->module->semester.' · Année '.$year" kicker="Saisie des notes">
    <x-btn :href="route('grades.entry')" variant="light" icon="arrow_back">Retour</x-btn>
    <x-btn :href="route('grades.import.template', $matiere)" variant="light" icon="download">Modèle CSV</x-btn>
  </x-page-header>

  <p class="mb-4 text-sm text-slate-500">Moyenne = CC × {{ config('university.weights.cc') * 100 }} % + Examen × {{ config('university.weights.exam') * 100 }} %. Notes de 0 à 20. Une note validée est verrouillée pour l'enseignant.</p>

  <form method="POST" action="{{ route('grades.entry.save', $matiere) }}">
    @csrf
    <x-card class="overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Étudiant</th><th class="px-3 py-3">Matricule</th><th class="px-3 py-3">CC /20</th><th class="px-3 py-3">Examen /20</th><th class="px-3 py-3">Moyenne</th><th class="px-3 py-3">Statut</th></tr></thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($students as $s)
              @php $g = $grades->get($s->id); $locked = $g && $g->status === 'valide' && ! $staff; @endphp
              <tr data-row>
                <td class="px-5 py-2.5 font-semibold">{{ $s->last_name }} {{ $s->first_name }}</td>
                <td class="px-3 py-2.5 font-mono text-xs text-slate-500">{{ $s->matricule }}</td>
                <td class="px-3 py-2.5"><input type="number" step="0.25" min="0" max="20" name="grades[{{ $s->id }}][cc]" value="{{ old('grades.'.$s->id.'.cc', $g?->cc) }}" data-cc @disabled($locked) class="w-24 rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary disabled:bg-slate-100"></td>
                <td class="px-3 py-2.5"><input type="number" step="0.25" min="0" max="20" name="grades[{{ $s->id }}][exam]" value="{{ old('grades.'.$s->id.'.exam', $g?->exam) }}" data-exam @disabled($locked) class="w-24 rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary disabled:bg-slate-100"></td>
                <td class="px-3 py-2.5 font-bold" data-avg>{{ fmt_note($g?->average) }}</td>
                <td class="px-3 py-2.5">@if ($g)<x-badge :status="$g->status" />@if ($g->comment)<p class="mt-1 text-xs text-red-600">{{ $g->comment }}</p>@endif @else<span class="text-xs text-slate-400">Non saisie</span>@endif</td>
              </tr>
            @empty
              <x-empty :cols="6" text="Aucun étudiant actif inscrit à cette matière (filière et niveau correspondant au semestre)." />
            @endforelse
          </tbody>
        </table>
      </div>
    </x-card>
    @if ($students->isNotEmpty())
      <div class="mt-5 flex flex-wrap justify-end gap-3">
        <button type="submit" name="action" value="save" class="inline-flex items-center gap-2 rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-500/20 hover:bg-blue-700"><span class="material-symbols-outlined text-xl">save</span>Enregistrer (en attente de validation)</button>
        @if ($staff)
          <button type="submit" name="action" value="validate" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700"><span class="material-symbols-outlined text-xl">verified</span>Enregistrer et valider</button>
        @endif
      </div>
    @endif
  </form>
@endsection

@push('scripts')
<script>
  (function () {
    var wcc = {{ config('university.weights.cc') }}, wex = {{ config('university.weights.exam') }};
    document.querySelectorAll('[data-row]').forEach(function (row) {
      var cc = row.querySelector('[data-cc]'), ex = row.querySelector('[data-exam]'), out = row.querySelector('[data-avg]');
      function calc() {
        if (cc.value === '' || ex.value === '') { out.textContent = '—'; return; }
        out.textContent = (parseFloat(cc.value) * wcc + parseFloat(ex.value) * wex).toFixed(2).replace('.', ',');
      }
      cc.addEventListener('input', calc); ex.addEventListener('input', calc);
    });
  })();
</script>
@endpush
