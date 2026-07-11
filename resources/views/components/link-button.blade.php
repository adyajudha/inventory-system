@props(['href', 'variant' => 'primary'])

@php
    $variants = [
        'primary' => 'bg-amber-600 text-white hover:bg-amber-700',
        'secondary' => 'bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50',
    ];
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-x-1.5 rounded-md px-3 py-2 text-sm font-semibold shadow-sm '.($variants[$variant] ?? $variants['primary'])]) }}>
    {{ $slot }}
</a>
