<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'GradeSafe') — {{ setting('university_short') }}</title>
  @include('partials.head')
</head>
<body class="min-h-screen bg-background font-sans text-slate-900">
  <a href="#auth-content" class="sr-only fixed left-4 top-3 z-50 rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white focus:not-sr-only">Aller au contenu</a>
  <main class="flex min-h-screen items-center justify-center px-4 py-10">
    <section id="auth-content" class="w-full @yield('width', 'max-w-md') rounded-2xl border border-slate-200 bg-white p-6 shadow-xl sm:p-10">
      <a href="{{ route('home') }}" class="mb-7 flex items-center justify-center gap-3">
        <span class="material-symbols-outlined rounded-xl bg-primary p-2 text-3xl text-white">verified_user</span>
        <span class="text-2xl font-bold tracking-tight">GradeSafe</span>
      </a>
      @include('partials.flash')
      @yield('content')
    </section>
  </main>
  @stack('scripts')
</body>
</html>
