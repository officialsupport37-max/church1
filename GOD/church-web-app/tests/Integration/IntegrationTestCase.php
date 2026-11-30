<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Base class for integration tests.
 *
 * Wires an in-memory SQLite database into the Database singleton and
 * provides helpers for simulating HTTP requests through controllers.
 */
abstract class IntegrationTestCase extends TestCase
{
    protected PDO $pdo;

    protected function setUp(): void
    {
        // Start a clean session for each test
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        $_POST    = [];
        $_GET     = [];
        $_FILES   = [];

        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Inject into Database singleton
        $ref  = new \ReflectionClass(\App\Core\Database::class);
        $prop = $ref->getProperty('instance');
        $prop->setAccessible(true);
        $prop->setValue(null, $this->pdo);

        $this->createSchema();
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
        $_POST    = [];
        $_GET     = [];
        $_FILES   = [];

        // Reset singleton
        $ref  = new \ReflectionClass(\App\Core\Database::class);
        $prop = $ref->getProperty('instance');
        $prop->setAccessible(true);
        $prop->setValue(null, null);
    }

    abstract protected function createSchema(): void;

    /**
     * Capture JSON output from a controller method call.
     *
     * @param callable $action  Closure that calls the controller method
     * @return array{status: int, body: array}
     */
    protected function captureJson(callable $action): array
    {
        ob_start();
        $status = 200;

        try {
            $action();
        } catch (\Exception $e) {
            // Controllers call exit() after json(); we catch that via output buffering
        }

        $output = ob_get_clean();
        $body   = json_decode($output ?: '{}', true) ?? [];

        return ['status' => http_response_code(), 'body' => $body];
    }

    /**
     * Set a valid CSRF token in the session and POST data.
     */
    protected function withCsrf(): void
    {
        $token                    = bin2hex(random_bytes(32));
        $_SESSION['csrf_token']   = $token;
        $_POST['_csrf_token']     = $token;
    }
}
