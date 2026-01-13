@extends('layouts.dashboard')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-description', 'Voici un aperçu de votre système de gestion scolaire')

@section('content')
<div class="space-y-6 animate-fadeInUp">
    <!-- Welcome Card -->
    <div class="glass-panel rounded-2xl p-6 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-accent to-accent-light opacity-90"></div>
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Bienvenue, {{ auth()->user()->name }} !</h2>
                <p class="mt-1 opacity-90">Voici un aperçu de votre système de gestion scolaire</p>
            </div>
            <div class="hidden md:block">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm hover-lift">
                    <i class="ph ph-graduation-cap text-3xl"></i>
                </div>
            </div>
        </div>
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-10 -left-10 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Élèves -->
        <div class="stats-card glass-panel rounded-2xl p-6 hover-lift group animate-fadeInUp" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium" style="color: var(--text-tertiary)">Total Élèves</p>
                    <p class="text-3xl font-bold mt-1" style="color: var(--text-primary)">{{ $stats['total_eleves'] ?? 0 }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-accent/20 text-accent group-hover:bg-accent group-hover:text-white transition-all duration-300 hover-lift">
                    <i class="ph ph-users-three text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="font-medium flex items-center gap-1" style="color: var(--success)">
                    <i class="ph ph-trend-up"></i>
                    +8%
                </span>
                <span class="ml-2" style="color: var(--text-muted)">ce mois</span>
            </div>
        </div>

        <!-- Total Professeurs -->
        <div class="stats-card glass-panel rounded-2xl p-6 hover-lift group animate-fadeInUp" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium" style="color: var(--text-tertiary)">Total Professeurs</p>
                    <p class="text-3xl font-bold mt-1" style="color: var(--text-primary)">{{ $stats['total_professeurs'] ?? 0 }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-500/20 text-blue-400 group-hover:bg-blue-500 group-hover:text-white transition-all duration-300 hover-lift">
                    <i class="ph ph-chalkboard-teacher text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span style="color: var(--text-muted)">{{ \App\Models\Professeur::count() }} professeurs</span>
            </div>
        </div>

        <!-- Total Classes -->
        <div class="stats-card glass-panel rounded-2xl p-6 hover-lift group animate-fadeInUp" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium" style="color: var(--text-tertiary)">Total Classes</p>
                    <p class="text-3xl font-bold mt-1" style="color: var(--text-primary)">{{ $stats['total_classes'] ?? 0 }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300 hover-lift">
                    <i class="ph ph-buildings text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span style="color: var(--text-muted)">{{ \App\Models\Classe::count() }} classes actives</span>
            </div>
        </div>

        <!-- Absences en attente -->
        <div class="stats-card glass-panel rounded-2xl p-6 hover-lift group animate-fadeInUp" style="animation-delay: 0.4s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium" style="color: var(--text-tertiary)">Absences en attente</p>
                    <p class="text-3xl font-bold mt-1" style="color: var(--text-primary)">{{ $stats['absences_pending'] ?? 0 }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500/20 text-amber-400 group-hover:bg-amber-500 group-hover:text-white transition-all duration-300 hover-lift">
                    <i class="ph ph-calendar-x text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <a href="{{ route('absences.index') }}" class="font-medium flex items-center gap-1 hover-lift transition-all duration-300" style="color: var(--accent)">
                    Voir les détails
                    <i class="ph ph-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Quick Actions -->
        <div class="lg:col-span-1 glass-panel rounded-2xl p-6 animate-fadeInUp" style="animation-delay: 0.5s">
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2" style="color: var(--text-primary)">
                <i class="ph ph-lightning text-amber-400"></i>
                Actions Rapides
            </h3>
            <div class="space-y-3">
                <a href="{{ route('eleves.create') }}" class="flex items-center gap-3 p-3 rounded-xl hover-lift transition-all duration-300 group" style="background: var(--bg-hover)">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent/20 text-accent group-hover:bg-accent group-hover:text-white transition-all duration-300 hover-lift">
                        <i class="ph ph-user-plus text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium" style="color: var(--text-primary)">Ajouter un élève</p>
                        <p class="text-xs" style="color: var(--text-muted)">Créer un nouveau profil</p>
                    </div>
                    <i class="ph ph-caret-right group-hover:translate-x-1 transition-transform duration-300" style="color: var(--text-muted)"></i>
                </a>
                <a href="{{ route('evaluations.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover-lift transition-all duration-300 group" style="background: var(--bg-hover)">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300 hover-lift">
                        <i class="ph ph-notebook text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium" style="color: var(--text-primary)">Créer une évaluation</p>
                        <p class="text-xs" style="color: var(--text-muted)">Planifier une évaluation</p>
                    </div>
                    <i class="ph ph-caret-right group-hover:translate-x-1 transition-transform duration-300" style="color: var(--text-muted)"></i>
                </a>
                <a href="{{ route('bulletins.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover-lift transition-all duration-300 group" style="background: var(--bg-hover)">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500/20 text-violet-400 group-hover:bg-violet-500 group-hover:text-white transition-all duration-300 hover-lift">
                        <i class="ph ph-file-text text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium" style="color: var(--text-primary)">Générer bulletins</p>
                        <p class="text-xs" style="color: var(--text-muted)">Créer les bulletins</p>
                    </div>
                    <i class="ph ph-caret-right group-hover:translate-x-1 transition-transform duration-300" style="color: var(--text-muted)"></i>
                </a>
                <a href="{{ route('absences.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover-lift transition-all duration-300 group" style="background: var(--bg-hover)">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-500/20 text-red-400 group-hover:bg-red-500 group-hover:text-white transition-all duration-300 hover-lift">
                        <i class="ph ph-calendar-check text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium" style="color: var(--text-primary)">Marquer absence</p>
                        <p class="text-xs" style="color: var(--text-muted)">Enregistrer une absence</p>
                    </div>
                    <i class="ph ph-caret-right group-hover:translate-x-1 transition-transform duration-300" style="color: var(--text-muted)"></i>
                </a>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="lg:col-span-2 glass-panel rounded-2xl p-6 animate-fadeInUp" style="animation-delay: 0.6s">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold flex items-center gap-2" style="color: var(--text-primary)">
                    <i class="ph ph-clock text-accent"></i>
                    Activités Récentes
                </h3>
                <a href="#" class="text-sm font-medium hover-lift transition-all duration-300" style="color: var(--accent)">Voir tout</a>
            </div>
            <div class="space-y-4">
                @if(isset($stats['recent_activities']) && count($stats['recent_activities']) > 0)
                    @foreach($stats['recent_activities'] as $activity)
                    <div class="flex items-start gap-4 p-3 rounded-xl hover-lift transition-all duration-300" style="background: var(--bg-hover)">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl hover-lift" style="background: var(--bg-tertiary); color: var(--text-secondary)">
                            <i class="ph ph-activity"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium" style="color: var(--text-primary)">{{ $activity['description'] }}</p>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted)">{{ $activity['user'] }} - {{ $activity['timestamp'] }}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full hover-lift mx-auto mb-3" style="background: var(--bg-tertiary); color: var(--text-muted)">
                            <i class="ph ph-activity text-xl"></i>
                        </div>
                        <p class="text-sm" style="color: var(--text-muted)">Aucune activité récente</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Upcoming Evaluations & Announcements -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Upcoming Evaluations -->
        <div class="glass-panel rounded-2xl p-6 animate-fadeInUp" style="animation-delay: 0.7s">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold flex items-center gap-2" style="color: var(--text-primary)">
                    <i class="ph ph-calendar-check text-emerald-400"></i>
                    Évaluations à Venir
                </h3>
                <a href="{{ route('evaluations.index') }}" class="text-sm font-medium hover-lift transition-all duration-300" style="color: var(--accent)">Voir tout</a>
            </div>
            <div class="space-y-4">
                @if(isset($stats['upcoming_evaluations']) && count($stats['upcoming_evaluations']) > 0)
                    @foreach($stats['upcoming_evaluations'] as $evaluation)
                    <div class="flex items-center gap-4 p-4 rounded-xl hover-lift transition-all duration-300 group" style="border: 1px solid var(--border-secondary); background: var(--bg-hover)">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300 hover-lift">
                            <i class="ph ph-notebook text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold" style="color: var(--text-primary)">{{ $evaluation['titre'] }}</p>
                            <p class="text-xs" style="color: var(--text-muted)">{{ $evaluation['matiere']['libelle'] ?? '' }} - {{ $evaluation['classe']['nom'] ?? '' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium" style="color: var(--text-primary)">{{ $evaluation['date_evaluation'] }}</p>
                            <p class="text-xs" style="color: var(--text-muted)">Date prévue</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full hover-lift mx-auto mb-3" style="background: var(--bg-tertiary); color: var(--text-muted)">
                            <i class="ph ph-calendar-x text-xl"></i>
                        </div>
                        <p class="text-sm" style="color: var(--text-muted)">Aucune évaluation à venir</p>
                        <a href="{{ route('evaluations.create') }}" class="mt-3 inline-flex items-center gap-1 px-4 py-2 font-medium rounded-xl hover-lift transition-all duration-300 btn-primary">
                            <i class="ph ph-plus"></i>
                            Créer une évaluation
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Announcements -->
        <div class="glass-panel rounded-2xl p-6 animate-fadeInUp" style="animation-delay: 0.8s">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold flex items-center gap-2" style="color: var(--text-primary)">
                    <i class="ph ph-megaphone text-amber-400"></i>
                    Annonces
                </h3>
                <span class="px-2 py-1 text-xs font-medium rounded-lg" style="background: rgba(245, 158, 11, 0.2); color: var(--warning)">Nouveau</span>
            </div>
            <div class="space-y-4">
                <div class="p-4 rounded-xl hover-lift transition-all duration-300" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(139, 92, 246, 0.05)); border: 1px solid rgba(139, 92, 246, 0.2)">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl hover-lift" style="background: rgba(139, 92, 246, 0.2); color: var(--accent)">
                            <i class="ph ph-calendar-check"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold" style="color: var(--text-primary)">Rentrée scolaire 2025-2026</p>
                            <p class="text-xs mt-1" style="color: var(--text-secondary)">L'année scolaire commence le 1er septembre 2025</p>
                            <p class="text-xs mt-2" style="color: var(--text-muted)">Il y a 2 jours</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 rounded-xl hover-lift transition-all duration-300" style="background: var(--bg-hover); border: 1px solid var(--border-secondary)">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl hover-lift" style="background: var(--bg-tertiary); color: var(--text-secondary)">
                            <i class="ph ph-info"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold" style="color: var(--text-primary)">Réunion des parents</p>
                            <p class="text-xs mt-1" style="color: var(--text-secondary)">Réunion générale le 15 septembre 2025</p>
                            <p class="text-xs mt-2" style="color: var(--text-muted)">Il y a 1 semaine</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
