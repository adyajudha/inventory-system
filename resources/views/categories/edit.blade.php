<x-layouts.app :title="'Edit Category'">
    <x-page-header title="Edit Category" />

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-6 max-w-lg space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        @include('categories._form', ['category' => $category])

        <div class="flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.categories.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
