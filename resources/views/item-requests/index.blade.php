<x-layouts.app :title="'Item Requests'">
    <x-content-block block-key="request-page-notice" />

    <x-page-header title="Item Requests">
        <x-slot:actions>
            @can('create', App\Models\ItemRequest::class)
                <x-link-button :href="route('admin.item-requests.create')">+ New Request</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-4 border rounded-3 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase text-secondary">
                    <tr>
                        <th><x-sort-link field="id">#</x-sort-link></th>
                        <th>Requested by</th>
                        <th>Department</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th><x-sort-link field="requested_at">Requested at</x-sort-link></th>
                        <th>Decided by</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($itemRequests as $itemRequest)
                        <tr>
                            <td class="fw-medium">#{{ $itemRequest->id }}</td>
                            <td class="text-secondary">{{ $itemRequest->user->name }}</td>
                            <td class="text-secondary">{{ $itemRequest->department->name }}</td>
                            <td class="text-secondary">{{ $itemRequest->lines_count }}</td>
                            <td>
                                <x-badge :color="$itemRequest->status->color()">{{ $itemRequest->status->label() }}</x-badge>
                            </td>
                            <td class="text-secondary">{{ $itemRequest->requested_at?->format('Y-m-d H:i') ?? '-' }}</td>
                            <td class="text-secondary">{{ $itemRequest->decidedBy?->name ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.item-requests.show', $itemRequest) }}" class="link-secondary text-decoration-none">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">No item requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $itemRequests->links() }}</div>
</x-layouts.app>
