    <!-- Sidebar header -->
    <div class="flex h-20 shrink-0 items-center px-6 border-b border-slate-100">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-500 to-purple-600 text-white shadow-lg shadow-purple-500/30">
                <i class="ph ph-shield-check text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">EduTrack</h1>
                <p class="text-xs text-slate-500">Administration</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex flex-1 flex-col overflow-y-auto px-4 py-6">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('dashboard') }}" 
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('dashboard') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-squares-four text-lg {{ request()->routeIs('dashboard') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Tableau de bord
                </a>
            </li>

            <!-- Gestion Scolaire -->
            <li class="pt-6 pb-2">
                <span class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Gestion Scolaire</span>
            </li>

            <li>
                <a href="{{ route('annees-scolaires.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('annees-scolaires.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('annees-scolaires.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-calendar text-lg {{ request()->routeIs('annees-scolaires.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Années Scolaires
                </a>
            </li>

            <li>
                <a href="{{ route('classes.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('classes.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('classes.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-buildings text-lg {{ request()->routeIs('classes.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Classes
                </a>
            </li>

            <li>
                <a href="{{ route('matieres.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('matieres.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('matieres.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-book text-lg {{ request()->routeIs('matieres.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Matières
                </a>
            </li>

            <li>
                <a href="{{ route('specialites.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('specialites.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('specialites.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-star text-lg {{ request()->routeIs('specialites.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Spécialités
                </a>
            </li>

            <!-- Gestion des Utilisateurs -->
            <li class="pt-6 pb-2">
                <span class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Utilisateurs</span>
            </li>

            <li>
                <a href="{{ route('eleves.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('eleves.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('eleves.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-student text-lg {{ request()->routeIs('eleves.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Élèves
                </a>
            </li>

            <li>
                <a href="{{ route('professeurs.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('professeurs.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('professeurs.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-chalkboard-teacher text-lg {{ request()->routeIs('professeurs.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Professeurs
                </a>
            </li>

            <!-- Organisation Pédagogique -->
            <li class="pt-6 pb-2">
                <span class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Organisation</span>
            </li>

            <li>
                <a href="{{ route('emploi-du-temps.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('emploi-du-temps.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('emploi-du-temps.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-clock text-lg {{ request()->routeIs('emploi-du-temps.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Emploi du Temps
                </a>
            </li>

            <li>
                <a href="{{ route('evaluations.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('evaluations.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('evaluations.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-notebook text-lg {{ request()->routeIs('evaluations.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Évaluations
                </a>
            </li>

            <li>
                <a href="{{ route('absences.index') }}" 
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('absences.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('absences.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-calendar-x text-lg {{ request()->routeIs('absences.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Absences
                </a>
            </li>

            <li>
                <a href="{{ route('bulletins.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('bulletins.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('bulletins.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-file-text text-lg {{ request()->routeIs('bulletins.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Bulletins
                </a>
            </li>

            <!-- Communication et Documents -->
            <li class="pt-6 pb-2">
                <span class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Communication</span>
            </li>

            <li>
                <a href="{{ route('messages.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('messages.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('messages.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-chat-circle text-lg {{ request()->routeIs('messages.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Messages
                </a>
            </li>

            <li>
                <a href="{{ route('documents.index') }}"
                   class="group flex items-center gap-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200 {{ request()->routeIs('documents.*') ? 'bg-purple-50/80 text-purple-600 shadow-sm ring-1 ring-purple-100' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ request()->routeIs('documents.*') ? 'bg-purple-100' : 'bg-slate-100 group-hover:bg-slate-200' }}">
                        <i class="ph ph-folder-open text-lg {{ request()->routeIs('documents.*') ? 'text-purple-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                    </div>
                    Documents
                </a>
            </li>
        </ul>
    </nav>

    <!-- User profile -->
    <div class="border-t border-slate-100 p-4">
        <div class="flex items-center gap-x-3 rounded-2xl p-3 hover:bg-slate-50 transition-colors">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 text-white font-bold ring-4 ring-white shadow-lg">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-xl p-2.5 text-slate-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Déconnexion">
                    <i class="ph ph-sign-out text-lg"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Theme Toggle Button -->
    <div class="border-t border-slate-100 p-4">
        <button onclick="toggleTheme()" class="flex items-center gap-x-3 rounded-2xl p-3 w-full hover:bg-slate-50 transition-colors" title="Basculer le thème">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl transition-colors bg-slate-100 group-hover:bg-slate-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-900 truncate">Basculer le thème</p>
                <p class="text-xs text-slate-500 truncate">Passer du mode clair au mode sombre</p>
            </div>
        </button>
    </div>