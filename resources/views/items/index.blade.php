<x-layouts.app :title="'Items'">
    @if ($lowStockCount > 0)
        <div class="alert alert-warning small py-2 px-3 mb-3">
            {{ $lowStockCount }} item(s) at or below minimum stock.
        </div>
    @endif

    <x-page-header title="Items">
        <x-slot:actions>
            <x-search-form placeholder="Search items..." />
            @can('create', App\Models\Item::class)
                <x-link-button :href="route('admin.items.create')">+ New Item</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-3">
        <a href="{{ request()->fullUrlWithQuery(['low_stock' => request()->boolean('low_stock') ? null : 1]) }}"
            class="btn btn-sm {{ request()->boolean('low_stock') ? 'btn-warning' : 'btn-outline-secondary' }}">
            Low stock only
        </a>
    </div>

    <div class="mt-3 border rounded-3 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase text-secondary">
                    <tr>
                        <th>Category</th>
                        <th>Unit</th>
                        <th><x-sort-link field="name">Name</x-sort-link></th>
                        <th>SKU</th>
                        <th><x-sort-link field="quantity">Quantity</x-sort-link></th>
                        <th><x-sort-link field="minimum_quantity">Minimum</x-sort-link></th>
                        <th>Active</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr @class(['table-danger' => $item->isLowStock()])>
                            <td class="text-secondary">{{ $item->category->name }}</td>
                            <td class="text-secondary">{{ $item->unitOfMeasure->name }}</td>
                            <td class="fw-medium">{{ $item->name }}</td>
                            <td class="text-secondary">{{ $item->sku ?? '-' }}</td>
                            <td>
                                <x-badge :color="$item->isLowStock() ? 'danger' : 'success'">{{ $item->quantity }}</x-badge>
                            </td>
                            <td class="text-secondary">{{ $item->minimum_quantity }}</td>
                            <td>
                                <x-badge :color="$item->is_active ? 'success' : 'gray'">{{ $item->is_active ? 'Active' : 'Inactive' }}</x-badge>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="{{ route('admin.items.show', $item) }}" class="link-secondary text-decoration-none">View</a>
                                    @can('update', $item)
                                        <a href="{{ route('admin.items.edit', $item) }}" class="text-decoration-none">Edit</a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">No items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $items->links() }}</div>
</x-layouts.app>
