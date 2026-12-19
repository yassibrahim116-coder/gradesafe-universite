<div class="flex items-center justify-between border-b-2 border-slate-800 pb-4">
  <div class="flex items-center gap-3">
    <span class="material-symbols-outlined rounded-xl bg-primary p-2 text-4xl text-white">account_balance</span>
    <div>
      <p class="text-xl font-bold uppercase leading-tight">{{ setting('university_name') }}</p>
      <p class="text-xs text-slate-500">{{ setting('address') }}@if (setting('phone')) · {{ setting('phone') }}@endif @if (setting('email')) · {{ setting('email') }}@endif</p>
    </div>
  </div>
  <div class="text-right text-xs text-slate-500"><p class="font-semibold">Scolarité</p><p>Année {{ $year ?? $student->academic_year }}</p></div>
</div>
