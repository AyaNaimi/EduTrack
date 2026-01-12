@extends('layouts.dashboard')

@section('page-title', 'Bulletins de Notes')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
        <div>
            @if(auth()->user()->hasRole('Eleve'))
            <h1 class="text-2xl font-bold text-gray-900">Mes Bulletins de Notes</h1>
            <p class="mt-1 text-sm text-gray-500">Consultez vos bulletins scolaires</p>
            @else
            <h1 class="text-2xl font-bold text-gray-900">Bulletins de Notes</h1>
            <p class="mt-1 text-sm text-gray-500">Gérer les bulletins scolaires des élèves</p>
            @endif
        </div>
        <div class="flex flex-wrap gap-3">
            @if(!auth()->user()->hasRole('Eleve'))
            <a href="{{ route('bulletins.export', ['annee_scolaire_id' => $anneeId, 'eleve_id' => $eleveId, 'periode' => $periode]) }}"
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Exporter
            </a>
            @endif
            @can('create', App\Models\Bulletin::class)
            <a href="{{ route('bulletins.create') }}"
                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Nouveau bulletin
            </a>
            @endcan
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg p-4">
        <form method="GET" action="{{ route('bulletins.index') }}" class="flex flex-wrap gap-4 items-end">
            <div>
                <label for="annee_scolaire_id" class="block text-sm font-medium text-gray-700 mb-1">Année Scolaire</label>
                <select name="annee_scolaire_id" onchange="this.form.submit()" 
                    class="rounded-lg border-gray-300 border bg-gray-50 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les années</option>
                    @foreach($annees as $annee)
                        <option value="{{ $annee->id }}" {{ $anneeId == $annee->id ? 'selected' : '' }}>{{ $annee->libelle }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="eleve_id" class="block text-sm font-medium text-gray-700 mb-1">Élève</label>
                <select name="eleve_id" onchange="this.form.submit()" 
                    class="rounded-lg border-gray-300 border bg-gray-50 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Tous les élèves</option>
                    @foreach($eleves as $eleve)
                        <option value="{{ $eleve->id }}" {{ $eleveId == $eleve->id ? 'selected' : '' }}>{{ $eleve->nom }} {{ $eleve->prenom }}</option>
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

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Liste des bulletins</h3>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Élève</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Année Scolaire</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Période</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Moyenne</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bulletins as $bulletin)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $bulletin->eleve->nom }} {{ $bulletin->eleve->prenom }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $bulletin->eleve->classe->nom }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $bulletin->anneeScolaire->libelle }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">{{ $bulletin->periode }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $bulletin->moyenne_generale >= 10 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $bulletin->moyenne_generale }} / 20
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $bulletin->rang ?? '-' }} / {{ $bulletin->total_eleves ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('bulletins.show', $bulletin->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">Voir</a>
                            @can('update', $bulletin)
                            <a href="{{ route('bulletins.edit', $bulletin->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Modifier</a>
                            @endcan
                            @can('delete', $bulletin)
                            <form method="POST" action="{{ route('bulletins.destroy', $bulletin->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce bulletin ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Aucun bulletin trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $bulletins->links() }}
        </div>
    </div>
</div>
@endsection
