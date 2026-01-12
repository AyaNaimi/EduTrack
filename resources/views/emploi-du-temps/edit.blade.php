@extends('layouts.dashboard')

@section('page-title', 'Modifier la séance')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Modifier la Séance</h2>
            <p class="mt-1 text-sm text-gray-500">Modifier les informations de la séance.</p>
        </div>

        <form action="{{ route('emploi-du-temps.update', $emploiDuTemps->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <div class="grid grid-cols-2 gap-6">
                    <!-- Jour -->
                    <div>
                        <label for="jour" class="block text-sm font-medium text-gray-700">Jour</label>
                        <select name="jour" id="jour" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="">Choisir un jour</option>
                            <option value="lundi" {{ old('jour', $emploiDuTemps->jour) == 'lundi' ? 'selected' : '' }}>Lundi</option>
                            <option value="mardi" {{ old('jour', $emploiDuTemps->jour) == 'mardi' ? 'selected' : '' }}>Mardi</option>
                            <option value="mercredi" {{ old('jour', $emploiDuTemps->jour) == 'mercredi' ? 'selected' : '' }}>Mercredi</option>
                            <option value="jeudi" {{ old('jour', $emploiDuTemps->jour) == 'jeudi' ? 'selected' : '' }}>Jeudi</option>
                            <option value="vendredi" {{ old('jour', $emploiDuTemps->jour) == 'vendredi' ? 'selected' : '' }}>Vendredi</option>
                            <option value="samedi" {{ old('jour', $emploiDuTemps->jour) == 'samedi' ? 'selected' : '' }}>Samedi</option>
                        </select>
                        @error('jour')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Numéro de séance -->
                    <div>
                        <label for="numero_seance" class="block text-sm font-medium text-gray-700">Numéro de séance</label>
                        <input type="number" name="numero_seance" id="numero_seance" value="{{ old('numero_seance', $emploiDuTemps->numero_seance) }}" min="1" max="8" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                        @error('numero_seance')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Heure Début -->
                    <div>
                        <label for="heure_debut" class="block text-sm font-medium text-gray-700">Heure de début</label>
                        <input type="time" name="heure_debut" id="heure_debut" value="{{ old('heure_debut', $emploiDuTemps->heure_debut->format('H:i')) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                        @error('heure_debut')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Heure Fin -->
                    <div>
                        <label for="heure_fin" class="block text-sm font-medium text-gray-700">Heure de fin</label>
                        <input type="time" name="heure_fin" id="heure_fin" value="{{ old('heure_fin', $emploiDuTemps->heure_fin->format('H:i')) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                        @error('heure_fin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Matière -->
                    <div>
                        <label for="matiere_id" class="block text-sm font-medium text-gray-700">Matière</label>
                        <select name="matiere_id" id="matiere_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="">Choisir une matière</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" {{ old('matiere_id', $emploiDuTemps->matiere_id) == $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('matiere_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Classe -->
                    <div>
                        <label for="classe_id" class="block text-sm font-medium text-gray-700">Classe</label>
                        <select name="classe_id" id="classe_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="">Choisir une classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ old('classe_id', $emploiDuTemps->classe_id) == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('classe_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Professeur -->
                    <div>
                        <label for="professeur_id" class="block text-sm font-medium text-gray-700">Professeur</label>
                        <select name="professeur_id" id="professeur_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="">Choisir un professeur</option>
                            @foreach($professeurs as $professeur)
                                <option value="{{ $professeur->id }}" {{ old('professeur_id', $emploiDuTemps->professeur_id) == $professeur->id ? 'selected' : '' }}>
                                    {{ $professeur->user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('professeur_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Année Scolaire -->
                    <div>
                        <label for="annee_scolaire_id" class="block text-sm font-medium text-gray-700">Année Scolaire</label>
                        <select name="annee_scolaire_id" id="annee_scolaire_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            @foreach($annees as $annee)
                                <option value="{{ $annee->id }}" {{ old('annee_scolaire_id', $emploiDuTemps->annee_scolaire_id) == $annee->id ? 'selected' : '' }}>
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
                    <label for="salle" class="block text-sm font-medium text-gray-700">Salle</label>
                    <input type="text" name="salle" id="salle" value="{{ old('salle', $emploiDuTemps->salle) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                    @error('salle')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('emploi-du-temps.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Annuler
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
