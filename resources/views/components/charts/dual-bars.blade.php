@props(['labels', 'in', 'out'])

@php
    $max = max(1, ...$in, ...$out);
    $hasMovements = array_sum($in) + array_sum($out) > 0;
@endphp

@if (! $hasMovements)
    <p class="small text-secondary mb-0 py-4 text-center">No stock movements in the last 30 days.</p>
@else
<div>
    <div class="mb-2 d-flex align-items-center gap-3 small text-secondary">
        <span class="d-flex align-items-center gap-1"><span class="rounded-circle bg-success" style="width: 0.5rem; height: 0.5rem;"></span> In</span>
        <span class="d-flex align-items-center gap-1"><span class="rounded-circle bg-danger" style="width: 0.5rem; height: 0.5rem;"></span> Out</span>
    </div>
    <div class="d-flex align-items-end gap-1 overflow-x-auto" style="height: 8rem;">
        @foreach ($labels as $index => $label)
            <div class="dual-bars-col flex-fill d-flex flex-column align-items-center gap-1" title="{{ $label }}: {{ $in[$index] }} in / {{ $out[$index] }} out">
                <div class="w-100 d-flex align-items-end gap-1" style="height: 6rem;">
                    <div class="flex-fill bg-success rounded-top" style="height: {{ $in[$index] > 0 ? max(2, round($in[$index] / $max * 100)) : 0 }}%"></div>
                    <div class="flex-fill bg-danger rounded-top" style="height: {{ $out[$index] > 0 ? max(2, round($out[$index] / $max * 100)) : 0 }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-1 d-flex justify-content-between text-secondary" style="font-size: 0.625rem;">
        <span>{{ $labels[0] ?? '' }}</span>
        <span>{{ $labels[count($labels) - 1] ?? '' }}</span>
    </div>
</div>
@endif
