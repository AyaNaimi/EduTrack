@extends('layouts.dashboard')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-description', 'Voici un aperçu de votre système de gestion scolaire')

@section('content')
<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-2xl p-6 text-white shadow-lg shadow-primary-500/20">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Bienvenue, {{ auth()->user()->name }} !</h2>
                <p class="mt-1 text-primary-100">Voici un aperçu de votre système de gestion scolaire</p>
            </div>
            <div class="hidden md:block">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm">
                    <i class="ph ph-graduation-cap text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Élèves -->
        <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-primary-100 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Élèves</p>
                    <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_eleves'] ?? 0 }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-100 text-primary-600 group-hover:bg-primary-500 group-hover:text-white transition-colors">
                    <i class="ph ph-users-three text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-emerald-600 font-medium flex items-center gap-1">
                    <i class="ph ph-trend-up"></i>
                    +8%
                </span>
                <span class="text-slate-500 ml-2">ce mois</span>
            </div>
        </div>

        <!-- Total Professeurs -->
        <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-blue-100 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Professeurs</p>
                    <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_professeurs'] ?? 0 }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                    <i class="ph ph-chalkboard-teacher text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-slate-500">{{ \App\Models\Professeur::count() }} professeurs</span>
            </div>
        </div>

        <!-- Total Classes -->
        <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-emerald-100 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Classes</p>
                    <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_classes'] ?? 0 }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                    <i class="ph ph-buildings text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-slate-500">{{ \App\Models\Classe::count() }} classes actives</span>
            </div>
        </div>

        <!-- Absences en attente -->
        <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-amber-100 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Absences en attente</p>
                    <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['absences_pending'] ?? 0 }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                    <i class="ph ph-calendar-x text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <a href="{{ route('absences.index') }}" class="text-primary-600 hover:text-primary-700 font-medium flex items-center gap-1">
                    Voir les détails
                    <i class="ph ph-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Quick Actions -->
        <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                <i class="ph ph-lightning text-amber-500"></i>
                Actions Rapides
            </h3>
            <div class="space-y-3">
                <a href="{{ route('eleves.create') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-100 text-primary-600 group-hover:bg-primary-500 group-hover:text-white transition-colors">
                        <i class="ph ph-user-plus text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-900">Ajouter un élève</p>
                        <p class="text-xs text-slate-500">Créer un nouveau profil</p>
                    </div>
                    <i class="ph ph-caret-right text-slate-400 group-hover:text-slate-600"></i>
                </a>
                <a href="{{ route('evaluations.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                        <i class="ph ph-notebook text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-900">Créer une évaluation</p>
                        <p class="text-xs text-slate-500">Planifier une évaluation</p>
                    </div>
                    <i class="ph ph-caret-right text-slate-400 group-hover:text-slate-600"></i>
                </a>
                <a href="{{ route('bulletins.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-600 group-hover:bg-violet-500 group-hover:text-white transition-colors">
                        <i class="ph ph-file-text text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-900">Générer bulletins</p>
                        <p class="text-xs text-slate-500">Créer les bulletins</p>
                    </div>
                    <i class="ph ph-caret-right text-slate-400 group-hover:text-slate-600"></i>
                </a>
                <a href="{{ route('absences.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600 group-hover:bg-red-500 group-hover:text-white transition-colors">
                        <i class="ph ph-calendar-check text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-900">Marquer absence</p>
                        <p class="text-xs text-slate-500">Enregistrer une absence</p>
                    </div>
                    <i class="ph ph-caret-right text-slate-400 group-hover:text-slate-600"></i>
                </a>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                    <i class="ph ph-clock text-primary-600"></i>
                    Activités Récentes
                </h3>
                <a href="#" class="text-sm text-primary-600 hover:text-primary-700 font-medium">Voir tout</a>
            </div>
            <div class="space-y-4">
                @if(isset($stats['recent_activities']) && count($stats['recent_activities']) > 0)
                    @foreach($stats['recent_activities'] as $activity)
                    <div class="flex items-start gap-4 p-3 rounded-xl hover:bg-slate-50 transition-colors">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                            <i class="ph ph-activity"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900">{{ $activity['description'] }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $activity['user'] }} - {{ $activity['timestamp'] }}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400 mx-auto mb-3">
                            <i class="ph ph-activity text-xl"></i>
                        </div>
                        <p class="text-sm text-slate-500">Aucune activité récente</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Upcoming Evaluations & Announcements -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Upcoming Evaluations -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                    <i class="ph ph-calendar-check text-emerald-600"></i>
                    Évaluations à Venir
                </h3>
                <a href="{{ route('evaluations.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">Voir tout</a>
            </div>
            <div class="space-y-4">
                @if(isset($stats['upcoming_evaluations']) && count($stats['upcoming_evaluations']) > 0)
                    @foreach($stats['upcoming_evaluations'] as $evaluation)
                    <div class="flex items-center gap-4 p-4 rounded-xl border border-slate-100 hover:border-primary-100 hover:bg-primary-50/30 transition-all">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                            <i class="ph ph-notebook text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-slate-900">{{ $evaluation['titre'] }}</p>
                            <p class="text-xs text-slate-500">{{ $evaluation['matiere']['libelle'] ?? '' }} - {{ $evaluation['classe']['nom'] ?? '' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-slate-900">{{ $evaluation['date_evaluation'] }}</p>
                            <p class="text-xs text-slate-500">Date prévue</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400 mx-auto mb-3">
                            <i class="ph ph-calendar-x text-xl"></i>
                        </div>
                        <p class="text-sm text-slate-500">Aucune évaluation à venir</p>
                        <a href="{{ route('evaluations.create') }}" class="mt-3 inline-flex items-center gap-1 px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-700 transition-colors">
                            <i class="ph ph-plus"></i>
                            Créer une évaluation
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Announcements -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                    <i class="ph ph-megaphone text-amber-500"></i>
                    Annonces
                </h3>
                <span class="px-2 py-1 text-xs font-medium bg-amber-100 text-amber-700 rounded-lg">Nouveau</span>
            </div>
            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-gradient-to-r from-primary-50 to-primary-100 border border-primary-200">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-200 text-primary-700">
                            <i class="ph ph-calendar-check"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-slate-900">Rentrée scolaire 2025-2026</p>
                            <p class="text-xs text-slate-600 mt-1">L'année scolaire commence le 1er septembre 2025</p>
                            <p class="text-xs text-slate-400 mt-2">Il y a 2 jours</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-200 text-slate-600">
                            <i class="ph ph-info"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-slate-900">Réunion des parents</p>
                            <p class="text-xs text-slate-600 mt-1">Réunion générale le 15 septembre 2025</p>
                            <p class="text-xs text-slate-400 mt-2">Il y a 1 semaine</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
