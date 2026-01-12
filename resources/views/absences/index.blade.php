@extends('layouts.dashboard')

@section('page-title', 'Absences')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-gray-900">Absences et Retards</h1>
                @cannot('create-absences')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
                        <i class="ph ph-lock mr-1"></i> Consultation seule
                    </span>
                @endcannot
            </div>
            <p class="mt-1 text-sm text-gray-500">
                @role('Eleve')
                    Consultez vos absences et retards
                @elserole('Parent')
                    Suivez l'assiduité de vos enfants
                @else
                    Suivi de l'assiduité des élèves
                @endrole
            </p>
        </div>
        
        {{-- Bouton visible uniquement pour les rôles autorisés --}}
        @can('create-absences')
            <a href="{{ route('absences.create') }}"
                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700"
            >
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Signaler une absence
            </a>
        @endcan
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Historique</h3>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Élève</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durée</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Justifiée</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cours</th>
                        
                        {{-- Colonne Actions visible uniquement si l'utilisateur peut modifier ou supprimer --}}
                        @canany(['edit-absences', 'delete-absences'])
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($absences as $absence)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $absence->date_absence->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $absence->eleve->nom }} {{ $absence->eleve->prenom }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full {{
                                $absence->type === 'retard' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'
                            }}">
                                {{ ucfirst($absence->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $absence->duree_formatee }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($absence->justifiee)
                                <span class="text-green-600 font-medium">Oui</span>
                            @else
                                <span class="text-red-600">Non</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $absence->seance->matiere->libelle ?? 'N/A' }}
                        </td>
                        
                        {{-- Actions conditionnelles selon les permissions --}}
                        @canany(['edit-absences', 'delete-absences'])
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center gap-3">
                                    @can('edit-absences')
                                        <a href="{{ route('absences.edit', $absence->id) }}" 
                                           class="text-indigo-600 hover:text-indigo-900"
                                           title="Modifier">
                                            <i class="ph ph-pencil text-lg"></i>
                                        </a>
                                    @endcan
                                    
                                    @can('delete-absences')
                                        <form method="POST" action="{{ route('absences.destroy', $absence->id) }}" 
                                              class="inline" 
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette entrée ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900"
                                                    title="Supprimer">
                                                <i class="ph ph-trash text-lg"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        @endcanany
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            @role('Eleve')
                                Aucune absence enregistrée - Continuez ainsi ! 🎉
                            @elserole('Parent')
                                Aucune absence enregistrée pour vos enfants
                            @else
                                Aucune absence enregistrée
                            @endrole
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $absences->links() }}
        </div>
    </div>
</div>
@endsection
