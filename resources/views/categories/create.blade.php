<x-layouts.app :title="'New Category'">
    <x-page-header title="New Category" />

    <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6 max-w-lg space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf

        @include('categories._form')

        <div class="flex items-center gap-3">
            <x-button type="submit">Create</x-button>
            <x-link-button :href="route('admin.categories.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
