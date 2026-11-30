<?php

declare(strict_types=1);

namespace Tests\Property;

use App\Core\SlugGenerator;
use Eris\Generator;
use Eris\TestTrait;
use PHPUnit\Framework\TestCase;

/**
 * Property-based tests for SlugGenerator::generate().
 *
 * **Validates: Requirements — Slug generation correctness**
 */
class SlugPropertyTest extends TestCase
{
    use TestTrait;

    private SlugGenerator $generator;

    protected function setUp(): void
    {
        // Use a mock that skips the DB-dependent constructor
        $this->generator = $this->getMockBuilder(SlugGenerator::class)
            ->disableOriginalConstructor()
            ->onlyMethods([])
            ->getMock();
    }

    /**
     * For any non-empty title string:
     *   generate() returns a non-empty string matching ^[a-z0-9][a-z0-9-]*$ or 'untitled'.
     */
    public function testSlugOutputMatchesPattern(): void
    {
        $this
            ->forAll(
                Generator\string()
            )
            ->then(function (string $title) {
                $slug = $this->generator->generate($title);
                $this->assertNotEmpty($slug);
                $this->assertMatchesRegularExpression(
                    '/^([a-z0-9][a-z0-9-]*|untitled)$/',
                    $slug,
                    "Slug '{$slug}' generated from title '{$title}' does not match expected pattern"
                );
            });
    }

    /**
     * For any non-empty title: generate() never returns an empty string.
     */
    public function testSlugIsNeverEmpty(): void
    {
        $this
            ->forAll(
                Generator\string()
            )
            ->then(function (string $title) {
                $slug = $this->generator->generate($title);
                $this->assertNotSame('', $slug);
            });
    }
}
