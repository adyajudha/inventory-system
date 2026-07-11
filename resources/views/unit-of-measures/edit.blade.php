<x-layouts.app :title="'Edit Unit of Measure'">
    <x-page-header title="Edit Unit of Measure" />

    <form method="POST" action="{{ route('admin.unit-of-measures.update', $unitOfMeasure) }}" class="mt-6 max-w-lg space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        @include('unit-of-measures._form', ['unitOfMeasure' => $unitOfMeasure])

        <div class="flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.unit-of-measures.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
