<x-layouts.app :title="$contentBlock->key">
    <x-page-header :title="$contentBlock->key">
        <x-slot:actions>
            @can('update', $contentBlock)
                <x-link-button :href="route('admin.content-blocks.edit', $contentBlock)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $contentBlock)
                <form method="POST" action="{{ route('admin.content-blocks.destroy', $contentBlock) }}" onsubmit="return confirm('Delete this content block?')">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">Delete</x-button>
                </form>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-6 max-w-2xl rounded-lg border border-gray-200 bg-white p-6">
        <dl class="space-y-4 text-sm">
            <div>
                <dt class="text-gray-500">Title</dt>
                <dd class="mt-1 text-gray-900">{{ $contentBlock->title ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Visible</dt>
                <dd class="mt-1">
                    <x-badge :color="$contentBlock->is_visible ? 'success' : 'gray'">
                        {{ $contentBlock->is_visible ? 'Visible' : 'Hidden' }}
                    </x-badge>
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">Body</dt>
                <dd class="mt-1 whitespace-pre-wrap text-gray-900">{{ $contentBlock->body ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Created</dt>
                <dd class="mt-1 text-gray-900">{{ $contentBlock->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Updated</dt>
                <dd class="mt-1 text-gray-900">{{ $contentBlock->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
