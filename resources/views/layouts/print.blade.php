<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Document') — {{ setting('university_short') }}</title>
  @include('partials.head')
  <style>
    @page { size: A4; margin: 12mm; }
    @media print {
      .no-print { display: none !important; }
      body { background: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      .sheet { box-shadow: none !important; border: 0 !important; margin: 0 !important; }
    }
  </style>
</head>
<body class="bg-slate-200 font-sans text-slate-900">
  <div class="no-print sticky top-0 z-10 flex flex-wrap items-center justify-between gap-3 border-b border-slate-300 bg-white px-5 py-3">
    <div class="flex items-center gap-3">
      <a href="{{ url()->previous() }}" class="flex items-center gap-1 text-sm font-semibold text-slate-600 hover:text-primary"><span class="material-symbols-outlined text-xl">arrow_back</span>Retour</a>
      @yield('toolbar')
    </div>
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white hover:bg-blue-700">
      <span class="material-symbols-outlined text-xl">print</span>Imprimer / Enregistrer en PDF
    </button>
  </div>
  <div class="p-4 md:p-8">@yield('content')</div>
</body>
</html>
