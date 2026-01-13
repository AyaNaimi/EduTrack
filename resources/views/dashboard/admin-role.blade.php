@extends('layouts.dashboard')

@section('title', 'Tableau de bord Administrateur - EduTrack')

@section('page-title', 'Tableau de bord Administrateur')
@section('page-description', 'Gestion complète de l\'établissement scolaire')

@section('actions')
<a href="{{ route('eleves.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl shadow-lg transition-colors">
    <i class="ph ph-user-plus"></i>
    Nouvel Élève
</a>
<a href="{{ route('professeurs.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-lg transition-colors">
    <i class="ph ph-chalkboard-teacher"></i>
    Nouveau Professeur
</a>
@endsection

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden rounded-[2.5rem] p-8 mb-8 text-white group">
    <div class="absolute inset-0 bg-gradient-to-r from-primary-600 via-primary-500 to-indigo-600 transition-all duration-500 group-hover:scale-105"></div>
    <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl mix-blend-overlay"></div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-2xl mix-blend-overlay"></div>
    <div class="relative z-10">
        <h2 class="text-2xl font-bold mb-3">Bienvenue Administrateur !</h2>
        <p class="text-blue-100 mb-6">Gérez facilement votre établissement scolaire</p>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('eleves.create') }}" class="inline-flex items-center px-6 py-3 bg-white/20 hover:bg-white/30 rounded-xl backdrop-blur-sm transition-all text-sm font-bold uppercase tracking-widest border border-white/10 hover:-translate-y-0.5 shadow-lg">
                <i class="ph ph-user-plus mr-2"></i>
                Ajouter Élève
            </a>
            <a href="{{ route('professeurs.create') }}" class="inline-flex items-center px-6 py-3 bg-white/20 hover:bg-white/30 rounded-xl backdrop-blur-sm transition-all text-sm font-bold uppercase tracking-widest border border-white/10 hover:-translate-y-0.5 shadow-lg">
                <i class="ph ph-chalkboard-teacher mr-2"></i>
                Ajouter Professeur
            </a>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <a href="{{ route('eleves.index') }}" class="glass-panel p-6 rounded-[2rem] hover-lift group border border-slate-200 dark:border-white/5 transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Élèves</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $stats['eleves'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-primary-100 dark:bg-primary-500/20 rounded-2xl flex items-center justify-center text-primary-600 dark:text-primary-400 group-hover:scale-110 transition-transform">
                <i class="ph ph-users text-2xl"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('professeurs.index') }}" class="glass-panel p-6 rounded-[2rem] hover-lift group border border-slate-200 dark:border-white/5 transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Professeurs</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $stats['professeurs'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-500/20 rounded-2xl flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform">
                <i class="ph ph-chalkboard-teacher text-2xl"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('classes.index') }}" class="glass-panel p-6 rounded-[2rem] hover-lift group border border-slate-200 dark:border-white/5 transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Classes</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $stats['classes'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-500/20 rounded-2xl flex items-center justify-center text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform">
                <i class="ph ph-buildings text-2xl"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('evaluations.index') }}" class="glass-panel p-6 rounded-[2rem] hover-lift group border border-slate-200 dark:border-white/5 transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Évaluations</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $stats['evaluations'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-500/20 rounded-2xl flex items-center justify-center text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform">
                <i class="ph ph-clipboard-text text-2xl"></i>
            </div>
        </div>
    </a>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Recent Activity -->
    <div class="lg:col-span-2 glass-panel p-6 rounded-[2rem] border border-slate-200 dark:border-white/5">
        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <i class="ph ph-clock-counter-clockwise text-primary-500"></i>
            Activités Récentes
        </h3>
        <div class="space-y-3">
            @if($recentEvaluations->count() > 0)
                @foreach($recentEvaluations as $eval)
                    <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50 dark:bg-white/5 hover:bg-slate-100 dark:hover:bg-white/10 transition-colors group">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-primary-100 dark:bg-primary-500/20 rounded-2xl flex items-center justify-center text-primary-600 dark:text-primary-400 group-hover:scale-105 transition-transform">
                                <i class="ph ph-clipboard-text text-xl"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-slate-900 dark:text-white">{{ $eval->titre }}</h5>
                                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">{{ $eval->matiere->nom ?? 'N/A' }} • {{ $eval->classe->nom ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ $eval->date_evaluation->format('d/m/Y') }}</p>
                            <span class="px-2 py-1 bg-primary-100 dark:bg-primary-500/20 text-primary-700 dark:text-primary-300 text-xs font-bold rounded-lg">{{ $eval->date_evaluation->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-slate-100 dark:bg-white/5 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="ph ph-coffee text-2xl text-slate-400"></i>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">Aucune activité récente</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glass-panel p-6 rounded-[2rem] border border-slate-200 dark:border-white/5 h-fit">
        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <i class="ph ph-lightning text-amber-500"></i>
            Actions Rapides
        </h3>
        <div class="space-y-3">
            <a href="{{ route('bulletins.generate.form') }}" class="group flex items-center gap-4 p-4 rounded-xl bg-slate-50 dark:bg-white/5 hover:bg-slate-100 dark:hover:bg-white/10 transition-all border border-transparent hover:border-primary-200 dark:hover:border-primary-500/30">
                <div class="w-10 h-10 bg-primary-100 dark:bg-primary-500/20 rounded-xl flex items-center justify-center text-primary-600 dark:text-primary-400 group-hover:scale-110 transition-transform">
                    <i class="ph ph-file-text text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-slate-900 dark:text-white text-sm">Générer Bulletins</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Créer les bulletins scolaires</p>
                </div>
                <i class="ph ph-caret-right ml-auto text-slate-400 group-hover:text-primary-500 transition-colors"></i>
            </a>

            <a href="{{ route('absences.index') }}" class="group flex items-center gap-4 p-4 rounded-xl bg-slate-50 dark:bg-white/5 hover:bg-slate-100 dark:hover:bg-white/10 transition-all border border-transparent hover:border-red-200 dark:hover:border-red-500/30">
                <div class="w-10 h-10 bg-red-100 dark:bg-red-500/20 rounded-xl flex items-center justify-center text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform">
                    <i class="ph ph-calendar-x text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-slate-900 dark:text-white text-sm">Gérer Absences</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Suivi des absences</p>
                </div>
                <i class="ph ph-caret-right ml-auto text-slate-400 group-hover:text-red-500 transition-colors"></i>
            </a>

            <a href="{{ route('documents.index') }}" class="group flex items-center gap-4 p-4 rounded-xl bg-slate-50 dark:bg-white/5 hover:bg-slate-100 dark:hover:bg-white/10 transition-all border border-transparent hover:border-emerald-200 dark:hover:border-emerald-500/30">
                <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-500/20 rounded-xl flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform">
                    <i class="ph ph-folder text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-slate-900 dark:text-white text-sm">Documents</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Gestion des documents</p>
                </div>
                <i class="ph ph-caret-right ml-auto text-slate-400 group-hover:text-emerald-500 transition-colors"></i>
            </a>
        </div>
    </div>
</div>

<!-- Navigation Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <a href="{{ route('bulletins.index') }}" class="glass-panel p-6 rounded-[2rem] border border-slate-200 dark:border-white/5 hover:bg-slate-50 dark:hover:bg-white/10 transition-all text-center group hover:-translate-y-1">
        <div class="w-16 h-16 bg-primary-100 dark:bg-primary-500/20 rounded-2xl mx-auto mb-4 flex items-center justify-center text-primary-600 dark:text-primary-400 group-hover:scale-110 transition-transform duration-300 shadow-lg group-hover:shadow-primary-500/20">
            <i class="ph ph-file-text text-3xl"></i>
        </div>
        <h5 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Bulletins</h5>
        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Consulter & générer</p>
    </a>
    
    <a href="{{ route('annees-scolaires.index') }}" class="glass-panel p-6 rounded-[2rem] border border-slate-200 dark:border-white/5 hover:bg-slate-50 dark:hover:bg-white/10 transition-all text-center group hover:-translate-y-1">
        <div class="w-16 h-16 bg-purple-100 dark:bg-purple-500/20 rounded-2xl mx-auto mb-4 flex items-center justify-center text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform duration-300 shadow-lg group-hover:shadow-purple-500/20">
            <i class="ph ph-calendar text-3xl"></i>
        </div>
        <h5 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Années Scolaires</h5>
        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Gestion des années</p>
    </a>
    
    <a href="{{ route('matieres.index') }}" class="glass-panel p-6 rounded-[2rem] border border-slate-200 dark:border-white/5 hover:bg-slate-50 dark:hover:bg-white/10 transition-all text-center group hover:-translate-y-1">
        <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-500/20 rounded-2xl mx-auto mb-4 flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-300 shadow-lg group-hover:shadow-emerald-500/20">
            <i class="ph ph-book text-3xl"></i>
        </div>
        <h5 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Matières</h5>
        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Gestion complète</p>
    </a>
    
    <a href="{{ route('documents.index') }}" class="glass-panel p-6 rounded-[2rem] border border-slate-200 dark:border-white/5 hover:bg-slate-50 dark:hover:bg-white/10 transition-all text-center group hover:-translate-y-1">
        <div class="w-16 h-16 bg-amber-100 dark:bg-amber-500/20 rounded-2xl mx-auto mb-4 flex items-center justify-center text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-300 shadow-lg group-hover:shadow-amber-500/20">
            <i class="ph ph-folder text-3xl"></i>
        </div>
        <h5 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Documents</h5>
        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Fichiers & ressources</p>
    </a>
</div>
@endsection