<?php

declare(strict_types=1);

namespace Tests\Property;

use App\Core\CsrfGuard;
use Eris\Generator;
use Eris\TestTrait;
use PHPUnit\Framework\TestCase;

/**
 * Property-based tests for CsrfGuard.
 *
 * **Validates: Requirements — CSRF token uniqueness and validation**
 */
class CsrfPropertyTest extends TestCase
{
    use TestTrait;

    protected function setUp(): void
    {
        $_SESSION = [];
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
    }

    /**
     * Two successive generateToken() calls return different tokens
     * (because the first call stores a token; the second call after
     * validateToken() rotates it).
     */
    public function testSuccessiveTokensAreDifferent(): void
    {
        $this
            ->forAll(
                Generator\constant(null)
            )
            ->then(function () {
                $_SESSION = [];
                $token1 = CsrfGuard::generateToken();
                // Validate rotates the token
                CsrfGuard::validateToken($token1);
                $token2 = CsrfGuard::generateToken();
                $this->assertNotSame($token1, $token2);
            });
    }

    /**
     * Any non-matching token fails validateToken().
     */
    public function testNonMatchingTokenFailsValidation(): void
    {
        $this
            ->forAll(
                Generator\string()
            )
            ->then(function (string $randomToken) {
                $_SESSION = [];
                CsrfGuard::generateToken(); // sets a real token in session
                // A random string should not match the real token
                // (unless by extreme coincidence — practically impossible)
                if (strlen($randomToken) !== 64 || !ctype_xdigit($randomToken)) {
                    $this->assertFalse(CsrfGuard::validateToken($randomToken));
                } else {
                    // Could theoretically match; just assert it's a bool
                    $this->assertIsBool(CsrfGuard::validateToken($randomToken));
                }
            });
    }
}
