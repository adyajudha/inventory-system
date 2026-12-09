<x-layouts.app :title="'Request Report'">
    <x-page-header title="Request Report" :subtitle="'Item requests from '.$from->format('d M Y').' to '.$to->format('d M Y')">
        <x-slot:actions>
            <x-button variant="secondary" class="no-print" onclick="window.print()">Print</x-button>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="no-print mt-3 border rounded-3 bg-white p-3">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-3">
                <x-input-label for="from" value="From" />
                <x-text-input id="from" name="from" type="date" value="{{ $from->toDateString() }}" />
                <x-input-error for="from" />
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <x-input-label for="to" value="To" />
                <x-text-input id="to" name="to" type="date" value="{{ $to->toDateString() }}" />
                <x-input-error for="to" />
            </div>
            <div class="col-12 col-sm-6 col-lg-2">
                <x-input-label for="department_id" value="Department" />
                <x-select id="department_id" name="department_id">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((int) $departmentId === $department->id)>{{ $department->name }}</option>
                    @endforeach
                </x-select>
            </div>
            <div class="col-12 col-sm-6 col-lg-2">
                <x-input-label for="status" value="Status (request list)" />
                <x-select id="status" name="status">
                    <option value="">All statuses</option>
                    @foreach (App\Enums\ItemRequestStatus::cases() as $case)
                        <option value="{{ $case->value }}" @selected($status === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </x-select>
            </div>
            <div class="col-12 col-lg-2 d-flex gap-2">
                <x-button type="submit">Apply</x-button>
                <x-link-button variant="secondary" :href="route('admin.reports.index')">Reset</x-link-button>
            </div>
        </div>
    </form>

    <div class="row g-3 mt-1">
        @foreach ([
            'Total requests' => [$statusCounts->sum(), ''],
            'Pending' => [$statusCounts[App\Enums\ItemRequestStatus::Pending->value] ?? 0, 'text-warning-emphasis'],
            'Approved' => [$statusCounts[App\Enums\ItemRequestStatus::Approved->value] ?? 0, 'text-success'],
            'Rejected' => [$statusCounts[App\Enums\ItemRequestStatus::Rejected->value] ?? 0, 'text-danger'],
            'Quantity issued' => [$itemsIssued->sum('total_issued'), ''],
        ] as $label => [$value, $color])
            <div class="col-6 col-md-4 col-xl">
                <div class="border rounded-3 bg-white p-3 h-100">
                    <p class="small text-secondary mb-0">{{ $label }}</p>
                    <p class="mt-1 mb-0 fs-4 fw-semibold {{ $color }}">{{ number_format($value) }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mt-1">
        <div class="col-12 col-xl-7">
            <div class="border rounded-3 bg-white h-100">
                <h2 class="small fw-semibold px-3 pt-3 mb-3">Items issued (approved requests)</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead class="table-light text-uppercase text-secondary">
                            <tr>
                                <th>Item</th>
                                <th>Category</th>
                                <th class="text-end">Issued</th>
                                <th class="text-end">Current stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($itemsIssued as $row)
                                <tr>
                                    <td class="fw-medium">{{ $row->name }}@if ($row->sku) <span class="text-secondary fw-normal">({{ $row->sku }})</span>@endif</td>
                                    <td class="text-secondary">{{ $row->category }}</td>
                                    <td class="text-end">{{ number_format($row->total_issued) }} {{ $row->unit }}</td>
                                    <td class="text-end text-secondary">{{ number_format($row->stock) }} {{ $row->unit }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">No items issued in this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-5">
            <div class="border rounded-3 bg-white h-100">
                <h2 class="small fw-semibold px-3 pt-3 mb-3">Issued by department</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead class="table-light text-uppercase text-secondary">
                            <tr>
                                <th>Department</th>
                                <th class="text-end">Approved requests</th>
                                <th class="text-end">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($issuedByDepartment as $row)
                                <tr>
                                    <td class="fw-medium">{{ $row->department }}</td>
                                    <td class="text-end text-secondary">{{ number_format($row->requests) }}</td>
                                    <td class="text-end">{{ number_format($row->total_issued) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-secondary py-4">No approved requests in this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 border rounded-3 bg-white">
        <h2 class="small fw-semibold px-3 pt-3 mb-3">Requests</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase text-secondary">
                    <tr>
                        <th>#</th>
                        <th>Requested by</th>
                        <th>Department</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th>Requested at</th>
                        <th>Decided by</th>
                        <th>Decided at</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($itemRequests as $itemRequest)
                        <tr>
                            <td class="fw-medium">
                                <a href="{{ route('admin.item-requests.show', $itemRequest) }}" class="text-decoration-none">#{{ $itemRequest->id }}</a>
                            </td>
                            <td class="text-secondary">{{ $itemRequest->user->name }}</td>
                            <td class="text-secondary">{{ $itemRequest->department->name }}</td>
                            <td class="text-secondary">{{ $itemRequest->lines_count }}</td>
                            <td>
                                <x-badge :color="$itemRequest->status->color()">{{ $itemRequest->status->label() }}</x-badge>
                            </td>
                            <td class="text-secondary">{{ $itemRequest->requested_at?->format('Y-m-d H:i') ?? '-' }}</td>
                            <td class="text-secondary">{{ $itemRequest->decidedBy?->name ?? '-' }}</td>
                            <td class="text-secondary">{{ $itemRequest->decided_at?->format('Y-m-d H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">No requests in this period.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 no-print">{{ $itemRequests->links() }}</div>
</x-layouts.app>
