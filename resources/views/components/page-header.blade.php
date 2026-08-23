@props(['title', 'subtitle' => null])

<div class="d-flex align-items-center justify-content-between">
    <div>
        <h1 class="fs-4 fw-semibold mb-0">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 mb-0 small text-secondary">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="d-flex align-items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
