<x-layouts.app :title="'Stock Movement #'.$stockMovement->id">
    <x-page-header :title="'Stock Movement #'.$stockMovement->id" :breadcrumbs="['Stock Movements' => route('admin.stock-movements.index')]" />

    <div class="mt-4 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        <dl class="d-flex flex-column gap-3 small mb-0">
            <div>
                <dt class="text-secondary mb-1">Item</dt>
                <dd class="mb-0">{{ $stockMovement->item->name }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Type</dt>
                <dd class="mb-0"><x-badge :color="$stockMovement->type->color()">{{ $stockMovement->type->label() }}</x-badge></dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Quantity</dt>
                <dd class="mb-0">{{ $stockMovement->quantity }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Item request</dt>
                <dd class="mb-0">
                    @if ($stockMovement->itemRequest)
                        <a href="{{ route('admin.item-requests.show', $stockMovement->itemRequest) }}" class="text-decoration-none">#{{ $stockMovement->itemRequest->id }}</a>
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Department</dt>
                <dd class="mb-0">{{ $stockMovement->department?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Performed by</dt>
                <dd class="mb-0">{{ $stockMovement->performedBy?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Note</dt>
                <dd class="mb-0">{{ $stockMovement->note ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Moved at</dt>
                <dd class="mb-0">{{ $stockMovement->moved_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
