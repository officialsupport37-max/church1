<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Base test case that wires an in-memory SQLite PDO instance into the
 * App\Core\Database singleton so model classes use it during tests.
 */
abstract class ModelTestCase extends TestCase
{
    protected PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Inject the in-memory PDO into the Database singleton via reflection
        $ref = new \ReflectionClass(\App\Core\Database::class);
        $prop = $ref->getProperty('instance');
        $prop->setAccessible(true);
        $prop->setValue(null, $this->pdo);

        $this->createSchema();
    }

    protected function tearDown(): void
    {
        // Reset the singleton so subsequent tests get a fresh connection
        $ref = new \ReflectionClass(\App\Core\Database::class);
        $prop = $ref->getProperty('instance');
        $prop->setAccessible(true);
        $prop->setValue(null, null);
    }

    /**
     * Subclasses create the tables they need.
     */
    abstract protected function createSchema(): void;
}
