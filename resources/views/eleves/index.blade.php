@extends('layouts.dashboard')

@section('page-title', 'Élèves')
@section('page-description', 'Gérer les élèves de l\'établissement')

@section('actions')
<div class="flex items-center gap-3">
    <a href="{{ route('eleves.import-form') }}" class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-200 text-slate-600 text-sm font-semibold rounded-xl hover:bg-slate-50 transition-colors">
        <i class="ph ph-download-simple"></i>
        Importer
    </a>
    <a href="{{ route('eleves.export', ['classe_id' => $classeId ?? null, 'annee_scolaire_id' => $anneeId ?? null]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-200 text-slate-600 text-sm font-semibold rounded-xl hover:bg-slate-50 transition-colors">
        <i class="ph ph-export"></i>
        Exporter
    </a>
    <a href="{{ route('eleves.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-primary-500/30 transition-all duration-200 hover:shadow-primary-500/40 hover:-translate-y-0.5">
        <i class="ph ph-plus-bold"></i>
        Ajouter un élève
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <div class="group relative overflow-hidden rounded-3xl p-6 transition-all duration-500 hover:scale-105 hover:-translate-y-1 animate-fadeInUp glass-panel"
             style="animation-delay: 0.1s;">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(147, 51, 234, 0.05) 100%);"></div>
            <div class="absolute top-0 right-0 w-16 h-16 rounded-full opacity-10 group-hover:opacity-20 transition-opacity duration-500" style="background: radial-gradient(circle, #3b82f6 0%, transparent 70%);"></div>
            <div class="relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Élèves</p>
                    <p class="text-3xl font-bold text-slate-900 mt-1">{{ $eleves->total() }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-100 text-primary-600">
                    <i class="ph ph-users-three text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-emerald-600 font-medium flex items-center gap-1">
                    <i class="ph ph-trend-up"></i>
                    +12%
                </span>
                <span class="text-slate-500 ml-2">depuis le mois dernier</span>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-3xl p-6 transition-all duration-500 hover:scale-105 hover:-translate-y-1 animate-fadeInUp glass-panel"
             style="animation-delay: 0.2s;">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.05) 0%, rgba(5, 150, 105, 0.05) 100%);"></div>
            <div class="absolute top-0 right-0 w-16 h-16 rounded-full opacity-10 group-hover:opacity-20 transition-opacity duration-500" style="background: radial-gradient(circle, #10b981 0%, transparent 70%);"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium opacity-80" style="color: var(--text-muted)">Élèves Actifs</p>
                        <p class="text-3xl font-bold mt-1" style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ $eleves->where('statut', 'actif')->count() }}</p>
                    </div>
                    <div class="flex h-14 h-14 items-center justify-center rounded-2xl transition-all duration-300 group-hover:scale-110 group-hover:rotate-12"
                         style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(5, 150, 105, 0.2)); border: 1px solid rgba(16, 185, 129, 0.3); box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);">
                        <i class="ph ph-check-circle text-2xl" style="color: #10b981;"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span style="color: var(--text-muted)">{{ number_format(($eleves->where('statut', 'actif')->count() / max($eleves->total(), 1)) * 100, 0) }}% du total</span>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-3xl p-6 transition-all duration-500 hover:scale-105 hover:-translate-y-1 animate-fadeInUp glass-panel"
             style="animation-delay: 0.3s;">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.05) 0%, rgba(217, 119, 6, 0.05) 100%);"></div>
            <div class="absolute top-0 right-0 w-16 h-16 rounded-full opacity-10 group-hover:opacity-20 transition-opacity duration-500" style="background: radial-gradient(circle, #f59e0b 0%, transparent 70%);"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium opacity-80" style="color: var(--text-muted)">Nouveaux Cette Année</p>
                        <p class="text-3xl font-bold mt-1" style="background: linear-gradient(135deg, #f59e0b, #d97706); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">24</p>
                    </div>
                    <div class="flex h-14 h-14 items-center justify-center rounded-2xl transition-all duration-300 group-hover:scale-110 group-hover:rotate-12"
                         style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(217, 119, 6, 0.2)); border: 1px solid rgba(245, 158, 11, 0.3); box-shadow: 0 0 20px rgba(245, 158, 11, 0.3);">
                        <i class="ph ph-user-plus text-2xl" style="color: #f59e0b;"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="font-medium" style="color: #f59e0b;">Année 2025-2026</span>
                </div>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-3xl p-6 transition-all duration-500 hover:scale-105 hover:-translate-y-1 animate-fadeInUp glass-panel"
             style="animation-delay: 0.4s;">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);"></div>
            <div class="absolute top-0 right-0 w-16 h-16 rounded-full opacity-10 group-hover:opacity-20 transition-opacity duration-500" style="background: radial-gradient(circle, #8b5cf6 0%, transparent 70%);"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium opacity-80" style="color: var(--text-muted)">Classes</p>
                        <p class="text-3xl font-bold mt-1" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ \App\Models\Classe::count() }}</p>
                    </div>
                    <div class="flex h-14 h-14 items-center justify-center rounded-2xl transition-all duration-300 group-hover:scale-110 group-hover:rotate-12"
                         style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(124, 58, 237, 0.2)); border: 1px solid rgba(139, 92, 246, 0.3); box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);">
                        <i class="ph ph-buildings text-2xl" style="color: #8b5cf6;"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span style="color: var(--text-muted)">Classes actives</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="glass-panel rounded-3xl overflow-hidden animate-fadeInUp" style="animation-delay: 0.5s;">
        <div class="p-4 border-b border-slate-100">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <input 
                            type="text" 
                            placeholder="Rechercher par nom, prénom ou matricule..." 
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border-0 bg-slate-50 text-sm text-slate-900 placeholder-slate-400 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all"
                        >
                        <i class="ph ph-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <form method="GET" action="{{ route('eleves.index') }}" class="flex items-center gap-3">
                        <select name="classe_id" onchange="this.form.submit()" class="px-4 py-2.5 rounded-xl border-0 bg-slate-50 text-sm text-slate-700 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500">
                            <option value="">Toutes les classes</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ $classeId == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                            @endforeach
                        </select>
                        <select name="annee_scolaire_id" onchange="this.form.submit()" class="px-4 py-2.5 rounded-xl border-0 bg-slate-50 text-sm text-slate-700 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500">
                            <option value="">Toutes les années</option>
                            @foreach($annees as $annee)
                                <option value="{{ $annee->id }}" {{ $anneeId == $annee->id ? 'selected' : '' }}>{{ $annee->intitule }}</option>
                            @endforeach
                        </select>
                        <select name="statut" onchange="this.form.submit()" class="px-4 py-2.5 rounded-xl border-0 bg-slate-50 text-sm text-slate-700 ring-1 ring-slate-200 focus:ring-2 focus:ring-primary-500">
                            <option value="">Tous les statuts</option>
                            <option value="actif" {{ $statut == 'actif' ? 'selected' : '' }}>Actif</option>
                            <option value="inactif" {{ $statut == 'inactif' ? 'selected' : '' }}>Inactif</option>
                            <option value="sorti" {{ $statut == 'sorti' ? 'selected' : '' }}>Sorti</option>
                            <option value="exclu" {{ $statut == 'exclu' ? 'selected' : '' }}>Exclu</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead style="background: var(--bg-tertiary); border-bottom: 2px solid var(--border-primary)">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" class="rounded" style="border: 1px solid var(--border-secondary); color: var(--accent);">
                                Élève
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Matricule</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Classe</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Date de Naissance</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Genre</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Statut</th>
                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Actions</th>
                    </tr>
                </thead>
                <tbody style="border-bottom: 1px solid var(--border-secondary)">
                    @forelse($eleves as $eleve)
                    <tr class="hover-lift transition-all duration-300" style="background: var(--bg-primary); border-bottom: 1px solid var(--border-secondary)">
                        <td class="px-6 py-4 text-sm font-medium" style="color: var(--text-secondary)">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" class="rounded" style="border: 1px solid var(--border-secondary); color: var(--accent);">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full font-semibold text-sm" style="background: linear-gradient(135deg, var(--accent), var(--accent-light)); color: white;">
                                    {{ strtoupper(substr($eleve->prenom, 0, 1)) }}{{ strtoupper(substr($eleve->nom, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold" style="color: var(--text-primary)">{{ $eleve->nom }} {{ $eleve->prenom }}</p>
                                    <p class="text-xs" style="color: var(--text-muted)">{{ $eleve->email ?? 'Non renseigné' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-mono px-2 py-1 rounded-lg" style="color: var(--text-secondary); background: var(--bg-tertiary);">{{ $eleve->matricule }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($eleve->classe)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium" style="background: var(--bg-tertiary); color: var(--accent);">
                                    <i class="ph ph-buildings" style="color: var(--text-muted)"></i>
                                    {{ $eleve->classe->nom }}
                                </span>
                            @else
                                <span class="text-sm" style="color: var(--text-muted)">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <i class="ph ph-calendar" style="color: var(--text-muted)"></i>
                                <span class="text-sm" style="color: var(--text-secondary)">{{ \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium" style="background: {{ $eleve->sexe === 'M' ? 'rgba(59, 130, 246, 0.1)' : 'rgba(236, 72, 153, 0.1)' }}; color: {{ $eleve->sexe === 'M' ? '#3b82f6' : '#ec4899' }};">
                                <i class="ph {{ $eleve->sexe === 'M' ? 'ph-mars' : 'ph-venus' }}"></i>
                                {{ $eleve->sexe === 'M' ? 'Masculin' : 'Féminin' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{
                                $eleve->statut === 'actif' ? 'background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);' :
                                ($eleve->statut === 'inactif' ? 'background: var(--bg-tertiary); color: var(--text-secondary); border: 1px solid var(--border-secondary);' : 'background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);')
                            }}">
                                <span class="w-1.5 h-1.5 rounded-full {{
                                    $eleve->statut === 'actif' ? 'background: #10b981;' :
                                    ($eleve->statut === 'inactif' ? 'background: var(--text-muted);' : 'background: #ef4444;')
                                }}"></span>
                                {{ ucfirst($eleve->statut) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('eleves.show', $eleve->id) }}" class="p-2 rounded-lg hover-lift transition-all duration-300" style="color: var(--text-muted); background: var(--bg-tertiary);" title="Voir">
                                    <i class="ph ph-eye text-lg"></i>
                                </a>
                                <a href="{{ route('eleves.edit', $eleve->id) }}" class="p-2 rounded-lg hover-lift transition-all duration-300" style="color: var(--text-muted); background: var(--bg-tertiary);" title="Modifier">
                                    <i class="ph ph-pencil-simple text-lg"></i>
                                </a>
                                <form method="POST" action="{{ route('eleves.destroy', $eleve->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet élève ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg hover-lift transition-all duration-300" style="color: var(--text-muted); background: var(--bg-tertiary);" title="Supprimer">
                                        <i class="ph ph-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400 mb-4">
                                    <i class="ph ph-users text-3xl"></i>
                                </div>
                                <p class="text-slate-500 font-medium">Aucun élève trouvé</p>
                                <p class="text-slate-400 text-sm mt-1">Commencez par ajouter un élève</p>
                                <a href="{{ route('eleves.create') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-700 transition-colors">
                                    <i class="ph ph-plus"></i>
                                    Ajouter un élève
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100">
            {{ $eleves->links() }}
        </div>
    </div>
</div>
@endsection
