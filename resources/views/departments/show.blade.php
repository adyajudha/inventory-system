<x-layouts.app :title="$department->name">
    <x-page-header :title="$department->name">
        <x-slot:actions>
            @can('update', $department)
                <x-link-button :href="route('admin.departments.edit', $department)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $department)
                <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" onsubmit="return confirm('Delete this department?')">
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
                <dd class="mt-1 text-gray-900">{{ $department->name }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Code</dt>
                <dd class="mt-1 text-gray-900">{{ $department->code ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Created</dt>
                <dd class="mt-1 text-gray-900">{{ $department->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Updated</dt>
                <dd class="mt-1 text-gray-900">{{ $department->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
