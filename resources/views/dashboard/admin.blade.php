@extends('app')

@section('title', 'Dashboard - EduTrack')

@section('page-title')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
    </div>
    Dashboard
</div>
@endsection

@section('page-description')
Bienvenue dans EduTrack - Votre centre de gestion scolaire
@endsection

<style>
    .glass-panel {
        @apply bg-slate-900/40 backdrop-blur-xl border border-white/5;
    }
    .stat-card { 
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
    }
    .stat-card:hover { 
        transform: translateY(-12px) scale(1.02);
        border-color: rgba(255,255,255,0.15);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }
    .stat-card:hover .glow-effect { opacity: 1; }
    .glow-effect { opacity: 0; transition: opacity 0.4s ease; }
    .user-row { transition: all 0.2s ease; border-color: transparent; }
    .user-row:hover { background: rgba(255,255,255,0.03); border-color: rgba(255,255,255,0.05); }
    .quick-action-btn { transition: all 0.2s ease; }
    .quick-action-btn:hover { transform: translateY(-2px) scale(1.02); }
    .nav-card { transition: all 0.3s ease; }
    .nav-card:hover { transform: translateY(-8px) scale(1.02); border-color: rgba(255,255,255,0.15); }
    .nav-card:hover .nav-icon { transform: scale(1.1) rotate(5deg); }
    .nav-icon { transition: all 0.3s ease; }
    .activity-item { transition: all 0.3s ease; }
    .activity-item:hover { transform: translateX(8px); background: rgba(255,255,255,0.03); }
