@php($unitOfMeasure = $unitOfMeasure ?? null)

<div class="d-flex flex-column gap-3">
    <div>
        <x-input-label for="name" value="Name" required />
        <x-text-input id="name" name="name" value="{{ old('name', $unitOfMeasure?->name) }}" required autofocus />
        <x-input-error for="name" />
    </div>

    <div>
        <x-input-label for="symbol" value="Symbol" required />
        <x-text-input id="symbol" name="symbol" value="{{ old('symbol', $unitOfMeasure?->symbol) }}" required />
        <x-input-error for="symbol" />
    </div>
</div>
