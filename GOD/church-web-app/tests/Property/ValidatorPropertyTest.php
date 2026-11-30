<?php

declare(strict_types=1);

namespace Tests\Property;

use App\Core\Validator;
use Eris\Generator;
use Eris\TestTrait;
use PHPUnit\Framework\TestCase;

/**
 * Property-based tests for Validator.
 *
 * **Validates: Requirements — Input validation correctness**
 */
class ValidatorPropertyTest extends TestCase
{
    use TestTrait;

    /**
     * For any empty string: required() always fails.
     */
    public function testRequiredFailsForEmptyString(): void
    {
        $this
            ->forAll(
                Generator\constant('')
            )
            ->then(function (string $value) {
                $v = new Validator();
                $v->required('field', $value);
                $this->assertFalse($v->passes());
            });
    }

    /**
     * For any string that is not a valid email: email() always fails.
     * We generate strings that cannot be valid emails (no @ symbol).
     */
    public function testEmailFailsForNonEmailStrings(): void
    {
        $this
            ->forAll(
                Generator\map(
                    function (string $s) {
                        // Remove @ to ensure it's not a valid email
                        return str_replace('@', '', $s) . 'notanemail';
                    },
                    Generator\string()
                )
            )
            ->then(function (string $value) {
                $v = new Validator();
                $v->email('email', $value);
                $this->assertFalse($v->passes());
            });
    }

    /**
     * For any value <= 0: positiveNumber() always fails.
     */
    public function testPositiveNumberFailsForNonPositiveValues(): void
    {
        $this
            ->forAll(
                Generator\choose(-1000, 0)
            )
            ->then(function (int $value) {
                $v = new Validator();
                $v->positiveNumber('amount', $value);
                $this->assertFalse($v->passes());
            });
    }

    /**
     * For any string containing HTML characters: sanitizeString() removes them.
     */
    public function testSanitizeStringRemovesHtmlChars(): void
    {
        $this
            ->forAll(
                Generator\map(
                    function (string $s) {
                        return '<b>' . $s . '</b>';
                    },
                    Generator\string()
                )
            )
            ->then(function (string $value) {
                $v      = new Validator();
                $result = $v->sanitizeString($value);
                $this->assertStringNotContainsString('<b>', $result);
                $this->assertStringNotContainsString('</b>', $result);
            });
    }
}
