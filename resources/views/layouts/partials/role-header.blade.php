@php
    $user = auth()->user();
    $userRole = $user->roles->pluck('name')->first();
@endphp

<!-- Role-specific Top Navigation -->
<header class="fixed top-0 left-0 right-0 z-40 bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Mobile Menu Button -->
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors">
                <i class="ph ph-list text-xl" x-show="!sidebarOpen"></i>
                <i class="ph ph-x text-xl" x-show="sidebarOpen"></i>
            </button>

            <!-- Logo and Role Indicator -->
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl {{ $userRole === 'Administrateur' ? 'bg-gradient-to-br from-blue-600 to-purple-600' : ($userRole === 'Professeur' ? 'bg-gradient-to-br from-green-600 to-teal-600' : ($userRole === 'Eleve' ? 'bg-gradient-to-br from-pink-600 to-orange-600' : 'bg-gradient-to-br from-blue-600 to-cyan-600')) }} flex items-center justify-center shadow-lg">
                        <i class="ph ph-school text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">EduTrack</h1>
                        <p class="text-xs text-gray-600 capitalize">{{ $userRole }}</p>
                    </div>
                </div>
            </div>

            <!-- User Menu -->
            <div class="flex items-center gap-4">
                <!-- Notifications -->
                <button class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-md transition-colors">
                    <i class="ph ph-bell text-lg"></i>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>

                <!-- User Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-3 px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors border border-gray-200">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center">
                            <span class="text-white text-sm font-semibold">{{ substr($user->prenom ?? '', 0, 1) }}{{ substr($user->nom ?? '', 0, 1) }}</span>
                        </div>
                        <span class="hidden md:block text-sm font-medium">{{ $user->prenom ?? '' }}</span>
                        <i class="ph ph-caret-down text-gray-600"></i>
                    </button>

                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                        <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="ph ph-user text-gray-600"></i>
                            <span>Profil</span>
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="ph ph-gear text-gray-600"></i>
                            <span>Paramètres</span>
                        </a>
                        <hr class="my-2 border-gray-200">
                        <form method="POST" action="{{ route('logout') }}" class="px-4 py-2">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                <i class="ph ph-sign-out"></i>
                                <span>Déconnexion</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>