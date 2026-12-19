@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
  <x-page-header :title="'Bonjour, '.auth()->user()->name" :subtitle="'Vue d’ensemble de '.setting('university_name').' — année '.setting('academic_year')" kicker="Aperçu général">
    <x-btn :href="route('students.create')" icon="person_add">Nouvel étudiant</x-btn>
  </x-page-header>

  @if ($pending > 0 || $pendingUsers > 0)
    <div class="mb-6 grid gap-3 sm:grid-cols-2">
      @if ($pending > 0)
        <a href="{{ route('grades.validation', ['status' => 'en_attente']) }}" class="flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 hover:bg-amber-100">
          <span class="material-symbols-outlined text-3xl">pending_actions</span><div><p class="font-bold">{{ $pending }} note(s) en attente de validation</p><p class="text-xs">Cliquez pour les traiter</p></div>
        </a>
      @endif
      @if ($pendingUsers > 0 && auth()->user()->role === 'admin')
        <a href="{{ route('users.index', ['status' => 'en_attente']) }}" class="flex items-center gap-3 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900 hover:bg-blue-100">
          <span class="material-symbols-outlined text-3xl">how_to_reg</span><div><p class="font-bold">{{ $pendingUsers }} compte(s) à approuver</p><p class="text-xs">Inscriptions en attente</p></div>
        </a>
      @endif
    </div>
  @endif

  <section class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-6">
    <x-stat label="Étudiants" :value="$counts['students']" icon="groups" />
    <x-stat label="Enseignants" :value="$counts['teachers']" icon="badge" tone="violet" />
    <x-stat label="Départements" :value="$counts['departments']" icon="apartment" tone="amber" />
    <x-stat label="Filières" :value="$counts['filieres']" icon="account_tree" tone="green" />
    <x-stat label="Modules" :value="$counts['modules']" icon="view_module" />
    <x-stat label="Matières" :value="$counts['matieres']" icon="menu_book" tone="violet" />
  </section>

  <div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
      <x-card class="p-6">
        <div class="mb-4 flex items-center justify-between"><h2 class="text-lg font-bold">Répartition des moyennes</h2><span class="text-xs text-slate-400">{{ array_sum($buckets) }} notes calculées</span></div>
        @php $maxB = max(1, max($buckets)); @endphp
        <div class="space-y-2.5">
          @foreach ($buckets as $label => $n)
            <div class="flex items-center gap-3 text-xs">
              <span class="w-14 text-slate-500">{{ $label }}</span>
              <div class="h-3 flex-1 rounded-full bg-slate-100"><div class="h-3 rounded-full {{ str_starts_with($label, '<') || $label === '8 – 10' ? 'bg-red-400' : 'bg-primary' }}" style="width: {{ round($n / $maxB * 100) }}%"></div></div>
              <span class="w-8 text-right font-semibold">{{ $n }}</span>
            </div>
          @endforeach
        </div>
      </x-card>

      <x-card class="p-6">
        <h2 class="mb-4 text-lg font-bold">Étudiants par filière</h2>
        @php $maxF = max(1, $byFiliere->max('students_count')); @endphp
        <div class="space-y-2.5">
          @foreach ($byFiliere as $f)
            <a href="{{ route('filieres.show', $f) }}" class="flex items-center gap-3 text-xs hover:text-primary">
              <span class="w-44 truncate text-slate-600">{{ $f->name }}</span>
              <div class="h-3 flex-1 rounded-full bg-slate-100"><div class="h-3 rounded-full bg-emerald-500" style="width: {{ round($f->students_count / $maxF * 100) }}%"></div></div>
              <span class="w-8 text-right font-semibold">{{ $f->students_count }}</span>
            </a>
          @endforeach
        </div>
      </x-card>

      <x-card>
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4"><h2 class="text-lg font-bold">Activités récentes</h2>
          @if (auth()->user()->role === 'admin')<a href="{{ route('audit.index') }}" class="text-sm font-semibold text-primary">Tout voir</a>@endif
        </div>
        <ul class="divide-y divide-slate-100">
          @forelse ($logs as $log)
            <li class="flex items-center gap-3 px-6 py-3 text-sm">
              <x-avatar :name="$log->user?->name ?? 'Système'" />
              <div class="min-w-0 flex-1"><p class="truncate"><b>{{ $log->user?->name ?? 'Système' }}</b> — {{ $log->action }} · {{ $log->model }}</p><p class="truncate text-xs text-slate-500">{{ $log->label }}</p></div>
              <span class="text-xs text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
            </li>
          @empty
            <li class="px-6 py-8 text-center text-sm text-slate-400">Aucune activité enregistrée pour le moment.</li>
          @endforelse
        </ul>
      </x-card>
    </div>

    <div class="space-y-6">
      <x-card class="p-6">
        <h2 class="mb-4 text-lg font-bold">Notes</h2>
        <div class="space-y-3 text-sm">
          <div class="flex justify-between"><span class="text-slate-500">En attente</span><x-badge status="en_attente" /> <b>{{ $pending }}</b></div>
          <div class="flex justify-between"><span class="text-slate-500">Validées</span><x-badge status="valide" /> <b>{{ $validated }}</b></div>
          <div class="flex justify-between"><span class="text-slate-500">Rejetées</span><x-badge status="rejete" /> <b>{{ $rejected }}</b></div>
        </div>
      </x-card>
      <div>
        <h2 class="mb-3 text-lg font-bold">Actions rapides</h2>
        <div class="space-y-3">
          @foreach ([
            ['grades.validation', 'fact_check', 'Valider les notes', 'Traiter les notes en attente'],
            ['grades.import', 'upload_file', 'Import / Scan', 'CSV ou feuille scannée'],
            ['export.index', 'file_download', 'Exporter les données', 'CSV compatible Excel'],
            ['announcements.create', 'campaign', 'Publier une annonce', 'Informer étudiants et enseignants'],
          ] as [$r, $i, $t, $d])
            <a href="{{ route($r) }}" class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 hover:border-primary">
              <span class="material-symbols-outlined rounded-lg bg-blue-50 p-2 text-primary">{{ $i }}</span><div><p class="text-sm font-bold">{{ $t }}</p><p class="text-xs text-slate-500">{{ $d }}</p></div>
            </a>
          @endforeach
        </div>
      </div>
      @include('dashboard._announcements')
    </div>
  </div>
@endsection
