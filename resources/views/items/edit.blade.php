<x-layouts.app :title="'Edit Item'">
    <x-page-header title="Edit Item" :breadcrumbs="['Items' => route('admin.items.index'), $item->name => route('admin.items.show', $item)]" current="Edit" />

    <form method="POST" action="{{ route('admin.items.update', $item) }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 42rem;">
        @csrf
        @method('PUT')

        @include('items._form', ['item' => $item])

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.items.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
