<x-layouts.app :title="'Stock Movement #'.$stockMovement->id">
    <x-page-header :title="'Stock Movement #'.$stockMovement->id" />

    <div class="mt-6 max-w-lg rounded-lg border border-gray-200 bg-white p-6">
        <dl class="space-y-4 text-sm">
            <div>
                <dt class="text-gray-500">Item</dt>
                <dd class="mt-1 text-gray-900">{{ $stockMovement->item->name }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Type</dt>
                <dd class="mt-1"><x-badge :color="$stockMovement->type->color()">{{ $stockMovement->type->label() }}</x-badge></dd>
            </div>
            <div>
                <dt class="text-gray-500">Quantity</dt>
                <dd class="mt-1 text-gray-900">{{ $stockMovement->quantity }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Item request</dt>
                <dd class="mt-1 text-gray-900">
                    @if ($stockMovement->itemRequest)
                        <a href="{{ route('admin.item-requests.show', $stockMovement->itemRequest) }}" class="text-amber-600 hover:text-amber-700">#{{ $stockMovement->itemRequest->id }}</a>
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">Department</dt>
                <dd class="mt-1 text-gray-900">{{ $stockMovement->department?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Performed by</dt>
                <dd class="mt-1 text-gray-900">{{ $stockMovement->performedBy?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Note</dt>
                <dd class="mt-1 text-gray-900">{{ $stockMovement->note ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Moved at</dt>
                <dd class="mt-1 text-gray-900">{{ $stockMovement->moved_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