</style>

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 rounded-[2.5rem] p-8 mb-8 text-white">
    <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-2xl"></div>
    <div class="relative z-10">
        <h2 class="text-3xl font-black font-jakarta tracking-tight mb-3">Bonjour !</h2>
        <p class="text-white/80 text-lg mb-6">Gérez facilement votre établissement scolaire</p>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('eleves.create') }}" class="inline-flex items-center px-6 py-3 bg-white/20 hover:bg-white/30 rounded-2xl backdrop-blur-sm transition-all text-sm font-black uppercase tracking-widest">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Nouvel Élève
            </a>
            <a href="{{ route('evaluations.create') }}" class="inline-flex items-center px-6 py-3 bg-white/20 hover:bg-white/30 rounded-2xl backdrop-blur-sm transition-all text-sm font-black uppercase tracking-widest">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="M8 15l4 3 4-3"/></svg>
                Nouvelle Évaluation
            </a>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <a href="{{ route('eleves.index') }}" class="stat-card glass-panel p-8 rounded-[2.5rem] relative overflow-hidden group cursor-pointer">
        <!-- Gradient Glow Effect -->
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-blue-500 opacity-0 group-hover:opacity-[0.2] blur-[60px] transition-all duration-700 glow-effect"></div>
        
        <!-- Icon Container -->
        <div class="relative mb-6">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500/20 to-blue-600/10 flex items-center justify-center border border-blue-500/20 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-400"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <!-- Trend Badge -->
            <div class="absolute -top-1 -right-1 flex items-center gap-1 px-2 py-1 bg-green-500/10 border border-green-500/20 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-400"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                <span class="text-[9px] font-bold text-green-400 tracking-wide">+4.2%</span>
            </div>
        </div>
        
        <!-- Label -->
        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.35em] mb-3 opacity-80">Total Élèves</h4>
        
        <!-- Value -->
        <div class="text-5xl font-black font-jakarta tracking-tight text-white">{{ $stats['eleves'] ?? 0 }}</div>
        
        <!-- Subtle bottom line -->
        <div class="absolute bottom-0 left-8 right-8 h-px bg-gradient-to-r from-blue-500/50 to-transparent opacity-50"></div>
    </a>

    <a href="{{ route('professeurs.index') }}" class="stat-card glass-panel p-8 rounded-[2.5rem] relative overflow-hidden group cursor-pointer">
        <!-- Gradient Glow Effect -->
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-indigo-500 opacity-0 group-hover:opacity-[0.2] blur-[60px] transition-all duration-700 glow-effect"></div>
        
        <!-- Icon Container -->
        <div class="relative mb-6">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-indigo-600/10 flex items-center justify-center border border-indigo-500/20 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-indigo-400"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
            <!-- Trend Badge -->
            <div class="absolute -top-1 -right-1 flex items-center gap-1 px-2 py-1 bg-green-500/10 border border-green-500/20 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-400"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                <span class="text-[9px] font-bold text-green-400 tracking-wide">+2.1%</span>
            </div>
        </div>
        
        <!-- Label -->
        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.35em] mb-3 opacity-80">Professeurs</h4>
        
        <!-- Value -->
        <div class="text-5xl font-black font-jakarta tracking-tight text-white">{{ $stats['professeurs'] ?? 0 }}</div>
        
        <!-- Subtle bottom line -->
        <div class="absolute bottom-0 left-8 right-8 h-px bg-gradient-to-r from-indigo-500/50 to-transparent opacity-50"></div>
    </a>

    <a href="{{ route('classes.index') }}" class="stat-card glass-panel p-8 rounded-[2.5rem] relative overflow-hidden group cursor-pointer">
        <!-- Gradient Glow Effect -->
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-emerald-500 opacity-0 group-hover:opacity-[0.2] blur-[60px] transition-all duration-700 glow-effect"></div>
        
        <!-- Icon Container -->
        <div class="relative mb-6">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-emerald-600/10 flex items-center justify-center border border-emerald-500/20 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-400"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
            </div>
            <!-- Trend Badge -->
            <div class="absolute -top-1 -right-1 flex items-center gap-1 px-2 py-1 bg-green-500/10 border border-green-500/20 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-400"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                <span class="text-[9px] font-bold text-green-400 tracking-wide">+1.5%</span>
            </div>
        </div>
        
        <!-- Label -->
        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.35em] mb-3 opacity-80">Classes</h4>
        
        <!-- Value -->
        <div class="text-5xl font-black font-jakarta tracking-tight text-white">{{ $stats['classes'] ?? 0 }}</div>
        
        <!-- Subtle bottom line -->
        <div class="absolute bottom-0 left-8 right-8 h-px bg-gradient-to-r from-emerald-500/50 to-transparent opacity-50"></div>
    </a>

    <a href="{{ route('evaluations.index') }}" class="stat-card glass-panel p-8 rounded-[2.5rem] relative overflow-hidden group cursor-pointer">
        <!-- Gradient Glow Effect -->
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-amber-500 opacity-0 group-hover:opacity-[0.2] blur-[60px] transition-all duration-700 glow-effect"></div>
        
        <!-- Icon Container -->
        <div class="relative mb-6">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500/20 to-amber-600/10 flex items-center justify-center border border-amber-500/20 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-400"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M9 15h6"/><path d="M9 11h6"/></svg>
            </div>
            <!-- Trend Badge -->
            <div class="absolute -top-1 -right-1 flex items-center gap-1 px-2 py-1 bg-orange-500/10 border border-orange-500/20 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-orange-400"><path d="m19 12-7 7-7-7"/><path d="M12 5v14"/></svg>
                <span class="text-[9px] font-bold text-orange-400 tracking-wide">-8%</span>
            </div>
        </div>
        
        <!-- Label -->
        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.35em] mb-3 opacity-80">Évaluations</h4>
        
        <!-- Value -->
        <div class="text-5xl font-black font-jakarta tracking-tight text-white">{{ $stats['evaluations'] ?? 0 }}</div>
        
        <!-- Subtle bottom line -->
        <div class="absolute bottom-0 left-8 right-8 h-px bg-gradient-to-r from-amber-500/50 to-transparent opacity-50"></div>
    </a>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Performance Chart -->
    <div class="glass-panel p-10 rounded-[3rem] col-span-1 lg:col-span-2 relative overflow-hidden h-[400px]">
        <div class="flex justify-between items-start mb-10">
            <div>
                <h4 class="text-xl font-black font-jakarta tracking-tight text-white">Croissance de l'Excellence</h4>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em]">Moyenne Générale vs Année N-1</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-4 py-2 bg-white/5 rounded-full text-[9px] font-black uppercase tracking-widest border border-white/5 text-slate-400">2023</div>
                <div class="px-4 py-2 bg-blue-600 rounded-full text-[9px] font-black uppercase tracking-widest shadow-lg shadow-blue-600/20">2024</div>
            </div>
        </div>
        <div class="relative w-full h-48 mt-12">
            <svg class="w-full h-full overflow-visible" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="chartGradientAdmin" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stopColor="#3B82F6" stop-opacity="0.3" />
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0" />
                    </linearGradient>
                </defs>
                <path d="M0,100 Q150,20 300,80 T600,40 T900,10 L1200,60 L1200,200 L0,200 Z" fill="url(#chartGradientAdmin)" />
                <path d="M0,100 Q150,20 300,80 T600,40 T900,10 L1200,60" stroke="#3B82F6" stroke-width="4" fill="none" stroke-linecap="round" />
                <circle cx="300" cy="80" r="6" fill="#3B82F6" stroke="#0f172a" stroke-width="3" />
                <circle cx="600" cy="40" r="6" fill="#3B82F6" stroke="#0f172a" stroke-width="3" />
                <circle cx="900" cy="10" r="6" fill="#3B82F6" stroke="#0f172a" stroke-width="3" />
            </svg>
        </div>
        <div class="flex justify-between mt-10 text-[9px] font-black text-slate-600 uppercase tracking-[0.4em]">
            <span>Sept</span><span>Nov</span><span>Jan</span><span>Mar</span><span>Mai</span><span>Juil</span>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glass-panel p-10 rounded-[3rem] flex flex-col items-center justify-center text-center">
        <div class="w-24 h-24 bg-blue-600/10 rounded-[2.5rem] flex items-center justify-center mb-8 border border-blue-500/20">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-400"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
        </div>
        <h4 class="text-2xl font-black font-jakarta tracking-tight text-white mb-4">Actions Rapides</h4>
        <p class="text-slate-500 text-sm leading-relaxed mb-8 opacity-70">Accédez rapidement aux fonctionnalités les plus utilisées</p>
        <a href="{{ route('bulletins.generate.form') }}" class="w-full py-4 bg-white text-[#0f172a] text-[10px] font-black uppercase tracking-widest rounded-2xl shadow-xl active:scale-95 transition-all">
            Générer Bulletins
        </a>
    </div>
