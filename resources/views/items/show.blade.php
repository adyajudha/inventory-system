<x-layouts.app :title="$item->name">
    <x-page-header :title="$item->name">
        <x-slot:actions>
            @can('update', $item)
                <x-link-button :href="route('admin.items.edit', $item)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $item)
                <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Delete this item?')">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">Delete</x-button>
                </form>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-6 max-w-2xl rounded-lg border border-gray-200 bg-white p-6">
        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-gray-500">Category</dt>
                <dd class="mt-1 text-gray-900">{{ $item->category->name }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Unit of measure</dt>
                <dd class="mt-1 text-gray-900">{{ $item->unitOfMeasure->name }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">SKU</dt>
                <dd class="mt-1 text-gray-900">{{ $item->sku ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Active</dt>
                <dd class="mt-1">
                    <x-badge :color="$item->is_active ? 'success' : 'gray'">{{ $item->is_active ? 'Active' : 'Inactive' }}</x-badge>
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">Quantity</dt>
                <dd class="mt-1">
                    <x-badge :color="$item->isLowStock() ? 'danger' : 'success'">{{ $item->quantity }}</x-badge>
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">Minimum quantity</dt>
                <dd class="mt-1 text-gray-900">{{ $item->minimum_quantity }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-gray-500">Description</dt>
                <dd class="mt-1 whitespace-pre-wrap text-gray-900">{{ $item->description ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Created</dt>
                <dd class="mt-1 text-gray-900">{{ $item->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Updated</dt>
                <dd class="mt-1 text-gray-900">{{ $item->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
