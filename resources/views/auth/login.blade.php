<x-layouts.guest :title="'Log in'">
    <h1 class="mb-6 text-lg font-semibold text-gray-900">Log in to your account</h1>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" required />
            <x-text-input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus />
            <x-input-error for="email" />
        </div>

        <div>
            <x-input-label for="password" value="Password" required />
            <x-text-input id="password" name="password" type="password" required />
            <x-input-error for="password" />
        </div>

        <div class="flex items-center">
            <x-checkbox id="remember" name="remember" />
            <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
        </div>

        <x-button type="submit" class="w-full">Log in</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-medium text-brand-600 hover:text-brand-700">Register</a>
    </p>
</x-layouts.guest>
