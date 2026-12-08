<x-layouts.app :title="'Edit Content Block'">
    <x-page-header title="Edit Content Block" :breadcrumbs="['Content Blocks' => route('admin.content-blocks.index'), $contentBlock->key => route('admin.content-blocks.show', $contentBlock)]" current="Edit" />

    <form method="POST" action="{{ route('admin.content-blocks.update', $contentBlock) }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 42rem;">
        @csrf
        @method('PUT')

        @include('content-blocks._form', ['contentBlock' => $contentBlock])

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.content-blocks.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
