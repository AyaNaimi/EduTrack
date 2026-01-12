@extends('layouts.dashboard')

@section('page-title', 'Évaluations')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                @role('Eleve')
                    Mes Notes
                @else
                    Évaluations
                @endrole
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                @role('Eleve')
                    Consultez vos résultats et moyennes
                @else
                    Gérer les devoirs, contrôles et examens
                @endrole
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            @can('view-evaluations')
                <a href="{{ route('evaluations.export', ['annee_scolaire_id' => $anneeId, 'matiere_id' => $matiereId, 'classe_id' => $classeId]) }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Exporter
                </a>
            @endcan
            @can('create-evaluations')
                <a href="{{ route('evaluations.create') }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Nouvelle évaluation
                </a>
            @endcan
        </div>
    </div>

    @unlessrole('Eleve')
    <!-- Filters - Visible uniquement pour les rôles autres qu'élève -->
    <div class="bg-white shadow rounded-lg p-4">
        <form method="GET" action="{{ route('evaluations.index') }}" class="flex flex-wrap gap-4 items-end">
            <div>
                <label for="annee_scolaire_id" class="block text-sm font-medium text-gray-700 mb-1">Année Scolaire</label>
                <select name="annee_scolaire_id" onchange="this.form.submit()"
                    class="rounded-lg border-gray-300 border bg-gray-50 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les années</option>
                    @foreach($annees as $annee)
                        <option value="{{ $annee->id }}" {{ $anneeId == $annee->id ? 'selected' : '' }}>{{ $annee->intitule }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="matiere_id" class="block text-sm font-medium text-gray-700 mb-1">Matière</label>
                <select name="matiere_id" onchange="this.form.submit()"
                    class="rounded-lg border-gray-300 border bg-gray-50 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les matières</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->id }}" {{ $matiereId == $matiere->id ? 'selected' : '' }}>{{ $matiere->libelle }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-1">Classe</label>
                <select name="classe_id" onchange="this.form.submit()"
                    class="rounded-lg border-gray-300 border bg-gray-50 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ $classeId == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="periode" class="block text-sm font-medium text-gray-700 mb-1">Période</label>
                <select name="periode" onchange="this.form.submit()"
                    class="rounded-lg border-gray-300 border bg-gray-50 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les périodes</option>
                    <option value="trimestre1" {{ $periode == 'trimestre1' ? 'selected' : '' }}>Trimestre 1</option>
                    <option value="trimestre2" {{ $periode == 'trimestre2' ? 'selected' : '' }}>Trimestre 2</option>
                    <option value="trimestre3" {{ $periode == 'trimestre3' ? 'selected' : '' }}>Trimestre 3</option>
                    <option value="semestre1" {{ $periode == 'semestre1' ? 'selected' : '' }}>Semestre 1</option>
                    <option value="semestre2" {{ $periode == 'semestre2' ? 'selected' : '' }}>Semestre 2</option>
                </select>
            </div>
        </form>
    </div>
    @endunlessrole

    @role('Eleve')
        <!-- Vue spécifique pour les élèves - Affichage de leurs notes -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($evaluations as $evaluation)
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $evaluation->titre }}</h3>
                            <p class="text-sm text-gray-500">{{ $evaluation->matiere->libelle }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full {{
                            $evaluation->type === 'examen' ? 'bg-purple-100 text-purple-800' :
                            ($evaluation->type === 'controle' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')
                        }}">
                            {{ $evaluation->type_display }}
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Date:</span>
                            <span class="text-sm font-medium">{{ $evaluation->date_evaluation->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Coefficient:</span>
                            <span class="text-sm font-medium">{{ $evaluation->coefficient }}</span>
                        </div>
                        @if($evaluation->note)
                            <div class="flex justify-between items-center pt-2 border-t">
                                <span class="text-sm font-medium text-gray-700">Votre note:</span>
                                <span class="text-lg font-bold {{ $evaluation->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $evaluation->note }}/20
                                </span>
                            </div>
                        @else
                            <div class="flex justify-between items-center pt-2 border-t">
                                <span class="text-sm font-medium text-gray-700">Note:</span>
                                <span class="text-sm text-gray-500">Non saisie</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white shadow rounded-lg p-8 text-center">
                    <div class="text-gray-400 mb-4">
                        <i class="ph ph-notebook text-4xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune note disponible</h3>
                    <p class="text-gray-500">Vos notes apparaîtront ici une fois saisies par vos professeurs.</p>
                </div>
            @endforelse
        </div>
    @else
        <!-- Vue pour les autres rôles - Liste complète des évaluations -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Liste des évaluations</h3>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Coef.</th>
                            @canany(['edit-evaluations', 'delete-evaluations'])
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($evaluations as $evaluation)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $evaluation->date_evaluation->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $evaluation->titre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $evaluation->matiere->libelle }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $evaluation->classe->nom }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full {{
                                    $evaluation->type === 'examen' ? 'bg-purple-100 text-purple-800' :
                                    ($evaluation->type === 'controle' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')
                                }}">
                                    {{ $evaluation->type_display }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $evaluation->coefficient }}</td>
                            @canany(['edit-evaluations', 'delete-evaluations'])
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @can('edit-evaluations')
                                        <a href="{{ route('evaluations.edit', $evaluation->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Modifier</a>
                                    @endcan
                                    @can('delete-evaluations')
                                        <form method="POST" action="{{ route('evaluations.destroy', $evaluation->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette évaluation ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                                        </form>
                                    @endcan
                                </td>
                            @endcanany
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Aucune évaluation trouvée</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-200">
                {{ $evaluations->links() }}
            </div>
        </div>
    @endrole
</div>
@endsection
