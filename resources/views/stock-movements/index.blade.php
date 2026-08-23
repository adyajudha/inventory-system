<x-layouts.app :title="'Stock Adjustments'">
    <x-page-header title="Stock Adjustments">
        <x-slot:actions>
            @can('create', App\Models\StockMovement::class)
                <x-link-button :href="route('admin.stock-movements.create')">+ Record Stock In</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="mt-3 d-flex align-items-center gap-2">
        <x-select name="type" onchange="this.form.submit()" style="width: 10rem;">
            <option value="">All types</option>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </x-select>
    </form>

    <div class="mt-3 border rounded-3 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase text-secondary">
                    <tr>
                        <th>Item</th>
                        <th>Type</th>
                        <th><x-sort-link field="quantity">Quantity</x-sort-link></th>
                        <th>Department</th>
                        <th>Performed by</th>
                        <th>Note</th>
                        <th><x-sort-link field="moved_at">Date</x-sort-link></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stockMovements as $stockMovement)
                        <tr>
                            <td class="fw-medium">{{ $stockMovement->item->name }}</td>
                            <td>
                                <x-badge :color="$stockMovement->type->color()">{{ $stockMovement->type->label() }}</x-badge>
                            </td>
                            <td>{{ $stockMovement->quantity }}</td>
                            <td class="text-secondary">{{ $stockMovement->department?->name ?? '-' }}</td>
                            <td class="text-secondary">{{ $stockMovement->performedBy?->name ?? '-' }}</td>
                            <td class="text-secondary">{{ $stockMovement->note ? \Illuminate\Support\Str::limit($stockMovement->note, 50) : '-' }}</td>
                            <td class="text-secondary">{{ $stockMovement->moved_at->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.stock-movements.show', $stockMovement) }}" class="link-secondary text-decoration-none">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">No stock movements found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $stockMovements->links() }}</div>
</x-layouts.app>
