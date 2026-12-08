<x-layouts.app :title="$unitOfMeasure->name">
    <x-page-header :title="$unitOfMeasure->name" :breadcrumbs="['Units of Measure' => route('admin.unit-of-measures.index')]">
        <x-slot:actions>
            @can('update', $unitOfMeasure)
                <x-link-button :href="route('admin.unit-of-measures.edit', $unitOfMeasure)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $unitOfMeasure)
                <form method="POST" action="{{ route('admin.unit-of-measures.destroy', $unitOfMeasure) }}" data-confirm="Delete this unit of measure? This cannot be undone." data-confirm-title="Delete unit of measure" data-confirm-button="Delete" data-confirm-variant="danger">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">Delete</x-button>
                </form>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-4 border rounded-3 bg-white p-4" style="max-width: 32rem;">
        <dl class="d-flex flex-column gap-3 small mb-0">
            <div>
                <dt class="text-secondary mb-1">Name</dt>
                <dd class="mb-0">{{ $unitOfMeasure->name }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Symbol</dt>
                <dd class="mb-0">{{ $unitOfMeasure->symbol }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Created</dt>
                <dd class="mb-0">{{ $unitOfMeasure->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Updated</dt>
                <dd class="mb-0">{{ $unitOfMeasure->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
