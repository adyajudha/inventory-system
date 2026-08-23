@props(['variant' => 'primary', 'type' => 'button'])

@php
    $variants = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-outline-secondary',
        'danger' => 'btn-danger',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn '.($variants[$variant] ?? $variants['primary'])]) }}>
    {{ $slot }}
</button>
