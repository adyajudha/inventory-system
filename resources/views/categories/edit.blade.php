<x-layouts.app :title="'Edit Category'">
    <x-page-header title="Edit Category" :breadcrumbs="['Categories' => route('admin.categories.index'), $category->name => route('admin.categories.show', $category)]" current="Edit" />

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        @csrf
        @method('PUT')

        @include('categories._form', ['category' => $category])

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.categories.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
