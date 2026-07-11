<x-layouts.app :title="'Units of Measure'">
    <x-page-header title="Units of Measure">
        <x-slot:actions>
            <x-search-form placeholder="Search units..." />
            @can('create', App\Models\UnitOfMeasure::class)
                <x-link-button :href="route('admin.unit-of-measures.create')">+ New Unit</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="name">Name</x-sort-link></th>
                    <th class="px-4 py-3"><x-sort-link field="symbol">Symbol</x-sort-link></th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($unitOfMeasures as $unitOfMeasure)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $unitOfMeasure->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $unitOfMeasure->symbol }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.unit-of-measures.show', $unitOfMeasure) }}" class="text-gray-500 hover:text-gray-700">View</a>
                                @can('update', $unitOfMeasure)
                                    <a href="{{ route('admin.unit-of-measures.edit', $unitOfMeasure) }}" class="text-amber-600 hover:text-amber-700">Edit</a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-gray-400">No units found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $unitOfMeasures->links() }}</div>
</x-layouts.app>
