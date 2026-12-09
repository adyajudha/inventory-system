<x-layouts.app :title="'Dashboard'">
    <div class="d-flex flex-column gap-4">
        @if ($bannerBlock)
            <x-content-block block-key="dashboard-banner" />
        @endif

        @if ($canViewReports)
            <div class="d-flex justify-content-end">
                <x-link-button variant="secondary" :href="route('admin.reports.index')">View request report</x-link-button>
            </div>
        @endif

        <div class="row g-3">
            @if (! $isEmployee)
                <div class="col-12 col-sm-4">
                    <div class="border rounded-3 bg-white p-4 h-100">
                        <p class="small text-secondary mb-0">Total items</p>
                        <p class="mt-1 mb-0 fs-3 fw-semibold">{{ $stats['totalItems'] }}</p>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="border rounded-3 bg-white p-4 h-100">
                        <p class="small text-secondary mb-0">Low stock items</p>
                        <p class="mt-1 mb-0 fs-3 fw-semibold {{ $stats['lowStockItems'] > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $stats['lowStockItems'] }}
                        </p>
                    </div>
                </div>
            @endif
            <div class="col-12 col-sm-4">
                <div class="border rounded-3 bg-white p-4 h-100">
                    <p class="small text-secondary mb-0">{{ $stats['pendingRequestsLabel'] }}</p>
                    <p class="mt-1 mb-0 fs-3 fw-semibold {{ $stats['pendingRequestsCount'] > 0 ? 'text-warning-emphasis' : 'text-success' }}">
                        {{ $stats['pendingRequestsCount'] }}
                    </p>
                </div>
            </div>
        </div>

        @if ($canViewStockMovements)
            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <div class="border rounded-3 bg-white p-4 h-100">
                        <h2 class="mb-4 small fw-semibold">Stock In/Out (last 30 days)</h2>
                        <x-charts.dual-bars :labels="$stockMovementSeries['labels']" :in="$stockMovementSeries['in']" :out="$stockMovementSeries['out']" />
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="border rounded-3 bg-white p-4 h-100">
                        <h2 class="mb-4 small fw-semibold">Quantity Issued by Department</h2>
                        <x-charts.bar-list :items="$requestsByDepartment" />
                    </div>
                </div>
            </div>
        @endif

        @if ($isEmployee)
            <div class="border rounded-3 bg-white p-4">
                <h2 class="mb-4 small fw-semibold">My Recent Requests</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-uppercase text-secondary">
                            <tr>
                                <th>#</th>
                                <th>Status</th>
                                <th>Requested at</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($myRequests as $request)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.item-requests.show', $request) }}" class="text-decoration-none">#{{ $request->id }}</a>
                                    </td>
                                    <td>
                                        <x-badge :color="$request->status->color()">{{ $request->status->label() }}</x-badge>
                                    </td>
                                    <td class="text-secondary">{{ $request->requested_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-secondary py-4">No requests yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
