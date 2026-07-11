<x-layouts.app :title="'Edit Content Block'">
    <x-page-header title="Edit Content Block" />

    <form method="POST" action="{{ route('admin.content-blocks.update', $contentBlock) }}" class="mt-6 max-w-2xl space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        @include('content-blocks._form', ['contentBlock' => $contentBlock])

        <div class="flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.content-blocks.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
