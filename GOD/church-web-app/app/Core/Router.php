<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\HomeController;
use App\Controllers\AboutController;
use App\Controllers\SermonsController;
use App\Controllers\EventsController;
use App\Controllers\GalleryController;
use App\Controllers\AnnouncementsController;
use App\Controllers\BlogController;
use App\Controllers\ContactController;
use App\Controllers\GivingController;
use App\Controllers\SearchController;
use App\Controllers\LiveStreamController;
use App\Controllers\PrayerRequestController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\SermonsController as AdminSermonsController;
use App\Controllers\Admin\EventsController as AdminEventsController;
use App\Controllers\Admin\AnnouncementsController as AdminAnnouncementsController;
use App\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Controllers\Admin\BlogController as AdminBlogController;
use App\Controllers\Admin\MessagesController as AdminMessagesController;
use App\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Controllers\Admin\DonationsController as AdminDonationsController;
use App\Controllers\Admin\PrayerRequestsController as AdminPrayerRequestsController;

/**
 * URL routing engine.
 *
 * Routes are registered as [method => [pattern => handler]] entries.
 * Placeholders {slug} and {id} in route paths are converted to named
 * regex captures and the extracted values are passed as named arguments
 * to the resolved controller method.
 *
 * Usage:
 *   $router = new Router();
 *   $router->registerRoutes();
 *   $router->resolve($_SERVER['REQUEST_METHOD'], $parsedPath);
 */
class Router
{
    /**
     * Registered routes, keyed by HTTP method then by route pattern.
     *
     * @var array<string, array<string, array{0: class-string, 1: string}>>
     */
    private array $routes = [];

    // -------------------------------------------------------------------------
    // Route registration
    // -------------------------------------------------------------------------

    /**
     * Register a GET route.
     *
     * @param string                    $path    URI path, may contain {slug} or {id} placeholders
     * @param array{0: class-string, 1: string} $handler [ControllerClass::class, 'methodName']
     */
    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    /**
     * Register a POST route.
     *
     * @param string                    $path    URI path, may contain {slug} or {id} placeholders
     * @param array{0: class-string, 1: string} $handler [ControllerClass::class, 'methodName']
     */
    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    // -------------------------------------------------------------------------
    // Route definitions
    // -------------------------------------------------------------------------

