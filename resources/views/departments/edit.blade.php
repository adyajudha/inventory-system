<x-layouts.app :title="'Edit Department'">
    <x-page-header title="Edit Department" />

    <form method="POST" action="{{ route('admin.departments.update', $department) }}" class="mt-6 max-w-lg space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        @include('departments._form', ['department' => $department])

        <div class="flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.departments.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
