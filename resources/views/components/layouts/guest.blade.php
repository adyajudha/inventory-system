@props(['title' => null])
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Welcome' }} - {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex h-full flex-col items-center justify-center bg-gray-50 font-sans text-gray-900 antialiased">
    <a href="{{ route('dashboard') }}" class="mb-6 flex items-center">
        <x-brand-logo class="h-10 w-auto" />
    </a>

    <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-8 shadow-sm">
        <x-flash-messages />

        {{ $slot }}
    </div>
</body>
</html>
