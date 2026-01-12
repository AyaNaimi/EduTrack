@extends('layouts.dashboard')

@section('page-title', 'Statistiques des Notes')
@section('page-description', 'Analyse des performances des élèves')

@section('content')
<div class="space-y-6">
    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="GET" action="{{ route('notes.statistics') }}" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <div>
                <label for="matiere_id" class="block text-sm font-medium text-gray-700 mb-2">Matière</label>
                <select name="matiere_id" id="matiere_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Toutes les matières</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->id }}" {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                            {{ $matiere->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">Classe</label>
                <select name="classe_id" id="classe_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="annee_scolaire_id" class="block text-sm font-medium text-gray-700 mb-2">Année scolaire</label>
                <select name="annee_scolaire_id" id="annee_scolaire_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Toutes les années</option>
                    @foreach($annees as $annee)
                        <option value="{{ $annee->id }}" {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                            {{ $annee->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 text-sm font-medium">
                    <i class="fas fa-filter mr-2"></i>Filtrer
                </button>
                @if(request()->hasAny(['matiere_id', 'classe_id', 'annee_scolaire_id']))
                    <a href="{{ route('notes.statistics') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200 text-sm font-medium">
                        <i class="fas fa-redo"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Statistiques Générales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-md p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium mb-1">Nombre total de notes</p>
                    <p class="text-3xl font-bold">{{ $stats['total_notes'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-md p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium mb-1">Moyenne générale</p>
                    <p class="text-3xl font-bold">{{ number_format($stats['moyenne_generale'], 2) }}<span class="text-xl">/20</span></p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-md p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium mb-1">Notes excellentes (16-20)</p>
                    <p class="text-3xl font-bold">{{ $stats['notes_by_range']['excellent'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-star text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-md p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium mb-1">Notes moyennes (10-12)</p>
                    <p class="text-3xl font-bold">{{ $stats['notes_by_range']['moyen'] }}</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-minus text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Répartition des Notes -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-chart-pie text-blue-600 mr-2"></i>
            Répartition des notes par catégorie
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $categories = [
                    ['name' => 'Excellent (16-20)', 'count' => $stats['notes_by_range']['excellent'], 'color' => 'bg-green-500', 'icon' => 'fas fa-star'],
                    ['name' => 'Bien (12-15.9)', 'count' => $stats['notes_by_range']['bien'], 'color' => 'bg-blue-500', 'icon' => 'fas fa-thumbs-up'],
                    ['name' => 'Moyen (10-11.9)', 'count' => $stats['notes_by_range']['moyen'], 'color' => 'bg-yellow-500', 'icon' => 'fas fa-minus'],
                    ['name' => 'Faible (< 10)', 'count' => $stats['notes_by_range']['faible'], 'color' => 'bg-red-500', 'icon' => 'fas fa-exclamation-triangle'],
                ];
            @endphp
            
            @foreach($categories as $category)
                @php
                    $total = array_sum($stats['notes_by_range']);
                    $percentage = $total > 0 ? round(($category['count'] / $total) * 100) : 0;
                @endphp
                
                <div class="bg-white border-2 border-gray-100 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full {{ $category['color'] }} mr-2"></div>
                            <h3 class="font-semibold text-gray-800 text-sm">{{ $category['name'] }}</h3>
                        </div>
                        <i class="{{ $category['icon'] }} text-gray-400"></i>
                    </div>
                    <div class="flex justify-between items-end">
                        <span class="text-xs text-gray-600">{{ $percentage }}% ({{ $category['count'] }} notes)</span>
                        <div class="w-full bg-gray-200 rounded-full h-2 ml-4 flex-1 mx-4">
                            <div class="{{ $category['color'] }} h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Moyennes par Matière -->
    @if($stats['moyenne_by_matiere'] && $stats['moyenne_by_matiere']->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-book text-green-600 mr-2"></i>
                Moyennes par matière
            </h2>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Moyenne</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre de notes</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performance</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($stats['moyenne_by_matiere'] as $matiere => $moyenne)
                            @php
                                $count = $notes->where('evaluation.matiere.nom', $matiere)->count();
                                
                                if ($moyenne >= 16) {
                                    $performance = ['text' => 'Excellente', 'color' => 'text-green-600 bg-green-50'];
                                } elseif ($moyenne >= 14) {
                                    $performance = ['text' => 'Bonne', 'color' => 'text-blue-600 bg-blue-50'];
                                } elseif ($moyenne >= 10) {
                                    $performance = ['text' => 'Moyenne', 'color' => 'text-yellow-600 bg-yellow-50'];
                                } else {
                                    $performance = ['text' => 'Faible', 'color' => 'text-red-600 bg-red-50'];
                                }
                            @endphp
                            
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $matiere }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold {{ $performance['color'] }}">
                                        {{ number_format($moyenne, 2) }}/20
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $count }} notes</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $performance['color'] }}">
                                        {{ $performance['text'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Moyennes par Classe -->
    @if($stats['moyenne_by_classe'] && $stats['moyenne_by_classe']->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-users text-purple-600 mr-2"></i>
                Moyennes par classe
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($stats['moyenne_by_classe'] as $classe => $moyenne)
                    @php
                        $count = $notes->where('evaluation.classe.nom', $classe)->count();
                        
                        if ($moyenne >= 16) {
                            $bgColor = 'bg-green-50 border-green-300';
                            $textColor = 'text-green-700';
                            $iconColor = 'text-green-500';
                        } elseif ($moyenne >= 14) {
                            $bgColor = 'bg-blue-50 border-blue-300';
                            $textColor = 'text-blue-700';
                            $iconColor = 'text-blue-500';
                        } elseif ($moyenne >= 10) {
                            $bgColor = 'bg-yellow-50 border-yellow-300';
                            $textColor = 'text-yellow-700';
                            $iconColor = 'text-yellow-500';
                        } else {
                            $bgColor = 'bg-red-50 border-red-300';
                            $textColor = 'text-red-700';
                            $iconColor = 'text-red-500';
                        }
                    @endphp
                    
                    <div class="border-2 {{ $bgColor }} rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="font-semibold text-gray-800 text-sm">{{ $classe }}</h3>
                            <i class="fas fa-graduation-cap {{ $iconColor }}"></i>
                        </div>
                        <div class="flex justify-between items-end">
                            <span class="text-xs text-gray-600">{{ $count }} notes</span>
                            <span class="text-2xl font-bold {{ $textColor }}">{{ number_format($moyenne, 2) }}<span class="text-sm">/20</span></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Actions -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-end gap-3">
            <a href="{{ route('notes.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition duration-200 font-medium">
                <i class="fas fa-file-export mr-2"></i>
                Exporter les statistiques
            </a>
            <a href="{{ route('notes.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200 font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour aux notes
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Chart.js integration could be added here for more advanced visualizations
    console.log('Statistics page loaded');
</script>
@endpush