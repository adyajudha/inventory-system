@props(['label'])

<div>
    <p class="nav-group-label mb-0">{{ $label }}</p>
    <div class="mt-2 d-flex flex-column gap-1">
        {{ $slot }}
    </div>
</div>
