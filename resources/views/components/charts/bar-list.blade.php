@props(['items', 'color' => 'bg-blue-500'])

@php
    $max = max(1, $items->max('total'));
@endphp

<div class="space-y-3">
    @forelse ($items as $item)
        <div>
            <div class="mb-1 flex items-center justify-between text-sm">
                <span class="text-gray-700">{{ $item->department }}</span>
                <span class="font-medium text-gray-900">{{ $item->total }}</span>
            </div>
            <div class="h-2 w-full rounded-full bg-gray-100">
                <div class="h-2 rounded-full {{ $color }}" style="width: {{ max(2, round($item->total / $max * 100)) }}%"></div>
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-400">No data yet.</p>
    @endforelse
</div>
