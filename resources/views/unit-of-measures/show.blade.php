<x-layouts.app :title="$unitOfMeasure->name">
    <x-page-header :title="$unitOfMeasure->name">
        <x-slot:actions>
            @can('update', $unitOfMeasure)
                <x-link-button :href="route('admin.unit-of-measures.edit', $unitOfMeasure)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $unitOfMeasure)
                <form method="POST" action="{{ route('admin.unit-of-measures.destroy', $unitOfMeasure) }}" onsubmit="return confirm('Delete this unit of measure?')">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">Delete</x-button>
                </form>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-6 max-w-lg rounded-lg border border-gray-200 bg-white p-6">
        <dl class="space-y-4 text-sm">
            <div>
                <dt class="text-gray-500">Name</dt>
                <dd class="mt-1 text-gray-900">{{ $unitOfMeasure->name }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Symbol</dt>
                <dd class="mt-1 text-gray-900">{{ $unitOfMeasure->symbol }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Created</dt>
                <dd class="mt-1 text-gray-900">{{ $unitOfMeasure->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Updated</dt>
                <dd class="mt-1 text-gray-900">{{ $unitOfMeasure->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
