<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Controllers\Admin\AuthController;

/**
 * Integration tests for the admin authentication flow.
 */
class AuthFlowTest extends IntegrationTestCase
{
    protected function createSchema(): void
    {
        $this->pdo->exec("
            CREATE TABLE admin_users (
                id            INTEGER PRIMARY KEY AUTOINCREMENT,
                username      TEXT    NOT NULL UNIQUE,
                password_hash TEXT    NOT NULL,
                created_at    TEXT    NOT NULL DEFAULT (datetime('now'))
            )
        ");

        $this->pdo->exec("
            CREATE TABLE rate_limits (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                key          TEXT    NOT NULL UNIQUE,
                attempts     INTEGER NOT NULL DEFAULT 0,
                locked_until TEXT,
                last_attempt TEXT    NOT NULL DEFAULT (datetime('now'))
            )
        ");

        // Insert a test admin user
        $hash = password_hash('correct-password', PASSWORD_BCRYPT);
        $this->pdo->prepare(
            "INSERT INTO admin_users (username, password_hash) VALUES ('admin', :hash)"
        )->execute([':hash' => $hash]);
    }

    public function testValidLoginCreatesSession(): void
    {
        $this->withCsrf();
        $_POST['username'] = 'admin';
        $_POST['password'] = 'correct-password';

        ob_start();
        try {
            (new AuthController())->login();
        } catch (\Throwable $e) {
            // redirect() calls exit()
        }
        ob_end_clean();

        $this->assertNotEmpty($_SESSION['admin_id']);
        $this->assertSame('admin', $_SESSION['admin_username']);
    }

    public function testFiveFailedLoginsTriggersLockout(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $_SESSION = [];
            $this->withCsrf();
            $_POST['username'] = 'admin';
            $_POST['password'] = 'wrong-password';

            ob_start();
            try {
                (new AuthController())->login();
            } catch (\Throwable $e) {
                // exit() caught
            }
            ob_end_clean();
        }

        // 6th attempt — should be locked
        $_SESSION = [];
        $this->withCsrf();
        $_POST['username'] = 'admin';
        $_POST['password'] = 'correct-password'; // even correct password is blocked

        ob_start();
        try {
            (new AuthController())->login();
        } catch (\Throwable $e) {
            // exit() caught
        }
        $output = ob_get_clean();

        // Session should NOT have admin_id set (locked out)
        $this->assertEmpty($_SESSION['admin_id'] ?? null);
    }

    public function testLogoutDestroysSession(): void
    {
        // Simulate a logged-in session
        $_SESSION['admin_id']       = 1;
        $_SESSION['admin_username'] = 'admin';

        $this->withCsrf();

        ob_start();
        try {
            (new AuthController())->logout();
        } catch (\Throwable $e) {
            // redirect() calls exit()
        }
        ob_end_clean();

        $this->assertEmpty($_SESSION['admin_id'] ?? null);
        $this->assertEmpty($_SESSION['admin_username'] ?? null);
    }
}
