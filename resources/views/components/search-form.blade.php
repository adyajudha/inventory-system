@props(['placeholder' => 'Search...'])

<form method="GET" role="search" class="search-form d-flex align-items-center gap-2">
    @foreach (request()->except(['search', 'page']) as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
    <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ $placeholder }}"
        class="form-control form-control-sm search-input" aria-label="{{ $placeholder }}">
    <x-button type="submit" variant="secondary">Search</x-button>
    @if (request('search'))
        <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="small text-secondary">Clear</a>
    @endif
</form>
