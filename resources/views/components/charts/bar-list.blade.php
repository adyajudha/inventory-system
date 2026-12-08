@props(['items', 'color' => 'bg-primary'])

@php
    $max = max(1, $items->max('total'));
@endphp

<div class="d-flex flex-column gap-3">
    @forelse ($items as $item)
        <div class="bar-list-row">
            <div class="mb-1 d-flex align-items-center justify-content-between small">
                <span class="text-secondary">{{ $item->department }}</span>
                <span class="fw-medium">{{ $item->total }}</span>
            </div>
            <div class="progress">
                <div class="progress-bar {{ $color }}" style="width: {{ max(2, round($item->total / $max * 100)) }}%"></div>
            </div>
        </div>
    @empty
        <p class="small text-secondary mb-0 py-4 text-center">No items issued yet.</p>
    @endforelse
</div>
