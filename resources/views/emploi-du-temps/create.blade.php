@extends('layouts.dashboard')

@section('page-title', 'Ajouter une séance')

@section('content')
<div class="animate-fade-in max-w-3xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Nouvelle Séance</h1>
        <p class="text-gray-500 mt-1">Programmer une séance de cours dans l'emploi du temps.</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('emploi-du-temps.store') }}" method="POST">
            @csrf

            <div class="p-6 space-y-6">
                <!-- Row 1: Jour and Numéro de séance -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="jour" class="block text-sm font-medium text-gray-700 mb-2">Jour</label>
                        <select name="jour" id="jour" required
                            class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                        >
                            <option value="">Choisir un jour</option>
                            <option value="lundi" {{ old('jour') == 'lundi' ? 'selected' : '' }}>Lundi</option>
                            <option value="mardi" {{ old('jour') == 'mardi' ? 'selected' : '' }}>Mardi</option>
                            <option value="mercredi" {{ old('jour') == 'mercredi' ? 'selected' : '' }}>Mercredi</option>
                            <option value="jeudi" {{ old('jour') == 'jeudi' ? 'selected' : '' }}>Jeudi</option>
                            <option value="vendredi" {{ old('jour') == 'vendredi' ? 'selected' : '' }}>Vendredi</option>
                            <option value="samedi" {{ old('jour') == 'samedi' ? 'selected' : '' }}>Samedi</option>
                        </select>
                        @error('jour')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="numero_seance" class="block text-sm font-medium text-gray-700 mb-2">Numéro de séance</label>
                        <input type="number" name="numero_seance" id="numero_seance" value="{{ old('numero_seance') }}" min="1" max="8" required
                            class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                            placeholder="Ex: 1"
                        >
                        @error('numero_seance')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Row 2: Heures -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="heure_debut" class="block text-sm font-medium text-gray-700 mb-2">Heure de début</label>
                        <div class="relative">
                            <input type="time" name="heure_debut" id="heure_debut" value="{{ old('heure_debut') }}" required
                                class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                            >
                            <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        @error('heure_debut')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="heure_fin" class="block text-sm font-medium text-gray-700 mb-2">Heure de fin</label>
                        <div class="relative">
                            <input type="time" name="heure_fin" id="heure_fin" value="{{ old('heure_fin') }}" required
                                class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                            >
                            <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        @error('heure_fin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Row 3: Matière and Classe -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="matiere_id" class="block text-sm font-medium text-gray-700 mb-2">Matière</label>
                        <select name="matiere_id" id="matiere_id" required
                            class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                        >
                            <option value="">Choisir une matière</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('matiere_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">Classe</label>
                        <select name="classe_id" id="classe_id" required
                            class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                        >
                            <option value="">Choisir une classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('classe_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Row 4: Professeur and Année Scolaire -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="professeur_id" class="block text-sm font-medium text-gray-700 mb-2">Professeur</label>
                        <select name="professeur_id" id="professeur_id" required
                            class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                        >
                            <option value="">Choisir un professeur</option>
                            @foreach($professeurs as $professeur)
                                <option value="{{ $professeur->id }}" {{ old('professeur_id') == $professeur->id ? 'selected' : '' }}>
                                    {{ $professeur->user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('professeur_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="annee_scolaire_id" class="block text-sm font-medium text-gray-700 mb-2">Année Scolaire</label>
                        <select name="annee_scolaire_id" id="annee_scolaire_id" required
                            class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                        >
                            @foreach($annees as $annee)
                                <option value="{{ $annee->id }}" {{ old('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                                    {{ $annee->intitule }} ({{ $annee->libelle }})
                                </option>
                            @endforeach
                        </select>
                        @error('annee_scolaire_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Salle -->
                <div>
                    <label for="salle" class="block text-sm font-medium text-gray-700 mb-2">Salle</label>
                    <input type="text" name="salle" id="salle" value="{{ old('salle') }}"
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                        placeholder="Ex: Salle 101"
                    >
                    @error('salle')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                <a href="{{ route('emploi-du-temps.index') }}" 
                   class="px-5 py-2.5 text-gray-700 bg-white border border-gray-300 rounded-xl font-medium hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 text-white bg-blue-600 rounded-xl font-medium hover:bg-blue-700 transition-colors shadow-lg shadow-blue-500/30">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
