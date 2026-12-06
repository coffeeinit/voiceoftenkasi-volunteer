<?php

namespace App\Services;

/** Result of a sign-in attempt: either a home path to redirect to, or a message to show. */
final class SignInOutcome
{
    private function __construct(
        public readonly ?string $home,
        public readonly ?string $error,
    ) {}

    public static function signedIn(string $home): self
    {
        return new self($home, null);
    }

    public static function failed(string $message): self
    {
        return new self(null, $message);
    }

    public function succeeded(): bool
    {
        return $this->home !== null;
    }
}
