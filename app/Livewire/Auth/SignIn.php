<?php

namespace App\Livewire\Auth;

use App\Services\SignInService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/** The single sign-in page for administrators and volunteers, at /login. */
#[Layout('layouts.public')]
#[Title('Sign in · Voice of Tenkasi')]
class SignIn extends Component
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    public string $identifier = '';

    public string $password = '';

    public bool $remember = false;

    public function mount(SignInService $signIn): void
    {
        $home = $signIn->signedInHome();

        if ($home !== null) {
            $this->redirect($home);
        }
    }

    public function authenticate(SignInService $signIn): void
    {
        $this->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $key = $this->throttleKey();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $this->addError('identifier', 'Too many sign-in attempts. Try again in '.RateLimiter::availableIn($key).' seconds.');

            return;
        }

        $outcome = $signIn->attempt($this->identifier, $this->password, $this->remember);

        if (! $outcome->succeeded()) {
            RateLimiter::hit($key, self::DECAY_SECONDS);
            $this->reset('password');
            $this->addError('identifier', $outcome->error);

            return;
        }

        RateLimiter::clear($key);
        $this->redirect($outcome->home);
    }

    /** Per identifier and IP, so one person cannot lock out every account. */
    private function throttleKey(): string
    {
        return Str::transliterate(Str::lower(trim($this->identifier)).'|'.request()->ip());
    }
}
