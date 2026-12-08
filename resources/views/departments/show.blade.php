<x-layouts.app :title="$department->name">
    <x-page-header :title="$department->name" :breadcrumbs="['Departments' => route('admin.departments.index')]">
        <x-slot:actions>
            @can('update', $department)
                <x-link-button :href="route('admin.departments.edit', $department)" variant="secondary">Edit</x-link-button>
            @endcan
            @can('delete', $department)
                <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" data-confirm="Delete this department? This cannot be undone." data-confirm-title="Delete department" data-confirm-button="Delete" data-confirm-variant="danger">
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
                <dd class="mb-0">{{ $department->name }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Code</dt>
                <dd class="mb-0">{{ $department->code ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Created</dt>
                <dd class="mb-0">{{ $department->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-secondary mb-1">Updated</dt>
                <dd class="mb-0">{{ $department->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>
