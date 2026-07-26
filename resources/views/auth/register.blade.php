<x-layouts.guest :title="'Register'">
    <h1 class="mb-6 text-lg font-semibold text-gray-900">Create an account</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Name" required />
            <x-text-input id="name" name="name" value="{{ old('name') }}" required autofocus />
            <x-input-error for="name" />
        </div>

        <div>
            <x-input-label for="email" value="Email" required />
            <x-text-input id="email" name="email" type="email" value="{{ old('email') }}" required />
            <x-input-error for="email" />
        </div>

        <div>
            <x-input-label for="department_id" value="Department" required />
            <x-select id="department_id" name="department_id" required>
                <option value="">Select a department</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>
                        {{ $department->name }}
                    </option>
                @endforeach
            </x-select>
            <x-input-error for="department_id" />
        </div>

        <div>
            <x-input-label for="password" value="Password" required />
            <x-text-input id="password" name="password" type="password" required />
            <x-input-error for="password" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirm password" required />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" required />
        </div>

        <x-button type="submit" class="w-full">Register</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:text-brand-700">Log in</a>
    </p>
</x-layouts.guest>
