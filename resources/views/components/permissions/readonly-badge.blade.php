@props(['show' => true])

@if($show)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700']) }}>
        <i class="ph ph-lock mr-1"></i>
        Consultation seule
    </span>
@endif
