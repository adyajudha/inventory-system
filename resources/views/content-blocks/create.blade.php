<x-layouts.app :title="'New Content Block'">
    <x-page-header title="New Content Block" :breadcrumbs="['Content Blocks' => route('admin.content-blocks.index')]" />

    <form method="POST" action="{{ route('admin.content-blocks.store') }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4" style="max-width: 42rem;">
        @csrf

        @include('content-blocks._form')

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Create</x-button>
            <x-link-button :href="route('admin.content-blocks.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
