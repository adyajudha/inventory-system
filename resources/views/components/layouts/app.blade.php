@props(['title' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} - {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="d-flex min-vh-100">
        {{-- Fixed sidebar from lg up; below lg the same markup becomes a slide-in offcanvas menu. --}}
        <aside id="app-sidebar" class="app-sidebar offcanvas-lg offcanvas-start d-flex flex-column border-end bg-white" tabindex="-1" aria-label="Main navigation">
            <div class="app-sidebar-brand d-flex align-items-center justify-content-between border-bottom px-4">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center">
                    <x-brand-logo style="height: 2rem; width: auto;" />
                </a>
                <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#app-sidebar" aria-label="Close menu"></button>
            </div>

            <nav class="flex-grow-1 overflow-y-auto px-3 py-4 d-flex flex-column gap-4">
                <div>
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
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
                            Stock Movements
                        </x-nav-link>
                    </x-nav-group>
                @endcan

                @can('View:Report')
                    <x-nav-group label="Reports">
                        <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                            Request Report
                        </x-nav-link>
                    </x-nav-group>
                @endcan

                @if (config('features.content_blocks') && auth()->user()->can('viewAny', App\Models\ContentBlock::class))
                    <x-nav-group label="CMS">
                        <x-nav-link :href="route('admin.content-blocks.index')" :active="request()->routeIs('admin.content-blocks.*')">
                            Content Blocks
                        </x-nav-link>
                    </x-nav-group>
                @endif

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

        <div class="app-main d-flex flex-column flex-grow-1 min-vh-100">
            <header class="app-topbar d-flex align-items-center gap-2 border-bottom bg-white px-3 px-sm-4">
                <button type="button" class="btn btn-light app-menu-toggle d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#app-sidebar" aria-controls="app-sidebar" aria-label="Open menu">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 5.25a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10zm0 5.25a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75a.75.75 0 01-.75-.75z" clip-rule="evenodd" /></svg>
                </button>

                <a href="{{ route('dashboard') }}" class="d-flex align-items-center d-lg-none">
                    <x-brand-logo style="height: 1.75rem; width: auto;" />
                </a>

                <div class="ms-auto d-flex align-items-center gap-2 gap-sm-3">
                    @if (config('features.notifications'))
                        <x-notifications-dropdown />
                    @endif

                    <div class="dropdown">
                        <button type="button" class="btn btn-light d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false" aria-label="User menu">
                            <span class="app-user-name text-truncate">{{ auth()->user()->name }}</span>
                            <svg class="text-secondary" width="16" height="16" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end user-menu">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Log out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-grow-1 px-3 px-sm-4 px-lg-5 py-4">
                <div class="app-content mx-auto">
                    <x-flash-messages />

                    @isset($header)
                        <div class="mb-4">{{ $header }}</div>
                    @endisset

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <x-confirm-modal />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
