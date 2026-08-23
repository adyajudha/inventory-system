@props(['href', 'variant' => 'primary'])

@php
    $variants = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-outline-secondary',
    ];
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn '.($variants[$variant] ?? $variants['primary'])]) }}>
    {{ $slot }}
</a>
