@php($contentBlock = $contentBlock ?? null)

<div class="space-y-4">
    <div>
        <x-input-label for="key" value="Key" required />
        <x-text-input id="key" name="key" value="{{ old('key', $contentBlock?->key) }}" required autofocus :disabled="(bool) $contentBlock" />
        <p class="mt-1 text-xs text-gray-400">Used in code to look up this block. Cannot be changed after creation.</p>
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

    <div class="flex items-center gap-2">
        <x-checkbox id="is_visible" name="is_visible" value="1" @checked(old('is_visible', $contentBlock?->is_visible ?? true)) />
        <x-input-label for="is_visible" value="Visible" />
        <x-input-error for="is_visible" />
    </div>
</div>
