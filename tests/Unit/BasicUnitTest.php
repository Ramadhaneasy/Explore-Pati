<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class BasicUnitTest extends TestCase
{
    public function test_basic_assertion_is_true(): void
    {
        $this->assertTrue(true);
    }
}