<x-layouts.app :title="'New Item'">
    <x-page-header title="New Item" />

    <form method="POST" action="{{ route('admin.items.store') }}" class="mt-6 max-w-2xl space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf

        @include('items._form')

        <div class="flex items-center gap-3">
            <x-button type="submit">Create</x-button>
            <x-link-button :href="route('admin.items.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
