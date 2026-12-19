@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('content')
  <x-page-header title="Gestion des profils et comptes" subtitle="Approuvez les inscriptions, suspendez ou supprimez des comptes." kicker="Administration">
    <x-btn :href="route('users.create')" icon="person_add">Nouveau compte de gestion</x-btn>
  </x-page-header>

  <x-filters :reset="route('users.index')">
    <x-field name="q" label="Recherche" :value="request('q')" placeholder="Nom ou e-mail…" class="min-w-[220px] flex-1" />
    <x-field name="role" label="Rôle" :value="request('role')" :options="config('university.roles')" empty="Tous" class="min-w-[160px]" />
    <x-field name="status" label="Statut" :value="request('status')" :options="['actif' => 'Actif', 'en_attente' => 'En attente', 'suspendu' => 'Suspendu']" empty="Tous" class="min-w-[160px]" />
  </x-filters>

  <x-card class="overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/70 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Utilisateur</th><th class="px-3 py-3">Rôle</th><th class="px-3 py-3">Statut</th><th class="px-3 py-3">Inscrit le</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($items as $u)
            <tr class="hover:bg-slate-50/60">
              <td class="px-5 py-3"><div class="flex items-center gap-3"><x-avatar :name="$u->name" /><div><p class="font-semibold">{{ $u->name }}</p><p class="text-xs text-slate-500">{{ $u->email }}</p></div></div></td>
              <td class="px-3 py-3">{{ $u->roleLabel() }}</td>
              <td class="px-3 py-3"><x-badge :status="$u->status" /></td>
              <td class="px-3 py-3">{{ $u->created_at->translatedFormat('d M Y') }}</td>
              <td class="px-5 py-3 text-right whitespace-nowrap">
                @if ($u->id !== auth()->id())
                  @if ($u->status !== 'actif')
                    <form method="POST" action="{{ route('users.status', $u) }}" class="inline">@csrf @method('PATCH')<input type="hidden" name="status" value="actif"><button class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 hover:bg-emerald-100">Approuver</button></form>
                  @else
                    <form method="POST" action="{{ route('users.status', $u) }}" class="inline">@csrf @method('PATCH')<input type="hidden" name="status" value="suspendu"><button class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700 hover:bg-amber-100">Suspendre</button></form>
                  @endif
                @endif
                <a href="{{ route('users.edit', $u) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-xl">edit</span></a>
                @if ($u->id !== auth()->id())<x-delete-form :action="route('users.destroy', $u)" message="Supprimer ce compte ?" />@endif
              </td>
            </tr>
          @empty
            <x-empty :cols="5" text="Aucun utilisateur." />
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($items->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $items->links() }}</div>@endif
  </x-card>
@endsection
