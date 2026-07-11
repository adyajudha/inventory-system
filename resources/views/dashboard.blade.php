<x-layouts.app :title="'Dashboard'">
    <div class="space-y-6">
        @if ($bannerBlock)
            <x-content-block block-key="dashboard-banner" />
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @if (! $isEmployee)
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <p class="text-sm text-gray-500">Total items</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $stats['totalItems'] }}</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <p class="text-sm text-gray-500">Low stock items</p>
                    <p class="mt-1 text-2xl font-semibold {{ $stats['lowStockItems'] > 0 ? 'text-red-600' : 'text-green-600' }}">
                        {{ $stats['lowStockItems'] }}
                    </p>
                </div>
            @endif
            <div class="rounded-lg border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">{{ $stats['pendingRequestsLabel'] }}</p>
                <p class="mt-1 text-2xl font-semibold {{ $stats['pendingRequestsCount'] > 0 ? 'text-amber-600' : 'text-green-600' }}">
                    {{ $stats['pendingRequestsCount'] }}
                </p>
            </div>
        </div>

        @if ($canViewStockMovements)
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 text-sm font-semibold text-gray-900">Stock In/Out (last 30 days)</h2>
                    <x-charts.dual-bars :labels="$stockMovementSeries['labels']" :in="$stockMovementSeries['in']" :out="$stockMovementSeries['out']" />
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 text-sm font-semibold text-gray-900">Quantity Issued by Department</h2>
                    <x-charts.bar-list :items="$requestsByDepartment" />
                </div>
            </div>
        @endif

        @if ($isEmployee)
            <div class="rounded-lg border border-gray-200 bg-white p-5">
                <h2 class="mb-4 text-sm font-semibold text-gray-900">My Recent Requests</h2>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase text-gray-500">
                            <th class="pb-2 pr-4">#</th>
                            <th class="pb-2 pr-4">Status</th>
                            <th class="pb-2">Requested at</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($myRequests as $request)
                            <tr>
                                <td class="py-2 pr-4">
                                    <a href="{{ route('admin.item-requests.show', $request) }}" class="text-amber-600 hover:text-amber-700">#{{ $request->id }}</a>
                                </td>
                                <td class="py-2 pr-4">
                                    <x-badge :color="$request->status->color()">{{ $request->status->label() }}</x-badge>
                                </td>
                                <td class="py-2 text-gray-500">{{ $request->requested_at?->format('Y-m-d H:i') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-gray-400">No requests yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.app>