    /**
     * Register all application routes (public, API, and admin).
     */
    public function registerRoutes(): void
    {
        // ------------------------------------------------------------------
        // Public GET routes
        // ------------------------------------------------------------------
        $this->get('/',                    [HomeController::class,          'index']);
        $this->get('/about',               [AboutController::class,         'index']);
        $this->get('/sermons',             [SermonsController::class,       'index']);
        $this->get('/sermons/{slug}',      [SermonsController::class,       'detail']);
        $this->get('/events',              [EventsController::class,        'index']);
        $this->get('/events/{slug}',       [EventsController::class,        'detail']);
        $this->get('/gallery',             [GalleryController::class,       'index']);
        $this->get('/announcements',       [AnnouncementsController::class, 'index']);
        $this->get('/blog',                [BlogController::class,          'index']);
        $this->get('/blog/{slug}',         [BlogController::class,          'detail']);
        $this->get('/contact',             [ContactController::class,       'index']);
        $this->get('/giving',              [GivingController::class,        'index']);
        $this->get('/search',              [SearchController::class,        'index']);
        $this->get('/livestream',          [LiveStreamController::class,    'index']);
        $this->get('/prayer-request',      [PrayerRequestController::class, 'index']);

        // ------------------------------------------------------------------
        // Public POST routes
        // ------------------------------------------------------------------
        $this->post('/contact',            [ContactController::class,       'submit']);
        $this->post('/giving',             [GivingController::class,        'submit']);
        $this->post('/prayer-request',     [PrayerRequestController::class, 'submit']);

        // ------------------------------------------------------------------
        // API routes
        // ------------------------------------------------------------------
        $this->get('/api/search',          [SearchController::class,        'apiSearch']);
        $this->get('/api/sermons',         [SermonsController::class,       'apiIndex']);
        $this->post('/api/contact',        [ContactController::class,       'apiSubmit']);
        $this->post('/api/giving',         [GivingController::class,        'apiSubmit']);

        // ------------------------------------------------------------------
        // Admin auth routes
        // ------------------------------------------------------------------
        $this->get('/admin/login',         [AuthController::class,          'loginForm']);
        $this->post('/admin/login',        [AuthController::class,          'login']);
        $this->post('/admin/logout',       [AuthController::class,          'logout']);

        // ------------------------------------------------------------------
        // Admin dashboard
        // ------------------------------------------------------------------
        $this->get('/admin',               [DashboardController::class,     'index']);

        // ------------------------------------------------------------------
        // Admin CRUD — sermons
        // ------------------------------------------------------------------
        $this->get('/admin/sermons',                    [AdminSermonsController::class, 'index']);
        $this->get('/admin/sermons/create',             [AdminSermonsController::class, 'create']);
        $this->post('/admin/sermons',                   [AdminSermonsController::class, 'store']);
        $this->get('/admin/sermons/{id}/edit',          [AdminSermonsController::class, 'edit']);
        $this->post('/admin/sermons/{id}',              [AdminSermonsController::class, 'update']);
        $this->post('/admin/sermons/{id}/delete',       [AdminSermonsController::class, 'destroy']);

        // ------------------------------------------------------------------
        // Admin CRUD — events
        // ------------------------------------------------------------------
        $this->get('/admin/events',                     [AdminEventsController::class, 'index']);
        $this->get('/admin/events/create',              [AdminEventsController::class, 'create']);
        $this->post('/admin/events',                    [AdminEventsController::class, 'store']);
        $this->get('/admin/events/{id}/edit',           [AdminEventsController::class, 'edit']);
        $this->post('/admin/events/{id}',               [AdminEventsController::class, 'update']);
        $this->post('/admin/events/{id}/delete',        [AdminEventsController::class, 'destroy']);

        // ------------------------------------------------------------------
        // Admin CRUD — announcements
        // ------------------------------------------------------------------
        $this->get('/admin/announcements',              [AdminAnnouncementsController::class, 'index']);
        $this->get('/admin/announcements/create',       [AdminAnnouncementsController::class, 'create']);
        $this->post('/admin/announcements',             [AdminAnnouncementsController::class, 'store']);
        $this->get('/admin/announcements/{id}/edit',    [AdminAnnouncementsController::class, 'edit']);
        $this->post('/admin/announcements/{id}',        [AdminAnnouncementsController::class, 'update']);
        $this->post('/admin/announcements/{id}/delete', [AdminAnnouncementsController::class, 'destroy']);

        // ------------------------------------------------------------------
        // Admin CRUD — gallery
        // ------------------------------------------------------------------
        $this->get('/admin/gallery',                    [AdminGalleryController::class, 'index']);
        $this->get('/admin/gallery/create',             [AdminGalleryController::class, 'create']);
        $this->post('/admin/gallery',                   [AdminGalleryController::class, 'store']);
        $this->get('/admin/gallery/{id}/edit',          [AdminGalleryController::class, 'edit']);
        $this->post('/admin/gallery/{id}',              [AdminGalleryController::class, 'update']);
        $this->post('/admin/gallery/{id}/delete',       [AdminGalleryController::class, 'destroy']);

        // ------------------------------------------------------------------
        // Admin CRUD — blog
        // ------------------------------------------------------------------
        $this->get('/admin/blog',                       [AdminBlogController::class, 'index']);
        $this->get('/admin/blog/create',                [AdminBlogController::class, 'create']);
        $this->post('/admin/blog',                      [AdminBlogController::class, 'store']);
        $this->get('/admin/blog/{id}/edit',             [AdminBlogController::class, 'edit']);
        $this->post('/admin/blog/{id}',                 [AdminBlogController::class, 'update']);
        $this->post('/admin/blog/{id}/delete',          [AdminBlogController::class, 'destroy']);

        // ------------------------------------------------------------------
        // Admin CRUD — messages (view only — no create/edit)
        // ------------------------------------------------------------------
        $this->get('/admin/messages',                   [AdminMessagesController::class, 'index']);
        $this->get('/admin/messages/{id}',              [AdminMessagesController::class, 'show']);
        $this->post('/admin/messages/{id}/delete',      [AdminMessagesController::class, 'destroy']);

        // ------------------------------------------------------------------
        // Admin — donations (view only)
        // ------------------------------------------------------------------
        $this->get('/admin/donations',                  [AdminDonationsController::class, 'index']);

        // ------------------------------------------------------------------
        // Admin — prayer requests (view only)
        // ------------------------------------------------------------------
        $this->get('/admin/prayer-requests',            [AdminPrayerRequestsController::class, 'index']);
        $this->get('/admin/prayer-requests/{id}',       [AdminPrayerRequestsController::class, 'show']);

        // ------------------------------------------------------------------
        // Admin — settings
        // ------------------------------------------------------------------
        $this->get('/admin/settings',                   [AdminSettingsController::class, 'index']);
        $this->post('/admin/settings',                  [AdminSettingsController::class, 'update']);
        $this->get('/admin/settings/users/create',      [AdminSettingsController::class, 'createUser']);
        $this->post('/admin/settings/users',            [AdminSettingsController::class, 'storeUser']);
    }

