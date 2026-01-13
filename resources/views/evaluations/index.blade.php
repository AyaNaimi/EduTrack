@extends('layouts.dashboard')

@section('title', 'Évaluations - EduTrack')

@section('page-title')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-500 to-orange-500
                flex items-center justify-center shadow-lg shadow-rose-500/30
                ring-1 ring-white/40">
        <i class="ph ph-exam text-white text-xl"></i>
    </div>
    <span class="font-semibold text-white font-jakarta">
        @role('Eleve')
            Mes Notes
        @else
            Évaluations
        @endrole
    </span>
</div>
@endsection

@section('content')
<div class="space-y-6 animate-on-scroll">
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
        <div>
            <p class="text-slate-400">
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
                    class="inline-flex items-center gap-2 px-4 py-2.5 border border-white/10 bg-white/5 rounded-xl text-sm font-medium text-white hover:bg-white/10 transition-all">
                    <i class="ph ph-download-simple text-lg"></i>
                    Exporter
                </a>
            @endcan
            @can('create-evaluations')
                <a href="{{ route('evaluations.create') }}"
                    class="group inline-flex items-center gap-2 btn-primary px-5 py-2.5 rounded-xl font-medium transition-all duration-200 hover-glow">
                    <i class="ph ph-plus group-hover:scale-110 group-hover:rotate-90 transition-transform duration-300"></i>
                    Nouvelle évaluation
                </a>
            @endcan
        </div>
    </div>

    @unlessrole('Eleve')
    <!-- Filters - Visible uniquement pour les rôles autres qu'élève -->
    <div class="glass-panel rounded-2xl shadow-sm border border-white/5 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white font-jakarta flex items-center gap-2">
                <i class="ph ph-funnel text-xl"></i>
                Filtres
            </h3>
        </div>
        <form method="GET" action="{{ route('evaluations.index') }}" class="flex flex-wrap gap-4 items-end">
            <div>
                <label for="annee_scolaire_id" class="block text-sm font-medium text-slate-400 mb-2">Année Scolaire</label>
                <select name="annee_scolaire_id" onchange="this.form.submit()"
                    class="rounded-xl border-0 bg-white/5 text-white ring-1 ring-white/10 px-3 py-2 text-sm focus:ring-2 focus:ring-rose-500 transition-all">
                    <option value="">Toutes les années</option>
                    @foreach($annees as $annee)
                        <option value="{{ $annee->id }}" {{ $anneeId == $annee->id ? 'selected' : '' }}>{{ $annee->intitule }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="matiere_id" class="block text-sm font-medium text-slate-400 mb-2">Matière</label>
                <select name="matiere_id" onchange="this.form.submit()"
                    class="rounded-xl border-0 bg-white/5 text-white ring-1 ring-white/10 px-3 py-2 text-sm focus:ring-2 focus:ring-rose-500 transition-all">
                    <option value="">Toutes les matières</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->id }}" {{ $matiereId == $matiere->id ? 'selected' : '' }}>{{ $matiere->libelle }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="classe_id" class="block text-sm font-medium text-slate-400 mb-2">Classe</label>
                <select name="classe_id" onchange="this.form.submit()"
                    class="rounded-xl border-0 bg-white/5 text-white ring-1 ring-white/10 px-3 py-2 text-sm focus:ring-2 focus:ring-rose-500 transition-all">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ $classeId == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="periode" class="block text-sm font-medium text-slate-400 mb-2">Période</label>
                <select name="periode" onchange="this.form.submit()"
                    class="rounded-xl border-0 bg-white/5 text-white ring-1 ring-white/10 px-3 py-2 text-sm focus:ring-2 focus:ring-rose-500 transition-all">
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
                <div class="glass-panel rounded-2xl shadow-sm border border-white/5 p-6 hover-lift transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-rose-500/20 to-orange-500/20 rounded-xl flex items-center justify-center border border-rose-500/30">
                            <i class="ph ph-exam text-rose-400 text-xl"></i>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">
                            {{ $evaluation->type }}
                        </span>
                    </div>
                    <h4 class="font-semibold text-white mb-2">{{ $evaluation->titre }}</h4>
                    <p class="text-sm text-slate-400 mb-4">{{ $evaluation->matiere->libelle }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-400">Note</span>
                        <span class="text-2xl font-bold text-white">{{ $evaluation->note ?? '-' }}/20</span>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="ph ph-exam text-3xl text-slate-500"></i>
                    </div>
                    <p class="text-slate-400 text-lg font-medium">Aucune évaluation</p>
                    <p class="text-slate-500 text-sm mt-1">Vos notes apparaîtront ici</p>
                </div>
            @endforelse
        </div>
    @else
        <!-- Vue pour les professeurs/admin -->
        <div class="glass-panel rounded-2xl shadow-sm border border-white/5 overflow-hidden">
            <div class="p-6 border-b border-white/5">
                <h3 class="text-lg font-semibold text-white font-jakarta">Liste des Évaluations</h3>
                <p class="text-sm text-slate-400 mt-1">{{ $evaluations->total() }} évaluation(s)</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-white/5 border-b border-white/5">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Titre</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Matière</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Classe</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($evaluations as $evaluation)
                            <tr class="hover:bg-white/5 transition-colors group">
                                <td class="px-6 py-4">
                                    <span class="font-medium text-white">{{ $evaluation->titre }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        {{ $evaluation->type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $evaluation->matiere->libelle ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $evaluation->classe->nom ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-400">
                                    {{ $evaluation->date_evaluation ? $evaluation->date_evaluation->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('evaluations.show', $evaluation) }}"
                                           class="p-2 text-slate-400 hover:text-blue-400 hover:bg-blue-500/10 rounded-lg transition-colors"
                                           data-tooltip="Voir">
                                            <i class="ph ph-eye text-lg"></i>
                                        </a>
                                        @can('update-evaluations')
                                            <a href="{{ route('evaluations.edit', $evaluation) }}"
                                               class="p-2 text-slate-400 hover:text-amber-400 hover:bg-amber-500/10 rounded-lg transition-colors"
                                               data-tooltip="Modifier">
                                                <i class="ph ph-pencil-simple text-lg"></i>
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center mb-4">
                                            <i class="ph ph-exam text-3xl text-slate-500"></i>
                                        </div>
                                        <p class="text-slate-400 text-lg font-medium">Aucune évaluation</p>
                                        <p class="text-slate-500 text-sm mt-1">Créez votre première évaluation</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($evaluations->hasPages())
                <div class="px-6 py-4 border-t border-white/5">
                    {{ $evaluations->links() }}
                </div>
            @endif
        </div>
    @endrole
</div>
@endsection

@push('scripts')
@include('js.dashboard-enhancements')
@endpush