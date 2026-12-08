@props(['value' => null, 'required' => false])

<label {{ $attributes->merge(['class' => 'form-label']) }}>
    {{ $value ?? $slot }}
    @if ($required)
        <span class="text-danger" aria-hidden="true">*</span><span class="visually-hidden">(required)</span>
    @endif
</label>
