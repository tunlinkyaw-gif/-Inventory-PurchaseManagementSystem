<?php

namespace App\Providers;

use App\Enums\UserRole;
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
        Gate::define('manage-users', fn ($user) => $user->role === UserRole::Owner);
        Gate::define('manage-masters', fn ($user) => $user->role === UserRole::Owner);
        Gate::define('manage-adjustments', fn ($user) => $user->role === UserRole::Owner);
    }
}
