<x-layouts.app :title="'Item Request #'.$itemRequest->id">
    <x-page-header :title="'Item Request #'.$itemRequest->id" :breadcrumbs="['Item Requests' => route('admin.item-requests.index')]">
        <x-slot:actions>
            @if ($canDecide)
                <form method="POST" action="{{ route('admin.item-requests.approve', $itemRequest) }}" data-confirm="{{ $approvalSummary }}" data-confirm-title="Approve request #{{ $itemRequest->id }}" data-confirm-button="Approve">
                    @csrf
                    <x-button type="submit" variant="primary">Approve</x-button>
                </form>

                <button type="button" onclick="document.getElementById('reject-panel').classList.toggle('d-none')" class="btn btn-danger">
                    Reject
                </button>
            @endif
        </x-slot:actions>
    </x-page-header>

    @if ($canDecide)
        <div id="reject-panel" class="mt-3 d-none border border-danger-subtle rounded-3 bg-danger-subtle p-3" style="max-width: 42rem;">
            <form method="POST" action="{{ route('admin.item-requests.reject', $itemRequest) }}">
                @csrf
                <x-input-label for="decision_notes" value="Reason" required />
                <x-textarea id="decision_notes" name="decision_notes" rows="3">{{ old('decision_notes') }}</x-textarea>
                <x-input-error for="decision_notes" />
                <x-button type="submit" variant="danger" class="mt-3">Confirm rejection</x-button>
            </form>
        </div>
    @endif

    <div class="mt-4 d-flex flex-column gap-4" style="max-width: 42rem;">
        <div class="border rounded-3 bg-white p-4">
            <dl class="row g-3 small mb-0">
                <div class="col-12 col-sm-6">
                    <dt class="text-secondary mb-1">Requested by</dt>
                    <dd class="mb-0">{{ $itemRequest->user->name }}</dd>
                </div>
                <div class="col-12 col-sm-6">
                    <dt class="text-secondary mb-1">Department</dt>
                    <dd class="mb-0">{{ $itemRequest->department->name }}</dd>
                </div>
                <div class="col-12 col-sm-6">
                    <dt class="text-secondary mb-1">Status</dt>
                    <dd class="mb-0"><x-badge :color="$itemRequest->status->color()">{{ $itemRequest->status->label() }}</x-badge></dd>
                </div>
                <div class="col-12 col-sm-6">
                    <dt class="text-secondary mb-1">Requested at</dt>
                    <dd class="mb-0">{{ $itemRequest->requested_at?->format('Y-m-d H:i') ?? '-' }}</dd>
                </div>
                <div class="col-12 col-sm-6">
                    <dt class="text-secondary mb-1">Decided by</dt>
                    <dd class="mb-0">{{ $itemRequest->decidedBy?->name ?? '-' }}</dd>
                </div>
                <div class="col-12 col-sm-6">
                    <dt class="text-secondary mb-1">Decided at</dt>
                    <dd class="mb-0">{{ $itemRequest->decided_at?->format('Y-m-d H:i') ?? '-' }}</dd>
                </div>
                <div class="col-12">
                    <dt class="text-secondary mb-1">Justification</dt>
                    <dd class="mb-0" style="white-space: pre-wrap;">{{ $itemRequest->notes ?? '-' }}</dd>
                </div>
                @if ($itemRequest->decision_notes)
                    <div class="col-12">
                        <dt class="text-secondary mb-1">Decision notes</dt>
                        <dd class="mb-0" style="white-space: pre-wrap;">{{ $itemRequest->decision_notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="border rounded-3 bg-white p-4">
            <h2 class="mb-4 small fw-semibold">Requested items</h2>
            @if ($shortLinesCount > 0)
                <div class="alert alert-warning small py-2" role="alert">
                    {{ $shortLinesCount }} {{ Str::plural('item', $shortLinesCount) }} {{ $shortLinesCount === 1 ? 'has' : 'have' }} less stock than requested. Approving will fail until stock is added.
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="text-uppercase text-secondary">
                        <tr>
                            <th>Item</th>
                            <th>Quantity</th>
                            @if ($canDecide)
                                <th>In stock</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($itemRequest->lines as $line)
                            <tr>
                                <td>{{ $line->item->name }}</td>
                                <td class="text-secondary">{{ $line->quantity }}</td>
                                @if ($canDecide)
                                    <td>
                                        @if ($line->item->quantity < $line->quantity)
                                            <x-badge color="danger">{{ $line->item->quantity }} {{ $line->item->unitOfMeasure->name }}</x-badge>
                                        @else
                                            <span class="text-secondary">{{ $line->item->quantity }} {{ $line->item->unitOfMeasure->name }}</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
