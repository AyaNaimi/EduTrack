@extends('layouts.dashboard')

@section('title', 'Dashboard Secrétaire - EduTrack')

@section('page-title')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-lg shadow-purple-500/30">
        <i class="ph ph-user-circle text-white text-xl"></i>
    </div>
    Dashboard Secrétaire
</div>
@endsection

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden bg-gradient-to-r from-purple-600 to-indigo-500 rounded-2xl p-6 mb-6 text-white">
    <div class="relative z-10">
        <h2 class="text-2xl font-bold mb-2">Bienvenue, {{ auth()->user()->name }} !</h2>
        <p class="text-white/80 mb-4">Gestion administrative de l'établissement</p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('eleves.create') }}" class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg backdrop-blur-sm transition-colors">
                <i class="ph ph-user-plus mr-2"></i> Inscrire un Élève
            </a>
            <a href="{{ route('professeurs.create') }}" class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg backdrop-blur-sm transition-colors">
                <i class="ph ph-chalkboard-teacher mr-2"></i> Ajouter un Professeur
            </a>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-slate-500 mb-1">Élèves Inscrits</p>
                <h4 class="text-3xl font-bold text-slate-900">{{ $stats['eleves'] ?? 0 }}</h4>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="ph ph-student text-blue-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-slate-500 mb-1">Professeurs</p>
                <h4 class="text-3xl font-bold text-slate-900">{{ $stats['professeurs'] ?? 0 }}</h4>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center">
                <i class="ph ph-chalkboard-teacher text-green-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-slate-500 mb-1">Classes</p>
                <h4 class="text-3xl font-bold text-slate-900">{{ $stats['classes'] ?? 0 }}</h4>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center">
                <i class="ph ph-users-three text-purple-500 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-4">Actions Rapides</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('eleves.index') }}" class="flex flex-col items-center p-4 rounded-xl border-2 border-slate-100 hover:border-primary-500 hover:bg-primary-50 transition-all">
            <i class="ph ph-users text-3xl text-primary-500 mb-2"></i>
            <span class="text-sm font-medium text-slate-700">Gérer Élèves</span>
        </a>
        <a href="{{ route('professeurs.index') }}" class="flex flex-col items-center p-4 rounded-xl border-2 border-slate-100 hover:border-green-500 hover:bg-green-50 transition-all">
            <i class="ph ph-chalkboard-teacher text-3xl text-green-500 mb-2"></i>
            <span class="text-sm font-medium text-slate-700">Professeurs</span>
        </a>
        <a href="{{ route('classes.index') }}" class="flex flex-col items-center p-4 rounded-xl border-2 border-slate-100 hover:border-purple-500 hover:bg-purple-50 transition-all">
            <i class="ph ph-door text-3xl text-purple-500 mb-2"></i>
            <span class="text-sm font-medium text-slate-700">Classes</span>
        </a>
        <a href="{{ route('absences.index') }}" class="flex flex-col items-center p-4 rounded-xl border-2 border-slate-100 hover:border-red-500 hover:bg-red-50 transition-all">
            <i class="ph ph-x-circle text-3xl text-red-500 mb-2"></i>
            <span class="text-sm font-medium text-slate-700">Absences</span>
        </a>
    </div>
</div>
@endsection
