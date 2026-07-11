<x-layouts.app :title="'Items'">
    @if ($lowStockCount > 0)
        <div class="mb-4 rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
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

    <div class="mt-4">
        <a href="{{ request()->fullUrlWithQuery(['low_stock' => request()->boolean('low_stock') ? null : 1]) }}"
            class="inline-flex items-center gap-2 rounded-md border px-3 py-1.5 text-sm font-medium {{ request()->boolean('low_stock') ? 'border-amber-300 bg-amber-50 text-amber-700' : 'border-gray-300 bg-white text-gray-600 hover:bg-gray-50' }}">
            Low stock only
        </a>
    </div>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Unit</th>
                    <th class="px-4 py-3"><x-sort-link field="name">Name</x-sort-link></th>
                    <th class="px-4 py-3">SKU</th>
                    <th class="px-4 py-3"><x-sort-link field="quantity">Quantity</x-sort-link></th>
                    <th class="px-4 py-3"><x-sort-link field="minimum_quantity">Minimum</x-sort-link></th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($items as $item)
                    <tr @class(['[&>td]:bg-red-50' => $item->isLowStock()])>
                        <td class="px-4 py-3 text-gray-500">{{ $item->category->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $item->unitOfMeasure->name }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $item->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $item->sku ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$item->isLowStock() ? 'danger' : 'success'">{{ $item->quantity }}</x-badge>
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $item->minimum_quantity }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$item->is_active ? 'success' : 'gray'">{{ $item->is_active ? 'Active' : 'Inactive' }}</x-badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.items.show', $item) }}" class="text-gray-500 hover:text-gray-700">View</a>
                                @can('update', $item)
                                    <a href="{{ route('admin.items.edit', $item) }}" class="text-amber-600 hover:text-amber-700">Edit</a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-400">No items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.app>
