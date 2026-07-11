@props(['href', 'active' => false])

<a href="{{ $href }}"
    @class([
        'block rounded-md px-3 py-2 text-sm font-medium',
        'bg-amber-50 text-amber-700' => $active,
        'text-gray-700 hover:bg-gray-100' => ! $active,
    ])>
    {{ $slot }}
</a>
