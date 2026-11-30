<?php

/**
 * Front Controller
 *
 * All HTTP requests are routed here by Apache mod_rewrite (.htaccess).
 * Responsibilities:
 *   1. Bootstrap Composer autoloader
 *   2. Load application configuration (constants)
 *   3. Start the secure session
 *   4. Set security response headers
 *   5. Register routes and dispatch the request via Router
 */

declare(strict_types=1);

// ---------------------------------------------------------------------------
// 1. Autoloader
// ---------------------------------------------------------------------------
require_once dirname(__DIR__) . '/vendor/autoload.php';

// ---------------------------------------------------------------------------
// 2. Configuration (defines APP_ENV, DB_PATH, LOG_DIR, CSP_POLICY, etc.)
// ---------------------------------------------------------------------------
require_once dirname(__DIR__) . '/app/Config/config.php';

// ---------------------------------------------------------------------------
// Global exception handler — wraps the entire bootstrap + dispatch cycle.
// Full error handling is implemented in Task 21; this is the stub.
// ---------------------------------------------------------------------------
try {

    // -----------------------------------------------------------------------
    // 3. Session
    // -----------------------------------------------------------------------
    // App\Core\Session will be created in Task 2.1.
    \App\Core\Session::start();

    // -----------------------------------------------------------------------
    // 4. Security headers
    // -----------------------------------------------------------------------
    header('Content-Security-Policy: ' . CSP_POLICY);
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

    // -----------------------------------------------------------------------
    // 5. Router — instantiate, register routes, and dispatch
    // -----------------------------------------------------------------------
    // App\Core\Router will be created in Task 4.
    $router = new \App\Core\Router();

    // Route registration will be filled in during Task 4.
    // Example format (kept as reference):
    //
    // use App\Controllers\HomeController;
    // use App\Controllers\SermonsController;
    // use App\Controllers\EventsController;
    // use App\Controllers\GalleryController;
    // use App\Controllers\AnnouncementsController;
    // use App\Controllers\BlogController;
    // use App\Controllers\ContactController;
    // use App\Controllers\GivingController;
    // use App\Controllers\SearchController;
    // use App\Controllers\Admin\AuthController;
    // use App\Controllers\Admin\DashboardController;
    //
    // $router->get('/',                [HomeController::class, 'index']);
    // $router->get('/about',           [AboutController::class, 'index']);
    // $router->get('/sermons',         [SermonsController::class, 'index']);
    // $router->get('/sermons/{slug}',  [SermonsController::class, 'detail']);
    // $router->get('/events',          [EventsController::class, 'index']);
    // $router->get('/events/{slug}',   [EventsController::class, 'detail']);
    // $router->get('/gallery',         [GalleryController::class, 'index']);
    // $router->get('/announcements',   [AnnouncementsController::class, 'index']);
    // $router->get('/blog',            [BlogController::class, 'index']);
    // $router->get('/blog/{slug}',     [BlogController::class, 'detail']);
    // $router->get('/contact',         [ContactController::class, 'index']);
    // $router->post('/contact',        [ContactController::class, 'submit']);
    // $router->get('/giving',          [GivingController::class, 'index']);
    // $router->post('/giving',         [GivingController::class, 'submit']);
    // $router->get('/search',          [SearchController::class, 'index']);
    // $router->get('/api/search',      [SearchController::class, 'api']);
    // $router->get('/api/sermons',     [SermonsController::class, 'api']);
    // $router->post('/api/contact',    [ContactController::class, 'submit']);
    // $router->post('/api/giving',     [GivingController::class, 'submit']);
    // $router->get('/admin/login',     [AuthController::class, 'loginForm']);
    // $router->post('/admin/login',    [AuthController::class, 'login']);
    // $router->post('/admin/logout',   [AuthController::class, 'logout']);
    // $router->get('/admin',           [DashboardController::class, 'index']);
    // ... (remaining admin CRUD routes registered in Task 4)

    // Register all application routes.
    $router->registerRoutes();

    // Dispatch the current request.
    $router->resolve(
        $_SERVER['REQUEST_METHOD'],
        parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
    );

} catch (\PDOException $e) {
    // Database error — log details, show generic message in production.
    $message = '[' . date('Y-m-d H:i:s') . '] PDOException: ' . $e->getMessage()
        . ' in ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL
        . $e->getTraceAsString() . PHP_EOL;
    error_log($message, 3, LOG_DIR . 'error.log');

    if (APP_ENV !== 'production') {
        // Show full trace in development.
        http_response_code(500);
        echo '<pre>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        // Generic 500 in production — full error handling in Task 21.
        http_response_code(500);
        echo '<h1>500 — Internal Server Error</h1><p>Something went wrong. Please try again later.</p>';
    }

} catch (\Exception $e) {
    $code = $e->getCode();

    if ($code === 403) {
        // Forbidden — full error view in Task 21.
        http_response_code(403);
        echo '<h1>403 — Forbidden</h1><p>You do not have permission to access this page.</p>';

    } elseif ($code === 404) {
        // Not found — full error view in Task 21.
        http_response_code(404);
        echo '<h1>404 — Not Found</h1><p>The page you requested could not be found.</p>';

    } else {
        // Any other exception — log and show 500.
        $message = '[' . date('Y-m-d H:i:s') . '] Exception (' . $code . '): ' . $e->getMessage()
            . ' in ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL
            . $e->getTraceAsString() . PHP_EOL;
        error_log($message, 3, LOG_DIR . 'error.log');

        http_response_code(500);
        if (APP_ENV !== 'production') {
            echo '<pre>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</pre>';
        } else {
            echo '<h1>500 — Internal Server Error</h1><p>Something went wrong. Please try again later.</p>';
        }
    }

} catch (\Throwable $e) {
    // Catch-all for fatal errors, type errors, etc.
    $message = '[' . date('Y-m-d H:i:s') . '] Throwable: ' . $e->getMessage()
        . ' in ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL
        . $e->getTraceAsString() . PHP_EOL;
    error_log($message, 3, LOG_DIR . 'error.log');

    http_response_code(500);
    if (APP_ENV !== 'production') {
        echo '<pre>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        echo '<h1>500 — Internal Server Error</h1><p>Something went wrong. Please try again later.</p>';
    }
}
