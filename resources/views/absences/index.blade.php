@extends('layouts.app')
@section('title', 'Absences')
@section('content')
  @php $canManage = ! auth()->user()->hasRole('etudiant'); @endphp
  <x-page-header :title="auth()->user()->role === 'etudiant' ? 'Mes absences' : 'Absences'" subtitle="Suivi des présences par matière." kicker="Vie universitaire">
    @if ($canManage)<x-btn :href="route('absences.create')" icon="add">Enregistrer une absence</x-btn>@endif
  </x-page-header>

  @if ($canManage)
    <x-filters :reset="route('absences.index')">
      <x-field name="q" label="Étudiant" :value="request('q')" placeholder="Nom ou matricule…" class="min-w-[220px] flex-1" />
      <x-field name="filiere_id" label="Filière" :value="request('filiere_id')" :options="$filieres" empty="Toutes" class="min-w-[200px]" />
      <x-field name="justified" label="Justification" :value="request('justified')" :options="['1' => 'Justifiées', '0' => 'Non justifiées']" empty="Toutes" class="min-w-[160px]" />
    </x-filters>
  @endif

  <x-card class="overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500">
          <tr><th class="px-5 py-3">Date</th>@if ($canManage)<th class="px-3 py-3">Étudiant</th>@endif<th class="px-3 py-3">Matière</th><th class="px-3 py-3">Durée</th><th class="px-3 py-3">Justification</th>@if ($canManage)<th class="px-5 py-3 text-right">Actions</th>@endif</tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($items as $a)
            <tr>
              <td class="px-5 py-3">{{ $a->date->translatedFormat('d F Y') }}</td>
              @if ($canManage)<td class="px-3 py-3"><p class="font-semibold">{{ $a->student->full_name }}</p><p class="text-xs text-slate-500">{{ $a->student->matricule }} · {{ $a->student->filiere->code }}</p></td>@endif
              <td class="px-3 py-3">{{ $a->matiere->name }}</td>
              <td class="px-3 py-3">{{ $a->hours }} h</td>
              <td class="px-3 py-3"><span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $a->justified ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $a->justified ? 'Justifiée' : 'Non justifiée' }}</span>@if ($a->reason)<p class="mt-1 text-xs text-slate-500">{{ $a->reason }}</p>@endif</td>
              @if ($canManage)
                <td class="px-5 py-3 text-right whitespace-nowrap">
                  <form method="POST" action="{{ route('absences.justify', $a) }}" class="inline">@csrf @method('PATCH')<button class="rounded-lg px-2 py-1 text-xs font-semibold text-primary hover:bg-blue-50">{{ $a->justified ? 'Marquer non justifiée' : 'Justifier' }}</button></form>
                  <x-delete-form :action="route('absences.destroy', $a)" message="Supprimer cette absence ?" />
                </td>
              @endif
            </tr>
          @empty
            <x-empty :cols="6" text="Aucune absence enregistrée." />
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($items->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $items->links() }}</div>@endif
  </x-card>
@endsection
