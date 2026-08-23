@php($category = $category ?? null)

<div class="d-flex flex-column gap-3">
    <div>
        <x-input-label for="name" value="Name" required />
        <x-text-input id="name" name="name" value="{{ old('name', $category?->name) }}" required autofocus />
        <x-input-error for="name" />
    </div>

    <div>
        <x-input-label for="code" value="Code" />
        <x-text-input id="code" name="code" value="{{ old('code', $category?->code) }}" />
        <x-input-error for="code" />
    </div>
</div>
