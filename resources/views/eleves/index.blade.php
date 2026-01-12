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
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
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

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Élèves Actifs</p>
                    <p class="text-3xl font-bold text-slate-900 mt-1">{{ $eleves->where('statut', 'actif')->count() }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <i class="ph ph-check-circle text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-slate-500">{{ number_format(($eleves->where('statut', 'actif')->count() / max($eleves->total(), 1)) * 100, 0) }}% du total</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Nouveaux Cette Année</p>
                    <p class="text-3xl font-bold text-slate-900 mt-1">24</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                    <i class="ph ph-user-plus text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-amber-600 font-medium">Année 2025-2026</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Classes</p>
                    <p class="text-3xl font-bold text-slate-900 mt-1">{{ \App\Models\Classe::count() }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-100 text-violet-600">
                    <i class="ph ph-buildings text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-slate-500">Classes actives</span>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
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
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                Élève
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Matricule</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Classe</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Date de Naissance</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Genre</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($eleves as $eleve)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-primary-400 to-primary-600 text-white font-semibold text-sm">
                                    {{ strtoupper(substr($eleve->prenom, 0, 1)) }}{{ strtoupper(substr($eleve->nom, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $eleve->nom }} {{ $eleve->prenom }}</p>
                                    <p class="text-xs text-slate-500">{{ $eleve->email ?? 'Non renseigné' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-mono text-slate-600 bg-slate-100 px-2 py-1 rounded-lg">{{ $eleve->matricule }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($eleve->classe)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium bg-slate-100 text-slate-700">
                                    <i class="ph ph-buildings text-slate-400"></i>
                                    {{ $eleve->classe->nom }}
                                </span>
                            @else
                                <span class="text-sm text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <i class="ph ph-calendar text-slate-400"></i>
                                <span class="text-sm text-slate-600">{{ \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium {{ $eleve->sexe === 'M' ? 'bg-blue-50 text-blue-700' : 'bg-pink-50 text-pink-700' }}">
                                <i class="ph {{ $eleve->sexe === 'M' ? 'ph-mars' : 'ph-venus' }}"></i>
                                {{ $eleve->sexe === 'M' ? 'Masculin' : 'Féminin' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{
                                $eleve->statut === 'actif' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' :
                                ($eleve->statut === 'inactif' ? 'bg-slate-100 text-slate-700 ring-1 ring-slate-200' : 'bg-red-50 text-red-700 ring-1 ring-red-200')
                            }}">
                                <span class="w-1.5 h-1.5 rounded-full {{
                                    $eleve->statut === 'actif' ? 'bg-emerald-500' :
                                    ($eleve->statut === 'inactif' ? 'bg-slate-400' : 'bg-red-500')
                                }}"></span>
                                {{ ucfirst($eleve->statut) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('eleves.show', $eleve->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-primary-600 hover:bg-primary-50 transition-colors" title="Voir">
                                    <i class="ph ph-eye text-lg"></i>
                                </a>
                                <a href="{{ route('eleves.edit', $eleve->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Modifier">
                                    <i class="ph ph-pencil-simple text-lg"></i>
                                </a>
                                <form method="POST" action="{{ route('eleves.destroy', $eleve->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet élève ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Supprimer">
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
