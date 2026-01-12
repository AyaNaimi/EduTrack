@extends('layouts.dashboard')

@section('page-title', 'Importation des Notes')
@section('page-description', 'Importer les notes depuis un fichier Excel')

@section('content')
<div class="space-y-6">
    <!-- Instructions -->
    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-500 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-medium text-blue-800 mb-2">Instructions pour l'importation</h3>
                <ul class="text-blue-700 text-sm space-y-1">
                    <li>• Le fichier doit être au format Excel (.xlsx, .xls) ou CSV</li>
                    <li>• Le fichier doit contenir les colonnes suivantes : matricule, note, commentaire (optionnel)</li>
                    <li>• Les notes doivent être comprises entre 0 et 20</li>
                    <li>• Le matricule doit correspondre à un élève existant dans la classe sélectionnée</li>
                    <li>• Vous pouvez télécharger un modèle en cliquant sur le bouton ci-dessous</li>
                </ul>
                <div class="mt-4">
                    <a href="#" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition duration-200">
                        <i class="fas fa-download mr-2"></i>
                        Télécharger le modèle
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Import Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">
            <i class="fas fa-file-import text-green-600 mr-2"></i>
            Importer les notes
        </h2>

        <form method="POST" action="{{ route('notes.import') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- File Upload -->
                <div class="md:col-span-3">
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Fichier à importer</label>
                    <div class="flex items-center justify-center w-full">
                        <label for="file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition duration-200">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-3"></i>
                                <p class="mb-2 text-sm text-gray-500">
                                    <span class="font-semibold">Cliquez pour télécharger</span> ou glissez-déposez
                                </p>
                                <p class="text-xs text-gray-500">Excel, CSV (taille max: 10MB)</p>
                            </div>
                            <input id="file" name="file" type="file" class="hidden" accept=".xlsx,.xls,.csv" required />
                        </label>
                    </div>
                    @error('file')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Matière -->
                <div>
                    <label for="matiere_id" class="block text-sm font-medium text-gray-700 mb-2">Matière</label>
                    <select name="matiere_id" id="matiere_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Sélectionner une matière</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                {{ $matiere->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('matiere_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Classe -->
                <div>
                    <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">Classe</label>
                    <select name="classe_id" id="classe_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Sélectionner une classe</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('classe_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Année Scolaire -->
                <div>
                    <label for="annee_scolaire_id" class="block text-sm font-medium text-gray-700 mb-2">Année scolaire</label>
                    <select name="annee_scolaire_id" id="annee_scolaire_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Sélectionner une année</option>
                        @foreach($annees as $annee)
                            <option value="{{ $annee->id }}" {{ old('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                                {{ $annee->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('annee_scolaire_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Additional Options -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-medium text-gray-800 mb-3">Options supplémentaires</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="titre_evaluation" class="block text-sm font-medium text-gray-700 mb-2">Titre de l'évaluation</label>
                        <input type="text" name="titre_evaluation" id="titre_evaluation" 
                               value="{{ old('titre_evaluation', 'Évaluation Importée') }}" 
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="type_evaluation" class="block text-sm font-medium text-gray-700 mb-2">Type d'évaluation</label>
                        <select name="type_evaluation" id="type_evaluation" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="controle" {{ old('type_evaluation') == 'controle' ? 'selected' : '' }}>Contrôle</option>
                            <option value="examen" {{ old('type_evaluation') == 'examen' ? 'selected' : '' }}>Examen</option>
                            <option value="tp" {{ old('type_evaluation') == 'tp' ? 'selected' : '' }}>TP</option>
                            <option value="projet" {{ old('type_evaluation') == 'projet' ? 'selected' : '' }}>Projet</option>
                            <option value="oral" {{ old('type_evaluation') == 'oral' ? 'selected' : '' }}>Oral</option>
                            <option value="devoir" {{ old('type_evaluation') == 'devoir' ? 'selected' : '' }}>Devoir</option>
                        </select>
                    </div>
                    <div>
                        <label for="coefficient" class="block text-sm font-medium text-gray-700 mb-2">Coefficient</label>
                        <input type="number" name="coefficient" id="coefficient" 
                               value="{{ old('coefficient', 1) }}" 
                               min="1" step="0.5" 
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="max_note" class="block text-sm font-medium text-gray-700 mb-2">Note maximale</label>
                        <input type="number" name="max_note" id="max_note" 
                               value="{{ old('max_note', 20) }}" 
                               min="1" max="100" 
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('notes.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200 font-medium">
                    <i class="fas fa-times mr-2"></i>Annuler
                </a>
                <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition duration-200 font-medium">
                    <i class="fas fa-file-import mr-2"></i>Importer les notes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Show file name when selected
    document.getElementById('file').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name;
        if (fileName) {
            // You could display the file name somewhere in the UI
            console.log('File selected:', fileName);
        }
    });
</script>
@endpush