<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Tableau de bord') — GradeSafe</title>
  @include('partials.head')
</head>
<body class="bg-background font-sans text-slate-900">
<a href="#main-content" class="sr-only fixed left-4 top-3 z-50 rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white focus:not-sr-only">Aller au contenu</a>
@php
  $u = auth()->user();
  $all = ['admin', 'scolarite', 'enseignant', 'etudiant'];
  $staff = ['admin', 'scolarite'];
  // [route, motif d'URL active, libellé, icône, rôles autorisés]
  $groups = [
    'Général' => [
      ['dashboard', 'dashboard', 'Tableau de bord', 'dashboard', $all],
      ['announcements.index', 'announcements.*', 'Annonces', 'campaign', $all],
      ['timetable.index', 'timetable.*', 'Emploi du temps', 'calendar_month', $all],
      ['absences.index', 'absences.*', $u->role === 'etudiant' ? 'Mes absences' : 'Absences', 'event_busy', $all],
    ],
    'Scolarité' => [
      ['students.index', 'students.*', 'Étudiants', 'groups', $staff],
      ['teachers.index', 'teachers.*', 'Enseignants', 'badge', $staff],
      ['departments.index', 'departments.*', 'Départements', 'apartment', $staff],
      ['filieres.index', 'filieres.*', 'Filières', 'account_tree', $staff],
      ['modules.index', 'modules.*', 'Modules', 'view_module', $staff],
      ['matieres.index', 'matieres.*', 'Matières', 'menu_book', $staff],
    ],
    'Notes & documents' => [
      ['grades.entry', 'grades.entry*', 'Saisie des notes', 'edit_note', ['admin', 'scolarite', 'enseignant']],
      ['grades.validation', 'grades.validation*', 'Validation des notes', 'fact_check', $staff],
      ['grades.import', 'grades.import*', 'Import / Scan', 'upload_file', ['admin', 'scolarite', 'enseignant']],
      ['grades.mine', 'grades.mine', 'Mes notes', 'grade', ['etudiant']],
      ['documents.index', 'documents.index', 'Mes documents', 'description', ['etudiant']],
      ['export.index', 'export.*', 'Exportation', 'file_download', $staff],
    ],
    'Administration' => [
      ['users.index', 'users.*', 'Utilisateurs', 'manage_accounts', ['admin']],
      ['settings.edit', 'settings.*', 'Paramètres', 'settings', ['admin']],
      ['audit.index', 'audit.*', 'Journal d\'audit', 'history', ['admin']],
    ],
  ];
@endphp
<div class="flex min-h-screen">
  <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-64 shrink-0 flex-col overflow-y-auto border-r border-slate-200 bg-white p-5 md:static md:flex">
    <a href="{{ route('dashboard') }}" class="mb-6 flex items-center gap-3">
      <span class="material-symbols-outlined rounded-xl bg-primary p-2 text-2xl text-white">verified_user</span>
      <div><p class="font-bold leading-tight">GradeSafe</p><p class="text-xs text-slate-500">{{ setting('university_short') }} · {{ role_label($u->role) }}</p></div>
    </a>
    <nav class="space-y-5 text-sm">
      @foreach ($groups as $title => $items)
        @php $visible = array_filter($items, fn ($i) => in_array($u->role, $i[4], true)); @endphp
        @if ($visible)
          <div>
            <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $title }}</p>
            <div class="space-y-0.5">
              @foreach ($visible as [$route, $pattern, $label, $icon])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ $active ? 'bg-blue-50 font-bold text-primary' : 'text-slate-600 hover:bg-slate-50' }}">
                  <span class="material-symbols-outlined text-[22px]">{{ $icon }}</span>{{ $label }}
                </a>
              @endforeach
            </div>
          </div>
        @endif
      @endforeach
    </nav>
    <div class="mt-auto pt-6">
      <a href="{{ route('profile.edit') }}" class="mb-2 flex items-center gap-3 rounded-xl bg-slate-50 p-3 hover:bg-slate-100">
        <x-avatar :name="$u->name" size="size-10" />
        <div class="min-w-0"><p class="truncate text-sm font-bold">{{ $u->name }}</p><p class="truncate text-xs text-slate-500">{{ role_label($u->role) }}</p></div>
      </a>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50"><span class="material-symbols-outlined">logout</span>Déconnexion</button>
      </form>
    </div>
  </aside>

  <main id="main-content" class="min-w-0 flex-1">
    <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 md:px-8">
      <div class="flex items-center gap-3">
        <button id="menu-toggle" type="button" class="flex size-9 items-center justify-center rounded-lg text-slate-600 hover:bg-slate-100 md:hidden" aria-label="Menu"><span class="material-symbols-outlined">menu</span></button>
        <div class="hidden sm:block"><p class="text-sm font-bold">{{ setting('university_name') }}</p><p class="text-xs text-slate-500">Année universitaire {{ setting('academic_year') }}</p></div>
      </div>
      <div class="flex items-center gap-3">
        @if ($u->isStaff())
          <form action="{{ route('students.index') }}" method="GET" class="relative hidden sm:block">
            <span class="material-symbols-outlined absolute left-3 top-2 text-lg text-slate-400">search</span>
            <input name="q" type="search" placeholder="Rechercher un étudiant, un matricule…" class="w-72 rounded-lg border-slate-200 bg-slate-50 py-1.5 pl-9 pr-3 text-sm focus:border-primary focus:ring-primary">
          </form>
        @endif
        <a href="{{ route('announcements.index') }}" class="flex size-9 items-center justify-center rounded-full text-slate-500 hover:bg-slate-100" title="Annonces"><span class="material-symbols-outlined">notifications</span></a>
        <a href="{{ route('profile.edit') }}" title="Mon profil"><x-avatar :name="$u->name" /></a>
      </div>
    </header>

    <div class="mx-auto max-w-[1400px] p-4 md:p-8">
      @include('partials.flash')
      @yield('content')
    </div>
  </main>
</div>
<script>
  (function () {
    var btn = document.getElementById('menu-toggle'), side = document.getElementById('sidebar');
    if (btn && side) btn.addEventListener('click', function () { side.classList.toggle('hidden'); side.classList.toggle('flex'); });
  })();
</script>
@stack('scripts')
</body>
</html>
