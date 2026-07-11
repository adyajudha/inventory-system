@props(['field'])

@php
    $currentSort = request('sort');
    $currentDirection = request('direction', 'asc');
    $isActive = $currentSort === $field;
    $nextDirection = $isActive && $currentDirection === 'asc' ? 'desc' : 'asc';
@endphp

<a href="{{ request()->fullUrlWithQuery(['sort' => $field, 'direction' => $nextDirection]) }}"
    class="inline-flex items-center gap-1 hover:text-gray-700">
    {{ $slot }}
    @if ($isActive)
        <span class="text-gray-400">{{ $currentDirection === 'asc' ? '▲' : '▼' }}</span>
    @endif
</a>
