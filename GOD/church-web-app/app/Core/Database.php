<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Database — PDO singleton for the SQLite database.
 *
 * Usage:
 *   $pdo = \App\Core\Database::getInstance();
 */
class Database
{
    /** @var PDO|null Shared PDO instance */
    private static ?PDO $instance = null;

    /** Prevent direct instantiation. */
    private function __construct() {}

    /** Prevent cloning of the singleton. */
    public function __clone(): void
    {
        throw new \RuntimeException('Cloning the Database singleton is not allowed.');
    }

    /** Prevent unserialization of the singleton. */
    public function __wakeup(): void
    {
        throw new \RuntimeException('Unserializing the Database singleton is not allowed.');
    }

    /**
     * Return the shared PDO instance, creating it on the first call.
     *
     * On first call the method:
     *  - Opens the SQLite file defined by the DB_PATH constant
     *  - Sets ERRMODE_EXCEPTION so every DB error throws a PDOException
     *  - Sets FETCH_ASSOC as the default fetch mode
     *  - Enables WAL journal mode for better concurrent read performance
     *  - Enables foreign-key enforcement
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            self::$instance = new PDO('sqlite:' . DB_PATH);

            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            self::$instance->exec('PRAGMA journal_mode=WAL');
            self::$instance->exec('PRAGMA foreign_keys=ON');
        }

        return self::$instance;
    }
}
