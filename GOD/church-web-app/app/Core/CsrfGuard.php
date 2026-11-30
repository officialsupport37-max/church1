<?php

declare(strict_types=1);

namespace App\Core;

class CsrfGuard
{
    /**
     * Generate (or retrieve) the CSRF token for the current session.
     *
     * If no token exists in $_SESSION['csrf_token'], a new 64-character
     * hex string is generated via bin2hex(random_bytes(32)) and stored.
     */
    public static function generateToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Validate the supplied token against the session token.
     *
     * Uses hash_equals() to prevent timing attacks. On a successful
     * validation the old token is cleared and a new one is generated
     * (token rotation), then true is returned. Returns false otherwise.
     */
    public static function validateToken(string $token): bool
    {
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if ($sessionToken === '' || !hash_equals($sessionToken, $token)) {
            return false;
        }

        // Rotate the token after successful validation.
        unset($_SESSION['csrf_token']);
        self::generateToken();

        return true;
    }

    /**
     * Return an HTML hidden input field containing the current CSRF token.
     *
     * The token value is HTML-escaped to prevent XSS.
     */
    public static function getField(): string
    {
        $token = htmlspecialchars(self::generateToken(), ENT_QUOTES, 'UTF-8');

        return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
    }
}
