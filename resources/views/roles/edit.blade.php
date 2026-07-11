<x-layouts.app :title="'Edit Role: '.$role->name">
    <x-page-header :title="'Edit Role: '.$role->name" />

    <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="mt-6 space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($groupedPermissions as $entity => $permissions)
                <div>
                    <p class="mb-2 text-sm font-semibold text-gray-900">{{ $entity }}</p>
                    <div class="space-y-1">
                        @foreach ($permissions as $permission)
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <x-checkbox name="permissions[]" value="{{ $permission->name }}" @checked(in_array($permission->name, old('permissions', $assignedPermissions))) />
                                {{ \Illuminate\Support\Str::before($permission->name, ':') }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.roles.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
