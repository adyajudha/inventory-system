@props(['labels', 'in', 'out'])

@php
    $max = max(1, ...$in, ...$out);
@endphp

<div>
    <div class="mb-2 flex items-center gap-4 text-xs text-gray-500">
        <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-green-500"></span> In</span>
        <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-red-500"></span> Out</span>
    </div>
    <div class="flex h-32 items-end gap-0.5 overflow-x-auto">
        @foreach ($labels as $index => $label)
            <div class="flex flex-1 flex-col items-center gap-0.5" title="{{ $label }}: {{ $in[$index] }} in / {{ $out[$index] }} out">
                <div class="flex h-24 w-full items-end gap-px">
                    <div class="flex-1 rounded-t bg-green-500" style="height: {{ $in[$index] > 0 ? max(2, round($in[$index] / $max * 100)) : 0 }}%"></div>
                    <div class="flex-1 rounded-t bg-red-500" style="height: {{ $out[$index] > 0 ? max(2, round($out[$index] / $max * 100)) : 0 }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-1 flex justify-between text-[10px] text-gray-400">
        <span>{{ $labels[0] ?? '' }}</span>
        <span>{{ $labels[count($labels) - 1] ?? '' }}</span>
    </div>
</div>
