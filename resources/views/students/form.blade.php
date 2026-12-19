@extends('layouts.app')
@section('title', $item->exists ? 'Modifier l’étudiant' : 'Nouvel étudiant')
@section('content')
  @php $levelOptions = collect(config('university.levels'))->map(fn ($l) => $l['label']); @endphp
  <x-page-header :title="$item->exists ? 'Modifier '.$item->full_name : 'Nouvel étudiant'" :subtitle="$item->exists ? 'Matricule '.$item->matricule : 'Le matricule est généré automatiquement.'" kicker="Base académique">
    <x-btn :href="route('students.index')" variant="light" icon="arrow_back">Retour</x-btn>
  </x-page-header>
  <x-card class="max-w-4xl p-6">
    <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('students.update', $item) : route('students.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      @if ($item->exists) @method('PUT') @endif
      <x-field name="first_name" label="Prénom" :value="$item->first_name" required />
      <x-field name="last_name" label="Nom" :value="$item->last_name" required />
      <x-field name="gender" label="Sexe" :value="$item->gender" :options="['M' => 'Masculin', 'F' => 'Féminin']" empty="—" />
      <x-field name="birth_date" type="date" label="Date de naissance" :value="$item->birth_date" />
      <x-field name="birth_place" label="Lieu de naissance" :value="$item->birth_place" />
      <x-field name="nationality" label="Nationalité" :value="$item->nationality" />
      <x-field name="email" type="email" label="E-mail" :value="$item->email" />
      <x-field name="phone" label="Téléphone" :value="$item->phone" />
      <x-field name="address" label="Adresse" :value="$item->address" class="sm:col-span-2" />
      <x-field name="filiere_id" label="Filière" :value="$item->filiere_id" :options="$filieres" empty="— Choisir —" required />
      <x-field name="level" label="Niveau" :value="$item->level" :options="$levelOptions" required />
      <x-field name="academic_year" label="Année universitaire" :value="$item->academic_year" placeholder="2026-2027" required />
      <x-field name="status" label="Statut" :value="$item->status" :options="['actif' => 'Actif', 'inactif' => 'Inactif', 'diplome' => 'Diplômé']" required />
      <div class="sm:col-span-2">
        <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500" for="photo">Photo d'identité (carte d'étudiant)</label>
        <div class="mt-1 flex items-center gap-4">
          @if ($item->photo_url)<img src="{{ $item->photo_url }}" alt="" class="size-14 rounded-lg object-cover">@endif
          <input id="photo" type="file" name="photo" accept="image/*" class="text-sm">
        </div>
        @error('photo')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
      </div>
      @unless ($item->exists)
        <label class="flex items-start gap-2 text-sm text-slate-600 sm:col-span-2">
          <input type="checkbox" name="create_account" value="1" class="mt-0.5 rounded border-slate-300 text-primary focus:ring-primary" @checked(old('create_account'))>
          <span>Créer un compte de connexion étudiant (l'e-mail est alors obligatoire — un mot de passe temporaire sera généré et affiché une fois).</span>
        </label>
      @endunless
      <div class="flex justify-end gap-3 sm:col-span-2">
        <x-btn :href="route('students.index')" variant="light">Annuler</x-btn>
        <x-btn type="submit" icon="save">Enregistrer</x-btn>
      </div>
    </form>
  </x-card>
@endsection
