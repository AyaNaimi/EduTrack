@extends('layouts.role-based')

@section('title', 'Tableau de bord Administrateur - EduTrack')

@section('page-title')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center shadow-lg">
        <i class="ph ph-shield-check text-white text-lg"></i>
    </div>
    Tableau de bord Administrateur
</div>
@endsection

@section('page-description')
Gestion complète de l'établissement scolaire
@endsection

@section('actions')
<a href="{{ route('eleves.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-lg transition-colors">
    <i class="ph ph-user-plus"></i>
    Nouvel Élève
</a>
<a href="{{ route('professeurs.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-xl shadow-lg transition-colors">
    <i class="ph ph-chalkboard-teacher"></i>
    Nouveau Professeur
</a>
@endsection

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-blue-500 to-purple-600 rounded-2xl p-8 mb-8 text-white">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-2xl"></div>
    <div class="relative z-10">
        <h2 class="text-2xl font-bold mb-3">Bienvenue Administrateur !</h2>
        <p class="text-blue-100 mb-6">Gérez facilement votre établissement scolaire</p>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('eleves.create') }}" class="inline-flex items-center px-6 py-3 bg-white/20 hover:bg-white/30 rounded-xl backdrop-blur-sm transition-all text-sm font-bold uppercase tracking-widest">
                <i class="ph ph-user-plus mr-2"></i>
                Ajouter Élève
            </a>
            <a href="{{ route('professeurs.create') }}" class="inline-flex items-center px-6 py-3 bg-white/20 hover:bg-white/30 rounded-xl backdrop-blur-sm transition-all text-sm font-bold uppercase tracking-widest">
                <i class="ph ph-chalkboard-teacher mr-2"></i>
                Ajouter Professeur
            </a>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <a href="{{ route('eleves.index') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Élèves</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['eleves'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                <i class="ph ph-users text-blue-600 text-lg"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('professeurs.index') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Professeurs</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['professeurs'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors">
                <i class="ph ph-chalkboard-teacher text-green-600 text-lg"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('classes.index') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Classes</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['classes'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                <i class="ph ph-building text-purple-600 text-lg"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('evaluations.index') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Évaluations</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['evaluations'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center group-hover:bg-orange-200 transition-colors">
                <i class="ph ph-clipboard-text text-orange-600 text-lg"></i>
            </div>
        </div>
    </a>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Recent Activity -->
    <div class="lg:col-span-2 bg-white rounded-xl p-6 shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Activités Récentes</h3>
        <div class="space-y-3">
            @if($recentEvaluations->count() > 0)
                @foreach($recentEvaluations as $eval)
                    <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="ph ph-clipboard-text text-blue-600"></i>
                            </div>
                            <div>
                                <h5 class="font-medium text-gray-900">{{ $eval->titre }}</h5>
                                <p class="text-sm text-gray-600">{{ $eval->matiere->nom ?? 'N/A' }} • {{ $eval->classe->nom ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">{{ $eval->date_evaluation->format('d/m/Y') }}</p>
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">{{ $eval->date_evaluation->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-gray-500 text-center py-4">Aucune activité récente</p>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions Rapides</h3>
        <div class="space-y-3">
            <a href="{{ route('bulletins.generate.form') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="ph ph-file-text text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Générer Bulletins</p>
                        <p class="text-sm text-gray-600">Créer les bulletins scolaires</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('absences.index') }}" class="block p-4 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center">
                        <i class="ph ph-calendar-x text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Gérer Absences</p>
                        <p class="text-sm text-gray-600">Suivi des absences</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('documents.index') }}" class="block p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                        <i class="ph ph-folder text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Documents</p>
                        <p class="text-sm text-gray-600">Gestion des documents</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Navigation Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <a href="{{ route('bulletins.index') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-all text-center group">
        <div class="w-16 h-16 bg-blue-100 rounded-2xl mx-auto mb-4 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
            <i class="ph ph-file-text text-blue-600 text-2xl"></i>
        </div>
        <h5 class="text-lg font-semibold text-gray-900 mb-2">Bulletins</h5>
        <p class="text-sm text-gray-600">Consulter & générer</p>
    </a>
    
    <a href="{{ route('annees-scolaires.index') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-all text-center group">
        <div class="w-16 h-16 bg-purple-100 rounded-2xl mx-auto mb-4 flex items-center justify-center group-hover:bg-purple-200 transition-colors">
            <i class="ph ph-calendar text-purple-600 text-2xl"></i>
        </div>
        <h5 class="text-lg font-semibold text-gray-900 mb-2">Années Scolaires</h5>
        <p class="text-sm text-gray-600">Gestion des années</p>
    </a>
    
    <a href="{{ route('matieres.index') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-all text-center group">
        <div class="w-16 h-16 bg-green-100 rounded-2xl mx-auto mb-4 flex items-center justify-center group-hover:bg-green-200 transition-colors">
            <i class="ph ph-book text-green-600 text-2xl"></i>
        </div>
        <h5 class="text-lg font-semibold text-gray-900 mb-2">Matières</h5>
        <p class="text-sm text-gray-600">Gestion complète</p>
    </a>
    
    <a href="{{ route('documents.index') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-all text-center group">
        <div class="w-16 h-16 bg-orange-100 rounded-2xl mx-auto mb-4 flex items-center justify-center group-hover:bg-orange-200 transition-colors">
            <i class="ph ph-folder text-orange-600 text-2xl"></i>
        </div>
        <h5 class="text-lg font-semibold text-gray-900 mb-2">Documents</h5>
        <p class="text-sm text-gray-600">Fichiers & ressources</p>
    </a>
</div>
@endsection