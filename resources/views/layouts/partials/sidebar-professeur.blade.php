    <!-- Sidebar header -->
    <div class="flex h-20 shrink-0 items-center px-6 border-b border-white/5">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-primary-500 to-primary-600 text-white shadow-lg shadow-primary-500/20 group hover:scale-105 transition-transform duration-300">
                <i class="ph ph-chalkboard-teacher text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">EduTrack</h1>
                <p class="text-xs text-slate-500 font-medium">Espace Professeur</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex flex-1 flex-col overflow-y-auto px-4 py-6 scrollbar-thin scrollbar-thumb-slate-700 scrollbar-track-transparent">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('dashboard') }}" 
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-primary-500/10 text-primary-400 shadow-sm ring-1 ring-primary-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-primary-500/20 text-primary-400' : 'bg-white/5 text-slate-500 group-hover:bg-white/10 group-hover:text-white' }}">
                        <i class="ph ph-squares-four text-lg"></i>
                    </div>
                    Tableau de bord
                </a>
            </li>

            <!-- Gestion des Classes -->
            <li class="pt-6 pb-2">
                <span class="px-4 text-xs font-bold text-white/40 uppercase tracking-wider">Mes Classes</span>
            </li>

            <li>
                <a href="{{ route('classes.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-300 {{ request()->routeIs('classes.*') ? 'bg-primary-500/10 text-primary-400 shadow-sm ring-1 ring-primary-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-all duration-300 {{ request()->routeIs('classes.*') ? 'bg-primary-500/20 text-primary-400' : 'bg-white/5 text-slate-500 group-hover:bg-white/10 group-hover:text-white' }}">
                        <i class="ph ph-buildings text-lg"></i>
                    </div>
                    Mes Classes
                </a>
            </li>

            <li>
                <a href="{{ route('emploi-du-temps.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-300 {{ request()->routeIs('emploi-du-temps.*') ? 'bg-primary-500/10 text-primary-400 shadow-sm ring-1 ring-primary-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-all duration-300 {{ request()->routeIs('emploi-du-temps.*') ? 'bg-primary-500/20 text-primary-400' : 'bg-white/5 text-slate-500 group-hover:bg-white/10 group-hover:text-white' }}">
                        <i class="ph ph-clock text-lg"></i>
                    </div>
                    Mon Emploi du Temps
                </a>
            </li>

            <!-- Suivi Pédagogique -->
            <li class="pt-6 pb-2">
                <span class="px-4 text-xs font-bold text-white/40 uppercase tracking-wider">Suivi Pédagogique</span>
            </li>

            <li>
                <a href="{{ route('evaluations.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-300 {{ request()->routeIs('evaluations.*') ? 'bg-primary-500/10 text-primary-400 shadow-sm ring-1 ring-primary-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-all duration-300 {{ request()->routeIs('evaluations.*') ? 'bg-primary-500/20 text-primary-400' : 'bg-white/5 text-slate-500 group-hover:bg-white/10 group-hover:text-white' }}">
                        <i class="ph ph-notebook text-lg"></i>
                    </div>
                    Évaluations
                </a>
            </li>

            <li>
                <a href="{{ route('notes.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-300 {{ request()->routeIs('notes.*') ? 'bg-primary-500/10 text-primary-400 shadow-sm ring-1 ring-primary-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-all duration-300 {{ request()->routeIs('notes.*') ? 'bg-primary-500/20 text-primary-400' : 'bg-white/5 text-slate-500 group-hover:bg-white/10 group-hover:text-white' }}">
                        <i class="ph ph-chart-line text-lg"></i>
                    </div>
                    Gestion des Notes
                </a>
            </li>

            <li>
                <a href="{{ route('absences.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-300 {{ request()->routeIs('absences.*') ? 'bg-primary-500/10 text-primary-400 shadow-sm ring-1 ring-primary-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-all duration-300 {{ request()->routeIs('absences.*') ? 'bg-primary-500/20 text-primary-400' : 'bg-white/5 text-slate-500 group-hover:bg-white/10 group-hover:text-white' }}">
                        <i class="ph ph-calendar-x text-lg"></i>
                    </div>
                    Suivi des Absences
                </a>
            </li>

            <li>
                <a href="{{ route('bulletins.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-300 {{ request()->routeIs('bulletins.*') ? 'bg-primary-500/10 text-primary-400 shadow-sm ring-1 ring-primary-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-all duration-300 {{ request()->routeIs('bulletins.*') ? 'bg-primary-500/20 text-primary-400' : 'bg-white/5 text-slate-500 group-hover:bg-white/10 group-hover:text-white' }}">
                        <i class="ph ph-file-text text-lg"></i>
                    </div>
                    Bulletins
                </a>
            </li>

            <!-- Communication -->
            <li class="pt-6 pb-2">
                <span class="px-4 text-xs font-bold text-white/40 uppercase tracking-wider">Communication</span>
            </li>

            <li>
                <a href="{{ route('messages.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-300 {{ request()->routeIs('messages.*') ? 'bg-primary-500/10 text-primary-400 shadow-sm ring-1 ring-primary-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-all duration-300 {{ request()->routeIs('messages.*') ? 'bg-primary-500/20 text-primary-400' : 'bg-white/5 text-slate-500 group-hover:bg-white/10 group-hover:text-white' }}">
                        <i class="ph ph-chat-circle text-lg"></i>
                    </div>
                    Messages
                </a>
            </li>

            <li>
                <a href="{{ route('documents.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-300 {{ request()->routeIs('documents.*') ? 'bg-primary-500/10 text-primary-400 shadow-sm ring-1 ring-primary-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-all duration-300 {{ request()->routeIs('documents.*') ? 'bg-primary-500/20 text-primary-400' : 'bg-white/5 text-slate-500 group-hover:bg-white/10 group-hover:text-white' }}">
                        <i class="ph ph-folder-open text-lg"></i>
                    </div>
                    Documents
                </a>
            </li>
        </ul>
    </nav>

    <!-- User profile -->
    <div class="border-t border-white/5 p-4">
        <div class="flex items-center gap-x-3 rounded-xl p-3 hover:bg-white/5 transition-all duration-300 group cursor-pointer">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 text-white font-bold shadow-lg shadow-primary-500/20">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-lg p-2 text-slate-500 hover:bg-red-500/10 hover:text-red-400 transition-colors" title="Déconnexion">
                    <i class="ph ph-sign-out text-lg"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Theme Toggle -->
    <div class="px-4 pb-4">
        <button onclick="toggleTheme()" class="flex items-center gap-x-3 w-full rounded-xl p-3 hover:bg-white/5 transition-all duration-300 group">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5 text-slate-400 group-hover:bg-white/10 group-hover:text-white transition-colors">
                <i class="ph ph-moon-stars text-lg"></i>
            </div>
            <div class="flex-1 text-left">
                <p class="text-sm font-medium text-slate-300 group-hover:text-white">Thème</p>
                <p class="text-xs text-slate-500">Clair / Sombre</p>
            </div>
        </button>
    </div>