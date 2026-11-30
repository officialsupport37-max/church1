<?php

declare(strict_types=1);

namespace Tests\Property;

use Eris\TestTrait;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Base class for property tests that need an in-memory SQLite database.
 */
abstract class PropertyModelTestCase extends TestCase
{
    use TestTrait;

    protected PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $ref  = new \ReflectionClass(\App\Core\Database::class);
        $prop = $ref->getProperty('instance');
        $prop->setAccessible(true);
        $prop->setValue(null, $this->pdo);

        $this->createSchema();
    }

    protected function tearDown(): void
    {
        $ref  = new \ReflectionClass(\App\Core\Database::class);
        $prop = $ref->getProperty('instance');
        $prop->setAccessible(true);
        $prop->setValue(null, null);
    }

    abstract protected function createSchema(): void;
}
