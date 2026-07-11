<x-layouts.app :title="'Item Requests'">
    <x-content-block block-key="request-page-notice" />

    <x-page-header title="Item Requests">
        <x-slot:actions>
            @can('create', App\Models\ItemRequest::class)
                <x-link-button :href="route('admin.item-requests.create')">+ New Request</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="id">#</x-sort-link></th>
                    <th class="px-4 py-3">Requested by</th>
                    <th class="px-4 py-3">Department</th>
                    <th class="px-4 py-3">Items</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"><x-sort-link field="requested_at">Requested at</x-sort-link></th>
                    <th class="px-4 py-3">Decided by</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($itemRequests as $itemRequest)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">#{{ $itemRequest->id }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $itemRequest->user->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $itemRequest->department->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $itemRequest->lines_count }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$itemRequest->status->color()">{{ $itemRequest->status->label() }}</x-badge>
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $itemRequest->requested_at?->format('Y-m-d H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $itemRequest->decidedBy?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.item-requests.show', $itemRequest) }}" class="text-gray-500 hover:text-gray-700">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-400">No item requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $itemRequests->links() }}</div>
</x-layouts.app>
