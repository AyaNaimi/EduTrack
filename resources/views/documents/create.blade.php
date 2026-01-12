@extends('layouts.dashboard')

@section('page-title', 'Nouveau Document')

@section('content')
<div class="animate-fade-in max-w-3xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Nouveau Document</h1>
        <p class="text-gray-500 mt-1">Ajouter une ressource pédagogique.</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="p-6 space-y-6">
                <!-- Titre -->
                <div>
                    <label for="titre" class="block text-sm font-medium text-gray-700 mb-2">Titre</label>
                    <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                        placeholder="Nom du document"
                    >
                    @error('titre')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors resize-none"
                        placeholder="Description du document..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type de document</label>
                        <select name="type" id="type" required
                            class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                        >
                            <option value="cours" {{ old('type') == 'cours' ? 'selected' : '' }}>Cours</option>
                            <option value="exercice" {{ old('type') == 'exercice' ? 'selected' : '' }}>Exercice</option>
                            <option value="correction" {{ old('type') == 'correction' ? 'selected' : '' }}>Correction</option>
                            <option value="autre" {{ old('type') == 'autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Matière -->
                    <div>
                        <label for="matiere_id" class="block text-sm font-medium text-gray-700 mb-2">Matière</label>
                        <select name="matiere_id" id="matiere_id" required
                            class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                        >
                            <option value="">Sélectionner une matière</option>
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
                </div>

                <!-- Professeur -->
                <div>
                    <label for="professeur_id" class="block text-sm font-medium text-gray-700 mb-2">Professeur</label>
                    <select name="professeur_id" id="professeur_id" required
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors"
                    >
                        <option value="">Sélectionner un professeur</option>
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

                <!-- Fichier -->
                <div>
                    <label for="fichier" class="block text-sm font-medium text-gray-700 mb-2">Fichier</label>
                    <div class="relative">
                        <input type="file" name="fichier" id="fichier" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                        >
                    </div>
                    <p class="mt-2 text-xs text-gray-500">PDF, Word, Excel, PowerPoint. Max 10MB.</p>
                    @error('fichier')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                <a href="{{ route('documents.index') }}" 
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
