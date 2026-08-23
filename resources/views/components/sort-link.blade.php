@props(['field'])

@php
    $currentSort = request('sort');
    $currentDirection = request('direction', 'asc');
    $isActive = $currentSort === $field;
    $nextDirection = $isActive && $currentDirection === 'asc' ? 'desc' : 'asc';
@endphp

<a href="{{ request()->fullUrlWithQuery(['sort' => $field, 'direction' => $nextDirection]) }}"
    class="d-inline-flex align-items-center gap-1 text-decoration-none">
    {{ $slot }}
    @if ($isActive)
        <span class="text-secondary">{{ $currentDirection === 'asc' ? '▲' : '▼' }}</span>
    @endif
</a>
