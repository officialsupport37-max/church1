<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\Validator;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    private Validator $validator;

    protected function setUp(): void
    {
        $this->validator = new Validator();
    }

    public function testRequiredFailsOnEmpty(): void
    {
        $this->validator->required('name', '');
        $this->assertFalse($this->validator->passes());
        $this->assertArrayHasKey('name', $this->validator->errors());
    }

    public function testRequiredPassesOnValue(): void
    {
        $this->validator->required('name', 'John');
        $this->assertTrue($this->validator->passes());
        $this->assertEmpty($this->validator->errors());
    }

    public function testEmailFailsOnInvalid(): void
    {
        $this->validator->email('email', 'not-an-email');
        $this->assertFalse($this->validator->passes());
        $this->assertArrayHasKey('email', $this->validator->errors());
    }

    public function testEmailPassesOnValid(): void
    {
        $this->validator->email('email', 'user@example.com');
        $this->assertTrue($this->validator->passes());
        $this->assertEmpty($this->validator->errors());
    }

    public function testPositiveNumberFailsOnZero(): void
    {
        $this->validator->positiveNumber('amount', 0);
        $this->assertFalse($this->validator->passes());
        $this->assertArrayHasKey('amount', $this->validator->errors());
    }

    public function testPositiveNumberFailsOnNegative(): void
    {
        $this->validator->positiveNumber('amount', -5);
        $this->assertFalse($this->validator->passes());
        $this->assertArrayHasKey('amount', $this->validator->errors());
    }

    public function testPositiveNumberPassesOnPositive(): void
    {
        $this->validator->positiveNumber('amount', 10.50);
        $this->assertTrue($this->validator->passes());
        $this->assertEmpty($this->validator->errors());
    }

    public function testSanitizeStringRemovesHtml(): void
    {
        $result = $this->validator->sanitizeString('<script>alert("xss")</script>Hello');
        $this->assertStringNotContainsString('<script>', $result);
        $this->assertStringContainsString('Hello', $result);
    }

    public function testPassesReturnsTrueWhenNoErrors(): void
    {
        $this->assertTrue($this->validator->passes());
    }

    public function testErrorsReturnsFieldMessages(): void
    {
        $this->validator->required('name', '');
        $this->validator->email('email', 'bad');
        $errors = $this->validator->errors();
        $this->assertArrayHasKey('name', $errors);
        $this->assertArrayHasKey('email', $errors);
        $this->assertIsString($errors['name']);
        $this->assertIsString($errors['email']);
    }
}
