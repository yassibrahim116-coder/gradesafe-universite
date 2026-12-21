<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GradeSafe — Plateforme universitaire</title>
  @include('partials.head')
</head>
<body class="min-h-screen bg-background font-sans text-slate-900">
  <header class="mx-auto flex max-w-6xl items-center justify-between px-5 py-5">
    <div class="flex items-center gap-3">
      <span class="material-symbols-outlined rounded-xl bg-primary p-2 text-3xl text-white">verified_user</span>
      <div><p class="text-xl font-bold leading-tight">GradeSafe</p><p class="text-xs text-slate-500">{{ setting('university_name') }}</p></div>
    </div>
    <a href="{{ route('login') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Se connecter</a>
  </header>

  <section class="mx-auto max-w-6xl px-5 pb-10 pt-8 text-center">
    <p class="mb-3 text-sm font-semibold text-primary">Année universitaire {{ setting('academic_year') }}</p>
    <h1 class="mx-auto max-w-3xl text-4xl font-bold tracking-tight sm:text-5xl">La plateforme de gestion académique de votre université</h1>
    <p class="mx-auto mt-5 max-w-2xl text-slate-500">Étudiants, filières, modules, notes, bulletins, cartes d'étudiant et attestations : tout est centralisé, tracé et sécurisé.</p>
  </section>

  <section class="mx-auto grid max-w-6xl gap-5 px-5 pb-12 md:grid-cols-3">
    @foreach ([
      ['admin', 'admin_panel_settings', 'Administrateur', 'Gérez les départements, filières, modules, étudiants, enseignants et validez les notes.'],
      ['enseignant', 'school', 'Enseignant', 'Saisissez ou importez les notes de vos matières et suivez leur validation.'],
      ['etudiant', 'person', 'Étudiant', 'Consultez vos notes, votre emploi du temps et téléchargez vos documents officiels.'],
    ] as [$role, $icon, $label, $desc])
      <a href="{{ route('register', ['role' => $role]) }}" class="group rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-0.5 hover:border-primary hover:shadow-lg">
        <span class="material-symbols-outlined rounded-xl bg-blue-50 p-3 text-3xl text-primary">{{ $icon }}</span>
        <h2 class="mt-5 text-xl font-bold">S'inscrire comme {{ strtolower($label) }}</h2>
        <p class="mt-2 text-sm text-slate-500">{{ $desc }}</p>
        <p class="mt-5 flex items-center gap-1 text-sm font-bold text-primary">Créer mon compte <span class="material-symbols-outlined text-lg transition group-hover:translate-x-1">arrow_forward</span></p>
      </a>
    @endforeach
  </section>

  <p class="pb-10 text-center text-sm text-slate-500">Vous avez déjà un compte ? <a href="{{ route('login') }}" class="font-bold text-primary">Connectez-vous</a></p>

  <footer class="border-t border-slate-200 px-5 py-6 text-center text-xs text-slate-400">
    © {{ date('Y') }} {{ setting('university_name') }} · Plateforme GradeSafe
  </footer>
</body>
</html>
