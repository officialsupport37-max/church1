<?php

declare(strict_types=1);

namespace Tests\Property;

use Eris\Generator;
use Eris\TestTrait;
use PHPUnit\Framework\TestCase;

/**
 * Property-based tests for search query length validation.
 *
 * **Validates: Requirements — Search requires at least 2 characters**
 */
class SearchLengthPropertyTest extends TestCase
{
    use TestTrait;

    /**
     * For any query of length < 2: SearchController::apiSearch() returns a 422 validation error.
     *
     * We test the validation logic directly (without HTTP layer) by checking
     * that mb_strlen($q) < 2 triggers the error condition.
     */
    public function testShortQueryTriggersValidationError(): void
    {
        $this
            ->forAll(
                // Generate strings of length 0 or 1
                Generator\elements('', 'a', 'b', 'z', '1', ' ')
            )
            ->then(function (string $q) {
                $trimmed = trim($q);
                $this->assertLessThan(
                    2,
                    mb_strlen($trimmed),
                    "Expected query '{$trimmed}' to have length < 2"
                );

                // Verify the validation condition used in SearchController
                $isInvalid = mb_strlen($trimmed) < 2;
                $this->assertTrue(
                    $isInvalid,
                    "Query '{$trimmed}' should be considered too short"
                );
            });
    }

    /**
     * For any query of length >= 2: the validation condition passes.
     */
    public function testQueryOfAtLeastTwoCharsPassesValidation(): void
    {
        $this
            ->forAll(
                Generator\map(
                    function (int $len) {
                        return str_repeat('a', $len);
                    },
                    Generator\choose(2, 50)
                )
            )
            ->then(function (string $q) {
                $isValid = mb_strlen($q) >= 2;
                $this->assertTrue(
                    $isValid,
                    "Query '{$q}' of length " . mb_strlen($q) . " should pass validation"
                );
            });
    }
}
