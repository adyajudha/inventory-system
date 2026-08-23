@php($department = $department ?? null)

<div class="d-flex flex-column gap-3">
    <div>
        <x-input-label for="name" value="Name" required />
        <x-text-input id="name" name="name" value="{{ old('name', $department?->name) }}" required autofocus />
        <x-input-error for="name" />
    </div>

    <div>
        <x-input-label for="code" value="Code" />
        <x-text-input id="code" name="code" value="{{ old('code', $department?->code) }}" />
        <x-input-error for="code" />
    </div>
</div>
