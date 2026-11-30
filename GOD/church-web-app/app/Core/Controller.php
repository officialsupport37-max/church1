<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Abstract base controller.
 *
 * Provides shared helpers for rendering views, redirecting, enforcing
 * authentication, returning JSON responses, and handling CSRF tokens.
 * All concrete controllers should extend this class.
 */
abstract class Controller
{
    /**
     * Render a view template inside a layout.
     *
     * @param string $view   Relative view path under app/Views/ (e.g. 'public/home')
     * @param array  $data   Variables to extract into the view's scope
     * @param string $layout Layout name under app/Views/layouts/ (default: 'public')
     */
    protected function render(string $view, array $data = [], string $layout = 'public'): void
    {
        // Auto-inject site settings and unread count into every public layout
        if ($layout === 'public' && !isset($data['settings'])) {
            try {
                $data['settings'] = (new \App\Models\SiteSettingsModel())->get() ?? [];
            } catch (\Throwable $e) {
                $data['settings'] = [];
            }
        }
        if (!isset($data['unreadCount'])) {
            try {
                $data['unreadCount'] = (new \App\Models\ContactModel())->countUnread();
            } catch (\Throwable $e) {
                $data['unreadCount'] = 0;
            }
        }
        View::render($view, $data, $layout);
    }

    /**
     * Send an HTTP redirect response and terminate execution.
     *
     * @param string $url  The URL to redirect to
     * @param int    $code HTTP status code (default: 302)
     */
    protected function redirect(string $url, int $code = 302): void
    {
        http_response_code($code);
        header('Location: ' . $url);
        exit;
    }

    /**
     * Enforce that the current request is made by an authenticated admin.
     *
     * Checks for the presence of `$_SESSION['admin_id']`. If not set,
     * redirects to the admin login page and terminates execution.
     */
    protected function requireAuth(): void
    {
        if (empty($_SESSION['admin_id'])) {
            $this->redirect('/admin/login');
        }
    }

    /**
     * Send a JSON response and terminate execution.
     *
     * Sets the Content-Type header to application/json, applies the given
     * HTTP status code, encodes $data as JSON, and exits.
     *
     * @param mixed $data   The data to encode as JSON
     * @param int   $status HTTP status code (default: 200)
     */
    protected function json(mixed $data, int $status = 200): void
    {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }

    /**
     * Return an HTML hidden input element containing the current CSRF token.
     *
     * The token is generated (or retrieved from the session) via
     * `CsrfGuard::generateToken()`.
     *
     * @return string HTML hidden input string
     */
    protected function csrfField(): string
    {
        $token = CsrfGuard::generateToken();
        return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Validate the CSRF token submitted with the current request.
     *
     * Reads the token from the POST field `_csrf_token` or, for AJAX
     * requests, from the `X-CSRF-Token` request header. Delegates
     * validation to `CsrfGuard::validateToken()`.
     *
     * @throws \Exception With code 403 if the token is missing or invalid
     */
    protected function validateCsrf(): void
    {
        // Prefer the POST field; fall back to the X-CSRF-Token header
        $token = $_POST['_csrf_token']
            ?? $_SERVER['HTTP_X_CSRF_TOKEN']
            ?? '';

        if (!CsrfGuard::validateToken($token)) {
            throw new \Exception('CSRF token mismatch', 403);
        }
    }
}
