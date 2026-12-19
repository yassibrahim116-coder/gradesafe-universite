@if (session('success'))
  <div class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
    <span class="material-symbols-outlined text-xl">check_circle</span><p>{{ session('success') }}</p>
  </div>
@endif
@if (session('error'))
  <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
    <span class="material-symbols-outlined text-xl">error</span><p>{{ session('error') }}</p>
  </div>
@endif
@if (session('generated_password'))
  <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
    <p class="font-bold">Identifiants du compte créé (à communiquer à l'intéressé — affichés une seule fois)</p>
    <p class="mt-1">E-mail : <code class="font-mono">{{ session('generated_password.email') }}</code> · Mot de passe temporaire : <code class="font-mono font-bold">{{ session('generated_password.password') }}</code></p>
  </div>
@endif
@if (session('import_report') && count(session('import_report')))
  <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
    <p class="font-bold">Lignes ignorées :</p>
    <ul class="mt-1 list-inside list-disc">@foreach (session('import_report') as $line)<li>{{ $line }}</li>@endforeach</ul>
  </div>
@endif
@if ($errors->any())
  <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
    <p class="font-bold">Veuillez corriger les erreurs suivantes :</p>
    <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
  </div>
@endif
