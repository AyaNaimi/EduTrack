<!-- Mobile sidebar backdrop -->
<div 
    x-show="sidebarOpen" 
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"
    x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    style="display: none;"
></div>

<!-- Sidebar -->
<aside 
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 z-50 flex w-72 flex-col bg-[#0f172a]/80 backdrop-blur-2xl border-r border-white/5 shadow-[4px_0_24px_rgba(0,0,0,0.2)] transition-transform duration-300 ease-in-out lg:translate-x-0"
>
    @auth
        @if(auth()->user()->hasRole('Eleve'))
            @include('layouts.partials.sidebar-eleve')
        @elseif(auth()->user()->hasRole('Professeur'))
            @include('layouts.partials.sidebar-professeur')
        @elseif(auth()->user()->hasRole('Administrateur') || auth()->user()->hasRole('Directeur') || auth()->user()->hasRole('Secretaire'))
            @include('layouts.partials.sidebar-admin')
        @else
            <!-- Fallback pour les autres rôles -->
            <div class="flex h-20 shrink-0 items-center px-6 border-b border-white/5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-500/30">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white tracking-tight">EduTrack</h1>
                        <p class="text-xs text-slate-500">Utilisateur</p>
                    </div>
                </div>
            </div>
            <nav class="flex flex-1 flex-col overflow-y-auto px-4 py-6">
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('dashboard') }}" 
                           class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-white/5 text-white shadow-sm ring-1 ring-white/10' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('dashboard') ? 'bg-white/10' : 'bg-white/5 group-hover:bg-white/10' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            </div>
                            Tableau de bord
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="border-t border-white/5 p-4">
                <div class="flex items-center gap-x-3 rounded-2xl p-3 hover:bg-white/5 transition-colors">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white font-bold ring-4 ring-white/10 shadow-lg">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl p-2.5 text-slate-500 hover:bg-red-500/10 hover:text-red-400 transition-colors" title="Déconnexion">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Theme Toggle Button -->
            <div class="border-t border-white/5 p-4">
                <button onclick="toggleTheme()" class="group flex items-center gap-x-3 rounded-2xl p-3 w-full hover:bg-white/5 transition-colors" title="Basculer le thème">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors bg-white/5 group-hover:bg-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400 group-hover:text-white"><path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">Basculer le thème</p>
                        <p class="text-xs text-slate-500 truncate">Passer du mode clair au mode sombre</p>
                    </div>
                </button>
            </div>
        @endif
    @else
        <!-- Sidebar pour utilisateurs non connectés -->
        <div class="flex h-20 shrink-0 items-center px-6 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-primary-500 to-primary-600 text-white shadow-lg shadow-primary-500/30">
                    <i class="ph ph-graduation-cap text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">EduTrack</h1>
                    <p class="text-xs text-slate-500">Gestion Scolaire</p>
                </div>
            </div>
        </div>
    @endauth
</aside>
