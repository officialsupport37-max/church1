# Design Document: Church Web Application

## Overview

The Church Web Application is a full-stack, production-ready platform built with PHP 8+, SQLite, HTML5, CSS3, Vanilla JavaScript (AJAX), and Bootstrap 5. It follows a clean MVC architecture and provides two distinct surfaces: a public-facing website for congregation members and visitors, and a secure admin panel for church staff to manage all content.

The system is designed to be self-hosted on a standard shared-hosting or VPS environment with Apache/Nginx, requiring no external services beyond optional Google Maps and YouTube embeds. All data is stored in a single SQLite database file, making deployment and backup trivial.

### Design Goals

- **Security-first**: CSRF protection, parameterized queries, bcrypt passwords, session fixation prevention, CSP headers, and secure file uploads are built into the core architecture.
- **Maintainability**: Strict MVC separation, PSR-4 autoloading, and a single configuration file make the codebase easy to extend and debug.
- **Performance**: Lightweight SQLite backend, minimal JavaScript (no framework), and Bootstrap 5 CDN keep page loads fast.
- **Accessibility**: Semantic HTML5, keyboard navigation, visible focus indicators, and `alt` text on all images.
- **Modern UI**: Airbnb/Booking.com-inspired card-based layouts, smooth transitions, and a dark/light theme toggle.

---

## Architecture

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        Browser (Client)                         │
│  HTML5 + CSS3 + Bootstrap 5 + Vanilla JS (AJAX fetch/XHR)      │
└───────────────────────────┬─────────────────────────────────────┘
                            │ HTTP/HTTPS
┌───────────────────────────▼─────────────────────────────────────┐
│                    Apache / Nginx Web Server                     │
│  .htaccess: mod_rewrite → routes all requests to public/index.php│
└───────────────────────────┬─────────────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────────────┐
│                     PHP 8+ Application                          │
│  ┌──────────┐   ┌──────────────┐   ┌──────────────────────────┐ │
│  │  Router  │──▶│ Controllers  │──▶│  Views (PHP templates)   │ │
│  └──────────┘   └──────┬───────┘   └──────────────────────────┘ │
│                        │                                         │
│                 ┌──────▼───────┐                                 │
│                 │    Models    │                                  │
│                 │  (ORM Layer) │                                  │
│                 └──────┬───────┘                                 │
└────────────────────────┼────────────────────────────────────────┘
                         │
┌────────────────────────▼────────────────────────────────────────┐
│                    SQLite Database File                          │
│              (stored outside web root)                           │
└─────────────────────────────────────────────────────────────────┘
```

### Directory Structure

```
church-web-app/
├── public/                        # Web root (only this dir is publicly accessible)
│   ├── index.php                  # Front controller — all requests enter here
│   ├── .htaccess                  # mod_rewrite rules
│   ├── assets/
│   │   ├── css/
│   │   │   ├── app.css            # Custom styles + CSS variables for theming
│   │   │   └── admin.css          # Admin panel overrides
│   │   ├── js/
│   │   │   ├── app.js             # Theme toggle, AJAX helpers, lightbox
│   │   │   └── admin.js           # Admin panel JS (confirm dialogs, previews)
│   │   └── img/
│   │       └── placeholder.png    # Default avatar / placeholder image
│   └── uploads/                   # Symlink or redirect to storage/uploads (optional)
│
├── app/                           # Application source (not web-accessible)
│   ├── Config/
│   │   └── config.php             # DB path, upload dir, session secret, CSP policy
│   ├── Core/
│   │   ├── Router.php             # URL routing engine
│   │   ├── Controller.php         # Base controller (render, redirect, auth guard)
│   │   ├── Model.php              # Base model (PDO connection, query helpers)
│   │   ├── View.php               # View renderer (layout injection)
│   │   ├── Session.php            # Session_Manager
│   │   ├── CsrfGuard.php          # CSRF token generation and validation
│   │   ├── RateLimiter.php        # Login rate limiting
│   │   ├── Validator.php          # Input validation and sanitization
│   │   ├── FileUploader.php       # Secure file upload handler
│   │   ├── Paginator.php          # Pagination helper
│   │   └── SlugGenerator.php      # URL slug generator
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AboutController.php
│   │   ├── SermonsController.php
│   │   ├── EventsController.php
│   │   ├── GalleryController.php
│   │   ├── AnnouncementsController.php
│   │   ├── BlogController.php
│   │   ├── ContactController.php
│   │   ├── GivingController.php
│   │   ├── SearchController.php
│   │   └── Admin/
│   │       ├── AuthController.php
│   │       ├── DashboardController.php
│   │       ├── SermonsController.php
│   │       ├── EventsController.php
│   │       ├── AnnouncementsController.php
│   │       ├── GalleryController.php
│   │       ├── BlogController.php
│   │       ├── MessagesController.php
│   │       └── SettingsController.php
│   ├── Models/
│   │   ├── SermonModel.php
│   │   ├── EventModel.php
│   │   ├── AnnouncementModel.php
│   │   ├── GalleryModel.php
│   │   ├── BlogModel.php
│   │   ├── ContactModel.php
│   │   ├── DonationModel.php
│   │   ├── AdminUserModel.php
│   │   ├── SiteSettingsModel.php
│   │   └── LeadershipModel.php
│   └── Views/
│       ├── layouts/
│       │   ├── public.php         # Public site layout (header, nav, footer)
│       │   └── admin.php          # Admin panel layout (sidebar, topbar)
│       ├── public/
│       │   ├── home.php
│       │   ├── about.php
│       │   ├── sermons/
│       │   │   ├── index.php
│       │   │   └── detail.php
│       │   ├── events/
│       │   │   ├── index.php
│       │   │   └── detail.php
│       │   ├── gallery.php
│       │   ├── announcements.php
│       │   ├── blog/
│       │   │   ├── index.php
│       │   │   └── detail.php
│       │   ├── contact.php
│       │   ├── giving.php
│       │   └── search.php
│       └── admin/
│           ├── auth/login.php
│           ├── dashboard.php
│           ├── sermons/
│           ├── events/
│           ├── announcements/
│           ├── gallery/
│           ├── blog/
│           ├── messages/
│           └── settings/
│
├── storage/                       # Outside web root
│   ├── database/
│   │   └── church.db              # SQLite database file
│   └── uploads/                   # Uploaded files (audio, images)
│       ├── sermons/
│       ├── gallery/
│       └── logos/
│
├── vendor/                        # Composer autoloader (PSR-4)
├── composer.json
└── .env.example                   # Environment config template (excluded from VCS)
```

### MVC Request Lifecycle

```
1. Browser sends HTTP request to public/index.php
2. index.php bootstraps: autoloader, config, session start, CSP headers
3. Router parses $_SERVER['REQUEST_URI'] → matches route → resolves Controller + method
4. Controller method is called:
   a. Auth guard checks session (admin routes only)
   b. CSRF token validated (POST routes)
   c. Input validated via Validator
   d. Model(s) queried via ORM Layer (PDO + prepared statements)
   e. Data passed to View::render()
