@extends('layouts.dashboard')

@section('page-title', 'Modifier un élève')
@section('page-description', 'Modifier le profil de {{ $eleve->nom }} {{ $eleve->prenom }}')

@section('actions')
<a href="{{ route('eleves.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition-colors text-sm font-medium">
    <i class="ph ph-arrow-left"></i>
    Retour à la liste
</a>
@endsection

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <!-- Form Header -->
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                    <i class="ph ph-pencil-simple text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Modifier l'élève</h2>
                    <p class="text-sm text-slate-500">{{ $eleve->nom }} {{ $eleve->prenom }} ({{ $eleve->matricule }})</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('eleves.update', $eleve->id) }}" class="p-6 space-y-8">
            @csrf
            @method('PUT')

            <!-- Section: Informations Personnelles -->
            <div>
                <h3 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="ph ph-user text-primary-600"></i>
                    Informations Personnelles
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="matricule" class="block text-sm font-medium text-slate-700 mb-1.5">Matricule *</label>
                        <input
                            type="text"
                            name="matricule"
                            id="matricule"
                            value="{{ old('matricule', $eleve->matricule) }}"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            placeholder="Ex: ELE-2025-001"
                            required
                        >
                        @error('matricule')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nom" class="block text-sm font-medium text-slate-700 mb-1.5">Nom *</label>
                        <input
                            type="text"
                            name="nom"
                            id="nom"
                            value="{{ old('nom', $eleve->nom) }}"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            placeholder="Nom de famille"
                            required
                        >
                        @error('nom')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="prenom" class="block text-sm font-medium text-slate-700 mb-1.5">Prénom *</label>
                        <input
                            type="text"
                            name="prenom"
                            id="prenom"
                            value="{{ old('prenom', $eleve->prenom) }}"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            placeholder="Prénom"
                            required
                        >
                        @error('prenom')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_naissance" class="block text-sm font-medium text-slate-700 mb-1.5">Date de Naissance *</label>
                        <input
                            type="date"
                            name="date_naissance"
                            id="date_naissance"
                            value="{{ old('date_naissance', $eleve->date_naissance) }}"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            required
                        >
                        @error('date_naissance')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lieu_naissance" class="block text-sm font-medium text-slate-700 mb-1.5">Lieu de Naissance</label>
                        <input
                            type="text"
                            name="lieu_naissance"
                            id="lieu_naissance"
                            value="{{ old('lieu_naissance', $eleve->lieu_naissance) }}"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            placeholder="Ville de naissance"
                        >
                        @error('lieu_naissance')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sexe" class="block text-sm font-medium text-slate-700 mb-1.5">Sexe *</label>
                        <select
                            name="sexe"
                            id="sexe"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            required
                        >
                            <option value="">Sélectionner</option>
                            <option value="M" {{ old('sexe', $eleve->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('sexe', $eleve->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="statut" class="block text-sm font-medium text-slate-700 mb-1.5">Statut *</label>
                        <select
                            name="statut"
                            id="statut"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            required
                        >
                            <option value="actif" {{ old('statut', $eleve->statut) == 'actif' ? 'selected' : '' }}>Actif</option>
                            <option value="inactif" {{ old('statut', $eleve->statut) == 'inactif' ? 'selected' : '' }}>Inactif</option>
                            <option value="sorti" {{ old('statut', $eleve->statut) == 'sorti' ? 'selected' : '' }}>Sorti</option>
                            <option value="exclu" {{ old('statut', $eleve->statut) == 'exclu' ? 'selected' : '' }}>Exclu</option>
                        </select>
                        @error('statut')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section: Contact -->
            <div class="pt-6 border-t border-slate-100">
                <h3 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="ph ph-phone text-primary-600"></i>
                    Coordonnées
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="telephone" class="block text-sm font-medium text-slate-700 mb-1.5">Téléphone</label>
                        <input
                            type="tel"
                            name="telephone"
                            id="telephone"
                            value="{{ old('telephone', $eleve->telephone) }}"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            placeholder="+212 6XX XXX XXX"
                        >
                        @error('telephone')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', $eleve->email) }}"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            placeholder="email@exemple.com"
                        >
                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="adresse" class="block text-sm font-medium text-slate-700 mb-1.5">Adresse</label>
                        <textarea
                            name="adresse"
                            id="adresse"
                            rows="3"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all resize-none"
                            placeholder="Adresse complète"
                        >{{ old('adresse', $eleve->adresse) }}</textarea>
                        @error('adresse')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section: Scolarité -->
            <div class="pt-6 border-t border-slate-100">
                <h3 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="ph ph-graduation-cap text-primary-600"></i>
                    Informations Scolaires
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="classe_id" class="block text-sm font-medium text-slate-700 mb-1.5">Classe *</label>
                        <select
                            name="classe_id"
                            id="classe_id"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            required
                        >
                            <option value="">Sélectionner une classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ old('classe_id', $eleve->classe_id) == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('classe_id')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="annee_scolaire_id" class="block text-sm font-medium text-slate-700 mb-1.5">Année Scolaire *</label>
                        <select
                            name="annee_scolaire_id"
                            id="annee_scolaire_id"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            required
                        >
                            <option value="">Sélectionner une année</option>
                            @foreach($annees as $annee)
                                <option value="{{ $annee->id }}" {{ old('annee_scolaire_id', $eleve->annee_scolaire_id) == $annee->id ? 'selected' : '' }}>
                                    {{ $annee->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('annee_scolaire_id')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_inscription" class="block text-sm font-medium text-slate-700 mb-1.5">Date d'Inscription *</label>
                        <input
                            type="date"
                            name="date_inscription"
                            id="date_inscription"
                            value="{{ old('date_inscription', $eleve->date_inscription) }}"
                            class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 text-sm text-slate-900 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                            required
                        >
                        @error('date_inscription')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-100">
                <a href="{{ route('eleves.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
                    Annuler
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-amber-500/30 transition-all duration-200 hover:shadow-amber-500/40 hover:-translate-y-0.5"
                >
                    <i class="ph ph-check"></i>
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
