<x-layouts.app :title="'Content Blocks'">
    <x-page-header title="Content Blocks">
        <x-slot:actions>
            <x-search-form placeholder="Search content blocks..." />
            @can('create', App\Models\ContentBlock::class)
                <x-link-button :href="route('admin.content-blocks.create')">+ New Content Block</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="key">Key</x-sort-link></th>
                    <th class="px-4 py-3"><x-sort-link field="title">Title</x-sort-link></th>
                    <th class="px-4 py-3">Visible</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($contentBlocks as $contentBlock)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $contentBlock->key }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $contentBlock->title ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$contentBlock->is_visible ? 'success' : 'gray'">
                                {{ $contentBlock->is_visible ? 'Visible' : 'Hidden' }}
                            </x-badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.content-blocks.show', $contentBlock) }}" class="text-gray-500 hover:text-gray-700">View</a>
                                @can('update', $contentBlock)
                                    <a href="{{ route('admin.content-blocks.edit', $contentBlock) }}" class="text-brand-600 hover:text-brand-700">Edit</a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-400">No content blocks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $contentBlocks->links() }}</div>
</x-layouts.app>