    // -------------------------------------------------------------------------
    // Dispatch
    // -------------------------------------------------------------------------

    /**
     * Match the incoming request against registered routes and dispatch it.
     *
     * Placeholder segments ({slug}, {id}) in route patterns are converted to
     * named regex captures. When a match is found the captured values are
     * passed as named arguments to the controller method.
     *
     * @param string $method Uppercase HTTP method (e.g. 'GET', 'POST')
     * @param string $path   URI path without query string (e.g. '/sermons/my-sermon')
     *
     * @throws \Exception With code 404 when no route pattern matches the path
     * @throws \Exception With code 405 when the path matches but not for the given method
     */
    public function resolve(string $method, string $path): void
    {
        $method = strtoupper($method);

        // Strip trailing slash (except for the root path "/")
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        // Collect all methods that have a pattern matching this path
        $matchedByOtherMethod = false;

        // Determine the ordered set of methods to check: current method first,
        // then all others (so we can detect 405 accurately).
        $allMethods = array_keys($this->routes);

        foreach ($allMethods as $registeredMethod) {
            foreach ($this->routes[$registeredMethod] as $pattern => $handler) {
                $params = [];
                if ($this->matchPattern($pattern, $path, $params)) {
                    if ($registeredMethod === $method) {
                        // Found a match for the correct method — dispatch.
                        $this->dispatch($handler, $params);
                        return;
                    }
                    // Path matched but wrong method — remember this.
                    $matchedByOtherMethod = true;
                }
            }
        }

        if ($matchedByOtherMethod) {
            throw new \Exception('Method Not Allowed', 405);
        }

        throw new \Exception('Not Found', 404);
    }

    // -------------------------------------------------------------------------
    // Internal helpers
    // -------------------------------------------------------------------------

    /**
     * Convert a route pattern into a regex and attempt to match it against $path.
     *
     * Supported placeholders:
     *   {slug} → (?P<slug>[a-z0-9\-]+)
     *   {id}   → (?P<id>[0-9]+)
     *
     * @param string               $pattern Route pattern (e.g. '/sermons/{slug}')
     * @param string               $path    Actual request path
     * @param array<string, string> $params  Populated with named captures on match
     *
     * @return bool True when the pattern matches $path
     */
    private function matchPattern(string $pattern, string $path, array &$params): bool
    {
        // Escape the pattern for use in a regex, then replace placeholders.
        $regex = preg_quote($pattern, '#');

        // {slug} — lowercase alphanumeric + hyphens
        $regex = str_replace('\{slug\}', '(?P<slug>[a-z0-9\-]+)', $regex);

        // {id} — positive integer
        $regex = str_replace('\{id\}', '(?P<id>[0-9]+)', $regex);

        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $path, $matches) !== 1) {
            return false;
        }

        // Extract only named string captures (filter out integer-keyed entries).
        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $params[$key] = $value;
            }
        }

        return true;
    }

    /**
     * Instantiate the controller and call the handler method with extracted params.
     *
     * @param array{0: class-string, 1: string} $handler [ControllerClass::class, 'methodName']
     * @param array<string, string>              $params  Named route parameters
     */
    private function dispatch(array $handler, array $params): void
    {
        [$controllerClass, $method] = $handler;

        $controller = new $controllerClass();

        if (!empty($params)) {
            // Pass named parameters as individual arguments in declaration order.
            // Cast to the declared type so string route params satisfy int type-hints.
            $reflection = new \ReflectionMethod($controller, $method);
            $args = [];
            foreach ($reflection->getParameters() as $param) {
                $name = $param->getName();
                if (array_key_exists($name, $params)) {
                    $value = $params[$name];
                    $type  = $param->getType();
                    if ($type instanceof \ReflectionNamedType && $type->getName() === 'int') {
                        $value = (int) $value;
                    }
                    $args[] = $value;
                } elseif ($param->isDefaultValueAvailable()) {
                    $args[] = $param->getDefaultValue();
                }
            }
            $controller->$method(...$args);
        } else {
            $controller->$method();
        }
    }
}
