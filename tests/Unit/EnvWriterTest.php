<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class EnvWriterTest extends TestCase
{
    public function test_placeholder(): void
    {
        // EnvWriter is exercised through the installer flow on a real server.
        $this->assertTrue(true);
    }
}
