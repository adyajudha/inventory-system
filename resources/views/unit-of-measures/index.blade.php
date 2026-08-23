<x-layouts.app :title="'Units of Measure'">
    <x-page-header title="Units of Measure">
        <x-slot:actions>
            <x-search-form placeholder="Search units..." />
            @can('create', App\Models\UnitOfMeasure::class)
                <x-link-button :href="route('admin.unit-of-measures.create')">+ New Unit</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-4 border rounded-3 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase text-secondary">
                    <tr>
                        <th><x-sort-link field="name">Name</x-sort-link></th>
                        <th><x-sort-link field="symbol">Symbol</x-sort-link></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($unitOfMeasures as $unitOfMeasure)
                        <tr>
                            <td class="fw-medium">{{ $unitOfMeasure->name }}</td>
                            <td class="text-secondary">{{ $unitOfMeasure->symbol }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="{{ route('admin.unit-of-measures.show', $unitOfMeasure) }}" class="link-secondary text-decoration-none">View</a>
                                    @can('update', $unitOfMeasure)
                                        <a href="{{ route('admin.unit-of-measures.edit', $unitOfMeasure) }}" class="text-decoration-none">Edit</a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-secondary py-4">No units found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $unitOfMeasures->links() }}</div>
</x-layouts.app>
