<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\SlugGenerator;
use PHPUnit\Framework\TestCase;

/**
 * Tests for SlugGenerator::generate().
 *
 * We test only the generate() method (pure transformation) to avoid
 * needing a live database connection.
 */
class SlugGeneratorTest extends TestCase
{
    private SlugGenerator $generator;

    protected function setUp(): void
    {
        // SlugGenerator constructor calls Database::getInstance() for generateUnique().
        // We bypass that by using a test double that overrides the constructor.
        // Since generate() itself does not touch the DB, we can instantiate via
        // a partial mock that stubs the constructor's DB call.
        $this->generator = $this->getMockBuilder(SlugGenerator::class)
            ->disableOriginalConstructor()
            ->onlyMethods([])
            ->getMock();
    }

    public function testConvertsSpacesToHyphens(): void
    {
        $this->assertSame('hello-world', $this->generator->generate('hello world'));
    }

    public function testConvertsToLowercase(): void
    {
        $this->assertSame('hello-world', $this->generator->generate('Hello World'));
    }

    public function testStripsSpecialCharacters(): void
    {
        $slug = $this->generator->generate('Hello, World!');
        $this->assertMatchesRegularExpression('/^[a-z0-9][a-z0-9-]*$/', $slug);
        $this->assertStringNotContainsString(',', $slug);
        $this->assertStringNotContainsString('!', $slug);
    }

    public function testHandlesUnicode(): void
    {
        $slug = $this->generator->generate('Héllo Wörld');
        // Should produce only ASCII lowercase letters, digits, and hyphens
        $this->assertMatchesRegularExpression('/^[a-z0-9][a-z0-9-]*$/', $slug);
        $this->assertNotEmpty($slug);
    }

    public function testReturnsUntitledForEmptyString(): void
    {
        $this->assertSame('untitled', $this->generator->generate(''));
    }

    public function testCollapseConsecutiveHyphens(): void
    {
        $slug = $this->generator->generate('Hello   World');
        $this->assertStringNotContainsString('--', $slug);
        $this->assertSame('hello-world', $slug);
    }
}
