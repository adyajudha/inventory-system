<x-layouts.app :title="'New Unit of Measure'">
    <x-page-header title="New Unit of Measure" :breadcrumbs="['Units of Measure' => route('admin.unit-of-measures.index')]" />

    <form method="POST" action="{{ route('admin.unit-of-measures.store') }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        @csrf

        @include('unit-of-measures._form')

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Create</x-button>
            <x-link-button :href="route('admin.unit-of-measures.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
