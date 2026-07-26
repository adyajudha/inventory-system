<x-layouts.app :title="'Categories'">
    <x-page-header title="Categories">
        <x-slot:actions>
            <x-search-form placeholder="Search categories..." />
            @can('create', App\Models\Category::class)
                <x-link-button :href="route('admin.categories.create')">+ New Category</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="name">Name</x-sort-link></th>
                    <th class="px-4 py-3"><x-sort-link field="code">Code</x-sort-link></th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $category->code ?? '-' }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.categories.show', $category) }}" class="text-gray-500 hover:text-gray-700">View</a>
                                @can('update', $category)
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-brand-600 hover:text-brand-700">Edit</a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-gray-400">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $categories->links() }}</div>
</x-layouts.app>
