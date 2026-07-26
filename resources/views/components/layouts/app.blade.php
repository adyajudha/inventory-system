@props(['title' => null])
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} - {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-gray-900 antialiased">
    <div class="flex h-full min-h-screen">
        <aside class="hidden w-64 shrink-0 flex-col border-r border-gray-200 bg-white lg:flex">
            <div class="flex h-16 items-center border-b border-gray-200 px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <x-brand-logo class="h-8 w-auto" />
                </a>
            </div>

            <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-6">
                <div>
                    <a href="{{ route('dashboard') }}"
                        class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        Dashboard
                    </a>
                </div>

                @can('viewAny', App\Models\ItemRequest::class)
                    <x-nav-group label="Inventory Requests">
                        <x-nav-link :href="route('admin.item-requests.index')" :active="request()->routeIs('admin.item-requests.*')">
                            Item Requests
                        </x-nav-link>
                    </x-nav-group>
                @endcan

                @if (auth()->user()->can('viewAny', App\Models\Item::class)
                        || auth()->user()->can('viewAny', App\Models\Category::class)
                        || auth()->user()->can('viewAny', App\Models\Department::class)
                        || auth()->user()->can('viewAny', App\Models\UnitOfMeasure::class))
                    <x-nav-group label="Master Data">
                        @can('viewAny', App\Models\Item::class)
                            <x-nav-link :href="route('admin.items.index')" :active="request()->routeIs('admin.items.*')">Items</x-nav-link>
                        @endcan
                        @can('viewAny', App\Models\Category::class)
                            <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">Categories</x-nav-link>
                        @endcan
                        @can('viewAny', App\Models\Department::class)
                            <x-nav-link :href="route('admin.departments.index')" :active="request()->routeIs('admin.departments.*')">Departments</x-nav-link>
                        @endcan
                        @can('viewAny', App\Models\UnitOfMeasure::class)
                            <x-nav-link :href="route('admin.unit-of-measures.index')" :active="request()->routeIs('admin.unit-of-measures.*')">Units of Measure</x-nav-link>
                        @endcan
                    </x-nav-group>
                @endif

                @can('viewAny', App\Models\StockMovement::class)
                    <x-nav-group label="Stock">
                        <x-nav-link :href="route('admin.stock-movements.index')" :active="request()->routeIs('admin.stock-movements.*')">
                            Stock Adjustments
                        </x-nav-link>
                    </x-nav-group>
                @endcan

                @can('viewAny', App\Models\ContentBlock::class)
                    <x-nav-group label="CMS">
                        <x-nav-link :href="route('admin.content-blocks.index')" :active="request()->routeIs('admin.content-blocks.*')">
                            Content Blocks
                        </x-nav-link>
                    </x-nav-group>
                @endcan

                @if (auth()->user()->can('viewAny', App\Models\User::class)
                        || auth()->user()->can('viewAny', Spatie\Permission\Models\Role::class))
                    <x-nav-group label="User Management">
                        @can('viewAny', App\Models\User::class)
                            <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">Users</x-nav-link>
                        @endcan
                        @can('viewAny', Spatie\Permission\Models\Role::class)
                            <x-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">Roles</x-nav-link>
                        @endcan
                    </x-nav-group>
                @endif
            </nav>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-gray-200 bg-white px-4 sm:px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center lg:hidden">
                    <x-brand-logo class="h-7 w-auto" />
                </a>

                <div class="ml-auto flex items-center gap-4">
                    <x-notifications-dropdown />

                    <div class="relative" data-dropdown>
                        <button type="button" data-dropdown-toggle
                            class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">
                            <span>{{ auth()->user()->name }}</span>
                            <svg class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                        </button>
                        <div data-dropdown-panel class="absolute right-0 z-20 mt-2 hidden w-44 rounded-md border border-gray-200 bg-white py-1 shadow-lg">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">
                                    Log out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-6xl">
                    <x-flash-messages />

                    @isset($header)
                        <div class="mb-6">{{ $header }}</div>
                    @endisset

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>
