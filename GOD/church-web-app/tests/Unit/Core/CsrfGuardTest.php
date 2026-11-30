<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\CsrfGuard;
use PHPUnit\Framework\TestCase;

class CsrfGuardTest extends TestCase
{
    protected function setUp(): void
    {
        // Ensure a clean session state for each test
        $_SESSION = [];
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
    }

    public function testGenerateTokenReturns64CharHexString(): void
    {
        $token = CsrfGuard::generateToken();
        $this->assertSame(64, strlen($token));
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $token);
    }

    public function testValidateTokenReturnsTrueForMatchingToken(): void
    {
        $token = CsrfGuard::generateToken();
        $this->assertTrue(CsrfGuard::validateToken($token));
    }

    public function testValidateTokenReturnsFalseForNonMatchingToken(): void
    {
        CsrfGuard::generateToken();
        $this->assertFalse(CsrfGuard::validateToken('wrong-token-value'));
    }
}
