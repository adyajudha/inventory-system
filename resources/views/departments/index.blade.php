<x-layouts.app :title="'Departments'">
    <x-page-header title="Departments">
        <x-slot:actions>
            <x-search-form placeholder="Search departments..." />
            @can('create', App\Models\Department::class)
                <x-link-button :href="route('admin.departments.create')">+ New Department</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-4 border rounded-3 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase text-secondary">
                    <tr>
                        <th><x-sort-link field="name">Name</x-sort-link></th>
                        <th><x-sort-link field="code">Code</x-sort-link></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td class="fw-medium">{{ $department->name }}</td>
                            <td class="text-secondary">{{ $department->code ?? '-' }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="{{ route('admin.departments.show', $department) }}" class="link-secondary text-decoration-none">View</a>
                                    @can('update', $department)
                                        <a href="{{ route('admin.departments.edit', $department) }}" class="text-decoration-none">Edit</a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-secondary py-4">No departments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $departments->links() }}</div>
</x-layouts.app>
