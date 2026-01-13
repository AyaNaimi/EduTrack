@extends('layouts.dashboard')

@section('title', 'Dashboard Secrétaire - EduTrack')

@section('page-title', 'Tableau de bord Secrétaire')
@section('page-description', 'Gestion administrative de l\'établissement')

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden rounded-[2.5rem] p-8 mb-8 text-white group">
    <div class="absolute inset-0 bg-gradient-to-r from-purple-600 via-purple-500 to-indigo-600 transition-all duration-500 group-hover:scale-105"></div>
    <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl mix-blend-overlay"></div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-2xl mix-blend-overlay"></div>
    <div class="relative z-10">
        <h2 class="text-2xl font-bold mb-3">Bienvenue, {{ auth()->user()->prenom ?? auth()->user()->name }} !</h2>
        <p class="text-purple-100 mb-6 font-medium">Gestion administrative de l'établissement</p>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('eleves.create') }}" class="inline-flex items-center px-6 py-3 bg-white/20 hover:bg-white/30 rounded-xl backdrop-blur-sm transition-all text-sm font-bold uppercase tracking-widest border border-white/10 hover:-translate-y-0.5 shadow-lg">
                <i class="ph ph-user-plus mr-2"></i> Inscrire un Élève
            </a>
            <a href="{{ route('professeurs.create') }}" class="inline-flex items-center px-6 py-3 bg-white/20 hover:bg-white/30 rounded-xl backdrop-blur-sm transition-all text-sm font-bold uppercase tracking-widest border border-white/10 hover:-translate-y-0.5 shadow-lg">
                <i class="ph ph-chalkboard-teacher mr-2"></i> Ajouter Professeur
            </a>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
    <div class="glass-panel p-6 rounded-[2rem] border border-slate-200 dark:border-white/5 hover-lift transition-all">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Élèves Inscrits</p>
                <h4 class="text-3xl font-bold text-slate-900 dark:text-white mt-2">{{ $stats['eleves'] ?? 0 }}</h4>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-primary-100 dark:bg-primary-500/20 flex items-center justify-center text-primary-600 dark:text-primary-400">
                <i class="ph ph-student text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="glass-panel p-6 rounded-[2rem] border border-slate-200 dark:border-white/5 hover-lift transition-all">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Professeurs</p>
                <h4 class="text-3xl font-bold text-slate-900 dark:text-white mt-2">{{ $stats['professeurs'] ?? 0 }}</h4>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                <i class="ph ph-chalkboard-teacher text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="glass-panel p-6 rounded-[2rem] border border-slate-200 dark:border-white/5 hover-lift transition-all">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Classes</p>
                <h4 class="text-3xl font-bold text-slate-900 dark:text-white mt-2">{{ $stats['classes'] ?? 0 }}</h4>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-purple-100 dark:bg-purple-500/20 flex items-center justify-center text-purple-600 dark:text-purple-400">
                <i class="ph ph-users-three text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="glass-panel p-8 rounded-[2rem] border border-slate-200 dark:border-white/5">
    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
        <i class="ph ph-lightning text-amber-500"></i>
        Actions Rapides
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <a href="{{ route('eleves.index') }}" class="group flex flex-col items-center p-6 rounded-2xl bg-slate-50 dark:bg-white/5 border border-transparent hover:border-primary-500/30 hover:bg-slate-100 dark:hover:bg-white/10 transition-all hover:-translate-y-1">
            <div class="w-16 h-16 bg-primary-100 dark:bg-primary-500/20 rounded-2xl flex items-center justify-center text-primary-600 dark:text-primary-400 group-hover:scale-110 transition-transform mb-4">
                <i class="ph ph-users text-3xl"></i>
            </div>
            <span class="text-sm font-bold text-slate-700 dark:text-slate-200 group-hover:text-primary-500 transition-colors">Gérer Élèves</span>
        </a>
        
        <a href="{{ route('professeurs.index') }}" class="group flex flex-col items-center p-6 rounded-2xl bg-slate-50 dark:bg-white/5 border border-transparent hover:border-emerald-500/30 hover:bg-slate-100 dark:hover:bg-white/10 transition-all hover:-translate-y-1">
            <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-500/20 rounded-2xl flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform mb-4">
                <i class="ph ph-chalkboard-teacher text-3xl"></i>
            </div>
            <span class="text-sm font-bold text-slate-700 dark:text-slate-200 group-hover:text-emerald-500 transition-colors">Professeurs</span>
        </a>
        
        <a href="{{ route('classes.index') }}" class="group flex flex-col items-center p-6 rounded-2xl bg-slate-50 dark:bg-white/5 border border-transparent hover:border-purple-500/30 hover:bg-slate-100 dark:hover:bg-white/10 transition-all hover:-translate-y-1">
            <div class="w-16 h-16 bg-purple-100 dark:bg-purple-500/20 rounded-2xl flex items-center justify-center text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform mb-4">
                <i class="ph ph-door text-3xl"></i>
            </div>
            <span class="text-sm font-bold text-slate-700 dark:text-slate-200 group-hover:text-purple-500 transition-colors">Classes</span>
        </a>
        
        <a href="{{ route('absences.index') }}" class="group flex flex-col items-center p-6 rounded-2xl bg-slate-50 dark:bg-white/5 border border-transparent hover:border-red-500/30 hover:bg-slate-100 dark:hover:bg-white/10 transition-all hover:-translate-y-1">
            <div class="w-16 h-16 bg-red-100 dark:bg-red-500/20 rounded-2xl flex items-center justify-center text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform mb-4">
                <i class="ph ph-x-circle text-3xl"></i>
            </div>
            <span class="text-sm font-bold text-slate-700 dark:text-slate-200 group-hover:text-red-500 transition-colors">Absences</span>
        </a>
    </div>
</div>
@endsection
