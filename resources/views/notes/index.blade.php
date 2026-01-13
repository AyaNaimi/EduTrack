@extends('layouts.dashboard')

@section('title', 'Notes - EduTrack')

@section('page-title')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-500
                flex items-center justify-center shadow-lg shadow-indigo-500/30
                ring-1 ring-white/40">
        <i class="ph ph-exam text-white text-xl"></i>
    </div>
    <span class="font-semibold text-white font-jakarta">Gestion des Notes</span>
</div>
@endsection

@section('content')
<div class="space-y-6 animate-on-scroll">
    <!-- Filtres -->
    <div class="glass-panel rounded-2xl shadow-sm border border-white/5 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white font-jakarta flex items-center gap-2">
                <i class="ph ph-funnel text-xl"></i>
                Filtres de Recherche
            </h3>
        </div>
        <form method="GET" action="{{ route('notes.index') }}" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @php
                $user = auth()->user();
                $isTeacher = $user->hasRole('Professeur') || $user->hasRole('Administrateur') || $user->hasRole('Directeur') || $user->hasRole('Secretaire');
            @endphp

            @if($isTeacher)
                <div>
                    <label for="classe_id" class="block text-sm font-medium text-slate-400 mb-2">Classe</label>
                    <select name="classe_id" id="classe_id" class="w-full rounded-xl border-0 bg-white/5 text-white ring-1 ring-white/10 focus:ring-2 focus:ring-indigo-500 transition-all">
                        <option value="">Toutes les classes</option>
                        @foreach($classes ?? [] as $classe)
                            <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label for="matiere_id" class="block text-sm font-medium text-slate-400 mb-2">Matière</label>
                <select name="matiere_id" id="matiere_id" class="w-full rounded-xl border-0 bg-white/5 text-white ring-1 ring-white/10 focus:ring-2 focus:ring-indigo-500 transition-all">
                    <option value="">Toutes les matières</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->id }}" {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                            {{ $matiere->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="annee_scolaire_id" class="block text-sm font-medium text-slate-400 mb-2">Année scolaire</label>
                <select name="annee_scolaire_id" id="annee_scolaire_id" class="w-full rounded-xl border-0 bg-white/5 text-white ring-1 ring-white/10 focus:ring-2 focus:ring-indigo-500 transition-all">
                    <option value="">Toutes les années</option>
                    @foreach($annees as $annee)
                        <option value="{{ $annee->id }}" {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                            {{ $annee->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="periode" class="block text-sm font-medium text-slate-400 mb-2">Période</label>
                <select name="periode" id="periode" class="w-full rounded-xl border-0 bg-white/5 text-white ring-1 ring-white/10 focus:ring-2 focus:ring-indigo-500 transition-all">
                    <option value="">Toutes les périodes</option>
                    <option value="semestre1" {{ request('periode') == 'semestre1' ? 'selected' : '' }}>Semestre 1</option>
                    <option value="semestre2" {{ request('periode') == 'semestre2' ? 'selected' : '' }}>Semestre 2</option>
                    <option value="trimestre1" {{ request('periode') == 'trimestre1' ? 'selected' : '' }}>Trimestre 1</option>
                    <option value="trimestre2" {{ request('periode') == 'trimestre2' ? 'selected' : '' }}>Trimestre 2</option>
                    <option value="trimestre3" {{ request('periode') == 'trimestre3' ? 'selected' : '' }}>Trimestre 3</option>
                </select>
            </div>

            @if($isTeacher)
                <!-- Niveau filter removed as it doesn't exist in the database schema -->
                <!-- @if($niveaux ?? false)
                <div>
                    <label for="niveau" class="block text-sm font-medium text-gray-700 mb-2">Niveau</label>
                    <select name="niveau" id="niveau" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Tous les niveaux</option>
                        @foreach($niveaux as $niveau)
                            <option value="{{ $niveau }}" {{ request('niveau') == $niveau ? 'selected' : '' }}>
                                {{ $niveau }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif -->
            @endif

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-xl text-sm font-medium hover-glow">
                    <i class="ph ph-funnel mr-2"></i>Filtrer
                </button>
                @if(request()->hasAny(['matiere_id', 'classe_id', 'annee_scolaire_id', 'periode', 'niveau']))
                    <a href="{{ route('notes.index') }}" class="bg-white/5 hover:bg-white/10 text-white px-4 py-2.5 rounded-xl transition duration-200 text-sm font-medium border border-white/10">
                        <i class="ph ph-arrow-clockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Actions pour les professeurs -->
    @if($isTeacher)
        <div class="glass-panel rounded-2xl shadow-sm border border-white/5 p-4">
            <div class="flex flex-wrap gap-3 justify-between items-center">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('notes.create.bulk') }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition duration-200 font-medium">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Saisie en masse
                    </a>
                    <a href="{{ route('notes.import.form') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition duration-200 font-medium">
                        <i class="fas fa-file-import mr-2"></i>
                        Importer
                    </a>
                    <a href="{{ route('notes.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition duration-200 font-medium">
                        <i class="fas fa-file-export mr-2"></i>
                        Exporter
                    </a>
                    <a href="{{ route('notes.statistics') }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition duration-200 font-medium">
                        <i class="fas fa-chart-bar mr-2"></i>
                        Statistiques
                    </a>
                </div>
                
                <!-- Recherche -->
                <div class="flex-1 min-w-[250px]">
                    <form method="GET" action="{{ route('notes.index') }}" class="relative">
                        <input type="hidden" name="matiere_id" value="{{ request('matiere_id') }}">
                        <input type="hidden" name="classe_id" value="{{ request('classe_id') }}">
                        <input type="hidden" name="annee_scolaire_id" value="{{ request('annee_scolaire_id') }}">
                        <input type="hidden" name="periode" value="{{ request('periode') }}">
                        <input type="hidden" name="niveau" value="{{ request('niveau') }}">
                        
                        <input type="text" name="search" placeholder="Rechercher un élève..."
                               value="{{ request('search') }}"
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if($notes->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-12">
            <div class="text-center">
                <i class="fas fa-clipboard-list text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-500 text-lg">Aucune note disponible pour le moment.</p>
            </div>
        </div>
    @else
        <!-- Statistiques -->
        @php
            $notesByMatiere = $notes->groupBy('evaluation.matiere_id');
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-md p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">Nombre de notes</p>
                        <p class="text-3xl font-bold">{{ $notes->count() }}</p>
                    </div>
                    <div class="bg-white/20 rounded-full p-3">
                        <i class="fas fa-file-alt text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-md p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">Matières évaluées</p>
                        <p class="text-3xl font-bold">{{ $notesByMatiere->count() }}</p>
                    </div>
                    <div class="bg-white/20 rounded-full p-3">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-md p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium mb-1">Moyenne générale</p>
                        @php
                            $totalPoints = 0;
                            $totalCoef = 0;
                            foreach($notes as $note) {
                                if ($note->note !== null && $note->evaluation) {
                                    $coef = $note->evaluation->coefficient ?? 1;
                                    $totalPoints += $note->note * $coef;
                                    $totalCoef += $coef;
                                }
                            }
                            $moyenneGenerale = $totalCoef > 0 ? round($totalPoints / $totalCoef, 2) : 0;
                        @endphp
                        <p class="text-3xl font-bold">{{ number_format($moyenneGenerale, 2) }}<span class="text-xl">/20</span></p>
                    </div>
                    <div class="bg-white/20 rounded-full p-3">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table des notes -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Évaluation</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Coef.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commentaire</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($notes as $note)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $note->evaluation ? $note->evaluation->date_evaluation->format('d/m/Y') : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $note->evaluation->matiere->nom ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="font-medium">{{ $note->evaluation->titre ?? 'N/A' }}</div>
                                    @if($note->evaluation && $note->evaluation->type)
                                        <div class="text-xs text-gray-500 mt-1">{{ ucfirst($note->evaluation->type) }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($note->note !== null)
                                        @php
                                            $noteValue = $note->note;
                                            $maxNote = $note->evaluation->max_note ?? 20;
                                            $percentage = ($noteValue / $maxNote) * 100;
                                            if ($percentage >= 50) {
                                                $noteColor = 'text-green-600 bg-green-50';
                                            } else {
                                                $noteColor = 'text-red-600 bg-red-50';
                                            }
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold {{ $noteColor }}">
                                            {{ number_format($noteValue, 2) }}/{{ $maxNote }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 italic text-sm">Non noté</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                        ×{{ $note->evaluation->coefficient ?? 1 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="{{ $note->commentaire }}">
                                    {{ $note->commentaire ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($notes->hasPages())
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    {{ $notes->appends(request()->query())->links() }}
                </div>
            @endif
        </div>

        <!-- Moyennes par matière -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-chart-bar text-blue-600 mr-2"></i>
                Moyennes par matière
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($notesByMatiere as $matiereId => $matiereNotes)
                    @php
                        $totalPoints = 0;
                        $totalCoef = 0;
                        $matiereName = $matiereNotes->first()->evaluation->matiere->nom ?? 'N/A';
                        
                        foreach($matiereNotes as $note) {
                            if ($note->note !== null && $note->evaluation) {
                                $coef = $note->evaluation->coefficient ?? 1;
                                $totalPoints += $note->note * $coef;
                                $totalCoef += $coef;
                            }
                        }
                        
                        $moyenne = $totalCoef > 0 ? round($totalPoints / $totalCoef, 2) : 0;
                        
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
                            <h3 class="font-semibold text-gray-800 text-sm">{{ $matiereName }}</h3>
                            <i class="fas fa-graduation-cap {{ $iconColor }}"></i>
                        </div>
                        <div class="flex justify-between items-end">
                            <span class="text-xs text-gray-600">{{ $matiereNotes->count() }} note(s)</span>
                            <span class="text-2xl font-bold {{ $textColor }}">{{ number_format($moyenne, 2) }}<span class="text-sm">/20</span></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
