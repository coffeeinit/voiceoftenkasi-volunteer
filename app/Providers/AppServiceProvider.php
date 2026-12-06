<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Telescope is a dev dependency. Load it only on a local machine, and only if it is installed.
        if ($this->app->environment('local') && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    public function boot(): void
    {
        Blade::component('components.layouts.public', 'layouts.public');
        // Super Admin passes every ability check. Volunteers are not User
        // models, so this never affects the volunteer guard.
        Gate::before(function ($user, string $ability) {
            return ($user instanceof User && $user->hasRole('Super Admin')) ? true : null;
        });

        // Pulse dashboard (/pulse): only admins with the monitoring permission.
        // Defined after boot so it overrides Pulse's own local-only default.
        $this->app->booted(function () {
            Gate::define('viewPulse', fn (?User $user = null) => $user?->can('system.monitoring.view') ?? false);
        });
    }
}
