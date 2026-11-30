<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Session manager with secure cookie settings.
 *
 * Wraps PHP's native session functions and enforces HttpOnly, Secure,
 * SameSite=Strict, and strict-mode ini settings before starting a session.
 */
class Session
{
    /**
     * Configure secure session ini settings and start the session if one is
     * not already active.
     */
    public static function start(): void
    {
        ini_set('session.cookie_httponly', '1');

        // Mark session cookie as Secure only when the connection actually uses
        // HTTPS — either directly or because an upstream proxy terminates TLS.
        // During plain-HTTP development (no proxy) this is intentionally off.
        $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || ($_SERVER['SERVER_PORT'] ?? 80) == 443
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || (defined('BEHIND_HTTPS_PROXY') && BEHIND_HTTPS_PROXY);

        ini_set('session.cookie_secure', $isSecure ? '1' : '0');
        ini_set('session.cookie_samesite', 'Strict');
        ini_set('session.use_strict_mode', '1');

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Destroy the current session completely:
     * - Clears the $_SESSION superglobal
     * - Calls session_destroy()
     * - Expires the session cookie in the browser
     */
    public static function destroy(): void
    {
        $_SESSION = [];

        // Expire the session cookie immediately
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Retrieve a value from the session.
     *
     * @param string $key     The session key to look up.
     * @param mixed  $default Value returned when the key does not exist.
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Store a value in the session.
     *
     * @param string $key   The session key.
     * @param mixed  $value The value to store.
     */
    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Check whether a key exists in the session.
     *
     * @param string $key The session key to check.
     */
    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove a key from the session.
     *
     * @param string $key The session key to remove.
     */
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }
}
