@extends('layouts.dashboard')

@section('page-title', 'Spécialités')

@section('content')
<div class="space-y-6 animate-fadeInUp">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-emphasis">Spécialités</h1>
            <p class="mt-1 text-sm" style="color: var(--text-muted)">Gérer les spécialités de l'établissement</p>
        </div>
        <a href="{{ route('specialites.create') }}" class="btn-primary inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium hover-lift transition-all duration-300">
            <i class="ph ph-plus h-5 w-5 mr-2"></i>
            Ajouter une spécialité
        </a>
    </div>

    <div class="glass-panel rounded-3xl overflow-hidden animate-fadeInUp" style="animation-delay: 0.2s;">
        <div class="px-6 py-4 border-b" style="border-color: var(--border-secondary)">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold" style="color: var(--text-primary)">Liste des spécialités</h3>
                <div class="flex items-center space-x-2">
                    <div class="relative">
                        <i class="ph ph-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2" style="color: var(--text-muted)"></i>
                        <input
                            type="text"
                            placeholder="Rechercher..."
                            class="pl-10 pr-4 py-2 rounded-xl text-sm focus:outline-none focus:ring-2 transition-all duration-300"
                            style="background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text-primary)"
                        >
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr style="background: var(--bg-tertiary); border-bottom: 2px solid var(--border-primary)">
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Libellé</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider" style="color: var(--text-tertiary)">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($specialites as $specialite)
                    <tr style="border-bottom: 1px solid var(--border-secondary)" class="hover-lift transition-all duration-300" style="background: var(--bg-primary)">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold" style="color: var(--text-primary)">{{ $specialite->libelle }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary)">
                            <span class="px-2 py-1 rounded-lg text-xs font-medium" style="background: var(--bg-tertiary); color: var(--accent)">{{ $specialite->code }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary)">{{ $specialite->description ?: '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('specialites.edit', $specialite->id) }}" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium hover-lift transition-all duration-300" style="color: var(--accent); background: rgba(139, 92, 246, 0.1)">
                                    <i class="ph ph-pencil"></i>
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('specialites.destroy', $specialite->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer la spécialité {{ $specialite->libelle }} ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium hover-lift transition-all duration-300" style="color: var(--error); background: rgba(239, 68, 68, 0.1)">
                                        <i class="ph ph-trash"></i>
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full" style="background: var(--bg-tertiary); color: var(--text-muted)">
                                    <i class="ph ph-book text-xl"></i>
                                </div>
                                <p class="text-sm" style="color: var(--text-muted)">Aucune spécialité trouvée</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t" style="border-color: var(--border-secondary)">
            {{ $specialites->links() }}
        </div>
    </div>
</div>
@endsection