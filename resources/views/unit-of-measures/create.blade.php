<x-layouts.app :title="'New Unit of Measure'">
    <x-page-header title="New Unit of Measure" />

    <form method="POST" action="{{ route('admin.unit-of-measures.store') }}" class="mt-6 max-w-lg space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf

        @include('unit-of-measures._form')

        <div class="flex items-center gap-3">
            <x-button type="submit">Create</x-button>
            <x-link-button :href="route('admin.unit-of-measures.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
