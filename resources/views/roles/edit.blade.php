<x-layouts.app :title="'Edit Role: '.$role->name">
    <x-page-header :title="'Edit Role: '.$role->name" :breadcrumbs="['Roles' => route('admin.roles.index')]" :current="$role->name" />

    <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="mt-4 d-flex flex-column gap-4 border rounded-3 bg-white p-4">
        @csrf
        @method('PUT')

        <div class="row g-3">
            @foreach ($groupedPermissions as $entity => $permissions)
                <div class="col-12 col-sm-6 col-lg-4">
                    <p class="mb-2 small fw-semibold">{{ $entity }}</p>
                    <div class="d-flex flex-column gap-1">
                        @foreach ($permissions as $permission)
                            <div class="form-check">
                                <x-checkbox id="permission-{{ \Illuminate\Support\Str::slug($permission->name) }}" name="permissions[]" value="{{ $permission->name }}" @checked(in_array($permission->name, old('permissions', $assignedPermissions))) />
                                <label for="permission-{{ \Illuminate\Support\Str::slug($permission->name) }}" class="form-check-label small">{{ \Illuminate\Support\Str::before($permission->name, ':') }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        @if ($errors->has('permissions') || $errors->has('permissions.*'))
            <div>
                <x-input-error for="permissions" />
                @foreach (collect($errors->get('permissions.*'))->flatten()->unique() as $permissionError)
                    <p class="mt-1 mb-0 small text-danger">{{ $permissionError }}</p>
                @endforeach
            </div>
        @endif

        <div class="d-flex align-items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.roles.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
