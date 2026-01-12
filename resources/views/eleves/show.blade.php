@extends('layouts.dashboard')

@section('page-title', 'Dossier Élève')

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $eleve->nom }} {{ $eleve->prenom }}</h1>
            <p class="mt-1 text-sm text-gray-500">Matricule : {{ $eleve->matricule }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('eleves.edit', $eleve->id) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                <svg class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Modifier
            </a>
            <form method="POST" action="{{ route('eleves.destroy', $eleve->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet élève ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                    Supprimer
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Informations Personnelles -->
        <div class="md:col-span-1 bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Informations Personnelles</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Date de naissance</label>
                    <p class="mt-1 text-sm text-gray-900">
                        {{ \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') }}
                        ({{ \Carbon\Carbon::parse($eleve->date_naissance)->age }} ans)
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Lieu de naissance</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $eleve->lieu_naissance ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Sexe</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $eleve->sexe === 'M' ? 'Masculin' : 'Féminin' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Adresse</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $eleve->adresse ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Téléphone</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $eleve->telephone ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Email</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $eleve->email ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Informations Scolaires -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Scolarité Actuelle</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Classe</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $eleve->classe->nom ?? 'Non assignée' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Année Scolaire</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $eleve->anneeScolaire->libelle ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Date d'inscription</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse($eleve->date_inscription)->format('d/m/Y') }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Statut</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="px-2 py-1 text-xs rounded-full {{
                                $eleve->statut === 'actif' ? 'bg-green-100 text-green-800' :
                                ($eleve->statut === 'inactif' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800')
                            }}">
                                {{ ucfirst($eleve->statut) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Aperçu Académique</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Absences -->
                    <div class="bg-gray-50 p-4 rounded-md">
                        <h4 class="text-sm font-medium text-gray-500 uppercase">Absences</h4>
                        <div class="mt-2 flex items-baseline">
                            <span class="text-3xl font-semibold text-gray-900">{{ $eleve->absences->count() }}</span>
                            <span class="ml-2 text-sm text-gray-500">total</span>
                        </div>
                    </div>
                    
                    <!-- Moyenne (Placeholder si pas encore calculée) -->
                    <div class="bg-gray-50 p-4 rounded-md">
                        <h4 class="text-sm font-medium text-gray-500 uppercase">Moyenne Générale</h4>
                        <div class="mt-2 flex items-baseline">
                            <span class="text-3xl font-semibold text-gray-900">-</span>
                            <span class="ml-2 text-sm text-gray-500">/ 20</span>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Dernières Notes</h4>
                    @if($eleve->notes->isNotEmpty())
                        <ul class="divide-y divide-gray-200">
                            @foreach($eleve->notes->take(5) as $note)
                                <li class="py-3 flex justify-between">
                                    <div class="flex items-center">
                                        <span class="text-sm font-medium text-gray-900">{{ $note->evaluation->matiere->libelle ?? 'Matière inconnue' }}</span>
                                        <span class="ml-2 text-xs text-gray-500">({{ $note->evaluation->type }})</span>
                                    </div>
                                    <span class="text-sm font-bold {{ $note->valeur < 10 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $note->valeur }}/20
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500 italic">Aucune note enregistrée.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
