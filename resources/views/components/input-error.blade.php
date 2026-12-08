@props(['for'])

@error($for)
    <p id="{{ str_replace('.', '-', $for) }}-error" {{ $attributes->merge(['class' => 'mt-1 small text-danger']) }}>{{ $message }}</p>
@enderror
