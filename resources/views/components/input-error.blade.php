@props(['for'])

@error($for)
    <p {{ $attributes->merge(['class' => 'mt-1 small text-danger']) }}>{{ $message }}</p>
@enderror
