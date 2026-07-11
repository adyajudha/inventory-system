@props(['placeholder' => 'Search...'])

<form method="GET" class="flex items-center gap-2">
    @foreach (request()->except(['search', 'page']) as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
    <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ $placeholder }}"
        class="block w-64 rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
    <x-button type="submit" variant="secondary">Search</x-button>
    @if (request('search'))
        <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
    @endif
</form>
