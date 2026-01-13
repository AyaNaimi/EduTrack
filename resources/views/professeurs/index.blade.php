@extends('layouts.dashboard')

@section('title', 'Professeurs - EduTrack')

@section('page-title')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-500
                flex items-center justify-center shadow-lg shadow-blue-500/30
                ring-1 ring-white/40">
        <i class="ph ph-chalkboard-teacher text-white text-xl"></i>
    </div>
    <span class="font-semibold text-white font-jakarta">Gestion des Professeurs</span>
</div>
@endsection

@section('content')
<div class="space-y-6 animate-on-scroll">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <p class="text-slate-400">Gérez votre équipe pédagogique</p>
        </div>
        <a href="{{ route('professeurs.create') }}"
           class="group flex items-center gap-2 btn-primary px-5 py-2.5 rounded-xl font-medium transition-all duration-200 hover-glow">
            <svg class="w-5 h-5 group-hover:scale-110 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Ajouter un Professeur
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 animate-on-scroll">
        <div class="glass-panel rounded-xl p-5 shadow-sm border border-white/5 hover:shadow-md transition-all hover-lift stats-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-400">Total Professeurs</p>
                    <p class="text-3xl font-bold text-white mt-1 gradient-text" data-count="{{ $professeurs->total() }}">0</p>
                </div>
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center">
                    <i class="ph ph-chalkboard-teacher text-2xl text-blue-400"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs">
                <span class="text-emerald-400 flex items-center gap-1">
                    <i class="ph ph-trend-up"></i>
                    +5%
                </span>
                <span class="text-slate-500 ml-2">cette année</span>
            </div>
        </div>

        <div class="glass-panel rounded-xl p-5 shadow-sm border border-white/5 hover:shadow-md transition-all hover-lift stats-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-400">Matières</p>
                    <p class="text-3xl font-bold text-white mt-1 gradient-text">{{ \App\Models\Matiere::count() }}</p>
                </div>
                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                    <i class="ph ph-book-open text-2xl text-emerald-400"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs">
                <span class="text-slate-400">enseignées</span>
            </div>
        </div>

        <div class="glass-panel rounded-xl p-5 shadow-sm border border-white/5 hover:shadow-md transition-all hover-lift stats-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-400">Classes</p>
                    <p class="text-3xl font-bold text-white mt-1 gradient-text">{{ \App\Models\Classe::count() }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center">
                    <i class="ph ph-buildings text-2xl text-purple-400"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs">
                <span class="text-slate-400">actives</span>
            </div>
        </div>

        <div class="glass-panel rounded-xl p-5 shadow-sm border border-white/5 hover:shadow-md transition-all hover-lift stats-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-400">Élèves</p>
                    <p class="text-3xl font-bold text-white mt-1 gradient-text">{{ \App\Models\Eleve::count() }}</p>
                </div>
                <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center">
                    <i class="ph ph-users-three text-2xl text-cyan-400"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs">
                <span class="text-slate-400">inscrits</span>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="glass-panel rounded-xl border border-green-500/20 p-4 flex items-center gap-3 animate-on-scroll bg-green-500/10">
            <div class="w-10 h-10 rounded-xl bg-green-500/20 flex items-center justify-center">
                <i class="ph ph-check-circle text-xl text-green-400"></i>
            </div>
            <div class="flex-1">
                <p class="text-green-300 font-medium">{{ session('success') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-300">
                <i class="ph ph-x text-xl"></i>
            </button>
        </div>
    @endif

    <!-- Table Card -->
    <div class="glass-panel rounded-2xl shadow-sm border border-white/5 overflow-hidden animate-on-scroll">
        <div class="p-6 border-b border-white/5 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-white font-jakarta">Liste des Professeurs</h3>
                <p class="text-sm text-slate-400 mt-1">{{ $professeurs->total() }} professeur(s)</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="relative">
                    <input type="search" placeholder="Rechercher..." class="w-64 pl-10 pr-4 py-2 rounded-xl border-0 bg-white/5 text-sm text-white placeholder-slate-500 ring-1 ring-white/10 focus:ring-2 focus:ring-blue-500 transition-all">
                    <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-500"></i>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-white/5 border-b border-white/5">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i class="ph ph-user"></i>
                                Nom Complet
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i class="ph ph-book"></i>
                                Matière
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i class="ph ph-envelope"></i>
                                Email
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i class="ph ph-phone"></i>
                                Téléphone
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i class="ph ph-graduation-cap"></i>
                                Spécialité
                            </div>
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($professeurs as $professeur)
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500/20 to-cyan-500/20 rounded-xl flex items-center justify-center border border-blue-500/30">
                                        <span class="text-blue-400 font-semibold text-sm">{{ strtoupper(substr($professeur->user->name ?? 'U', 0, 2)) }}</span>
                                    </div>
                                    <span class="font-semibold text-white">{{ $professeur->user->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ $professeur->matiere_principale ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ $professeur->user->email ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ $professeur->user->telephone ?? $professeur->telephone_bureau ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($professeur->matieres->first())
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                        <i class="ph ph-graduation-cap"></i>
                                        {{ $professeur->matieres->first()->libelle }}
                                    </span>
                                @else
                                    <span class="text-slate-500 text-sm">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('professeurs.show', $professeur) }}"
                                       class="p-2 text-slate-400 hover:text-blue-400 hover:bg-blue-500/10 rounded-lg transition-colors"
                                       data-tooltip="Voir détails">
                                        <i class="ph ph-eye text-lg"></i>
                                    </a>
                                    <a href="{{ route('professeurs.edit', $professeur) }}"
                                       class="p-2 text-slate-400 hover:text-amber-400 hover:bg-amber-500/10 rounded-lg transition-colors"
                                       data-tooltip="Modifier">
                                        <i class="ph ph-pencil-simple text-lg"></i>
                                    </a>
                                    <form action="{{ route('professeurs.destroy', $professeur) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce professeur ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-2 text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors"
                                                data-tooltip="Supprimer">
                                            <i class="ph ph-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center mb-4">
                                        <i class="ph ph-chalkboard-teacher text-3xl text-slate-500"></i>
                                    </div>
                                    <p class="text-slate-400 text-lg font-medium">Aucun professeur trouvé</p>
                                    <p class="text-slate-500 text-sm mt-1">Ajoutez votre premier professeur</p>
                                    <a href="{{ route('professeurs.create') }}" class="mt-4 btn-primary px-4 py-2 rounded-xl text-sm">
                                        Ajouter un professeur
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($professeurs->hasPages())
            <div class="px-6 py-4 border-t border-white/5">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-slate-400">
                        Affichage de {{ $professeurs->firstItem() }} à {{ $professeurs->lastItem() }} sur {{ $professeurs->total() }} résultats
                    </div>
                    <div class="flex gap-2">
                        {{ $professeurs->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@include('js.dashboard-enhancements')
@endpush