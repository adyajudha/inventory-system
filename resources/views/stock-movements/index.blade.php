<x-layouts.app :title="'Stock Adjustments'">
    <x-page-header title="Stock Adjustments">
        <x-slot:actions>
            @can('create', App\Models\StockMovement::class)
                <x-link-button :href="route('admin.stock-movements.create')">+ Record Stock In</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="mt-4 flex items-center gap-2">
        <x-select name="type" onchange="this.form.submit()" class="w-40">
            <option value="">All types</option>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </x-select>
    </form>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Item</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3"><x-sort-link field="quantity">Quantity</x-sort-link></th>
                    <th class="px-4 py-3">Department</th>
                    <th class="px-4 py-3">Performed by</th>
                    <th class="px-4 py-3">Note</th>
                    <th class="px-4 py-3"><x-sort-link field="moved_at">Date</x-sort-link></th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($stockMovements as $stockMovement)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $stockMovement->item->name }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$stockMovement->type->color()">{{ $stockMovement->type->label() }}</x-badge>
                        </td>
                        <td class="px-4 py-3 text-gray-900">{{ $stockMovement->quantity }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $stockMovement->department?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $stockMovement->performedBy?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $stockMovement->note ? \Illuminate\Support\Str::limit($stockMovement->note, 50) : '-' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $stockMovement->moved_at->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.stock-movements.show', $stockMovement) }}" class="text-gray-500 hover:text-gray-700">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-400">No stock movements found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $stockMovements->links() }}</div>
</x-layouts.app>
