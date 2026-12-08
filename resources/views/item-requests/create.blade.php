<x-layouts.app :title="'New Item Request'">
    <x-page-header title="New Item Request" :breadcrumbs="['Item Requests' => route('admin.item-requests.index')]" />

    <form method="POST" action="{{ route('admin.item-requests.store') }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 42rem;">
        @csrf

        <div>
            <x-input-label value="Requested items" required />

            <div id="request-lines" data-request-lines class="mt-2 d-flex flex-column gap-2">
                <div data-request-line class="request-line d-flex flex-wrap flex-sm-nowrap align-items-start gap-2">
                    <div class="request-line-item flex-grow-1">
                        <x-select data-line-item name="lines[0][item_id]" required>
                            @include('item-requests._item-options')
                        </x-select>
                        <p data-stock-warning class="mt-1 mb-0 small text-warning-emphasis d-none" role="status"></p>
                    </div>
                    <div class="request-line-qty">
                        <x-text-input data-line-quantity type="number" name="lines[0][quantity]" min="1" placeholder="Qty" required />
                    </div>
                    <button type="button" data-remove-line class="btn btn-link btn-sm text-danger mt-1 text-decoration-none" hidden>Remove</button>
                </div>
            </div>

            <template id="request-lines-template">
                <div data-request-line class="request-line d-flex flex-wrap flex-sm-nowrap align-items-start gap-2 pt-2">
                    <div class="request-line-item flex-grow-1">
                        <x-select data-line-index data-line-item name="lines[__INDEX__][item_id]" required>
                            @include('item-requests._item-options')
                        </x-select>
                        <p data-stock-warning class="mt-1 mb-0 small text-warning-emphasis d-none" role="status"></p>
                    </div>
                    <div class="request-line-qty">
                        <x-text-input data-line-index data-line-quantity type="number" name="lines[__INDEX__][quantity]" min="1" placeholder="Qty" required />
                    </div>
                    <button type="button" data-remove-line class="btn btn-link btn-sm text-danger mt-1 text-decoration-none">Remove</button>
                </div>
            </template>

            <button type="button" data-add-line="#request-lines" class="btn btn-link btn-sm mt-2 px-0 text-decoration-none">+ Add item</button>
            <x-input-error for="lines" />
            @foreach (collect($errors->get('lines.*'))->flatten()->unique() as $lineError)
                <p class="mt-1 mb-0 small text-danger">{{ $lineError }}</p>
            @endforeach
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
