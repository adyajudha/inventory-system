<x-layouts.guest :title="'Log in'">
    <h1 class="mb-4 fs-5 fw-semibold">Log in to your account</h1>

    <form method="POST" action="{{ route('login') }}" class="d-flex flex-column gap-3">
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

        <div class="form-check">
            <x-checkbox id="remember" name="remember" />
            <label for="remember" class="form-check-label small text-secondary">Remember me</label>
        </div>

        <x-button type="submit" class="w-100">Log in</x-button>
    </form>

    @if (config('features.registration'))
        <p class="mt-4 text-center small text-secondary">
            Don't have an account?
            <a href="{{ route('register') }}" class="fw-medium text-decoration-none">Register</a>
        </p>
    @endif
</x-layouts.guest>
