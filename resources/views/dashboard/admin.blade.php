@extends('layouts.dashboard')

@section('title', 'Dashboard - EduTrack')

@section('page-title', 'Dashboard')
@section('page-description', 'Gérez facilement votre établissement scolaire')

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden rounded-[2.5rem] p-8 mb-8 text-white group">
    <div class="absolute inset-0 bg-gradient-to-r from-primary-600 via-primary-500 to-indigo-600 transition-all duration-500 group-hover:scale-105"></div>
    <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl mix-blend-overlay"></div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-2xl mix-blend-overlay"></div>
    
    <div class="relative z-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-bold tracking-tight mb-2">Bonjour, {{ auth()->user()->prenom ?? auth()->user()->name }} !</h2>
                <p class="text-white/90 text-lg">Voici ce qui se passe dans votre établissement aujourd'hui.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('eleves.create') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-white/20 hover:bg-white/30 rounded-xl backdrop-blur-sm transition-all text-sm font-bold uppercase tracking-wide border border-white/10 shadow-lg shadow-black/5 hover:shadow-black/10 hover:-translate-y-0.5">
                    <i class="ph ph-student text-lg"></i>
                    Nouvel Élève
                </a>
                <a href="{{ route('evaluations.create') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-white text-primary-600 hover:bg-white/90 rounded-xl backdrop-blur-sm transition-all text-sm font-bold uppercase tracking-wide shadow-lg shadow-black/5 hover:shadow-black/10 hover:-translate-y-0.5">
                    <i class="ph ph-plus-circle text-lg"></i>
                    Nouvelle Évaluation
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Élèves -->
    <a href="{{ route('eleves.index') }}" class="relative group p-6 rounded-[2rem] bg-[#0f172a]/40 border border-white/5 backdrop-blur-xl hover:bg-[#0f172a]/60 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-primary-500/10">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-2xl bg-primary-500/20 flex items-center justify-center text-primary-400 group-hover:scale-110 transition-transform duration-300">
                <i class="ph ph-student text-2xl"></i>
            </div>
            <div class="flex items-center gap-1 px-2 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20">
                <i class="ph ph-trend-up text-emerald-400 text-xs"></i>
                <span class="text-xs font-bold text-emerald-400">+4.2%</span>
            </div>
        </div>
        <div class="mb-2">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Élèves</h4>
            <div class="text-3xl font-bold text-white mt-1 group-hover:text-primary-400 transition-colors">{{ $stats['eleves'] ?? 0 }}</div>
        </div>
        <div class="w-full bg-white/5 rounded-full h-1 mt-2 overflow-hidden">
            <div class="bg-primary-500 h-1 rounded-full w-[70%] group-hover:w-[80%] transition-all duration-500"></div>
        </div>
    </a>

    <!-- Professeurs -->
    <a href="{{ route('professeurs.index') }}" class="relative group p-6 rounded-[2rem] bg-[#0f172a]/40 border border-white/5 backdrop-blur-xl hover:bg-[#0f172a]/60 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-accent-500/10">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-2xl bg-accent-500/20 flex items-center justify-center text-accent-400 group-hover:scale-110 transition-transform duration-300">
                <i class="ph ph-chalkboard-teacher text-2xl"></i>
            </div>
            <div class="flex items-center gap-1 px-2 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20">
                <i class="ph ph-trend-up text-emerald-400 text-xs"></i>
                <span class="text-xs font-bold text-emerald-400">+2.1%</span>
            </div>
        </div>
        <div class="mb-2">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Professeurs</h4>
            <div class="text-3xl font-bold text-white mt-1 group-hover:text-accent-400 transition-colors">{{ $stats['professeurs'] ?? 0 }}</div>
        </div>
        <div class="w-full bg-white/5 rounded-full h-1 mt-2 overflow-hidden">
            <div class="bg-accent-500 h-1 rounded-full w-[60%] group-hover:w-[75%] transition-all duration-500"></div>
        </div>
    </a>

    <!-- Classes -->
    <a href="{{ route('classes.index') }}" class="relative group p-6 rounded-[2rem] bg-[#0f172a]/40 border border-white/5 backdrop-blur-xl hover:bg-[#0f172a]/60 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-amber-500/10">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/20 flex items-center justify-center text-amber-400 group-hover:scale-110 transition-transform duration-300">
                <i class="ph ph-buildings text-2xl"></i>
            </div>
            <div class="flex items-center gap-1 px-2 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20">
                <i class="ph ph-trend-up text-emerald-400 text-xs"></i>
                <span class="text-xs font-bold text-emerald-400">+1.5%</span>
            </div>
        </div>
        <div class="mb-2">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Classes</h4>
            <div class="text-3xl font-bold text-white mt-1 group-hover:text-amber-400 transition-colors">{{ $stats['classes'] ?? 0 }}</div>
        </div>
        <div class="w-full bg-white/5 rounded-full h-1 mt-2 overflow-hidden">
            <div class="bg-amber-500 h-1 rounded-full w-[85%] group-hover:w-[90%] transition-all duration-500"></div>
        </div>
    </a>

    <!-- Évaluations -->
    <a href="{{ route('evaluations.index') }}" class="relative group p-6 rounded-[2rem] bg-[#0f172a]/40 border border-white/5 backdrop-blur-xl hover:bg-[#0f172a]/60 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-red-500/10">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-2xl bg-red-500/20 flex items-center justify-center text-red-400 group-hover:scale-110 transition-transform duration-300">
                <i class="ph ph-notebook text-2xl"></i>
            </div>
            <div class="flex items-center gap-1 px-2 py-1 rounded-full bg-orange-500/10 border border-orange-500/20">
                <i class="ph ph-trend-down text-orange-400 text-xs"></i>
                <span class="text-xs font-bold text-orange-400">-3%</span>
            </div>
        </div>
        <div class="mb-2">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Évaluations</h4>
            <div class="text-3xl font-bold text-white mt-1 group-hover:text-red-400 transition-colors">{{ $stats['evaluations'] ?? 0 }}</div>
        </div>
        <div class="w-full bg-white/5 rounded-full h-1 mt-2 overflow-hidden">
            <div class="bg-red-500 h-1 rounded-full w-[45%] group-hover:w-[55%] transition-all duration-500"></div>
        </div>
    </a>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Performance Chart / Section -->
    <div class="lg:col-span-2 group relative p-8 rounded-[2.5rem] bg-[#0f172a]/40 border border-white/5 backdrop-blur-xl overflow-hidden hover:bg-[#0f172a]/50 transition-colors">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h4 class="text-xl font-bold text-white tracking-tight">Performance Globale</h4>
                <p class="text-sm font-medium text-slate-500">Moyenne générale par période</p>
            </div>
            <div class="flex gap-2">
                <button class="px-4 py-2 rounded-xl bg-white/5 text-slate-400 text-xs font-bold uppercase hover:bg-white/10 transition-colors">2023</button>
                <button class="px-4 py-2 rounded-xl bg-primary-600 text-white text-xs font-bold uppercase shadow-lg shadow-primary-500/20">2024</button>
            </div>
        </div>
        
        <!-- Simplified Chart Representation (SVG) -->
        <div class="relative w-full h-64 mt-4 text-center items-center justify-center flex flex-col">
            <!-- This would be a Chart.js canvas in a real scenario, keeping SVG for "design" purpose -->
            <svg class="w-full h-full overflow-visible" preserveAspectRatio="none" viewBox="0 0 1200 300">
                <defs>
                    <linearGradient id="chartGradient" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#0ea5e9" stop-opacity="0.3" />
                        <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0" />
                    </linearGradient>
                </defs>
                <path d="M0,250 Q200,100 400,180 T800,100 T1200,50 L1200,300 L0,300 Z" fill="url(#chartGradient)" />
                <path d="M0,250 Q200,100 400,180 T800,100 T1200,50" stroke="#0ea5e9" stroke-width="4" fill="none" stroke-linecap="round" />
                
                <!-- Data Points -->
                <circle cx="400" cy="180" r="6" class="fill-white stroke-primary-500 stroke-4 group-hover:scale-150 transition-transform duration-300" />
                <circle cx="800" cy="100" r="6" class="fill-white stroke-primary-500 stroke-4 group-hover:scale-150 transition-transform duration-300 delay-100" />
                <circle cx="1200" cy="50" r="6" class="fill-white stroke-primary-500 stroke-4 group-hover:scale-150 transition-transform duration-300 delay-200" />
            </svg>
            <div class="absolute bottom-4 left-0 right-0 flex justify-between px-4 text-xs font-bold text-slate-500 uppercase tracking-widest">
                <span>Semestre 1</span>
                <span>Semestre 2</span>
                <span>Semestre 3</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions List -->
    <div class="lg:col-span-1 flex flex-col gap-6">
        <div class="p-8 rounded-[2.5rem] bg-gradient-to-br from-[#0f172a]/80 to-[#0f172a]/40 border border-white/5 backdrop-blur-xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-20 transition-opacity">
                <i class="ph ph-lightning text-6xl text-amber-400"></i>
            </div>
            <h4 class="text-xl font-bold text-white mb-6 relative z-10">Actions Rapides</h4>
            
            <div class="space-y-3 relative z-10">
                <a href="{{ route('bulletins.generate.form') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/5 hover:border-white/10 transition-all group/item">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/20 flex items-center justify-center text-amber-400 group-hover/item:scale-110 transition-transform">
                        <i class="ph ph-printer text-xl"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-white">Générer Bulletins</p>
                        <p class="text-xs text-slate-500">Impression en masse</p>
                    </div>
                    <i class="ph ph-caret-right text-slate-500 ml-auto group-hover/item:text-white transition-colors"></i>
                </a>
                
                <a href="{{ route('absences.index') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/5 hover:border-white/10 transition-all group/item">
                    <div class="w-10 h-10 rounded-xl bg-red-500/20 flex items-center justify-center text-red-400 group-hover/item:scale-110 transition-transform">
                        <i class="ph ph-calendar-x text-xl"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-white">Gestion Absences</p>
                        <p class="text-xs text-slate-500">Saisir ou justifier</p>
                    </div>
                    <i class="ph ph-caret-right text-slate-500 ml-auto group-hover/item:text-white transition-colors"></i>
                </a>
                
                <a href="{{ route('messages.index') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/5 hover:border-white/10 transition-all group/item">
                    <div class="w-10 h-10 rounded-xl bg-primary-500/20 flex items-center justify-center text-primary-400 group-hover/item:scale-110 transition-transform">
                        <i class="ph ph-chat-circle-text text-xl"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-white">Messagerie</p>
                        <p class="text-xs text-slate-500">Contacter les parents</p>
                    </div>
                    <i class="ph ph-caret-right text-slate-500 ml-auto group-hover/item:text-white transition-colors"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity & Navigation -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Activity -->
    <div class="p-8 rounded-[2.5rem] bg-[#0f172a]/40 border border-white/5 backdrop-blur-xl">
        <div class="flex justify-between items-center mb-6">
            <h4 class="text-xl font-bold text-white">Dernières Évaluations</h4>
            <a href="{{ route('evaluations.index') }}" class="text-sm font-bold text-primary-400 hover:text-primary-300 transition-colors">Tout voir</a>
        </div>
        
        <div class="space-y-4">
        @if(isset($recentEvaluations) && $recentEvaluations->count() > 0)
            @foreach($recentEvaluations as $eval)
                <div class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors group">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow-lg shadow-primary-500/20 group-hover:scale-105 transition-transform">
                        {{ strtoupper(substr($eval->matiere->nom ?? 'M', 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h5 class="font-bold text-white truncate">{{ $eval->titre }}</h5>
                        <p class="text-xs text-slate-500 font-medium">{{ $eval->classe->nom ?? 'Classe inconnue' }} • {{ $eval->matiere->nom ?? 'Matière' }}</p>
                    </div>
                    <div class="text-right">
                        <span class="block text-xs font-bold text-slate-400">{{ $eval->date_evaluation ? $eval->date_evaluation->format('d/m') : 'N/A' }}</span>
                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-green-500/20 text-green-400">{{ $eval->date_evaluation ? $eval->date_evaluation->diffForHumans() : '' }}</span>
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-10">
                <i class="ph ph-coffee text-4xl text-slate-600 mb-3"></i>
                <p class="text-slate-500">Aucune évaluation récente.</p>
            </div>
        @endif
        </div>
    </div>

    <!-- Quick Navigation Grid -->
    <div class="grid grid-cols-2 gap-4">
        <a href="{{ route('bulletins.index') }}" class="group p-6 rounded-[2rem] bg-[#0f172a]/40 border border-white/5 hover:bg-[#0f172a]/60 hover:border-primary-500/30 transition-all flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 mb-4 rounded-2xl bg-primary-500/10 flex items-center justify-center text-primary-400 group-hover:bg-primary-500 group-hover:text-white transition-all duration-300 shadow-lg group-hover:shadow-primary-500/25">
                <i class="ph ph-file-text text-3xl"></i>
            </div>
            <h5 class="font-bold text-white mb-1">Bulletins</h5>
            <p class="text-xs text-slate-500">Consultation</p>
        </a>

        <a href="{{ route('annees-scolaires.index') }}" class="group p-6 rounded-[2rem] bg-[#0f172a]/40 border border-white/5 hover:bg-[#0f172a]/60 hover:border-accent-500/30 transition-all flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 mb-4 rounded-2xl bg-accent-500/10 flex items-center justify-center text-accent-400 group-hover:bg-accent-500 group-hover:text-white transition-all duration-300 shadow-lg group-hover:shadow-accent-500/25">
                <i class="ph ph-calendar text-3xl"></i>
            </div>
            <h5 class="font-bold text-white mb-1">Années</h5>
            <p class="text-xs text-slate-500">Scolaires</p>
        </a>

        <a href="{{ route('matieres.index') }}" class="group p-6 rounded-[2rem] bg-[#0f172a]/40 border border-white/5 hover:bg-[#0f172a]/60 hover:border-amber-500/30 transition-all flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 mb-4 rounded-2xl bg-amber-500/10 flex items-center justify-center text-amber-400 group-hover:bg-amber-500 group-hover:text-white transition-all duration-300 shadow-lg group-hover:shadow-amber-500/25">
                <i class="ph ph-book-open text-3xl"></i>
            </div>
            <h5 class="font-bold text-white mb-1">Matières</h5>
            <p class="text-xs text-slate-500">Gestion</p>
        </a>

        <a href="{{ route('documents.index') }}" class="group p-6 rounded-[2rem] bg-[#0f172a]/40 border border-white/5 hover:bg-[#0f172a]/60 hover:border-emerald-500/30 transition-all flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 mb-4 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300 shadow-lg group-hover:shadow-emerald-500/25">
                <i class="ph ph-folder text-3xl"></i>
            </div>
            <h5 class="font-bold text-white mb-1">Documents</h5>
            <p class="text-xs text-slate-500">Cloud</p>
        </a>
    </div>
</div>
@endsection