</div>

<!-- Recent Activity Section -->
<div class="glass-panel p-10 rounded-[3rem] mb-8">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10 gap-6">
        <div>
            <h4 class="text-2xl font-black font-jakarta tracking-tight text-white mb-1">Dernières Activités</h4>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em]">Flux en temps réel</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('evaluations.index') }}" class="quick-action-btn px-6 py-3 bg-white/5 hover:bg-white/10 rounded-2xl text-[10px] font-black uppercase tracking-widest flex items-center gap-3 border border-white/5">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                Filtrer
            </a>
            <a href="{{ route('eleves.create') }}" class="quick-action-btn px-6 py-3 bg-blue-600 rounded-2xl text-[10px] font-black uppercase tracking-widest flex items-center gap-3 shadow-lg shadow-blue-600/20">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                Nouvel Élève
            </a>
        </div>
    </div>
    
    <div class="space-y-2">
        @if($recentEvaluations->count() > 0)
            @foreach($recentEvaluations as $eval)
                <div class="user-row flex items-center justify-between p-5 rounded-2xl cursor-default">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 rounded-full border-2 border-white/5 p-0.5 overflow-hidden">
                            <div class="w-full h-full bg-gradient-to-br from-cyan-500 to-blue-600 rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </div>
                        </div>
                        <div>
                            <h5 class="text-sm font-black font-jakarta tracking-tight text-white">{{ $eval->titre }}</h5>
                            <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">{{ $eval->matiere->nom ?? 'N/A' }} • {{ $eval->classe->nom ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-12">
                        <div class="text-right hidden md:block">
                            <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-1">Date</p>
                            <p class="text-sm font-black font-jakarta text-blue-400">{{ $eval->date_evaluation->format('d/m/Y') }}</p>
                        </div>
                        <span class="px-4 py-1.5 bg-green-500/10 text-green-400 text-[9px] font-black uppercase tracking-widest rounded-full border border-green-500/10">
                            {{ $eval->date_evaluation->diffForHumans() }}
                        </span>
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-12">
                <div class="w-20 h-20 mx-auto mb-4 rounded-[2.5rem] bg-white/5 flex items-center justify-center border border-white/5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-600"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <p class="text-slate-500 text-sm">Aucune évaluation récente</p>
            </div>
        @endif
    </div>
</div>

