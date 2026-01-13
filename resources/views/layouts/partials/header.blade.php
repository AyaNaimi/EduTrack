<header class="bg-[#0f172a]/80 backdrop-blur-xl border-b border-white/5 h-20 fixed top-0 right-0 left-0 lg:left-72 z-40 transition-all duration-300">
    <div class="flex items-center justify-between h-full px-6 lg:px-8">
        <!-- Left side - Search & Menu -->
        <div class="flex items-center gap-4">
            <!-- Mobile menu button -->
            <button 
                @click="sidebarOpen = !sidebarOpen"
                class="lg:hidden p-2.5 rounded-xl text-slate-400 hover:bg-white/5 hover:text-white transition-colors"
                aria-label="Toggle Sidebar"
            >
                <i class="ph ph-list text-xl"></i>
            </button>
            
            <!-- Search -->
            <div class="hidden sm:block">
                <div class="relative group" x-data="{ searchOpen: false }">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i class="ph ph-magnifying-glass text-slate-500 group-focus-within:text-primary-400 transition-colors text-lg"></i>
                    </div>
                    <input 
                        type="text" 
                        placeholder="Rechercher..." 
                        class="w-64 pl-10 pr-4 py-2.5 rounded-xl border-none bg-white/5 text-sm text-white placeholder-slate-500 ring-1 ring-white/10 focus:ring-2 focus:ring-primary-500/50 focus:bg-white/10 transition-all shadow-sm group-hover:bg-white/10"
                        @focus="searchOpen = true"
                        @click.away="searchOpen = false"
                    >
                    <div class="absolute right-2.5 top-1/2 -translate-y-1/2 flex gap-1">
                        <kbd class="hidden sm:inline-flex h-5 items-center gap-1 rounded border border-white/10 bg-white/5 px-1.5 font-mono text-[10px] font-medium text-slate-500 opacity-100">
                            <span class="text-xs">⌘</span>K
                        </kbd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right side - Actions -->
        <div class="flex items-center gap-3 sm:gap-4">
            <!-- Notifications -->
            <div class="relative" x-data="{ notifOpen: false }">
                <button 
                    @click="notifOpen = !notifOpen"
                    class="relative p-2.5 rounded-xl text-slate-400 hover:bg-white/5 hover:text-white transition-all duration-200"
                    :class="notifOpen ? 'bg-white/5 text-white' : ''"
                >
                    <i class="ph ph-bell text-xl"></i>
                    <span class="absolute top-2 right-2.5 w-2 h-2 rounded-full bg-red-500 ring-2 ring-[#0f172a] animate-pulse"></span>
                </button>

                <!-- Notification Dropdown -->
                <div 
                    x-show="notifOpen"
                    @click.away="notifOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                    class="absolute right-0 mt-3 w-80 md:w-96 bg-[#0f172a] rounded-2xl shadow-xl border border-white/10 overflow-hidden ring-1 ring-black/5"
                    style="display: none;"
                >
                    <div class="p-4 border-b border-white/10 flex justify-between items-center">
                        <h3 class="font-semibold text-white">Notifications</h3>
                        <span class="text-xs font-medium px-2 py-1 rounded-lg bg-primary-500/10 text-primary-400">2 nouvelles</span>
                    </div>
                    <div class="max-h-[24rem] overflow-y-auto scrollbar-thin scrollbar-thumb-slate-700">
                        <!-- Item -->
                        <div class="p-4 hover:bg-white/5 transition-colors cursor-pointer border-b border-white/5 last:border-0 relative group">
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 flex h-10 w-10 items-center justify-center rounded-xl bg-primary-500/10 text-primary-400 border border-primary-500/20 group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph ph-calendar text-lg"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-white group-hover:text-primary-400 transition-colors">Nouvelle année scolaire</p>
                                    <p class="text-xs text-slate-400 mt-0.5 line-clamp-2">L'année scolaire 2025-2026 est maintenant active. Veuillez mettre à jour vos classes.</p>
                                    <p class="text-[10px] text-slate-500 mt-2 font-medium">Il y a 2 heures</p>
                                </div>
                                <div class="self-start">
                                    <div class="w-1.5 h-1.5 rounded-full bg-primary-500"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 border-t border-white/10 bg-white/5">
                        <a href="#" class="flex items-center justify-center gap-2 text-sm text-slate-400 hover:text-white font-medium py-1 transition-colors group">
                            Voir toutes les notifications
                            <i class="ph ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="h-8 w-px bg-white/10 mx-1"></div>

            <!-- User Menu -->
            <div class="relative" x-data="{ showUserMenu: false }">
                <button
                    @click="showUserMenu = !showUserMenu"
                    class="flex items-center gap-3 rounded-xl p-1.5 pr-3 hover:bg-white/5 transition-all duration-200 border border-transparent hover:border-white/5"
                    :class="showUserMenu ? 'bg-white/5 border-white/5' : ''"
                >
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-primary-500 to-primary-600 text-white font-bold shadow-lg shadow-primary-500/20 ring-2 ring-[#0f172a]">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-sm font-semibold text-white leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-400 font-medium capitalize">{{ auth()->user()->roles->first()?->name ?? 'Utilisateur' }}</p>
                    </div>
                    <i class="ph ph-caret-down text-slate-500 transition-transform duration-200" :class="showUserMenu ? 'rotate-180' : ''"></i>
                </button>

                <div
                    x-show="showUserMenu"
                    @click.away="showUserMenu = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                    class="absolute right-0 mt-3 w-60 bg-[#0f172a] rounded-2xl shadow-xl border border-white/10 overflow-hidden ring-1 ring-black/5 z-50"
                    style="display: none;"
                >
                    <div class="p-4 border-b border-white/10 bg-white/5">
                        <p class="text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <div class="p-2 space-y-1">
                        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-300 hover:text-white hover:bg-white/5 transition-all group">
                            <i class="ph ph-user text-lg text-slate-500 group-hover:text-primary-400 transition-colors"></i>
                            Mon Profil
                        </a>
                        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-300 hover:text-white hover:bg-white/5 transition-all group">
                            <i class="ph ph-gear text-lg text-slate-500 group-hover:text-primary-400 transition-colors"></i>
                            Paramètres
                        </a>
                    </div>
                    <div class="p-2 border-t border-white/10">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-sm text-red-400 hover:bg-red-500/10 transition-all group">
                                <i class="ph ph-sign-out text-lg group-hover:scale-110 transition-transform"></i>
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
