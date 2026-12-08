<x-layouts.app :title="'Edit Unit of Measure'">
    <x-page-header title="Edit Unit of Measure" :breadcrumbs="['Units of Measure' => route('admin.unit-of-measures.index'), $unitOfMeasure->name => route('admin.unit-of-measures.show', $unitOfMeasure)]" current="Edit" />

    <form method="POST" action="{{ route('admin.unit-of-measures.update', $unitOfMeasure) }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        @csrf
        @method('PUT')

        @include('unit-of-measures._form', ['unitOfMeasure' => $unitOfMeasure])

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.unit-of-measures.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
