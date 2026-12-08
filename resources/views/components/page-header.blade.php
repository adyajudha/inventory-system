@props(['title', 'subtitle' => null, 'breadcrumbs' => [], 'current' => null])

{{-- $breadcrumbs: [label => url] for the pages above this one; $current defaults to the title. --}}
<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="page-header-title">
        @if ($breadcrumbs)
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb page-breadcrumb mb-1">
                    @foreach ($breadcrumbs as $label => $url)
                        <li class="breadcrumb-item"><a href="{{ $url }}" class="text-decoration-none">{{ $label }}</a></li>
                    @endforeach
                    <li class="breadcrumb-item active text-truncate" aria-current="page">{{ $current ?? $title }}</li>
                </ol>
            </nav>
        @endif
        <h1 class="fs-4 fw-semibold mb-0">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 mb-0 small text-secondary">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="page-header-actions d-flex flex-wrap align-items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
