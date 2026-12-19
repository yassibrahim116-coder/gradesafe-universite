@props(['action', 'message' => 'Confirmer la suppression ?'])
<form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm(@js($message))">
  @csrf @method('DELETE')
  <button type="submit" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600" title="Supprimer"><span class="material-symbols-outlined text-xl">delete</span></button>
</form>
