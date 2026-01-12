@props([
    'permission',
    'href' => '#',
    'icon' => '',
    'color' => 'primary',
    'type' => 'link' // 'link' ou 'button'
])

@can($permission)
    @if($type === 'button')
        <button {{ $attributes->merge(['class' => "inline-flex items-center px-4 py-2 bg-{$color}-600 hover:bg-{$color}-700 text-white rounded-lg transition-colors"]) }}>
            @if($icon)
                <i class="ph {{ $icon }} mr-2"></i>
            @endif
            {{ $slot }}
        </button>
    @else
        <a href="{{ $href }}" {{ $attributes->merge(['class' => "inline-flex items-center px-4 py-2 bg-{$color}-600 hover:bg-{$color}-700 text-white rounded-lg transition-colors"]) }}>
            @if($icon)
                <i class="ph {{ $icon }} mr-2"></i>
            @endif
            {{ $slot }}
        </a>
    @endif
@endcan
