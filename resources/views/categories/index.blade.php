<x-layouts.app :title="'Categories'">
    <x-page-header title="Categories">
        <x-slot:actions>
            <x-search-form placeholder="Search categories..." />
            @can('create', App\Models\Category::class)
                <x-link-button :href="route('admin.categories.create')">+ New Category</x-link-button>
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
                    @forelse ($categories as $category)
                        <tr>
                            <td class="fw-medium">{{ $category->name }}</td>
                            <td class="text-secondary">{{ $category->code ?? '-' }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="{{ route('admin.categories.show', $category) }}" class="link-secondary text-decoration-none">View</a>
                                    @can('update', $category)
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-decoration-none">Edit</a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-secondary py-4">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $categories->links() }}</div>
</x-layouts.app>
