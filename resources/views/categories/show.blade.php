<x-layouts.app :title="$category->name">
    <x-page-header :title="$category->name">
        <x-slot:actions>
            @can('update', $category)
                <x-link-button :href="route('admin.categories.edit', $category)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $category)
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">Delete</x-button>
                </form>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-6 max-w-lg rounded-lg border border-gray-200 bg-white p-6">
        <dl class="space-y-4 text-sm">
            <div>
                <dt class="text-gray-500">Name</dt>
                <dd class="mt-1 text-gray-900">{{ $category->name }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Code</dt>
                <dd class="mt-1 text-gray-900">{{ $category->code ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Created</dt>
                <dd class="mt-1 text-gray-900">{{ $category->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Updated</dt>
                <dd class="mt-1 text-gray-900">{{ $category->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
