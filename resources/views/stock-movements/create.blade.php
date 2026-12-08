<x-layouts.app :title="'Record Stock In'">
    <x-page-header title="Record Stock In" :breadcrumbs="['Stock Movements' => route('admin.stock-movements.index')]" subtitle="This always creates an incoming (In) movement performed by you." />

    <form method="POST" action="{{ route('admin.stock-movements.store') }}" class="mt-4 d-flex flex-column gap-3 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        @csrf

        <div>
            <x-input-label for="item_id" value="Item" required />
            <x-select id="item_id" name="item_id" required>
                <option value="">Select an item</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" @selected(old('item_id') == $item->id)>{{ $item->name }}</option>
                @endforeach
            </x-select>
            <x-input-error for="item_id" />
        </div>

        <div>
            <x-input-label for="quantity" value="Quantity" required />
            <x-text-input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity') }}" required />
            <x-input-error for="quantity" />
        </div>

        <div>
            <x-input-label for="moved_at" value="Date received" required />
            <x-text-input id="moved_at" name="moved_at" type="datetime-local" value="{{ old('moved_at', now()->format('Y-m-d\TH:i')) }}" required />
            <x-input-error for="moved_at" />
        </div>

        <div>
            <x-input-label for="note" value="Note" />
            <x-text-input id="note" name="note" value="{{ old('note') }}" />
            <x-input-error for="note" />
        </div>

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Record</x-button>
            <x-link-button :href="route('admin.stock-movements.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
