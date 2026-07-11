<x-layouts.app :title="'Edit Item'">
    <x-page-header title="Edit Item" />

    <form method="POST" action="{{ route('admin.items.update', $item) }}" class="mt-6 max-w-2xl space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        @include('items._form', ['item' => $item])

        <div class="flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.items.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
