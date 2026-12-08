<x-layouts.app :title="'New Item'">
    <x-page-header title="New Item" :breadcrumbs="['Items' => route('admin.items.index')]" />

    <form method="POST" action="{{ route('admin.items.store') }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 42rem;">
        @csrf

        @include('items._form')

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Create</x-button>
            <x-link-button :href="route('admin.items.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
