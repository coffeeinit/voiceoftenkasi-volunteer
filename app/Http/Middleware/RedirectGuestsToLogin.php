<?php

namespace App\Http\Middleware;

use Filament\Http\Middleware\Authenticate;
use Illuminate\Http\Request;

/** Filament panels send guests to the shared /login page instead of their own. */
class RedirectGuestsToLogin extends Authenticate
{
    protected function redirectTo($request): ?string
    {
        return route('login');
    }
}
