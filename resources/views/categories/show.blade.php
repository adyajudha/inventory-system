<x-layouts.app :title="$category->name">
    <x-page-header :title="$category->name" :breadcrumbs="['Categories' => route('admin.categories.index')]">
        <x-slot:actions>
            @can('update', $category)
                <x-link-button :href="route('admin.categories.edit', $category)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $category)
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete this category? This cannot be undone." data-confirm-title="Delete category" data-confirm-button="Delete" data-confirm-variant="danger">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">Delete</x-button>
                </form>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-4 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        <dl class="d-flex flex-column gap-3 small mb-0">
            <div>
                <dt class="text-secondary mb-1">Name</dt>
                <dd class="mb-0">{{ $category->name }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Code</dt>
                <dd class="mb-0">{{ $category->code ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Created</dt>
                <dd class="mb-0">{{ $category->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Updated</dt>
                <dd class="mb-0">{{ $category->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
