<x-layouts.app :title="'Content Blocks'">
    <x-page-header title="Content Blocks">
        <x-slot:actions>
            <x-search-form placeholder="Search content blocks..." />
            @can('create', App\Models\ContentBlock::class)
                <x-link-button :href="route('admin.content-blocks.create')">+ New Content Block</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mt-4 border rounded-3 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase text-secondary">
                    <tr>
                        <th><x-sort-link field="key">Key</x-sort-link></th>
                        <th><x-sort-link field="title">Title</x-sort-link></th>
                        <th>Visible</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contentBlocks as $contentBlock)
                        <tr>
                            <td class="fw-medium">{{ $contentBlock->key }}</td>
                            <td class="text-secondary">{{ $contentBlock->title ?? '-' }}</td>
                            <td>
                                <x-badge :color="$contentBlock->is_visible ? 'success' : 'gray'">
                                    {{ $contentBlock->is_visible ? 'Visible' : 'Hidden' }}
                                </x-badge>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="{{ route('admin.content-blocks.show', $contentBlock) }}" class="link-secondary text-decoration-none">View</a>
                                    @can('update', $contentBlock)
                                        <a href="{{ route('admin.content-blocks.edit', $contentBlock) }}" class="text-decoration-none">Edit</a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">No content blocks found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $contentBlocks->links() }}</div>
</x-layouts.app>
