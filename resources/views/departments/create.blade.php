<x-layouts.app :title="'New Department'">
    <x-page-header title="New Department" :breadcrumbs="['Departments' => route('admin.departments.index')]" />

    <form method="POST" action="{{ route('admin.departments.store') }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        @csrf

        @include('departments._form')

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Create</x-button>
            <x-link-button :href="route('admin.departments.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
