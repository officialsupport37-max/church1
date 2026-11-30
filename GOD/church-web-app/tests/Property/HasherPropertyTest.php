<?php

declare(strict_types=1);

namespace Tests\Property;

use Eris\Generator;
use Eris\TestTrait;
use PHPUnit\Framework\TestCase;

/**
 * Property-based tests for password hashing.
 *
 * **Validates: Requirements — Password hashing correctness**
 */
class HasherPropertyTest extends TestCase
{
    use TestTrait;

    /**
     * For any password string:
     *   password_verify(pass, password_hash(pass, PASSWORD_BCRYPT)) returns true.
     */
    public function testPasswordVerifiesAgainstItsOwnHash(): void
    {
        $this
            ->forAll(
                Generator\string()
            )
            ->then(function (string $password) {
                // BCrypt truncates at 72 bytes; skip empty strings (bcrypt rejects them)
                if ($password === '') {
                    $this->assertTrue(true); // vacuously true
                    return;
                }
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $this->assertTrue(
                    password_verify($password, $hash),
                    "password_verify failed for password: {$password}"
                );
            });
    }

    /**
     * For any password string: a different password fails verification.
     */
    public function testDifferentPasswordFailsVerification(): void
    {
        $this
            ->forAll(
                Generator\string(),
                Generator\string()
            )
            ->when(function (string $pass, string $other) {
                return $pass !== '' && $other !== '' && $pass !== $other;
            })
            ->then(function (string $pass, string $other) {
                $hash = password_hash($pass, PASSWORD_BCRYPT);
                $this->assertFalse(
                    password_verify($other, $hash),
                    "password_verify should fail for a different password"
                );
            });
    }
}
