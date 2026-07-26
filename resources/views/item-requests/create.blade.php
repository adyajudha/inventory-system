<x-layouts.app :title="'New Item Request'">
    <x-page-header title="New Item Request" />

    <form method="POST" action="{{ route('admin.item-requests.store') }}" class="mt-6 max-w-2xl space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf

        <div>
            <x-input-label value="Requested items" required />

            <div id="request-lines" data-request-lines class="mt-2 space-y-2">
                <div data-request-line class="grid grid-cols-[1fr_120px_auto] items-start gap-2">
                    <div>
                        <x-select name="lines[0][item_id]" required>
                            <option value="">Select an item</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </x-select>
                    </div>
                    <div>
                        <x-text-input type="number" name="lines[0][quantity]" min="1" placeholder="Qty" required />
                    </div>
                    <button type="button" data-remove-line class="mt-1 px-2 py-2 text-sm text-red-500 hover:text-red-700">Remove</button>
                </div>
            </div>

            <template id="request-lines-template">
                <div data-request-line class="grid grid-cols-[1fr_120px_auto] items-start gap-2 pt-2">
                    <div>
                        <x-select data-line-index name="lines[__INDEX__][item_id]" required>
                            <option value="">Select an item</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </x-select>
                    </div>
                    <div>
                        <x-text-input data-line-index type="number" name="lines[__INDEX__][quantity]" min="1" placeholder="Qty" required />
                    </div>
                    <button type="button" data-remove-line class="mt-1 px-2 py-2 text-sm text-red-500 hover:text-red-700">Remove</button>
                </div>
            </template>

            <button type="button" data-add-line="#request-lines" class="mt-3 text-sm font-medium text-brand-600 hover:text-brand-700">+ Add item</button>
            <x-input-error for="lines" />
        </div>

        <div>
            <x-input-label for="notes" value="Justification (optional)" />
            <x-textarea id="notes" name="notes" rows="3">{{ old('notes') }}</x-textarea>
            <x-input-error for="notes" />
        </div>

        <div class="flex items-center gap-3">
            <x-button type="submit">Submit request</x-button>
            <x-link-button :href="route('admin.item-requests.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
