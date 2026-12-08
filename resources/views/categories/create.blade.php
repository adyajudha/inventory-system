<x-layouts.app :title="'New Category'">
    <x-page-header title="New Category" :breadcrumbs="['Categories' => route('admin.categories.index')]" />

    <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        @csrf

        @include('categories._form')

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Create</x-button>
            <x-link-button :href="route('admin.categories.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
