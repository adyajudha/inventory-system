<?php

namespace App\Providers;

use App\Models\ItemRequest;
use App\Observers\ItemRequestObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ItemRequest::observe(ItemRequestObserver::class);

        Paginator::useBootstrapFive();

        Gate::before(fn ($user) => $user->hasRole('super_admin') ? true : null);
    }
}
