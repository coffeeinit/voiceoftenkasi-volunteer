<?php

namespace App\Services;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;

/**
 * One sign-in for both kinds of account:
 *  - an email address signs in as an administrator (guard `web`)
 *  - anything else is treated as a volunteer registration ID (guard `volunteer`)
 *
 * Only one account type is active in a browser at a time, so the other guard is
 * always signed out. The session ID is regenerated on success to stop session fixation.
 */
class SignInService
{
    public const ADMIN_HOME = '/admin';

    public const VOLUNTEER_HOME = '/volunteer';

    public const BAD_CREDENTIALS = "Those details don't match our records.";

    public const NO_ADMIN_ROLE = 'This admin account does not have a role yet. Ask an administrator to assign one.';

    /** Where a signed-in browser should go, or null if nobody is signed in. */
    public function signedInHome(): ?string
    {
        if (Auth::guard('web')->check() && Auth::guard('web')->user()->canAccessPanel(Filament::getPanel('admin'))) {
            return self::ADMIN_HOME;
        }

        return Auth::guard('volunteer')->check() ? self::VOLUNTEER_HOME : null;
    }

    public function attempt(string $identifier, string $password, bool $remember = false): SignInOutcome
    {
        $identifier = trim($identifier);

        return filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? $this->attemptAdmin($identifier, $password, $remember)
            : $this->attemptVolunteer(strtoupper($identifier), $password, $remember);
    }

    private function attemptAdmin(string $email, string $password, bool $remember): SignInOutcome
    {
        if (! Auth::guard('web')->attempt(['email' => $email, 'password' => $password], $remember)) {
            return SignInOutcome::failed(self::BAD_CREDENTIALS);
        }

        // Correct password, but no role: sign out again and say why.
        if (! Auth::guard('web')->user()->canAccessPanel(Filament::getPanel('admin'))) {
            Auth::guard('web')->logout();

            return SignInOutcome::failed(self::NO_ADMIN_ROLE);
        }

        Auth::guard('volunteer')->logout();
        session()->regenerate();

        return SignInOutcome::signedIn(self::ADMIN_HOME);
    }

    private function attemptVolunteer(string $registrationId, string $password, bool $remember): SignInOutcome
    {
        if (! Auth::guard('volunteer')->attempt(['registration_id' => $registrationId, 'password' => $password], $remember)) {
            return SignInOutcome::failed(self::BAD_CREDENTIALS);
        }

        Auth::guard('web')->logout();
        session()->regenerate();

        return SignInOutcome::signedIn(self::VOLUNTEER_HOME);
    }
}
