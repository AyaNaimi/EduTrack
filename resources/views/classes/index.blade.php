@extends('layouts.dashboard')

@section('title', 'Classes - EduTrack')

@section('page-title')
<div class="flex items-center gap-4">
    <div class="relative">
        <div class="absolute inset-0 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl blur-xl opacity-30 animate-pulse"></div>
        <div class="relative w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center shadow-2xl shadow-purple-500/50 ring-2 ring-white/20 backdrop-blur-sm transform hover:scale-110 transition-transform duration-300">
            <i class="ph-fill ph-buildings text-white text-2xl"></i>
        </div>
    </div>
    <div>
        <h1 class="text-3xl font-black tracking-tight" style="color: var(--text-primary);">Gestion des Classes</h1>
        <p class="text-sm font-medium mt-1" style="color: var(--text-tertiary);">Organisez et gérez toutes vos classes efficacement</p>
    </div>
</div>
@endsection

@section('content')
<div class="space-y-8 animate-on-scroll">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-end items-start sm:items-center gap-4">
        <div class="flex items-center gap-3">
            <button class="group relative px-4 py-2.5 rounded-xl font-semibold text-sm transition-all duration-300 overflow-hidden" style="background: var(--bg-tertiary); color: var(--text-primary); border: 1px solid var(--border-primary);">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/0 via-blue-600/10 to-blue-600/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                <div class="relative flex items-center gap-2">
                    <i class="ph ph-funnel-simple text-lg"></i>
                    <span>Filtrer</span>
                </div>
            </button>
            
            <a href="{{ route('classes.create') }}"
               class="group relative px-6 py-2.5 rounded-xl font-bold text-sm text-white overflow-hidden shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98]">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-blue-500 to-cyan-500 transition-all duration-300 group-hover:scale-105"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-400 via-cyan-400 to-blue-400 opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-xl"></div>
                <div class="relative flex items-center gap-2">
                    <i class="ph ph-plus-circle text-lg group-hover:rotate-90 transition-transform duration-300"></i>
                    <span>Nouvelle Classe</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Stats Cards with Advanced Styling -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="group relative overflow-hidden rounded-2xl transition-all duration-500 hover:scale-[1.02]" style="background: var(--bg-card); border: 1px solid var(--border-primary);">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-purple-500/5 to-pink-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            
            <div class="relative p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-muted); letter-spacing: 0.1em;">Total Classes</p>
                        <div class="flex items-baseline gap-2">
                            <p class="text-4xl font-black tracking-tight bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent" data-count="{{ $classes->total() }}">0</p>
                            <span class="text-sm font-semibold" style="color: var(--text-tertiary);">classes</span>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-0 bg-purple-500/20 rounded-xl blur-md"></div>
                        <div class="relative w-12 h-12 rounded-xl bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30 flex items-center justify-center backdrop-blur-sm border border-purple-200/50 dark:border-purple-700/30">
                            <i class="ph-fill ph-buildings text-xl text-purple-600 dark:text-purple-400"></i>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 pt-3 border-t" style="border-color: var(--border-secondary);">
                    <div class="flex items-center gap-1.5 px-2 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                        <i class="ph-fill ph-trend-up"></i>
                        <span>+8%</span>
                    </div>
                    <span class="text-xs font-medium" style="color: var(--text-muted);">vs année dernière</span>
                </div>
            </div>
            
            <div class="absolute bottom-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500/10 to-transparent rounded-tl-full transform translate-x-16 translate-y-16 group-hover:translate-x-12 group-hover:translate-y-12 transition-transform duration-500"></div>
        </div>

        <!-- Card 2 -->
        <div class="group relative overflow-hidden rounded-2xl transition-all duration-500 hover:scale-[1.02]" style="background: var(--bg-card); border: 1px solid var(--border-primary);">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 via-cyan-500 to-blue-500 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-cyan-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            
            <div class="relative p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-muted); letter-spacing: 0.1em;">Élèves Total</p>
                        <div class="flex items-baseline gap-2">
                            <p class="text-4xl font-black tracking-tight bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent" data-count="{{ \App\Models\Eleve::count() }}">0</p>
                            <span class="text-sm font-semibold" style="color: var(--text-tertiary);">élèves</span>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-0 bg-blue-500/20 rounded-xl blur-md"></div>
                        <div class="relative w-12 h-12 rounded-xl bg-gradient-to-br from-blue-100 to-cyan-100 dark:from-blue-900/30 dark:to-cyan-900/30 flex items-center justify-center backdrop-blur-sm border border-blue-200/50 dark:border-blue-700/30">
                            <i class="ph-fill ph-users-three text-xl text-blue-600 dark:text-blue-400"></i>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 pt-3 border-t" style="border-color: var(--border-secondary);">
                    <div class="px-2 py-1 rounded-full text-xs font-bold bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                        Tous niveaux
                    </div>
                </div>
            </div>
            
            <div class="absolute bottom-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/10 to-transparent rounded-tl-full transform translate-x-16 translate-y-16 group-hover:translate-x-12 group-hover:translate-y-12 transition-transform duration-500"></div>
        </div>

        <!-- Card 3 -->
        <div class="group relative overflow-hidden rounded-2xl transition-all duration-500 hover:scale-[1.02]" style="background: var(--bg-card); border: 1px solid var(--border-primary);">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 via-orange-500 to-amber-500 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 to-orange-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            
            <div class="relative p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-muted); letter-spacing: 0.1em;">Capacité Moy.</p>
                        <div class="flex items-baseline gap-2">
                            <p class="text-4xl font-black tracking-tight bg-gradient-to-r from-amber-600 to-orange-600 bg-clip-text text-transparent">{{ number_format($classes->avg('capacite'), 0) }}</p>
                            <span class="text-sm font-semibold" style="color: var(--text-tertiary);">/classe</span>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-0 bg-amber-500/20 rounded-xl blur-md"></div>
                        <div class="relative w-12 h-12 rounded-xl bg-gradient-to-br from-amber-100 to-orange-100 dark:from-amber-900/30 dark:to-orange-900/30 flex items-center justify-center backdrop-blur-sm border border-amber-200/50 dark:border-amber-700/30">
                            <i class="ph-fill ph-chair text-xl text-amber-600 dark:text-amber-400"></i>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 pt-3 border-t" style="border-color: var(--border-secondary);">
                    <div class="px-2 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                        Optimal
                    </div>
                </div>
            </div>
            
            <div class="absolute bottom-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-500/10 to-transparent rounded-tl-full transform translate-x-16 translate-y-16 group-hover:translate-x-12 group-hover:translate-y-12 transition-transform duration-500"></div>
        </div>

        <!-- Card 4 -->
        <div class="group relative overflow-hidden rounded-2xl transition-all duration-500 hover:scale-[1.02]" style="background: var(--bg-card); border: 1px solid var(--border-primary);">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-cyan-500 via-teal-500 to-cyan-500 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/5 to-teal-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            
            <div class="relative p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-muted); letter-spacing: 0.1em;">Spécialités</p>
                        <div class="flex items-baseline gap-2">
                            <p class="text-4xl font-black tracking-tight bg-gradient-to-r from-cyan-600 to-teal-600 bg-clip-text text-transparent">{{ \App\Models\Specialite::count() }}</p>
                            <span class="text-sm font-semibold" style="color: var(--text-tertiary);">filières</span>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-0 bg-cyan-500/20 rounded-xl blur-md"></div>
                        <div class="relative w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-100 to-teal-100 dark:from-cyan-900/30 dark:to-teal-900/30 flex items-center justify-center backdrop-blur-sm border border-cyan-200/50 dark:border-cyan-700/30">
                            <i class="ph-fill ph-graduation-cap text-xl text-cyan-600 dark:text-cyan-400"></i>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 pt-3 border-t" style="border-color: var(--border-secondary);">
                    <div class="px-2 py-1 rounded-full text-xs font-bold bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20">
                        Actives
                    </div>
                </div>
            </div>
            
            <div class="absolute bottom-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-500/10 to-transparent rounded-tl-full transform translate-x-16 translate-y-16 group-hover:translate-x-12 group-hover:translate-y-12 transition-transform duration-500"></div>
        </div>
    </div>

    <!-- Success Message with Advanced Styling -->
    @if(session('success'))
        <div class="relative overflow-hidden rounded-2xl border border-emerald-200/50 dark:border-emerald-800/30 bg-gradient-to-r from-emerald-50 to-green-50 dark:from-emerald-950/50 dark:to-green-950/50 shadow-lg shadow-emerald-500/10" x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/5 via-green-500/5 to-emerald-500/5 animate-pulse"></div>
            <div class="relative p-4 flex items-center gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-green-500 flex items-center justify-center shadow-lg shadow-emerald-500/30">
                        <i class="ph-fill ph-check-circle text-white text-2xl"></i>
                    </div>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-bold text-emerald-900 dark:text-emerald-100">Succès !</p>
                    <p class="text-sm font-medium text-emerald-700 dark:text-emerald-300 mt-0.5">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="flex-shrink-0 p-2 rounded-lg hover:bg-emerald-200/50 dark:hover:bg-emerald-800/30 text-emerald-600 dark:text-emerald-400 transition-colors">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Table Card with Ultra Advanced Styling -->
    <div class="relative overflow-hidden rounded-2xl" style="background: var(--bg-card); border: 1px solid var(--border-primary);">
        <!-- Header with Gradient Border -->
        <div class="relative p-6 border-b" style="border-color: var(--border-primary);">
            <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-blue-500 to-transparent"></div>
            
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-black tracking-tight" style="color: var(--text-primary);">Liste des Classes</h3>
                    <p class="text-sm font-medium mt-1" style="color: var(--text-tertiary);">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                            {{ $classes->total() }} classe(s) active(s)
                        </span>
                    </p>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <input type="search" placeholder="Rechercher..." 
                               class="w-full sm:w-64 pl-10 pr-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-300 focus:ring-2 focus:ring-blue-500/50 focus:scale-[1.02]" 
                               style="background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-primary);">
                        <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-lg" style="color: var(--text-muted);"></i>
                    </div>
                    
                    <button class="p-2.5 rounded-xl transition-all duration-300 hover:scale-110 active:scale-95" style="background: var(--input-bg); border: 1px solid var(--border-primary);" data-tooltip="Filtres avancés">
                        <i class="ph ph-sliders-horizontal text-lg" style="color: var(--text-tertiary);"></i>
                    </button>
                    
                    <button class="p-2.5 rounded-xl transition-all duration-300 hover:scale-110 active:scale-95" style="background: var(--input-bg); border: 1px solid var(--border-primary);" data-tooltip="Exporter">
                        <i class="ph ph-download-simple text-lg" style="color: var(--text-tertiary);"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Enhanced Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr style="background: var(--bg-tertiary); border-bottom: 2px solid var(--border-primary);">
                        <th class="px-6 py-4 text-left">
                            <div class="flex items-center gap-2">
                                <i class="ph-fill ph-identification-card text-base" style="color: var(--text-muted);"></i>
                                <span class="text-xs font-black uppercase tracking-widest" style="color: var(--text-tertiary); letter-spacing: 0.1em;">Libellé</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left">
                            <div class="flex items-center gap-2">
                                <i class="ph-fill ph-tag text-base" style="color: var(--text-muted);"></i>
                                <span class="text-xs font-black uppercase tracking-widest" style="color: var(--text-tertiary); letter-spacing: 0.1em;">Nom</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left">
                            <div class="flex items-center gap-2">
                                <i class="ph-fill ph-graduation-cap text-base" style="color: var(--text-muted);"></i>
                                <span class="text-xs font-black uppercase tracking-widest" style="color: var(--text-tertiary); letter-spacing: 0.1em;">Spécialité</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left">
                            <div class="flex items-center gap-2">
                                <i class="ph-fill ph-users text-base" style="color: var(--text-muted);"></i>
                                <span class="text-xs font-black uppercase tracking-widest" style="color: var(--text-tertiary); letter-spacing: 0.1em;">Capacité</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left">
                            <div class="flex items-center gap-2">
                                <i class="ph-fill ph-door text-base" style="color: var(--text-muted);"></i>
                                <span class="text-xs font-black uppercase tracking-widest" style="color: var(--text-tertiary); letter-spacing: 0.1em;">Salle</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-right">
                            <span class="text-xs font-black uppercase tracking-widest" style="color: var(--text-tertiary); letter-spacing: 0.1em;">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $classe)
                        <tr class="group transition-all duration-300 hover:bg-gradient-to-r hover:from-blue-500/5 hover:to-transparent" style="border-bottom: 1px solid var(--border-secondary);">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <div class="absolute inset-0 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl blur-sm opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                                        <div class="relative w-11 h-11 rounded-xl bg-gradient-to-br from-purple-500/10 to-pink-500/10 flex items-center justify-center border border-purple-500/20 backdrop-blur-sm group-hover:scale-110 transition-transform duration-300">
                                            <span class="text-sm font-black bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">{{ substr($classe->libelle, 0, 2) }}</span>
                                        </div>
                                    </div>
                                    <span class="text-sm font-bold group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors" style="color: var(--text-primary);">{{ $classe->libelle }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold" style="color: var(--text-secondary);">{{ $classe->nom }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($classe->specialite)
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-cyan-500/10 to-teal-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 shadow-sm hover:shadow-md transition-shadow">
                                        <i class="ph-fill ph-graduation-cap"></i>
                                        {{ $classe->specialite->nom }}
                                    </span>
                                @else
                                    <span class="text-sm font-medium" style="color: var(--text-muted);">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center gap-3">
                                        <div class="flex-1 h-2 bg-gradient-to-r from-gray-200 to-gray-100 dark:from-gray-700 dark:to-gray-800 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full transition-all duration-500 shadow-sm" style="width: {{ min(100, ($classe->eleves_count ?? 0) / max($classe->capacite, 1) * 100) }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold tabular-nums whitespace-nowrap" style="color: var(--text-secondary);">{{ $classe->eleves_count ?? 0 }}/{{ $classe->capacite }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($classe->salle)
                                    <div class="inline-flex items-center gap-2 text-sm font-semibold" style="color: var(--text-secondary);">
                                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                                        {{ $classe->salle }}
                                    </div>
                                @else
                                    <span class="text-sm font-medium" style="color: var(--text-muted);">Non assignée</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <button class="p-2 rounded-lg hover:bg-blue-500/10 text-blue-600 dark:text-blue-400 transition-all duration-200 hover:scale-110 active:scale-95" data-tooltip="Voir détails">
                                        <i class="ph-fill ph-eye text-lg"></i>
                                    </button>
                                    <a href="{{ route('classes.edit', ['class' => $classe->id]) }}"
                                       class="p-2 rounded-lg hover:bg-amber-500/10 text-amber-600 dark:text-amber-400 transition-all duration-200 hover:scale-110 active:scale-95" data-tooltip="Modifier">
                                        <i class="ph-fill ph-pencil-simple text-lg"></i>
                                    </a>
                                    <form method="POST" action="{{ route('classes.destroy', ['class' => $classe->id]) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette classe ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-2 rounded-lg hover:bg-red-500/10 text-red-600 dark:text-red-400 transition-all duration-200 hover:scale-110 active:scale-95" data-tooltip="Supprimer">
                                            <i class="ph-fill ph-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center gap-4">
                                    <div class="relative">
                                        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-3xl blur-2xl"></div>
                                        <div class="relative w-24 h-24 rounded-2xl bg-gradient-to-br from-blue-500/10 to-purple-500/10 flex items-center justify-center border border-blue-500/20">
                                            <i class="ph-fill ph-buildings text-5xl" style="color: var(--text-muted);"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-lg font-bold mb-1" style="color: var(--text-primary);">Aucune classe trouvée</p>
                                        <p class="text-sm font-medium" style="color: var(--text-tertiary);">Commencez par créer votre première classe</p>
                                    </div>
                                    <a href="{{ route('classes.create') }}" class="mt-2 px-6 py-2.5 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 transition-all duration-300 transform hover:scale-105">
                                        Créer une classe
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Enhanced Pagination -->
        @if($classes->hasPages())
            <div class="p-6 border-t" style="border-color: var(--border-primary); background: var(--bg-tertiary);">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-sm font-medium" style="color: var(--text-tertiary);">
                        Affichage de <span class="font-bold" style="color: var(--text-primary);">{{ $classes->firstItem() }}</span> à 
                        <span class="font-bold" style="color: var(--text-primary);">{{ $classes->lastItem() }}</span> sur 
                        <span class="font-bold" style="color: var(--text-primary);">{{ $classes->total() }}</span> résultats
                    </div>
                    <div class="flex gap-2">
                        {{ $classes->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
@include('css.enhanced-styles')
@endpush

@push('scripts')
@include('js.dashboard-enhancements')
@endpush