@extends('layouts.dashboard')

@section('page-title', 'Importer un Emploi du Temps')

@section('content')
<div class="animate-fade-in max-w-2xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Importer un Emploi du Temps</h1>
        <p class="text-gray-500 mt-1">Importer un fichier Excel contenant l'emploi du temps.</p>
    </div>

    <!-- Info Card -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
        <div class="flex">
            <svg class="h-5 w-5 text-blue-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
            </svg>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">Format requis</h3>
                <div class="mt-2 text-sm text-blue-700">
                    <p>Le fichier Excel doit contenir les colonnes suivantes :</p>
                    <ul class="list-disc list-inside mt-2 space-y-1">
                        <li><strong>jour</strong> : lundi, mardi, mercredi, jeudi, vendredi, samedi</li>
                        <li><strong>seance</strong> : numéro de la séance (1 à 8)</li>
                        <li><strong>heure_debut</strong> : format HH:mm (ex: 08:00)</li>
                        <li><strong>heure_fin</strong> : format HH:mm (ex: 09:00)</li>
                        <li><strong>matiere</strong> : nom exact de la matière</li>
                        <li><strong>professeur</strong> : nom complet du professeur</li>
                        <li><strong>classe</strong> : nom exact de la classe</li>
                        <li><strong>salle</strong> : numéro de la salle (optionnel)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Download Template Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Télécharger un modèle</h3>
            <a href="{{ route('emploi-du-temps.export') }}" 
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Télécharger le modèle actuel
            </a>
        </div>
    </div>

    <!-- Import Form Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('emploi-du-temps.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="p-6 space-y-6">
                <!-- File Upload -->
                <div>
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Fichier Excel</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-indigo-500 transition-colors">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="file" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                    <span>Télécharger un fichier</span>
                                    <input id="file" name="file" type="file" class="sr-only" accept=".xlsx,.xls,.csv" required>
                                </label>
                                <p class="pl-1">ou glisser-déposer</p>
                            </div>
                            <p class="text-xs text-gray-500">XLSX, XLS ou CSV uniquement</p>
                        </div>
                    </div>
                    @error('file')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Annee Scolaire -->
                <div>
                    <label for="annee_scolaire_id" class="block text-sm font-medium text-gray-700 mb-2">Année Scolaire</label>
                    <select name="annee_scolaire_id" id="annee_scolaire_id" required
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-blue-500 transition-colors">
                        <option value="">Choisir une année scolaire</option>
                        @foreach($annees as $annee)
                            <option value="{{ $annee->id }}">{{ $annee->intitule }} ({{ $annee->libelle }})</option>
                        @endforeach
                    </select>
                    @error('annee_scolaire_id')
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
                    <svg class="h-5 w-5 mr-2 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    Importer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
