@props(['reset'])
<form method="GET" class="mb-5 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4">
  {{ $slot }}
  <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-700"><span class="material-symbols-outlined text-xl">filter_alt</span>Filtrer</button>
  <a href="{{ $reset }}" class="px-2 py-2.5 text-sm font-semibold text-slate-500 hover:text-primary">Réinitialiser</a>
</form>
