<x-layouts.app :title="$item->name">
    <x-page-header :title="$item->name" :breadcrumbs="['Items' => route('admin.items.index')]">
        <x-slot:actions>
            @can('update', $item)
                <x-link-button :href="route('admin.items.edit', $item)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $item)
                <form method="POST" action="{{ route('admin.items.destroy', $item) }}" data-confirm="Delete this item? This cannot be undone." data-confirm-title="Delete item" data-confirm-button="Delete" data-confirm-variant="danger">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">Delete</x-button>
                </form>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-4 border rounded-3 bg-white p-4" style="max-width: 42rem;">
        <dl class="row g-3 small mb-0">
            <div class="col-12 col-sm-6">
                <dt class="text-secondary mb-1">Category</dt>
                <dd class="mb-0">{{ $item->category->name }}</dd>
            </div>
            <div class="col-12 col-sm-6">
                <dt class="text-secondary mb-1">Unit of measure</dt>
                <dd class="mb-0">{{ $item->unitOfMeasure->name }}</dd>
            </div>
            <div class="col-12 col-sm-6">
                <dt class="text-secondary mb-1">SKU</dt>
                <dd class="mb-0">{{ $item->sku ?? '-' }}</dd>
            </div>
            <div class="col-12 col-sm-6">
                <dt class="text-secondary mb-1">Active</dt>
                <dd class="mb-0">
                    <x-badge :color="$item->is_active ? 'success' : 'gray'">{{ $item->is_active ? 'Active' : 'Inactive' }}</x-badge>
                </dd>
            </div>
            <div class="col-12 col-sm-6">
                <dt class="text-secondary mb-1">Quantity</dt>
                <dd class="mb-0">
                    <x-badge :color="$item->isLowStock() ? 'danger' : 'success'">{{ $item->quantity }}</x-badge>
                </dd>
            </div>
            <div class="col-12 col-sm-6">
                <dt class="text-secondary mb-1">Minimum quantity</dt>
                <dd class="mb-0">{{ $item->minimum_quantity }}</dd>
            </div>
            <div class="col-12">
                <dt class="text-secondary mb-1">Description</dt>
                <dd class="mb-0" style="white-space: pre-wrap;">{{ $item->description ?? '-' }}</dd>
            </div>
            <div class="col-12 col-sm-6">
                <dt class="text-secondary mb-1">Created</dt>
                <dd class="mb-0">{{ $item->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div class="col-12 col-sm-6">
                <dt class="text-secondary mb-1">Updated</dt>
                <dd class="mb-0">{{ $item->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
