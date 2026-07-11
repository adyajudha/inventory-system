<x-layouts.app :title="'New Department'">
    <x-page-header title="New Department" />

    <form method="POST" action="{{ route('admin.departments.store') }}" class="mt-6 max-w-lg space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf

        @include('departments._form')

        <div class="flex items-center gap-3">
            <x-button type="submit">Create</x-button>
            <x-link-button :href="route('admin.departments.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
