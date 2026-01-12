@extends('layouts.dashboard')

@section('page-title', 'Modifier Document')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Modifier le Document</h2>
            <p class="mt-1 text-sm text-gray-500">Modifier les informations du document.</p>
        </div>

        <form action="{{ route('documents.update', $document->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <!-- Titre -->
                <div>
                    <label for="titre" class="block text-sm font-medium text-gray-700">Titre</label>
                    <input type="text" name="titre" id="titre" value="{{ old('titre', $document->titre) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                    @error('titre')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >{{ old('description', $document->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700">Type de document</label>
                        <select name="type" id="type" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="cours" {{ old('type', $document->type) == 'cours' ? 'selected' : '' }}>Cours</option>
                            <option value="exercice" {{ old('type', $document->type) == 'exercice' ? 'selected' : '' }}>Exercice</option>
                            <option value="correction" {{ old('type', $document->type) == 'correction' ? 'selected' : '' }}>Correction</option>
                            <option value="autre" {{ old('type', $document->type) == 'autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Matière -->
                    <div>
                        <label for="matiere_id" class="block text-sm font-medium text-gray-700">Matière</label>
                        <select name="matiere_id" id="matiere_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="">Sélectionner une matière</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" {{ old('matiere_id', $document->matiere_id) == $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('matiere_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Professeur -->
                <div>
                    <label for="professeur_id" class="block text-sm font-medium text-gray-700">Professeur</label>
                    <select name="professeur_id" id="professeur_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                        <option value="">Sélectionner un professeur</option>
                        @foreach($professeurs as $professeur)
                            <option value="{{ $professeur->id }}" {{ old('professeur_id', $document->professeur_id) == $professeur->id ? 'selected' : '' }}>
                                {{ $professeur->user->nom }} {{ $professeur->user->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('professeur_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fichier -->
                <div>
                    <label for="fichier" class="block text-sm font-medium text-gray-700">Fichier (Laisser vide pour conserver l'actuel)</label>
                    <input type="file" name="fichier" id="fichier"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                    >
                    @if($document->fichier_path)
                        <p class="mt-1 text-sm text-gray-500">Fichier actuel: <a href="{{ Storage::url($document->fichier_path) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 underline">Voir le fichier</a></p>
                    @endif
                    @error('fichier')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('documents.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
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
