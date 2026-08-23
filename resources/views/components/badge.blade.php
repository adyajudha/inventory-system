@props(['color' => 'gray'])

@php
    $colors = [
        'success' => 'text-bg-success',
        'danger' => 'text-bg-danger',
        'warning' => 'text-bg-warning',
        'gray' => 'text-bg-secondary',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'badge rounded-pill '.($colors[$color] ?? $colors['gray'])]) }}>
    {{ $slot }}
</span>
