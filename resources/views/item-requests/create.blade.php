<x-layouts.app :title="'New Item Request'">
    <x-page-header title="New Item Request" :breadcrumbs="['Item Requests' => route('admin.item-requests.index')]" />

    <form method="POST" action="{{ route('admin.item-requests.store') }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 42rem;">
        @csrf

        <div>
            <x-input-label value="Requested items" required />

            @php
                // After a validation error, rebuild every line the user had entered (keys come from the form).
                $lines = is_array(old('lines')) && old('lines') !== [] ? old('lines') : [['item_id' => null, 'quantity' => null]];
            @endphp

            <div id="request-lines" data-request-lines class="mt-2 d-flex flex-column gap-2">
                @foreach ($lines as $index => $line)
                    <div data-request-line @class(['request-line d-flex flex-wrap flex-sm-nowrap align-items-start gap-2', 'pt-2' => ! $loop->first])>
                        <div class="request-line-item flex-grow-1">
                            <x-select data-line-item name="lines[{{ $index }}][item_id]" aria-label="Item" required>
                                @include('item-requests._item-options', ['selectedItemId' => $line['item_id'] ?? null])
                            </x-select>
                            <p data-stock-warning class="mt-1 mb-0 small text-warning-emphasis d-none" role="status"></p>
                            <x-input-error :for="'lines.'.$index.'.item_id'" />
                        </div>
                        <div class="request-line-qty">
                            <x-text-input data-line-quantity type="number" name="lines[{{ $index }}][quantity]" :value="$line['quantity'] ?? null" min="1" placeholder="Qty" aria-label="Quantity" required />
                            <x-input-error :for="'lines.'.$index.'.quantity'" />
                        </div>
                        <button type="button" data-remove-line class="btn btn-link btn-sm text-danger mt-1 text-decoration-none" {{ count($lines) === 1 ? 'hidden' : '' }}>Remove</button>
                    </div>
                @endforeach
            </div>

            <template id="request-lines-template">
                <div data-request-line class="request-line d-flex flex-wrap flex-sm-nowrap align-items-start gap-2 pt-2">
                    <div class="request-line-item flex-grow-1">
                        <x-select data-line-index data-line-item name="lines[__INDEX__][item_id]" aria-label="Item" required>
                            @include('item-requests._item-options', ['selectedItemId' => null])
                        </x-select>
                        <p data-stock-warning class="mt-1 mb-0 small text-warning-emphasis d-none" role="status"></p>
                    </div>
                    <div class="request-line-qty">
                        <x-text-input data-line-index data-line-quantity type="number" name="lines[__INDEX__][quantity]" min="1" placeholder="Qty" aria-label="Quantity" required />
                    </div>
                    <button type="button" data-remove-line class="btn btn-link btn-sm text-danger mt-1 text-decoration-none">Remove</button>
                </div>
            </template>

            <button type="button" data-add-line="#request-lines" class="btn btn-link btn-sm mt-2 px-0 text-decoration-none">+ Add item</button>
            <x-input-error for="lines" />
        </div>

        <div>
            <x-input-label for="notes" value="Justification (optional)" />
            <x-textarea id="notes" name="notes" rows="3">{{ old('notes') }}</x-textarea>
            <x-input-error for="notes" />
        </div>

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Submit request</x-button>
            <x-link-button :href="route('admin.item-requests.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
