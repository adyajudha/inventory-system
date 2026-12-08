<x-layouts.app :title="$contentBlock->key">
    <x-page-header :title="$contentBlock->key" :breadcrumbs="['Content Blocks' => route('admin.content-blocks.index')]">
        <x-slot:actions>
            @can('update', $contentBlock)
                <x-link-button :href="route('admin.content-blocks.edit', $contentBlock)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $contentBlock)
                <form method="POST" action="{{ route('admin.content-blocks.destroy', $contentBlock) }}" data-confirm="Delete this content block? This cannot be undone." data-confirm-title="Delete content block" data-confirm-button="Delete" data-confirm-variant="danger">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">Delete</x-button>
                </form>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-4 border rounded-3 bg-white p-4" style="max-width: 42rem;">
        <dl class="d-flex flex-column gap-3 small mb-0">
            <div>
                <dt class="text-secondary mb-1">Title</dt>
                <dd class="mb-0">{{ $contentBlock->title ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Visible</dt>
                <dd class="mb-0">
                    <x-badge :color="$contentBlock->is_visible ? 'success' : 'gray'">
                        {{ $contentBlock->is_visible ? 'Visible' : 'Hidden' }}
                    </x-badge>
                </dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Body</dt>
                <dd class="mb-0" style="white-space: pre-wrap;">{{ $contentBlock->body ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Created</dt>
                <dd class="mb-0">{{ $contentBlock->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Updated</dt>
                <dd class="mb-0">{{ $contentBlock->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