<!-- Navigation Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
    <a href="{{ route('bulletins.index') }}" class="nav-card glass-panel p-8 rounded-[2.5rem] text-center relative overflow-hidden group cursor-pointer">
        <!-- Animated Gradient Border -->
        <div class="absolute inset-0 rounded-[2.5rem] bg-gradient-to-r from-blue-500 via-cyan-500 to-blue-500 opacity-0 group-hover:opacity-20 transition-opacity duration-500"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-px bg-gradient-to-r from-transparent via-blue-500 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        
        <!-- Icon -->
        <div class="nav-icon relative w-16 h-16 mx-auto mb-5 rounded-[1.5rem] bg-gradient-to-br from-blue-500/15 to-blue-600/5 flex items-center justify-center border border-blue-500/20">
            <div class="absolute inset-0 rounded-[1.5rem] bg-gradient-to-br from-blue-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-400 relative z-10"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
        </div>
        
        <h5 class="text-base font-black font-jakarta tracking-tight text-white mb-2">Bulletins</h5>
        <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Consulter & générer</p>
    </a>
    
    <a href="{{ route('annees-scolaires.index') }}" class="nav-card glass-panel p-8 rounded-[2.5rem] text-center relative overflow-hidden group cursor-pointer">
        <!-- Animated Gradient Border -->
        <div class="absolute inset-0 rounded-[2.5rem] bg-gradient-to-r from-emerald-500 via-green-500 to-emerald-500 opacity-0 group-hover:opacity-20 transition-opacity duration-500"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-px bg-gradient-to-r from-transparent via-emerald-500 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        
        <!-- Icon -->
        <div class="nav-icon relative w-16 h-16 mx-auto mb-5 rounded-[1.5rem] bg-gradient-to-br from-emerald-500/15 to-emerald-600/5 flex items-center justify-center border border-emerald-500/20">
            <div class="absolute inset-0 rounded-[1.5rem] bg-gradient-to-br from-emerald-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-400 relative z-10"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
        </div>
        
        <h5 class="text-base font-black font-jakarta tracking-tight text-white mb-2">Années</h5>
        <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Scolaires</p>
    </a>
    
    <a href="{{ route('matieres.index') }}" class="nav-card glass-panel p-8 rounded-[2.5rem] text-center relative overflow-hidden group cursor-pointer">
        <!-- Animated Gradient Border -->
        <div class="absolute inset-0 rounded-[2.5rem] bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-500 opacity-0 group-hover:opacity-20 transition-opacity duration-500"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-px bg-gradient-to-r from-transparent via-cyan-500 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        
        <!-- Icon -->
        <div class="nav-icon relative w-16 h-16 mx-auto mb-5 rounded-[1.5rem] bg-gradient-to-br from-cyan-500/15 to-cyan-600/5 flex items-center justify-center border border-cyan-500/20">
            <div class="absolute inset-0 rounded-[1.5rem] bg-gradient-to-br from-cyan-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-cyan-400 relative z-10"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        
        <h5 class="text-base font-black font-jakarta tracking-tight text-white mb-2">Matières</h5>
        <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Gestion complète</p>
    </a>
    
    <a href="{{ route('documents.index') }}" class="nav-card glass-panel p-8 rounded-[2.5rem] text-center relative overflow-hidden group cursor-pointer">
        <!-- Animated Gradient Border -->
        <div class="absolute inset-0 rounded-[2.5rem] bg-gradient-to-r from-amber-500 via-orange-500 to-amber-500 opacity-0 group-hover:opacity-20 transition-opacity duration-500"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-px bg-gradient-to-r from-transparent via-amber-500 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        
        <!-- Icon -->
        <div class="nav-icon relative w-16 h-16 mx-auto mb-5 rounded-[1.5rem] bg-gradient-to-br from-amber-500/15 to-amber-600/5 flex items-center justify-center border border-amber-500/20">
            <div class="absolute inset-0 rounded-[1.5rem] bg-gradient-to-br from-amber-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-400 relative z-10"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v11c0 1.1.9 2 2 2Z"/><path d="M14 2v6h6"/><path d="M12 18v-6"/><path d="M9 15h6"/></svg>
        </div>
        
        <h5 class="text-base font-black font-jakarta tracking-tight text-white mb-2">Documents</h5>
        <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Fichiers & ressources</p>
    </a>
</div>
@endsection
