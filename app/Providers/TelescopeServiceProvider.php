<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Laravel\Telescope\Telescope;
use Laravel\Telescope\TelescopeApplicationServiceProvider;

/**
 * Local development only. AppServiceProvider registers this only when APP_ENV=local,
 * and the package itself is a dev dependency, so it is absent from production builds.
 *
 * Telescope's own default lets anyone in when the environment is local. This overrides that:
 * even on a developer machine, /telescope needs a signed-in admin with system.telescope.view.
 */
class TelescopeServiceProvider extends TelescopeApplicationServiceProvider
{
    protected function authorization(): void
    {
        $this->gate();

        Telescope::auth(function ($request) {
            return $request->user()?->can('system.telescope.view') ?? false;
        });
    }

    protected function gate(): void
    {
        Gate::define('viewTelescope', function (?User $user = null) {
            return $user?->can('system.telescope.view') ?? false;
        });
    }
}
