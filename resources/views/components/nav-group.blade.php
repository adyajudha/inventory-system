@props(['label'])

<div>
    <p class="px-3 text-xs font-semibold uppercase tracking-wider text-gray-400">{{ $label }}</p>
    <div class="mt-2 space-y-1">
        {{ $slot }}
    </div>
</div>
