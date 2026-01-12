@php
    $user = auth()->user();
    $userRole = $user->roles->pluck('name')->first();
@endphp

<!-- Role-specific Sidebar Navigation -->
<div class="fixed inset-y-0 left-0 z-50 w-72 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out bg-white border-r border-gray-200 shadow-xl" x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" @click.away="sidebarOpen = false">
    
    <!-- Sidebar Header -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl {{ $userRole === 'Administrateur' ? 'bg-gradient-to-br from-blue-600 to-purple-600' : ($userRole === 'Professeur' ? 'bg-gradient-to-br from-green-600 to-teal-600' : ($userRole === 'Eleve' ? 'bg-gradient-to-br from-pink-600 to-orange-600' : 'bg-gradient-to-br from-blue-600 to-cyan-600')) }} flex items-center justify-center shadow-lg">
                <i class="ph ph-user text-white text-xl"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">{{ $user->prenom ?? '' }} {{ $user->nom ?? '' }}</h2>
                <p class="text-sm text-gray-600 capitalize">{{ $userRole }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation Links -->
    <nav class="p-6 space-y-2">
        <!-- Admin/Director/Secretaire Navigation -->
        @if(in_array($userRole, ['Administrateur', 'Directeur', 'Secretaire']))
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('dashboard*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-house text-lg"></i>
                <span>Tableau de bord</span>
            </a>
            
            <a href="{{ route('eleves.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('eleves*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-users text-lg"></i>
                <span>Élèves</span>
            </a>
            
            <a href="{{ route('professeurs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('professeurs*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-chalkboard-teacher text-lg"></i>
                <span>Professeurs</span>
            </a>
            
            <a href="{{ route('classes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('classes*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-building text-lg"></i>
                <span>Classes</span>
            </a>
            
            <a href="{{ route('matieres.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('matieres*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-book text-lg"></i>
                <span>Matières</span>
            </a>
            
            <a href="{{ route('evaluations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('evaluations*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-clipboard-text text-lg"></i>
                <span>Évaluations</span>
            </a>
            
            <a href="{{ route('bulletins.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('bulletins*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-file-text text-lg"></i>
                <span>Bulletins</span>
            </a>
            
            <a href="{{ route('absences.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('absences*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-calendar-x text-lg"></i>
                <span>Absences</span>
            </a>
            
            <a href="{{ route('documents.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('documents*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-folder text-lg"></i>
                <span>Documents</span>
            </a>

        <!-- Professeur Navigation -->
        @elseif($userRole === 'Professeur')
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('dashboard*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-house text-lg"></i>
                <span>Tableau de bord</span>
            </a>
            
            <a href="{{ route('evaluations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('evaluations*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-clipboard-text text-lg"></i>
                <span>Mes Évaluations</span>
            </a>
            
            <a href="{{ route('notes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('notes*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-chart-line text-lg"></i>
                <span>Mes Notes</span>
            </a>
            
            <a href="{{ route('absences.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('absences*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-calendar-x text-lg"></i>
                <span>Mes Absences</span>
            </a>
            
            <a href="{{ route('emploi-du-temps.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('emploi-du-temps*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-calendar text-lg"></i>
                <span>Mon Emploi du Temps</span>
            </a>
            
            <a href="{{ route('documents.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('documents*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-folder text-lg"></i>
                <span>Mes Documents</span>
            </a>

        <!-- Élève Navigation -->
        @elseif($userRole === 'Eleve')
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('dashboard*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-house text-lg"></i>
                <span>Tableau de bord</span>
            </a>
            
            <a href="{{ route('notes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('notes*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-chart-line text-lg"></i>
                <span>Mes Notes</span>
            </a>
            
            <a href="{{ route('absences.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('absences*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-calendar-x text-lg"></i>
                <span>Mes Absences</span>
            </a>
            
            <a href="{{ route('emploi-du-temps.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('emploi-du-temps*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-calendar text-lg"></i>
                <span>Mon Emploi du Temps</span>
            </a>
            
            <a href="{{ route('documents.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('documents*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-folder text-lg"></i>
                <span>Mes Documents</span>
            </a>

        <!-- Parent Navigation -->
        @elseif($userRole === 'Parent')
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('dashboard*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-house text-lg"></i>
                <span>Tableau de bord</span>
            </a>
            
            <a href="{{ route('eleves.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('eleves*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-users text-lg"></i>
                <span>Mes Enfants</span>
            </a>
            
            <a href="{{ route('notes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('notes*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-chart-line text-lg"></i>
                <span>Notes de mes Enfants</span>
            </a>
            
            <a href="{{ route('absences.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('absences*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-calendar-x text-lg"></i>
                <span>Absences de mes Enfants</span>
            </a>
            
            <a href="{{ route('documents.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('documents*') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                <i class="ph ph-folder text-lg"></i>
                <span>Documents</span>
            </a>
        @endif
    </nav>

    <!-- Sidebar Footer -->
    <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-gray-200 bg-gray-50">
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition-colors">
                <i class="ph ph-sign-out text-lg"></i>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>
</div>

<!-- Mobile Overlay -->
<div class="lg:hidden" x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    <div class="fixed inset-0 bg-black bg-opacity-50 z-40"></div>
</div>