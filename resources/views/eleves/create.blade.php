@extends('layouts.dashboard')

@section('page-title', 'Ajouter un élève')
@section('page-description', 'Créer un nouveau profil d\'élève')

@section('actions')
<a href="{{ route('eleves.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5 transition-all duration-300">
    <i class="ph ph-arrow-left"></i>
    Retour à la liste
</a>
@endsection

@section('content')
<div class="max-w-4xl animate-fadeInUp">
    <div class="glass-panel rounded-3xl overflow-hidden animate-fadeInUp text-slate-900 dark:text-slate-200" style="animation-delay: 0.1s;">
        <!-- Form Header -->
        <div class="px-6 sm:px-8 py-6 border-b border-slate-200 dark:border-white/10 bg-slate-50/50 dark:bg-white/5">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl transition-all duration-300 group-hover:scale-110 group-hover:rotate-12 bg-primary-500/10 text-primary-600 dark:text-primary-400">
                    <i class="ph ph-user-plus text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary-600 to-indigo-600 dark:from-primary-400 dark:to-indigo-400">Informations de l'élève</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Remplissez les informations ci-dessous</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('eleves.store') }}" class="p-6 sm:p-8 space-y-8">
            @csrf

            <!-- Section: Informations Personnelles -->
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="ph ph-user text-primary-600 dark:text-primary-400"></i>
                    Informations Personnelles
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="matricule" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Matricule *</label>
                        <input
                            type="text"
                            name="matricule"
                            id="matricule"
                            value="{{ old('matricule') }}"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            placeholder="Ex: ELE-2025-001"
                            required
                        >
                        @error('matricule')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nom" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nom *</label>
                        <input
                            type="text"
                            name="nom"
                            id="nom"
                            value="{{ old('nom') }}"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            placeholder="Nom de famille"
                            required
                        >
                        @error('nom')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="prenom" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Prénom *</label>
                        <input
                            type="text"
                            name="prenom"
                            id="prenom"
                            value="{{ old('prenom') }}"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            placeholder="Prénom"
                            required
                        >
                        @error('prenom')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_naissance" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Date de Naissance *</label>
                        <input
                            type="date"
                            name="date_naissance"
                            id="date_naissance"
                            value="{{ old('date_naissance') }}"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all dark:[color-scheme:dark]"
                            required
                        >
                        @error('date_naissance')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lieu_naissance" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Lieu de Naissance</label>
                        <input
                            type="text"
                            name="lieu_naissance"
                            id="lieu_naissance"
                            value="{{ old('lieu_naissance') }}"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            placeholder="Ville de naissance"
                        >
                        @error('lieu_naissance')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sexe" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Sexe *</label>
                        <select
                            name="sexe"
                            id="sexe"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            required
                        >
                            <option value="">Sélectionner</option>
                            <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="statut" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Statut *</label>
                        <select
                            name="statut"
                            id="statut"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            required
                        >
                            <option value="actif" {{ old('statut', 'actif') == 'actif' ? 'selected' : '' }}>Actif</option>
                            <option value="inactif" {{ old('statut') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                            <option value="sorti" {{ old('statut') == 'sorti' ? 'selected' : '' }}>Sorti</option>
                            <option value="exclu" {{ old('statut') == 'exclu' ? 'selected' : '' }}>Exclu</option>
                        </select>
                        @error('statut')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section: Contact -->
            <div class="pt-6 border-t border-slate-200 dark:border-white/10">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="ph ph-phone text-primary-600 dark:text-primary-400"></i>
                    Coordonnées
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="telephone" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Téléphone</label>
                        <input
                            type="tel"
                            name="telephone"
                            id="telephone"
                            value="{{ old('telephone') }}"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            placeholder="+212 6XX XXX XXX"
                        >
                        @error('telephone')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            placeholder="email@exemple.com"
                        >
                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="adresse" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Adresse</label>
                        <textarea
                            name="adresse"
                            id="adresse"
                            rows="3"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all resize-none"
                            placeholder="Adresse complète"
                        >{{ old('adresse') }}</textarea>
                        @error('adresse')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section: Scolarité -->
            <div class="pt-6 border-t border-slate-200 dark:border-white/10">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="ph ph-graduation-cap text-primary-600 dark:text-primary-400"></i>
                    Informations Scolaires
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="classe_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Classe *</label>
                        <select
                            name="classe_id"
                            id="classe_id"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            required
                        >
                            <option value="">Sélectionner une classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('classe_id')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="annee_scolaire_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Année Scolaire *</label>
                        <select
                            name="annee_scolaire_id"
                            id="annee_scolaire_id"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            required
                        >
                            <option value="">Sélectionner une année</option>
                            @foreach($annees as $annee)
                                <option value="{{ $annee->id }}" {{ old('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                                    {{ $annee->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('annee_scolaire_id')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_inscription" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Date d'Inscription *</label>
                        <input
                            type="date"
                            name="date_inscription"
                            id="date_inscription"
                            value="{{ old('date_inscription', date('Y-m-d')) }}"
                            class="w-full rounded-xl border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 px-4 py-3 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all dark:[color-scheme:dark]"
                            required
                        >
                        @error('date_inscription')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-200 dark:border-white/10">
                <a href="{{ route('eleves.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
                    Annuler
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-primary-500/30 transition-all duration-200 hover:shadow-primary-500/40 hover:-translate-y-0.5"
                >
                    <i class="ph ph-check text-lg"></i>
                    Créer l'élève
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
