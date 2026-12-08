<x-layouts.app :title="'Edit Department'">
    <x-page-header title="Edit Department" :breadcrumbs="['Departments' => route('admin.departments.index'), $department->name => route('admin.departments.show', $department)]" current="Edit" />

    <form method="POST" action="{{ route('admin.departments.update', $department) }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        @csrf
        @method('PUT')

        @include('departments._form', ['department' => $department])

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.departments.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
