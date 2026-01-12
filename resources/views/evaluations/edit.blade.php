@extends('layouts.dashboard')

@section('page-title', 'Modifier une évaluation')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Modifier l'Évaluation</h2>
            <p class="mt-1 text-sm text-gray-500">Modifier les informations de l'évaluation.</p>
        </div>

        <form action="{{ route('evaluations.update', $evaluation->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <!-- Titre -->
                <div>
                    <label for="titre" class="block text-sm font-medium text-gray-700">Titre</label>
                    <input type="text" name="titre" id="titre" value="{{ old('titre', $evaluation->titre) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                    @error('titre')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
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
                                <option value="{{ $matiere->id }}" {{ old('matiere_id', $evaluation->matiere_id) == $matiere->id ? 'selected' : '' }}>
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
                                <option value="{{ $classe->id }}" {{ old('classe_id', $evaluation->classe_id) == $classe->id ? 'selected' : '' }}>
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
                                <option value="{{ $professeur->id }}" {{ old('professeur_id', $evaluation->professeur_id) == $professeur->id ? 'selected' : '' }}>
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
                                <option value="{{ $annee->id }}" {{ old('annee_scolaire_id', $evaluation->annee_scolaire_id) == $annee->id ? 'selected' : '' }}>
                                    {{ $annee->intitule }}
                                </option>
                            @endforeach
                        </select>
                        @error('annee_scolaire_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Date -->
                    <div>
                        <label for="date_evaluation" class="block text-sm font-medium text-gray-700">Date</label>
                        <input type="date" name="date_evaluation" id="date_evaluation" value="{{ old('date_evaluation', $evaluation->date_evaluation->format('Y-m-d')) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                        @error('date_evaluation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Période -->
                    <div>
                        <label for="periode" class="block text-sm font-medium text-gray-700">Période</label>
                        <select name="periode" id="periode" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="trimestre1" {{ old('periode', $evaluation->periode) == 'trimestre1' ? 'selected' : '' }}>1er Trimestre</option>
                            <option value="trimestre2" {{ old('periode', $evaluation->periode) == 'trimestre2' ? 'selected' : '' }}>2ème Trimestre</option>
                            <option value="trimestre3" {{ old('periode', $evaluation->periode) == 'trimestre3' ? 'selected' : '' }}>3ème Trimestre</option>
                            <option value="semestre1" {{ old('periode', $evaluation->periode) == 'semestre1' ? 'selected' : '' }}>1er Semestre</option>
                            <option value="semestre2" {{ old('periode', $evaluation->periode) == 'semestre2' ? 'selected' : '' }}>2ème Semestre</option>
                            <option value="annuel" {{ old('periode', $evaluation->periode) == 'annuel' ? 'selected' : '' }}>Annuel</option>
                        </select>
                        @error('periode')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-6">
                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                        <select name="type" id="type" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="controle" {{ old('type', $evaluation->type) == 'controle' ? 'selected' : '' }}>Contrôle</option>
                            <option value="devoir" {{ old('type', $evaluation->type) == 'devoir' ? 'selected' : '' }}>Devoir</option>
                            <option value="tp" {{ old('type', $evaluation->type) == 'tp' ? 'selected' : '' }}>TP</option>
                            <option value="oral" {{ old('type', $evaluation->type) == 'oral' ? 'selected' : '' }}>Oral</option>
                            <option value="projet" {{ old('type', $evaluation->type) == 'projet' ? 'selected' : '' }}>Projet</option>
                            <option value="examen" {{ old('type', $evaluation->type) == 'examen' ? 'selected' : '' }}>Examen</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Coefficient -->
                    <div>
                        <label for="coefficient" class="block text-sm font-medium text-gray-700">Coefficient</label>
                        <input type="number" name="coefficient" id="coefficient" value="{{ old('coefficient', $evaluation->coefficient) }}" min="0" step="0.5" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                        @error('coefficient')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Note Max -->
                    <div>
                        <label for="max_note" class="block text-sm font-medium text-gray-700">Note Max</label>
                        <input type="number" name="max_note" id="max_note" value="{{ old('max_note', $evaluation->max_note) }}" min="1" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                        @error('max_note')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description / Consignes</label>
                    <textarea name="description" id="description" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >{{ old('description', $evaluation->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('evaluations.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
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
