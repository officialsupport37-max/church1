<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * RateLimiter — tracks login attempts per key using the `rate_limits` SQLite table.
 *
 * Schema expected:
 *   CREATE TABLE rate_limits (
 *       id           INTEGER PRIMARY KEY AUTOINCREMENT,
 *       key          TEXT    NOT NULL UNIQUE,
 *       attempts     INTEGER NOT NULL DEFAULT 0,
 *       locked_until TEXT,
 *       last_attempt TEXT    NOT NULL DEFAULT (datetime('now'))
 *   );
 *
 * Config:
 *   - MAX_ATTEMPTS   : 5 failed attempts trigger a lockout
 *   - WINDOW_MINUTES : attempts are counted within a 10-minute rolling window
 *   - LOCKOUT_MINUTES: account is locked for 15 minutes after exceeding MAX_ATTEMPTS
 */
class RateLimiter
{
    /** Maximum number of attempts allowed within WINDOW_MINUTES before lockout. */
    public const MAX_ATTEMPTS = 5;

    /** Rolling window (in minutes) during which attempts are counted. */
    public const WINDOW_MINUTES = 10;

    /** Duration (in minutes) of the lockout once MAX_ATTEMPTS is exceeded. */
    public const LOCKOUT_MINUTES = 15;

    private PDO $pdo;

    /**
     * Constructor — obtains the shared PDO instance from the Database singleton.
     */
    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /**
     * Record an attempt for the given key.
     *
     * - Returns false immediately if the key is currently locked.
     * - Resets the attempt counter when the last attempt falls outside WINDOW_MINUTES.
     * - Increments the attempt counter and sets locked_until when MAX_ATTEMPTS is reached.
     * - Returns true when the attempt is allowed (counter incremented but not yet locked).
     *
     * @param string $key Unique identifier for the rate-limited action (e.g. 'login:username').
     * @return bool True if the attempt is permitted; false if the key is locked out.
     */
    public function attempt(string $key): bool
    {
        // Refuse immediately if already locked.
        if ($this->isLocked($key)) {
            return false;
        }

        // Fetch the current record (if any).
        $stmt = $this->pdo->prepare(
            "SELECT attempts, last_attempt
               FROM rate_limits
              WHERE key = :key"
        );
        $stmt->execute([':key' => $key]);
        $row = $stmt->fetch();

        if ($row === false) {
            // No record yet — first attempt; insert with attempts = 1.
            $insert = $this->pdo->prepare(
                "INSERT INTO rate_limits (key, attempts, locked_until, last_attempt)
                 VALUES (:key, 1, NULL, datetime('now'))"
            );
            $insert->execute([':key' => $key]);

            return true;
        }

        // Determine whether the existing attempts fall within the rolling window.
        $windowStart = sprintf(
            "datetime('now', '-%d minutes')",
            self::WINDOW_MINUTES
        );

        $windowCheck = $this->pdo->prepare(
            "SELECT 1
               FROM rate_limits
              WHERE key          = :key
                AND last_attempt >= datetime('now', :window)"
        );
        $windowCheck->execute([
            ':key'    => $key,
            ':window' => sprintf('-%d minutes', self::WINDOW_MINUTES),
        ]);
        $withinWindow = $windowCheck->fetch() !== false;

        if (!$withinWindow) {
            // Last attempt was outside the window — reset counter and start fresh.
            $reset = $this->pdo->prepare(
                "UPDATE rate_limits
                    SET attempts     = 1,
                        locked_until = NULL,
                        last_attempt = datetime('now')
                  WHERE key = :key"
            );
            $reset->execute([':key' => $key]);

            return true;
        }

        // Within the window — increment the counter.
        $newAttempts = (int) $row['attempts'] + 1;

        if ($newAttempts >= self::MAX_ATTEMPTS) {
            // Lock the key.
            $lock = $this->pdo->prepare(
                "UPDATE rate_limits
                    SET attempts     = :attempts,
                        locked_until = datetime('now', :lockout),
                        last_attempt = datetime('now')
                  WHERE key = :key"
            );
            $lock->execute([
                ':attempts' => $newAttempts,
                ':lockout'  => sprintf('+%d minutes', self::LOCKOUT_MINUTES),
                ':key'      => $key,
            ]);

            return false;
        }

        // Still under the limit — just increment.
        $increment = $this->pdo->prepare(
            "UPDATE rate_limits
                SET attempts     = :attempts,
                    last_attempt = datetime('now')
              WHERE key = :key"
        );
        $increment->execute([
            ':attempts' => $newAttempts,
            ':key'      => $key,
        ]);

        return true;
    }

    /**
     * Check whether the given key is currently locked out.
     *
     * A key is considered locked when its `locked_until` value is set and
     * is strictly in the future (compared using SQLite's datetime('now')).
     *
     * @param string $key Unique identifier for the rate-limited action.
     * @return bool True if the key is locked; false otherwise.
     */
    public function isLocked(string $key): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT 1
               FROM rate_limits
              WHERE key          = :key
                AND locked_until IS NOT NULL
                AND locked_until > datetime('now')"
        );
        $stmt->execute([':key' => $key]);

        return $stmt->fetch() !== false;
    }

    /**
     * Reset the attempt counter and remove any lockout for the given key.
     *
     * Typically called after a successful login to clear the slate.
     *
     * @param string $key Unique identifier for the rate-limited action.
     * @return void
     */
    public function reset(string $key): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE rate_limits
                SET attempts     = 0,
                    locked_until = NULL
              WHERE key = :key"
        );
        $stmt->execute([':key' => $key]);
    }
}
