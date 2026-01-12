@extends('layouts.dashboard')

@section('title', 'Détails du Professeur')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Détails du Professeur</h1>
                <div class="space-x-3">
                    <a href="{{ route('professeurs.edit', $professeur) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Modifier</a>
                    <a href="{{ route('professeurs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Retour</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Informations Personnelles</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $professeur->nom }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Prénom</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $professeur->prenom }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $professeur->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $professeur->telephone ?: 'Non spécifié' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date de Naissance</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $professeur->date_naissance ? \Carbon\Carbon::parse($professeur->date_naissance)->format('d/m/Y') : 'Non spécifiée' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Informations Professionnelles</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Spécialité</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $professeur->specialite ? $professeur->specialite->nom : 'Non assignée' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Adresse</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $professeur->adresse ?: 'Non spécifiée' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date d'embauche</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $professeur->created_at ? \Carbon\Carbon::parse($professeur->created_at)->format('d/m/Y') : 'Non spécifiée' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($professeur->classes && $professeur->classes->count() > 0)
            <div class="mt-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Classes Assignées</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($professeur->classes as $classe)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-medium text-gray-900">{{ $classe->nom }}</h3>
                            <p class="text-sm text-gray-600">{{ $classe->specialite ? $classe->specialite->libelle : 'Spécialité non définie' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($professeur->matieres && $professeur->matieres->count() > 0)
            <div class="mt-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Matières Enseignées</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($professeur->matieres as $matiere)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-medium text-gray-900">{{ $matiere->nom }}</h3>
                            <p class="text-sm text-gray-600">{{ $matiere->coefficient }} coefficient(s)</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection