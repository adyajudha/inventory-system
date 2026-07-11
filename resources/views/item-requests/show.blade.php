<x-layouts.app :title="'Item Request #'.$itemRequest->id">
    <x-page-header :title="'Item Request #'.$itemRequest->id">
        <x-slot:actions>
            @if ($canDecide)
                <form method="POST" action="{{ route('admin.item-requests.approve', $itemRequest) }}" onsubmit="return confirm('Approve this request?')">
                    @csrf
                    <x-button type="submit" variant="primary">Approve</x-button>
                </form>

                <button type="button" onclick="document.getElementById('reject-panel').classList.toggle('hidden')"
                    class="inline-flex items-center justify-center gap-x-1.5 rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700">
                    Reject
                </button>
            @endif
        </x-slot:actions>
    </x-page-header>

    @if ($canDecide)
        <div id="reject-panel" class="mt-4 hidden max-w-2xl rounded-lg border border-red-200 bg-red-50 p-4">
            <form method="POST" action="{{ route('admin.item-requests.reject', $itemRequest) }}" onsubmit="return confirm('Reject this request?')">
                @csrf
                <x-input-label for="decision_notes" value="Reason" required />
                <x-textarea id="decision_notes" name="decision_notes" rows="3" class="mt-1">{{ old('decision_notes') }}</x-textarea>
                <x-input-error for="decision_notes" />
                <x-button type="submit" variant="danger" class="mt-3">Confirm rejection</x-button>
            </form>
        </div>
    @endif

    <div class="mt-6 max-w-2xl space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-gray-500">Requested by</dt>
                    <dd class="mt-1 text-gray-900">{{ $itemRequest->user->name }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Department</dt>
                    <dd class="mt-1 text-gray-900">{{ $itemRequest->department->name }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Status</dt>
                    <dd class="mt-1"><x-badge :color="$itemRequest->status->color()">{{ $itemRequest->status->label() }}</x-badge></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Requested at</dt>
                    <dd class="mt-1 text-gray-900">{{ $itemRequest->requested_at?->format('Y-m-d H:i') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Decided by</dt>
                    <dd class="mt-1 text-gray-900">{{ $itemRequest->decidedBy?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Decided at</dt>
                    <dd class="mt-1 text-gray-900">{{ $itemRequest->decided_at?->format('Y-m-d H:i') ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-gray-500">Justification</dt>
                    <dd class="mt-1 whitespace-pre-wrap text-gray-900">{{ $itemRequest->notes ?? '-' }}</dd>
                </div>
                @if ($itemRequest->decision_notes)
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Decision notes</dt>
                        <dd class="mt-1 whitespace-pre-wrap text-gray-900">{{ $itemRequest->decision_notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-sm font-semibold text-gray-900">Requested items</h2>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="text-left text-xs uppercase text-gray-500">
                    <tr>
                        <th class="py-2 pr-4">Item</th>
                        <th class="py-2">Quantity</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($itemRequest->lines as $line)
                        <tr>
                            <td class="py-2 pr-4 text-gray-900">{{ $line->item->name }}</td>
                            <td class="py-2 text-gray-500">{{ $line->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
