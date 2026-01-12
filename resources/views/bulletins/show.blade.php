@extends('layouts.dashboard')

@section('page-title', 'Détails du bulletin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">Bulletin de notes</h3>
            <div class="flex space-x-3">
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                    </svg>
                    Imprimer
                </button>
                @if(auth()->user()->hasRole('Professeur') || auth()->user()->hasRole('Administrateur') || auth()->user()->hasRole('Directeur'))
                <a href="{{ route('bulletins.edit', $bulletin->id) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                    Modifier
                </a>
                @endif
            </div>
        </div>

        <div class="p-6">
            <!-- Header -->
            <div class="text-center mb-8 border-b pb-6">
                <h1 class="text-2xl font-bold text-gray-900">EduTrack School System</h1>
                <p class="text-gray-500">Année Scolaire {{ $bulletin->anneeScolaire->libelle }}</p>
                <h2 class="text-xl font-semibold mt-4 text-indigo-700 capitalize">Bulletin du {{ $bulletin->periode }}</h2>
            </div>

            <!-- Student Info -->
            <div class="grid grid-cols-2 gap-6 mb-8 bg-gray-50 p-4 rounded-lg">
                <div>
                    <p class="text-sm text-gray-500">Nom & Prénom</p>
                    <p class="font-bold text-lg">{{ $bulletin->eleve->nom }} {{ $bulletin->eleve->prenom }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Matricule</p>
                    <p class="font-medium">{{ $bulletin->eleve->matricule }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Classe</p>
                    <p class="font-medium">{{ $bulletin->eleve->classe->nom }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Date de naissance</p>
                    <p class="font-medium">{{ $bulletin->eleve->date_naissance->format('d/m/Y') }}</p>
                </div>
            </div>

            <!-- Results -->
            <div class="grid grid-cols-3 gap-4 mb-8 text-center">
                <div class="bg-indigo-50 p-4 rounded-lg">
                    <p class="text-sm text-indigo-600 font-medium">Moyenne Générale</p>
                    <p class="text-3xl font-bold text-indigo-900">{{ $bulletin->moyenne_generale }}<span class="text-base font-normal text-gray-500">/20</span></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500 font-medium">Rang</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $bulletin->rang ?? '-' }} <span class="text-sm font-normal text-gray-500">/ {{ $bulletin->total_eleves ?? '-' }}</span></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500 font-medium">Assiduité</p>
                    <p class="text-sm mt-1">Absences: <span class="font-bold">{{ $bulletin->total_absences }}</span></p>
                    <p class="text-sm">Retards: <span class="font-bold">{{ $bulletin->total_retards }}</span></p>
                </div>
            </div>

            <!-- Détail par matière -->
            <div class="mb-8">
                <h4 class="text-md font-medium text-gray-900 mb-4">Détail par matière</h4>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Coef.</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Moyenne</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Appréciation</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @if(isset($matieres))
                                @forelse($matieres as $data)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $data['matiere']->libelle }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ $data['coef'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-center font-bold">
                                        {{ number_format($data['moyenne'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        @if($data['moyenne'] >= 16) Très Bien
                                        @elseif($data['moyenne'] >= 14) Bien
                                        @elseif($data['moyenne'] >= 12) Assez Bien
                                        @elseif($data['moyenne'] >= 10) Passable
                                        @else Insuffisant
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Aucune note enregistrée pour cette période.</td>
                                </tr>
                                @endforelse
                            @else
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Détails non disponibles.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Appreciation & Decision -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <h4 class="text-md font-medium text-gray-900 mb-2">Appréciation du conseil de classe</h4>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-gray-700 italic h-full">
                        {{ $bulletin->appreciation ?? "Aucune appréciation enregistrée." }}
                    </div>
                </div>
                <div>
                    <h4 class="text-md font-medium text-gray-900 mb-2">Décision du conseil</h4>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-gray-700 font-medium h-full flex items-center justify-center">
                        {{ $bulletin->decision ?? "Aucune décision enregistrée." }}
                    </div>
                </div>
            </div>

            <!-- Signatures -->
            <div class="grid grid-cols-2 gap-8 mt-12 pt-8 border-t">
                <div class="text-center">
                    <p class="font-medium text-gray-900 mb-12">Le Directeur</p>
                    <div class="h-0.5 w-32 bg-gray-300 mx-auto"></div>
                </div>
                <div class="text-center">
                    <p class="font-medium text-gray-900 mb-12">Les Parents</p>
                    <div class="h-0.5 w-32 bg-gray-300 mx-auto"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
