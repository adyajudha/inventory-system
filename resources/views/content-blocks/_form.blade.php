@php($contentBlock = $contentBlock ?? null)

<div class="d-flex flex-column gap-3">
    <div>
        <x-input-label for="key" value="Key" required />
        <x-text-input id="key" name="key" value="{{ old('key', $contentBlock?->key) }}" required autofocus :disabled="(bool) $contentBlock" />
        <p class="mt-1 small text-secondary">Used in code to look up this block. Cannot be changed after creation.</p>
        <x-input-error for="key" />
    </div>

    <div>
        <x-input-label for="title" value="Title" />
        <x-text-input id="title" name="title" value="{{ old('title', $contentBlock?->title) }}" />
        <x-input-error for="title" />
    </div>

    <div>
        <x-input-label for="body" value="Body (HTML)" />
        <x-textarea id="body" name="body" rows="8">{{ old('body', $contentBlock?->body) }}</x-textarea>
        <x-input-error for="body" />
    </div>

    <div class="form-check">
        <x-checkbox id="is_visible" name="is_visible" value="1" class="form-check-input" @checked(old('is_visible', $contentBlock?->is_visible ?? true)) />
        <label for="is_visible" class="form-check-label">Visible</label>
        <x-input-error for="is_visible" />
    </div>
</div>