5. View renders PHP template inside layout (public.php or admin.php)
6. HTML response sent to browser
7. Browser JS handles theme toggle, AJAX calls, lightbox (no full reload)
```

---

## Components and Interfaces

### Router

The Router parses the URI path and HTTP method, then dispatches to the correct controller method. Routes are defined as a static array in `app/Core/Router.php`.

```php
// Route definition format
$router->get('/',                          [HomeController::class, 'index']);
$router->get('/sermons',                   [SermonsController::class, 'index']);
$router->get('/sermons/{slug}',            [SermonsController::class, 'detail']);
$router->post('/contact',                  [ContactController::class, 'submit']);
$router->get('/admin/login',               [AuthController::class, 'loginForm']);
$router->post('/admin/login',              [AuthController::class, 'login']);
$router->get('/admin/sermons',             [Admin\SermonsController::class, 'index']);
// ... etc.
```

**Route parameter extraction**: `{slug}` and `{id}` placeholders are extracted via regex and passed as named parameters to the controller method.

**Auth middleware**: All `/admin/*` routes (except `/admin/login`) pass through an auth guard that checks `$_SESSION['admin_id']`. Unauthenticated requests are redirected to `/admin/login`.

### .htaccess (Apache mod_rewrite)

```apache
Options -Indexes
RewriteEngine On

# Deny access to sensitive directories
RewriteRule ^(app|storage|vendor)/ - [F,L]

# Serve existing files/directories directly (assets, uploads)
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

# Route everything else to front controller
RewriteRule ^ index.php [QSA,L]
```

### Base Controller

```php
abstract class Controller {
    protected function render(string $view, array $data = [], string $layout = 'public'): void;
    protected function redirect(string $url, int $code = 302): void;
    protected function requireAuth(): void;          // Redirects to login if not authenticated
    protected function json(mixed $data, int $status = 200): void;  // JSON response for AJAX
    protected function csrfField(): string;          // Renders hidden CSRF input
    protected function validateCsrf(): void;         // Throws on invalid token
}
```

### Base Model (ORM Layer)

```php
abstract class Model {
    protected PDO $pdo;                              // Shared PDO instance (SQLite)
    protected string $table;                         // Table name
    protected string $primaryKey = 'id';

    public function find(int $id): ?array;
    public function findBy(array $conditions): array;
    public function findAll(int $limit = 0, int $offset = 0): array;
    public function create(array $data): int;        // Returns last insert ID
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function count(array $conditions = []): int;
    protected function query(string $sql, array $params = []): PDOStatement;
}
```

All queries use PDO prepared statements. The PDO connection is created once and shared via a singleton in `app/Core/Database.php`.

### CsrfGuard

```php
class CsrfGuard {
    public function generateToken(): string;         // Stores token in $_SESSION['csrf_token']
    public function validateToken(string $token): bool;
    public function getField(): string;              // Returns <input type="hidden" ...>
}
```

Token is a 32-byte random hex string generated with `bin2hex(random_bytes(32))`. One token per session; regenerated after each successful validation.

### RateLimiter

```php
class RateLimiter {
    // Uses SQLite table `rate_limits` to track attempts
    public function attempt(string $key): bool;      // Returns false if locked out
    public function isLocked(string $key): bool;
    public function reset(string $key): void;
    // Config: max 5 attempts in 10 minutes → 15-minute lockout
}
```

### Validator

```php
class Validator {
    public function required(string $field, mixed $value): self;
    public function email(string $field, string $value): self;
    public function minLength(string $field, string $value, int $min): self;
    public function maxLength(string $field, string $value, int $max): self;
    public function positiveNumber(string $field, mixed $value): self;
    public function sanitizeString(string $value): string;   // htmlspecialchars + strip_tags
    public function sanitizeEmail(string $value): string;    // filter_var FILTER_SANITIZE_EMAIL
    public function passes(): bool;
    public function errors(): array;                         // ['field' => 'error message']
}
```

### FileUploader

```php
class FileUploader {
    public function upload(array $file, string $type): string;
    // $type: 'sermon_audio' | 'gallery_image' | 'logo'
    // Returns relative path to stored file
    // Validates: MIME type (finfo), extension whitelist, file size
    // Stores files in storage/uploads/{type}/ (outside web root)
    // Generates UUID-based filename to prevent path traversal
    private function validateMime(string $tmpPath, array $allowed): bool;
    private function validateSize(int $size, int $maxBytes): bool;
}
```

### Paginator

```php
class Paginator {
    public function __construct(int $totalItems, int $perPage, int $currentPage);
    public function offset(): int;
    public function totalPages(): int;
    public function hasPrev(): bool;
    public function hasNext(): bool;
    public function links(string $baseUrl): string;  // Renders Bootstrap pagination HTML
}
```

### SlugGenerator

```php
class SlugGenerator {
    public function generate(string $title): string;
    // Converts to lowercase, replaces spaces/special chars with hyphens
    // Strips non-alphanumeric characters
    // Ensures uniqueness by appending -2, -3, etc. if slug already exists
    public function generateUnique(string $title, string $table, string $column = 'slug'): string;
}
```

### AJAX / API Endpoints

The following endpoints return JSON and are consumed by Vanilla JS `fetch()` calls:

| Method | Endpoint                        | Description                                      |
|--------|---------------------------------|--------------------------------------------------|
| GET    | `/api/search?q={query}`         | Site-wide search; returns grouped results        |
| GET    | `/api/sermons?page={n}&q={q}`   | Paginated sermon list (AJAX filter/search)       |
| POST   | `/api/contact`                  | Contact form submission (AJAX)                   |
| POST   | `/api/giving`                   | Donation form submission (AJAX)                  |
| GET    | `/api/settings/theme`           | Returns current theme preference (unused; JS-only)|

All API endpoints validate CSRF tokens on POST requests via the `X-CSRF-Token` request header (token embedded in page meta tag).

---

## Data Models

### Entity Relationship Diagram

```
admin_users ──────────────────────────────────────────────────────┐
                                                                   │
site_settings (singleton row, id=1)                               │
                                                                   │
sermons ──────────────────────────────────────────────────────────┤
events ────────────────────────────────────────────────────────── │
announcements ─────────────────────────────────────────────────── │
gallery_items ─────────────────────────────────────────────────── │
blog_articles ─────────────────────────────────────────────────── │
contact_messages ──────────────────────────────────────────────── │
donations ─────────────────────────────────────────────────────── │
leadership_members ────────────────────────────────────────────── │
rate_limits ───────────────────────────────────────────────────── ┘
```

### SQLite Schema

```sql
-- Admin users
CREATE TABLE admin_users (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    username    TEXT    NOT NULL UNIQUE,
    email       TEXT    NOT NULL UNIQUE,
    password    TEXT    NOT NULL,           -- bcrypt hash
    created_at  TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Site settings (single row)
CREATE TABLE site_settings (
    id              INTEGER PRIMARY KEY DEFAULT 1,
    church_name     TEXT    NOT NULL DEFAULT 'My Church',
    tagline         TEXT,
    contact_email   TEXT,
    contact_phone   TEXT,
    address         TEXT,
    maps_embed      TEXT,
    logo_path       TEXT,
    facebook_url    TEXT,
    twitter_url     TEXT,
    instagram_url   TEXT,
    youtube_url     TEXT,
    history_text    TEXT,
    mission_text    TEXT,
    vision_text     TEXT,
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Sermons
CREATE TABLE sermons (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    title           TEXT    NOT NULL,
    slug            TEXT    NOT NULL UNIQUE,
    preacher        TEXT    NOT NULL,
    sermon_date     TEXT    NOT NULL,       -- ISO 8601 date string
    description     TEXT,
    youtube_url     TEXT,
    audio_path      TEXT,                   -- relative path in storage/uploads/sermons/
    created_at      TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_sermons_date ON sermons(sermon_date DESC);
CREATE INDEX idx_sermons_slug ON sermons(slug);

-- Events
CREATE TABLE events (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    title           TEXT    NOT NULL,
    slug            TEXT    NOT NULL UNIQUE,
    event_date      TEXT    NOT NULL,       -- ISO 8601 date string
    event_time      TEXT,
    location        TEXT,
    description     TEXT,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_events_date ON events(event_date);

-- Announcements
CREATE TABLE announcements (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    title           TEXT    NOT NULL,
    body            TEXT    NOT NULL,
    is_important    INTEGER NOT NULL DEFAULT 0,  -- 0 = normal, 1 = important
    published_at    TEXT    NOT NULL,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_announcements_published ON announcements(published_at DESC);

-- Gallery items
CREATE TABLE gallery_items (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    type            TEXT    NOT NULL CHECK(type IN ('image','video')),
    file_path       TEXT,                   -- for images: relative path in storage/uploads/gallery/
    embed_url       TEXT,                   -- for videos: YouTube/Vimeo embed URL
    caption         TEXT,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Blog articles
CREATE TABLE blog_articles (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    title           TEXT    NOT NULL,
    slug            TEXT    NOT NULL UNIQUE,
    content         TEXT    NOT NULL,
    author          TEXT    NOT NULL,
    status          TEXT    NOT NULL DEFAULT 'draft' CHECK(status IN ('draft','published')),
    published_at    TEXT,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_blog_status_date ON blog_articles(status, published_at DESC);
CREATE INDEX idx_blog_slug ON blog_articles(slug);

-- Contact messages
CREATE TABLE contact_messages (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    name            TEXT    NOT NULL,
    email           TEXT    NOT NULL,
    message         TEXT    NOT NULL,
    is_read         INTEGER NOT NULL DEFAULT 0,
    submitted_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Donations
CREATE TABLE donations (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    name            TEXT    NOT NULL,
    email           TEXT    NOT NULL,
    amount          REAL    NOT NULL CHECK(amount > 0),
    submitted_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Leadership team members
CREATE TABLE leadership_members (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    name            TEXT    NOT NULL,
    title           TEXT    NOT NULL,
    biography       TEXT,
    photo_path      TEXT,
    sort_order      INTEGER NOT NULL DEFAULT 0,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Rate limiting (login attempts)
CREATE TABLE rate_limits (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    key             TEXT    NOT NULL UNIQUE,  -- e.g. 'login:username'
    attempts        INTEGER NOT NULL DEFAULT 0,
    locked_until    TEXT,                     -- NULL if not locked
    last_attempt    TEXT    NOT NULL DEFAULT (datetime('now'))
);
```

### Key Data Model Notes

- **Slugs**: `sermons`, `events`, and `blog_articles` all carry a `slug` column with a UNIQUE constraint. The `SlugGenerator` appends a numeric suffix (`-2`, `-3`, …) to guarantee uniqueness before insert.
- **Dates**: All dates are stored as ISO 8601 text strings (`YYYY-MM-DD` or `YYYY-MM-DD HH:MM:SS`) to leverage SQLite's built-in date comparison functions.
- **File paths**: Stored as relative paths from the `storage/` root (e.g., `uploads/gallery/abc123.jpg`). The application prepends the absolute storage path at runtime; paths are never stored as absolute filesystem paths.
- **Site settings**: A single row with `id = 1` is seeded on first run. All updates use `UPDATE ... WHERE id = 1`.
- **Soft deletes**: Not used. Hard deletes are performed; associated files are deleted from disk in the same transaction.

---

## Security Architecture

### Content Security Policy

Set via PHP header on every response:

```php
header("Content-Security-Policy: " .
    "default-src 'self'; " .
    "script-src 'self' https://cdn.jsdelivr.net; " .
    "style-src 'self' https://cdn.jsdelivr.net 'unsafe-inline'; " .
    "img-src 'self' data: https:; " .
    "frame-src https://www.youtube.com https://www.google.com; " .
    "font-src 'self' https://cdn.jsdelivr.net; " .
    "connect-src 'self';"
);
```

Additional security headers:

```php
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
```

### Session Security

```php
// In Session::start()
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);       // HTTPS only
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);
session_start();

// On successful login (session fixation prevention)
session_regenerate_id(true);
$_SESSION['admin_id'] = $user['id'];
$_SESSION['admin_username'] = $user['username'];
```

### Password Hashing

```php
// Store
$hash = password_hash($plaintext, PASSWORD_BCRYPT, ['cost' => 12]);

// Verify
$valid = password_verify($plaintext, $hash);
```

### SQL Injection Prevention

All database interactions use PDO prepared statements:

```php
$stmt = $this->pdo->prepare(
    "SELECT * FROM sermons WHERE slug = :slug"
);
$stmt->execute([':slug' => $slug]);
```

Raw string interpolation into SQL is never used.

### Input Sanitization

- All user input is validated server-side via `Validator` before use.
- Output is escaped with `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` in all view templates.
- Email fields use `filter_var($email, FILTER_VALIDATE_EMAIL)`.
- File upload MIME types are validated server-side using PHP's `finfo_file()` (not the client-supplied `$_FILES['type']`).

### File Upload Security

- Files are stored in `storage/uploads/` which is **outside the web root** and therefore not directly accessible via HTTP.
- Uploaded files are served through a PHP download controller that sets appropriate `Content-Type` and `Content-Disposition` headers.
- Filenames are replaced with a UUID (`bin2hex(random_bytes(16))`) plus the validated extension to prevent path traversal.
- Execution is disabled in the upload directory via `.htaccess` (if a symlink is used): `php_flag engine off`.

---

## Public Frontend Pages

### Bootstrap 5 Responsive Layout Strategy

All public pages use a shared layout (`app/Views/layouts/public.php`) that includes:

- **Navbar**: `navbar-expand-lg` with hamburger collapse on mobile. Contains logo, nav links, search input, and theme toggle button.
- **Main content**: `<main class="container-fluid px-0">` with inner `container` or `container-xl` per page.
- **Footer**: Full-width dark footer with three Bootstrap columns (social links, quick nav, contact info).

Breakpoints used:
- `col-12` (320px+) → single column
- `col-md-6` (768px+) → two columns
- `col-lg-4` / `col-lg-3` (1200px+) → three/four columns

### Page Designs

**Home Page** (`/`)
- Hero: Full-viewport `<section>` with CSS background image, overlay, church name `<h1>`, slogan `<p>`, and three CTA buttons.
- Welcome: `<section class="py-5">` with centered text.
- Recent Events: Bootstrap card grid (`row row-cols-1 row-cols-md-3`), 3 cards.
- Recent Sermons: Bootstrap card grid, 3 cards with thumbnail/icon, title, preacher, date.

**About Page** (`/about`)
- History, Mission, Vision: `<section>` blocks with `<h2>` headings.
- Leadership: Card grid with circular photo (`border-radius: 50%`), name, title, bio excerpt with "Read more" toggle.

**Sermons Page** (`/sermons`)
- Filter bar: Bootstrap form row with search input, preacher dropdown, date range pickers.
- Sermon list: Card list (not grid) with title, preacher, date, YouTube icon or audio icon.
- Pagination: Bootstrap pagination component at bottom.
- Sermon detail (`/sermons/{slug}`): YouTube embed (`<iframe>`), audio player (`<audio>`), full description.

**Events Page** (`/events`)
- Two sections: "Upcoming Events" (ascending) and "Past Events" (descending).
- Upcoming events: Cards with colored left border accent. Past events: Muted/greyed cards.
- Event detail (`/events/{slug}`): Full details with date/time/location in a `<dl>` definition list.

**Gallery Page** (`/gallery`)
- Image grid: `row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2` with `<img>` thumbnails.
- Lightbox: Custom JS overlay triggered on image click (no external library needed).
- Video section: Embedded `<iframe>` cards below image grid.

**Announcements Page** (`/announcements`)
- List of `<article>` cards. Important announcements get `border-danger` and a `badge bg-danger` "Important" label.

**Blog Page** (`/blog`)
- Card list with title, author, date, excerpt (first 150 chars of content).
- Blog detail (`/blog/{slug}`): Full article with `<article>` semantic wrapper.

**Contact Page** (`/contact`)
- Two-column layout: form on left, map + contact info on right.
- AJAX form submission with inline success/error feedback (no page reload).

**Giving Page** (`/giving`)
- Centered form with name, email, amount fields.
- AJAX submission with thank-you message on success.

**Search Results Page** (`/search?q=...`)
- Results grouped by type with `<h3>` section headers.
- Each result shows title, excerpt, and a link to the detail page.

---

## Admin Panel Pages

All admin pages use `app/Views/layouts/admin.php` which includes:
- **Sidebar**: Fixed left sidebar with nav links to all admin sections, unread message badge.
- **Topbar**: Username display, logout button.
- **Content area**: `<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">`.

### Admin Page Inventory

| Route                        | Controller Method          | Description                          |
|------------------------------|----------------------------|--------------------------------------|
| GET `/admin/login`           | AuthController::loginForm  | Login form                           |
| POST `/admin/login`          | AuthController::login      | Process login                        |
| POST `/admin/logout`         | AuthController::logout     | Destroy session                      |
| GET `/admin`                 | DashboardController::index | Stats + recent items                 |
| GET `/admin/sermons`         | SermonsController::index   | Paginated sermon list                |
| GET `/admin/sermons/create`  | SermonsController::create  | New sermon form                      |
| POST `/admin/sermons`        | SermonsController::store   | Save new sermon                      |
| GET `/admin/sermons/{id}/edit`| SermonsController::edit   | Edit sermon form                     |
| POST `/admin/sermons/{id}`   | SermonsController::update  | Save sermon edits                    |
| POST `/admin/sermons/{id}/delete`| SermonsController::destroy| Delete sermon                     |
| *(same pattern for events, announcements, gallery, blog, messages, settings)* | | |

---

## Search Module Design

The `SearchController` handles `GET /search?q={query}` and `GET /api/search?q={query}`.

```php
class SearchController extends Controller {
    public function index(): void {
        $query = trim($_GET['q'] ?? '');
        if (mb_strlen($query) < 2) {
            // Return validation message
        }
        $sanitized = $this->validator->sanitizeString($query);
        $results = [
            'sermons'       => $this->sermonModel->search($sanitized),
            'events'        => $this->eventModel->search($sanitized),
            'blog'          => $this->blogModel->search($sanitized),
            'announcements' => $this->announcementModel->search($sanitized),
        ];
        // Render view or return JSON for AJAX
    }
}
```

Each model's `search()` method uses a parameterized `LIKE` query:

```sql
-- Example: SermonModel::search()
SELECT id, title, slug, preacher, sermon_date
FROM sermons
WHERE title LIKE :q OR preacher LIKE :q
ORDER BY sermon_date DESC
LIMIT 20;
-- :q bound as '%' . $query . '%'
```

Search results are grouped by content type on the results page. The search input in the navbar submits to `/search` via a standard GET form (no AJAX required for the results page itself).

---

## Dark / Light Theme Module

### Implementation

The theme is managed entirely client-side via CSS custom properties and a `data-theme` attribute on `<html>`.

```css
/* app.css */
:root[data-theme="light"] {
    --bg-primary: #ffffff;
    --text-primary: #212529;
    --card-bg: #f8f9fa;
    --nav-bg: #343a40;
}
:root[data-theme="dark"] {
    --bg-primary: #121212;
    --text-primary: #e0e0e0;
    --card-bg: #1e1e1e;
    --nav-bg: #1a1a2e;
}
body { background-color: var(--bg-primary); color: var(--text-primary); }
```

```javascript
// app.js — Theme Module
const ThemeModule = (() => {
    const STORAGE_KEY = 'church_theme';
    const HTML = document.documentElement;

    function getPreferred() {
        const stored = localStorage.getItem(STORAGE_KEY);
        if (stored) return stored;
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function apply(theme) {
        HTML.setAttribute('data-theme', theme);
        localStorage.setItem(STORAGE_KEY, theme);
        // Update toggle button icon
        document.getElementById('theme-toggle').setAttribute(
            'aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
        );
    }

    function toggle() {
        apply(HTML.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
    }

    function init() {
        apply(getPreferred());
        document.getElementById('theme-toggle').addEventListener('click', toggle);
    }

    return { init };
})();

document.addEventListener('DOMContentLoaded', ThemeModule.init);
```

The theme toggle button in the navbar:
```html
<button id="theme-toggle" class="btn btn-outline-secondary btn-sm ms-2"
        aria-label="Toggle dark/light mode">
    <i class="bi bi-moon-stars-fill"></i>
</button>
```

---

## Pagination Component

The `Paginator` class generates Bootstrap 5 pagination HTML:

```php
class Paginator {
    public function __construct(
        private int $totalItems,
        private int $perPage,
        private int $currentPage
    ) {}

    public function offset(): int {
        return ($this->currentPage - 1) * $this->perPage;
    }

    public function totalPages(): int {
        return (int) ceil($this->totalItems / $this->perPage);
    }

    public function links(string $baseUrl): string {
        // Renders <nav aria-label="Page navigation"><ul class="pagination">...</ul></nav>
        // Includes prev/next arrows and page number buttons
        // Current page gets aria-current="page"
    }
}
```

Usage in controllers:
```php
$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$total = $this->sermonModel->count();
$paginator = new Paginator($total, $perPage, $page);
$sermons = $this->sermonModel->findAll($perPage, $paginator->offset());
```

---

## Slug Generator Design

```php
class SlugGenerator {
    public function generate(string $title): string {
        $slug = mb_strtolower($title, 'UTF-8');
        $slug = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $slug);  // Remove special chars
        $slug = preg_replace('/[\s_]+/', '-', $slug);              // Spaces to hyphens
        $slug = preg_replace('/-+/', '-', $slug);                  // Collapse hyphens
        return trim($slug, '-');
    }

    public function generateUnique(string $title, string $table, string $column = 'slug'): string {
        $base = $this->generate($title);
        $slug = $base;
        $counter = 2;
        while ($this->slugExists($slug, $table, $column)) {
            $slug = $base . '-' . $counter++;
        }
        return $slug;
    }

    private function slugExists(string $slug, string $table, string $column): bool {
        // Parameterized query: SELECT COUNT(*) FROM {table} WHERE {column} = :slug
    }
}
```

---

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

**Property Reflection**: After prework analysis, the following redundancies were identified and consolidated:
- Requirements 3.6, 5.4, 7.1, and 7.3 all describe the same Paginator behavior (items per page). These are consolidated into **Property 1**.
- Requirements 13.2 and 17.4 both describe slug generation from a title. Consolidated into **Property 4**.
- Requirements 3.4 and 20.2 both describe search result correctness. Consolidated into **Property 5**.
- Requirements 8.3 and 9.3 both describe form validation for missing/invalid fields. Consolidated into **Property 6**.
- Requirements 4.1 and 4.2 both describe event ordering invariants. Consolidated into **Property 3**.

---

### Property 1: Paginator correctness

*For any* total item count `N` and page size `P`, the Paginator SHALL produce a total page count of `ceil(N / P)`, each page's offset SHALL equal `(page - 1) * P`, and no page SHALL contain more than `P` items.

**Validates: Requirements 3.6, 5.4, 7.1, 7.3**

---

### Property 2: Search result containment

*For any* search query string `q` of length ≥ 2 and any content collection (sermons, events, blog articles, announcements), every item returned by the Search_Module SHALL contain `q` (case-insensitive) in at least one of its searchable text fields (title, preacher, author, body).

**Validates: Requirements 3.4, 3.5, 20.2**

---

### Property 3: Event ordering invariant

*For any* set of events, the upcoming events list SHALL be sorted in strictly ascending order by `event_date`, and the past events list SHALL be sorted in strictly descending order by `event_date`.

**Validates: Requirements 4.1, 4.2**

---

### Property 4: Slug URL-safety

*For any* non-empty title string, `SlugGenerator::generate(title)` SHALL return a non-empty string matching the pattern `^[a-z0-9][a-z0-9-]*[a-z0-9]$` (lowercase alphanumeric and hyphens only, no leading or trailing hyphens).

**Validates: Requirements 13.2, 17.4**

---

### Property 5: Slug uniqueness

*For any* sequence of titles inserted into the same table, `SlugGenerator::generateUnique()` SHALL return a slug that does not already exist in that table, even when multiple titles produce the same base slug.

**Validates: Requirements 13.2, 17.4**

---

### Property 6: Form validation rejects invalid input

*For any* contact form or donation form submission where at least one required field is empty, the email field is not a valid RFC 5322 address, or the donation amount is ≤ 0, `Validator::passes()` SHALL return `false` and `Validator::errors()` SHALL contain an entry identifying each invalid field.

**Validates: Requirements 8.3, 9.3**

---

### Property 7: Password hash round-trip

*For any* plaintext password string of length ≥ 1, `password_verify(password, password_hash(password, PASSWORD_BCRYPT))` SHALL return `true`, and `password_verify(differentPassword, hash)` SHALL return `false` when `differentPassword ≠ password`.

**Validates: Requirements 11.5, 19.4**

---

### Property 8: CSRF token uniqueness and validation

*For any* two successive calls to `CsrfGuard::generateToken()`, the returned tokens SHALL differ. *For any* token string that does not match the current session token, `CsrfGuard::validateToken(token)` SHALL return `false`.

**Validates: Requirements 22.3**

---

### Property 9: Input sanitization removes HTML special characters

*For any* string containing one or more of the characters `<`, `>`, `"`, `'`, or `&`, `Validator::sanitizeString(input)` SHALL return a string that does not contain those characters in their raw (unescaped) form.

**Validates: Requirements 22.1**

---

### Property 10: File uploader rejects invalid MIME types and oversized files

*For any* file whose server-side MIME type (as determined by `finfo_file()`) is not in the allowed list for the given upload type, `FileUploader::upload()` SHALL throw a validation exception. *For any* file whose size in bytes exceeds the configured maximum for the given upload type, `FileUploader::upload()` SHALL throw a validation exception.

**Validates: Requirements 13.3, 13.4, 16.1, 16.2, 19.2**

---

### Property 11: Draft articles excluded from public listings

*For any* blog article with `status = 'draft'`, that article SHALL NOT appear in the results returned by `BlogModel::findPublished()`, regardless of its title, author, or publication date.

**Validates: Requirements 7.4**

---

### Property 12: Router resolves registered routes correctly

*For any* route registered in the Router with a given HTTP method and path pattern, `Router::resolve(method, path)` SHALL return the exact `[ControllerClass, methodName]` pair that was registered for that route.

**Validates: Requirements 24.1**

---

### Property 13: Theme toggle is an involution

*For any* initial theme state (`'light'` or `'dark'`), calling `ThemeModule.toggle()` twice SHALL restore the theme to its original state, and `localStorage.getItem('church_theme')` SHALL equal the original theme after the second toggle.

**Validates: Requirements 21.2, 21.3**

---

### Property 14: Important announcements are visually distinguished

*For any* announcement with `is_important = 1`, the HTML rendered by the announcements view SHALL contain a CSS class or element indicating importance (e.g., `badge`, `border-danger`, or `important`) that is absent from announcements with `is_important = 0`.

**Validates: Requirements 6.2**

---

### Property 15: Search query length validation

*For any* query string of length < 2 (including the empty string and single-character strings), the Search_Module SHALL return a validation error and SHALL NOT execute a database query or return content results.

**Validates: Requirements 20.5**

---

## Error Handling

### HTTP Error Pages

The Router catches unmatched routes and dispatches to an error controller:

| Condition                          | HTTP Status | Response                                      |
|------------------------------------|-------------|-----------------------------------------------|
| Route not found                    | 404         | Public 404 page with navigation               |
| Method not allowed                 | 405         | 405 page                                      |
| Unauthenticated admin request      | 302         | Redirect to `/admin/login`                    |
| CSRF token mismatch                | 403         | 403 page with "Invalid request" message       |
| Unhandled exception (production)   | 500         | Generic 500 page (no stack trace exposed)     |
| Unhandled exception (development)  | 500         | Full stack trace rendered                     |

The `APP_ENV` config value (`production` / `development`) controls whether stack traces are shown.

### Form Validation Errors

All form submissions follow this pattern:
1. Validate input via `Validator`.
2. If `$validator->passes()` is false, re-render the form with `$validator->errors()` passed to the view.
3. Views render inline error messages using Bootstrap's `invalid-feedback` class adjacent to each field.
4. On AJAX endpoints, return `{"success": false, "errors": {"field": "message"}}` with HTTP 422.

### File Upload Errors

`FileUploader::upload()` throws a `UploadException` with a user-friendly message on:
- Invalid MIME type
- File size exceeded
- PHP upload error (`$_FILES['error'] !== UPLOAD_ERR_OK`)
- Failed move to storage directory

Controllers catch `UploadException` and add the message to the form error bag.

### Database Errors

PDO is configured with `PDO::ERRMODE_EXCEPTION`. All model methods are wrapped in try/catch blocks. On a `PDOException`:
- Log the error to `storage/logs/error.log` (file path from config).
- In production: show a generic "Something went wrong" message.
- In development: re-throw for full stack trace.

### Rate Limiter Lockout

When `RateLimiter::attempt()` returns `false` (account locked), the `AuthController` renders the login form with a lockout message showing the remaining lockout duration. No session is created.

---

## Testing Strategy

### Overview

The testing strategy uses a dual approach:
- **Unit tests** for specific examples, edge cases, and error conditions.
- **Property-based tests** for universal properties across all inputs.

The property-based testing library chosen is **[PHPUnit](https://phpunit.de/) + [Eris](https://github.com/giorgiosironi/eris)** (a PHP property-based testing library). Eris integrates with PHPUnit and provides generators for strings, integers, collections, and custom types.

Alternatively, **[QuickCheck for PHP](https://github.com/steos/php-quickcheck)** may be used. The test suite is configured to run a minimum of **100 iterations per property test**.

### Test Configuration

```xml
<!-- phpunit.xml -->
<phpunit bootstrap="vendor/autoload.php">
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Property">
            <directory>tests/Property</directory>
        </testsuite>
        <testsuite name="Integration">
            <directory>tests/Integration</directory>
        </testsuite>
    </testsuites>
</phpunit>
```

### Property Test Structure

Each property test references its design document property via a comment tag:

```php
// Feature: church-web-app, Property 1: Paginator correctness
public function testPaginatorCorrectness(): void {
    // Eris: for any N in [0..1000], P in [1..50]
    $this->forAll(
        Generator\choose(0, 1000),  // totalItems
        Generator\choose(1, 50)     // perPage
    )->then(function(int $n, int $p) {
        $paginator = new Paginator($n, $p, 1);
        $this->assertEquals((int)ceil($n / $p), $paginator->totalPages());
        $this->assertEquals(0, $paginator->offset());
    });
}
```

### Test File Structure

```
tests/
├── Unit/
│   ├── Core/
│   │   ├── ValidatorTest.php
│   │   ├── SlugGeneratorTest.php
│   │   ├── PaginatorTest.php
│   │   ├── CsrfGuardTest.php
│   │   └── FileUploaderTest.php
│   └── Models/
│       ├── SermonModelTest.php
│       ├── BlogModelTest.php
│       └── EventModelTest.php
├── Property/
│   ├── PaginatorPropertyTest.php       # Property 1
│   ├── SearchPropertyTest.php          # Property 2
│   ├── EventOrderingPropertyTest.php   # Property 3
│   ├── SlugPropertyTest.php            # Properties 4, 5
│   ├── ValidatorPropertyTest.php       # Properties 6, 9
│   ├── HasherPropertyTest.php          # Property 7
│   ├── CsrfPropertyTest.php            # Property 8
│   ├── FileUploaderPropertyTest.php    # Property 10
│   ├── BlogDraftPropertyTest.php       # Property 11
│   ├── RouterPropertyTest.php          # Property 12
│   ├── ThemeTogglePropertyTest.php     # Property 13 (JS — use Jest)
│   ├── AnnouncementPropertyTest.php    # Property 14
│   └── SearchLengthPropertyTest.php    # Property 15
└── Integration/
    ├── ContactFormTest.php
    ├── DonationFormTest.php
    ├── AuthFlowTest.php
    └── AdminCrudTest.php
```

### JavaScript Property Tests

Properties 13 (theme toggle) and 14 (announcement rendering) involve JavaScript/HTML. These are tested using **[Jest](https://jestjs.io/)** with **[fast-check](https://fast-check.dev/)** (a JavaScript property-based testing library):

```javascript
// Feature: church-web-app, Property 13: Theme toggle is an involution
import fc from 'fast-check';
import { ThemeModule } from '../public/assets/js/app.js';

test('theme toggle is an involution', () => {
    fc.assert(fc.property(
        fc.constantFrom('light', 'dark'),
        (initialTheme) => {
            localStorage.setItem('church_theme', initialTheme);
            ThemeModule.apply(initialTheme);
            ThemeModule.toggle();
            ThemeModule.toggle();
            expect(localStorage.getItem('church_theme')).toBe(initialTheme);
        }
    ), { numRuns: 100 });
});
```

### Unit Test Focus Areas

Unit tests (example-based) cover:
- Home page renders hero, welcome, 3 events, 3 sermons (Requirements 1.1–1.4)
- About page renders history, mission, vision, leadership (Requirements 2.1–2.4)
- Sermon detail renders YouTube embed when URL present (Requirement 3.2)
- Event detail page renders all fields (Requirement 4.3)
- Login with valid credentials creates session (Requirement 11.2)
- Login with 5 failed attempts triggers lockout (Requirement 11.4)
- Session ID regenerated on login (Requirement 22.7)
- Draft articles not returned by public blog listing (Requirement 7.4 — also covered by Property 11)
- Contact form stores message and returns success (Requirement 8.2)
- Donation form stores record and returns thank-you (Requirement 9.2)
- Admin dashboard shows correct counts (Requirement 12.1)
- Deleting a sermon removes the audio file from disk (Requirement 13.6)
- Deleting a gallery image removes the file from disk (Requirement 16.4)
- Site settings update applies on next page load (Requirement 19.6)
- Footer hides unconfigured social links (Requirement 10.2)

### Integration Tests

Integration tests run against a real in-memory SQLite database:
- Full contact form submission flow (validate → store → confirm)
- Full donation form submission flow
- Admin login → create sermon → verify in public listing
- Admin delete sermon → verify removed from public listing and file deleted
- Search returns grouped results across all content types

### Accessibility Testing

- Lighthouse CI run on home page targeting score ≥ 70 (Requirement 23.2)
- Manual keyboard navigation check for all interactive elements (Requirement 23.4)
- HTML validator run on all page templates to verify semantic elements (Requirement 23.5)
