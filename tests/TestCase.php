<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function lockPath(): string
    {
        return storage_path('app/installed.lock');
    }

    protected function markInstalled(): void
    {
        file_put_contents($this->lockPath(), '{"installed_at":"test"}');
    }

    protected function markNotInstalled(): void
    {
        if (file_exists($this->lockPath())) {
            unlink($this->lockPath());
        }
    }

    protected function tearDown(): void
    {
        $this->markNotInstalled();
        parent::tearDown();
    }
}
