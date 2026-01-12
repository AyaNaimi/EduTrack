@props([
    'viewRoute' => null,
    'editRoute' => null,
    'deleteRoute' => null,
    'viewPermission' => null,
    'editPermission' => null,
    'deletePermission' => null,
    'itemId' => null
])

<div class="flex items-center gap-2">
    {{-- Voir --}}
    @if($viewRoute && (!$viewPermission || auth()->user()->can($viewPermission)))
        <a href="{{ $viewRoute }}" class="text-blue-600 hover:text-blue-800" title="Voir">
            <i class="ph ph-eye text-lg"></i>
        </a>
    @endif

    {{-- Modifier --}}
    @if($editRoute && $editPermission)
        @can($editPermission)
            <a href="{{ $editRoute }}" class="text-green-600 hover:text-green-800" title="Modifier">
                <i class="ph ph-pencil text-lg"></i>
            </a>
        @endcan
    @endif

    {{-- Supprimer --}}
    @if($deleteRoute && $deletePermission)
        @can($deletePermission)
            <form action="{{ $deleteRoute }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                    <i class="ph ph-trash text-lg"></i>
                </button>
            </form>
        @endcan
    @endif
</div>
