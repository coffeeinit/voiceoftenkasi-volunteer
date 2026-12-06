<?php

namespace Tests\Feature;

use Tests\TestCase;

class TelescopeLocalOnlyTest extends TestCase
{
    /**
     * Telescope is registered only when APP_ENV=local. Tests run as "testing", so /telescope
     * must not exist here. This is what keeps it out of staging and production.
     */
    public function test_telescope_is_not_available_outside_local(): void
    {
        $this->assertNotSame('local', $this->app->environment());

        $this->get('/telescope')->assertNotFound();
    }
}
