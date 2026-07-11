<x-layouts.app :title="'Edit '.$user->name">
    <x-page-header :title="'Edit '.$user->name" />

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-6 max-w-lg space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        <div>
            <x-input-label value="Name" />
            <p class="mt-1 text-sm text-gray-700">{{ $user->name }}</p>
        </div>

        <div>
            <x-input-label value="Email" />
            <p class="mt-1 text-sm text-gray-700">{{ $user->email }}</p>
        </div>

        <div>
            <x-input-label for="role" value="Role" required />
            <x-select id="role" name="role" required>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" @selected(old('role', $user->roles->first()?->name) === $role->name)>
                        {{ $role->name }}
                    </option>
                @endforeach
            </x-select>
            <x-input-error for="role" />
        </div>

        <div>
            <x-input-label for="department_id" value="Department" />
            <x-select id="department_id" name="department_id">
                <option value="">No department</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id', $user->department_id) == $department->id)>
                        {{ $department->name }}
                    </option>
                @endforeach
            </x-select>
            <x-input-error for="department_id" />
        </div>

        <div class="flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-link-button :href="route('admin.users.index')" variant="secondary">Cancel</x-link-button>
        </div>
    </form>
</x-layouts.app>
