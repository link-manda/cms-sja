<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Admin layouts reference Vite assets. Tests must not depend on a
        // local/CI frontend build just to render a Blade response.
        $this->withoutVite();
    }
}
