# Implementation Plan: Church Web Application

## Overview

This plan implements the full-stack church web application in 27 sequential task groups, progressing from infrastructure through core classes, database, models, public pages, admin panel, security, testing, and final verification. Each group builds on the previous, so tasks should be executed in order. Property-based tests use PHPUnit + Eris (PHP) and Jest + fast-check (JavaScript).

## Task Dependency Graph

```json
{
  "waves": [
    {
      "wave": 1,
      "tasks": ["1"],
      "description": "Project scaffolding and core infrastructure"
    },
    {
      "wave": 2,
      "tasks": ["2"],
      "description": "Session, Database, and Base MVC classes",
      "dependsOn": ["1"]
    },
    {
      "wave": 3,
      "tasks": ["3"],
      "description": "Security and utility core classes",
      "dependsOn": ["2"]
    },
    {
      "wave": 4,
      "tasks": ["4"],
      "description": "Router",
      "dependsOn": ["3"]
    },
    {
      "wave": 5,
      "tasks": ["5"],
      "description": "Database schema and seeding",
      "dependsOn": ["4"]
    },
    {
      "wave": 6,
      "tasks": ["6"],
      "description": "Models (ORM Layer)",
      "dependsOn": ["5"]
    },
    {
      "wave": 7,
      "tasks": ["7"],
      "description": "Layouts and shared views",
      "dependsOn": ["6"]
    },
    {
      "wave": 8,
      "tasks": ["8", "9", "10", "11"],
      "description": "Public pages and admin authentication (parallelizable)",
      "dependsOn": ["7"]
    },
    {
      "wave": 9,
      "tasks": ["12"],
      "description": "Admin dashboard",
      "dependsOn": ["11"]
    },
    {
      "wave": 10,
      "tasks": ["13", "14", "15", "16", "17", "18", "19"],
      "description": "Admin CRUD modules (parallelizable)",
      "dependsOn": ["12"]
    },
    {
      "wave": 11,
      "tasks": ["20", "21"],
      "description": "Security hardening and error handling",
      "dependsOn": ["8", "9", "10", "13", "14", "15", "16", "17", "18", "19"]
    },
    {
      "wave": 12,
      "tasks": ["22", "23", "24", "25", "26"],
      "description": "All test suites and accessibility verification (parallelizable)",
      "dependsOn": ["20", "21"]
    },
    {
      "wave": 13,
      "tasks": ["27"],
      "description": "Final integration and smoke testing",
      "dependsOn": ["22", "23", "24", "25", "26"]
    }
  ]
}
```

## Tasks

- [x] 1. Project Scaffolding and Core Infrastructure
  - [x] 1.1 Create the full directory structure (`public/`, `app/`, `storage/`, `tests/`, `vendor/`)
  - [x] 1.2 Create `composer.json` with PSR-4 autoloading for the `App\` namespace and require `phpunit/phpunit` and `giorgiosironi/eris`
  - [x] 1.3 Run `composer install` to generate the autoloader
  - [x] 1.4 Create `app/Config/config.php` with DB path, upload directory, session secret, CSP policy, and `APP_ENV` constant
  - [x] 1.5 Create `public/index.php` as the front controller: bootstrap autoloader, config, session, CSP headers, and dispatch via Router
  - [x] 1.6 Create `public/.htaccess` with `mod_rewrite` rules to route all requests to `index.php` and deny access to `app/`, `storage/`, `vendor/`
  - [x] 1.7 Create `.env.example` documenting all required environment variables
  - [x] 1.8 Create `phpunit.xml` with Unit, Property, and Integration test suite directories

- [x] 2. Core Classes — Session, Database, and Base MVC
  - [x] 2.1 Create `app/Core/Session.php` implementing `Session::start()` with `HttpOnly`, `Secure`, `SameSite=Strict`, and `use_strict_mode` ini settings
  - [x] 2.2 Create `app/Core/Database.php` as a PDO singleton connecting to the SQLite file defined in config; set `ERRMODE_EXCEPTION`
  - [x] 2.3 Create `app/Core/Model.php` abstract base with `find`, `findBy`, `findAll`, `create`, `update`, `delete`, `count`, and `query` methods using PDO prepared statements
  - [x] 2.4 Create `app/Core/View.php` with a `render(string $view, array $data, string $layout)` method that injects view data into the named layout template
  - [x] 2.5 Create `app/Core/Controller.php` abstract base with `render`, `redirect`, `requireAuth`, `json`, `csrfField`, and `validateCsrf` methods

- [x] 3. Core Classes — Security and Utilities
  - [x] 3.1 Create `app/Core/CsrfGuard.php` with `generateToken()` (32-byte hex via `random_bytes`), `validateToken()`, and `getField()` methods; one token per session, regenerated after validation
  - [x] 3.2 Create `app/Core/RateLimiter.php` backed by the `rate_limits` SQLite table; implement `attempt()`, `isLocked()`, and `reset()` with 5-attempt / 10-minute / 15-minute lockout config
  - [x] 3.3 Create `app/Core/Validator.php` with `required`, `email`, `minLength`, `maxLength`, `positiveNumber`, `sanitizeString`, `sanitizeEmail`, `passes()`, and `errors()` methods
  - [x] 3.4 Create `app/Core/FileUploader.php` with `upload(array $file, string $type)` that validates MIME type via `finfo_file()`, enforces size limits, generates UUID filenames, and stores files in `storage/uploads/{type}/`
  - [x] 3.5 Create `app/Core/Paginator.php` with `offset()`, `totalPages()`, `hasPrev()`, `hasNext()`, and `links(string $baseUrl)` (Bootstrap 5 pagination HTML)
  - [x] 3.6 Create `app/Core/SlugGenerator.php` with `generate(string $title)` and `generateUnique(string $title, string $table, string $column)` methods

- [x] 4. Router
  - [x] 4.1 Create `app/Core/Router.php` with `get()`, `post()` route registration methods and a `resolve(string $method, string $path)` dispatcher
  - [x] 4.2 Implement `{slug}` and `{id}` placeholder extraction via regex in the Router, passing named parameters to controller methods
  - [x] 4.3 Register all public routes: `/`, `/about`, `/sermons`, `/sermons/{slug}`, `/events`, `/events/{slug}`, `/gallery`, `/announcements`, `/blog`, `/blog/{slug}`, `/contact`, `/giving`, `/search`
  - [x] 4.4 Register all API routes: `GET /api/search`, `GET /api/sermons`, `POST /api/contact`, `POST /api/giving`
  - [x] 4.5 Register all admin routes: login, logout, dashboard, and full CRUD routes for sermons, events, announcements, gallery, blog, messages, and settings
  - [x] 4.6 Implement 404 and 405 fallback dispatching to an error controller

- [x] 5. Database Schema and Seeding
  - [x] 5.1 Create `storage/database/schema.sql` with all `CREATE TABLE` and `CREATE INDEX` statements for `admin_users`, `site_settings`, `sermons`, `events`, `announcements`, `gallery_items`, `blog_articles`, `contact_messages`, `donations`, `leadership_members`, and `rate_limits`
  - [x] 5.2 Create a `storage/database/seed.php` script that initializes the SQLite database from `schema.sql`, inserts the default `site_settings` row (`id=1`), and creates a default admin user with a bcrypt-hashed password
  - [x] 5.3 Verify the schema by running the seed script and confirming all tables exist with correct columns

- [x] 6. Models (ORM Layer)
  - [x] 6.1 Create `app/Models/SermonModel.php` extending `Model` with `search(string $q)` (LIKE query on title and preacher) and `findBySlug(string $slug)` methods
  - [x] 6.2 Create `app/Models/EventModel.php` extending `Model` with `findUpcoming()` (ascending by `event_date`), `findPast()` (descending), `search()`, and `findBySlug()` methods
  - [x] 6.3 Create `app/Models/AnnouncementModel.php` extending `Model` with `findPublished()` (descending by `published_at`) and `search()` methods
  - [x] 6.4 Create `app/Models/GalleryModel.php` extending `Model` with `findImages()` and `findVideos()` methods
  - [x] 6.5 Create `app/Models/BlogModel.php` extending `Model` with `findPublished()` (status = 'published', descending), `findBySlug()`, and `search()` methods; `findPublished()` must exclude draft articles
  - [x] 6.6 Create `app/Models/ContactModel.php` extending `Model` with `countUnread()` and `markRead(int $id)` methods
  - [x] 6.7 Create `app/Models/DonationModel.php` extending `Model`
  - [x] 6.8 Create `app/Models/AdminUserModel.php` extending `Model` with `findByUsername(string $username)` method
  - [x] 6.9 Create `app/Models/SiteSettingsModel.php` extending `Model` with `get()` (fetches row id=1) and `save(array $data)` (UPDATE WHERE id=1) methods
  - [x] 6.10 Create `app/Models/LeadershipModel.php` extending `Model` with `findAllOrdered()` (sorted by `sort_order`) method


- [ ] 7. Layouts and Shared Views
  - [x] 7.1 Create `app/Views/layouts/public.php`: Bootstrap 5 navbar (`navbar-expand-lg`) with logo, nav links, search input, and theme toggle button; `<main>` content slot; full-width footer with three columns (social links, quick nav, contact info); hide unconfigured social links
  - [x] 7.2 Create `app/Views/layouts/admin.php`: fixed left sidebar with nav links and unread message badge, topbar with username and logout button, and `<main>` content area
  - [-] 7.3 Create `public/assets/css/app.css` with CSS custom properties for light/dark themes (`data-theme` attribute on `<html>`), Bootstrap 5 overrides, card styles, and lightbox overlay styles
  - [ ] 7.4 Create `public/assets/css/admin.css` with admin panel sidebar and topbar overrides
  - [ ] 7.5 Create `public/assets/js/app.js` with the `ThemeModule` (init, apply, toggle, getPreferred using `localStorage` and `prefers-color-scheme`), AJAX helpers, and lightbox logic
  - [ ] 7.6 Create `public/assets/js/admin.js` with confirm-before-delete dialogs and image preview on file input change
  - [ ] 7.7 Add `public/assets/img/placeholder.png` as the default avatar/placeholder image

- [ ] 8. Public Controllers and Views — Home, About, Sermons
  - [ ] 8.1 Create `app/Controllers/HomeController.php` with `index()` method: fetch 3 most recent upcoming events, 3 most recent sermons, and site settings; render `public/home.php`
  - [ ] 8.2 Create `app/Views/public/home.php`: full-viewport hero section (church name `<h1>`, slogan, background image, CTA buttons "Join Us", "Watch Sermons", "Give Online"); welcome section; Bootstrap card grids for recent events and sermons
  - [ ] 8.3 Create `app/Controllers/AboutController.php` with `index()` method: fetch site settings (history, mission, vision) and all leadership members; render `public/about.php`
  - [ ] 8.4 Create `app/Views/public/about.php`: history/mission/vision `<section>` blocks; leadership card grid with circular photos, names, titles, bios; placeholder image when no photo
  - [ ] 8.5 Create `app/Controllers/SermonsController.php` with `index()` (paginated list with search/filter) and `detail(string $slug)` methods
  - [ ] 8.6 Create `app/Views/public/sermons/index.php`: filter bar (search input, preacher dropdown, date range); sermon card list with title, preacher, date, YouTube/audio icons; Bootstrap pagination
  - [ ] 8.7 Create `app/Views/public/sermons/detail.php`: YouTube `<iframe>` embed when URL present; `<audio>` download link when audio file present; full description; semantic `<article>` wrapper

- [ ] 9. Public Controllers and Views — Events, Gallery, Announcements
  - [ ] 9.1 Create `app/Controllers/EventsController.php` with `index()` (upcoming ascending + past descending) and `detail(string $slug)` methods
  - [ ] 9.2 Create `app/Views/public/events/index.php`: "Upcoming Events" section (cards with colored left border) and "Past Events" section (muted cards); visually distinct styling between sections
  - [ ] 9.3 Create `app/Views/public/events/detail.php`: full event details (title, date, time, location, description) in a `<dl>` definition list; semantic `<article>` wrapper
  - [ ] 9.4 Create `app/Controllers/GalleryController.php` with `index()` method: fetch paginated images and all videos; render `public/gallery.php`
  - [ ] 9.5 Create `app/Views/public/gallery.php`: responsive image grid (`row-cols-2 row-cols-md-3 row-cols-lg-4 g-2`) with lightbox trigger on click; video section with embedded `<iframe>` cards; Bootstrap pagination for images
  - [ ] 9.6 Create `app/Controllers/AnnouncementsController.php` with `index()` method: fetch all announcements descending by `published_at`; render `public/announcements.php`
  - [ ] 9.7 Create `app/Views/public/announcements.php`: list of `<article>` cards; important announcements get `border-danger` and `badge bg-danger` "Important" label; title, body, and publication date displayed

- [ ] 10. Public Controllers and Views — Blog, Contact, Giving, Search
  - [ ] 10.1 Create `app/Controllers/BlogController.php` with `index()` (paginated published articles) and `detail(string $slug)` methods; draft articles must not be returned
  - [ ] 10.2 Create `app/Views/public/blog/index.php`: card list with title, author, date, 150-char excerpt; Bootstrap pagination
  - [ ] 10.3 Create `app/Views/public/blog/detail.php`: full article content in `<article>` semantic wrapper with author and publication date
  - [ ] 10.4 Create `app/Controllers/ContactController.php` with `index()` (render form) and `submit()` (AJAX POST: validate CSRF, validate fields, store message, return JSON) methods
  - [ ] 10.5 Create `app/Views/public/contact.php`: two-column layout (form left, map + contact info right); AJAX form with inline success/error feedback; Google Maps `<iframe>`; phone and email display; CSRF hidden field
  - [ ] 10.6 Create `app/Controllers/GivingController.php` with `index()` (render form) and `submit()` (AJAX POST: validate CSRF, validate fields, store donation, return JSON) methods
  - [ ] 10.7 Create `app/Views/public/giving.php`: centered donation form (name, email, amount); AJAX submission with thank-you message on success; CSRF hidden field
  - [ ] 10.8 Create `app/Controllers/SearchController.php` with `index()` (GET `/search`) and `api()` (GET `/api/search`) methods; reject queries shorter than 2 characters; return results grouped by type
  - [ ] 10.9 Create `app/Views/public/search.php`: results grouped by type with `<h3>` section headers; each result shows title, excerpt, and link; "No results found" message when empty

- [ ] 11. Admin Authentication
  - [ ] 11.1 Create `app/Controllers/Admin/AuthController.php` with `loginForm()`, `login()`, and `logout()` methods
  - [ ] 11.2 Implement `login()`: validate CSRF token; check `RateLimiter::attempt()`; fetch admin user by username; verify password with `password_verify`; on success call `session_regenerate_id(true)`, set `$_SESSION['admin_id']`, redirect to dashboard; on failure increment attempt counter and show error
  - [ ] 11.3 Implement `logout()`: destroy session via `Session::destroy()`, redirect to `/admin/login`
  - [ ] 11.4 Implement auth guard in `Controller::requireAuth()`: check `$_SESSION['admin_id']`; redirect unauthenticated requests to `/admin/login`
  - [ ] 11.5 Create `app/Views/admin/auth/login.php`: login form with username and password fields, CSRF hidden field, error message display, and lockout message when rate-limited

- [ ] 12. Admin Dashboard and Shared Admin Views
  - [ ] 12.1 Create `app/Controllers/Admin/DashboardController.php` with `index()` method: fetch counts of sermons, events, announcements, blog articles, gallery items, and unread contact messages; fetch 5 most recent contact messages and 5 most recent sermons
  - [ ] 12.2 Create `app/Views/admin/dashboard.php`: stat cards for each content type count; table of 5 recent contact messages; table of 5 recent sermons
  - [ ] 12.3 Ensure the admin layout sidebar shows the unread message count as a badge on the Messages nav item


- [ ] 13. Admin — Manage Sermons
  - [ ] 13.1 Create `app/Controllers/Admin/SermonsController.php` with `index()`, `create()`, `store()`, `edit(int $id)`, `update(int $id)`, and `destroy(int $id)` methods
  - [ ] 13.2 Implement `store()`: validate CSRF; validate required fields; generate unique slug via `SlugGenerator::generateUnique()`; handle audio file upload via `FileUploader` (MP3/M4A only, max 50 MB); save sermon record
  - [ ] 13.3 Implement `destroy()`: delete sermon record; delete associated audio file from `storage/uploads/sermons/` if it exists
  - [ ] 13.4 Create `app/Views/admin/sermons/index.php`: paginated table of all sermons with edit and delete action buttons
  - [ ] 13.5 Create `app/Views/admin/sermons/form.php` (shared create/edit form): fields for title, preacher, date, description, YouTube URL, audio file upload; CSRF hidden field; inline validation errors

- [ ] 14. Admin — Manage Events
  - [ ] 14.1 Create `app/Controllers/Admin/EventsController.php` with `index()`, `create()`, `store()`, `edit(int $id)`, `update(int $id)`, and `destroy(int $id)` methods
  - [ ] 14.2 Implement `store()` and `update()`: validate CSRF; validate required fields; generate unique slug; save event record
  - [ ] 14.3 Create `app/Views/admin/events/index.php`: paginated table sorted by date descending with edit and delete buttons
  - [ ] 14.4 Create `app/Views/admin/events/form.php`: fields for title, date, time, location, description; CSRF hidden field; inline validation errors

- [ ] 15. Admin — Manage Announcements
  - [ ] 15.1 Create `app/Controllers/Admin/AnnouncementsController.php` with `index()`, `create()`, `store()`, `edit(int $id)`, `update(int $id)`, and `destroy(int $id)` methods
  - [ ] 15.2 Implement `store()` and `update()`: validate CSRF; validate required fields; save announcement record with `is_important` flag
  - [ ] 15.3 Create `app/Views/admin/announcements/index.php`: paginated table sorted by `published_at` descending with edit and delete buttons
  - [ ] 15.4 Create `app/Views/admin/announcements/form.php`: fields for title, body, publication date, and "Important" checkbox; CSRF hidden field; inline validation errors

- [ ] 16. Admin — Manage Gallery
  - [ ] 16.1 Create `app/Controllers/Admin/GalleryController.php` with `index()`, `create()`, `store()`, and `destroy(int $id)` methods
  - [ ] 16.2 Implement `store()` for image uploads: validate CSRF; use `FileUploader` to accept JPEG, PNG, GIF, WebP only (max 10 MB); save gallery item record with `type = 'image'`
  - [ ] 16.3 Implement `store()` for video items: validate CSRF; accept embed URL and caption; save gallery item record with `type = 'video'`
  - [ ] 16.4 Implement `destroy()`: delete gallery item record; delete image file from `storage/uploads/gallery/` if it exists
  - [ ] 16.5 Create `app/Views/admin/gallery/index.php`: paginated grid of all gallery items with delete buttons
  - [ ] 16.6 Create `app/Views/admin/gallery/form.php`: tabbed or toggled form for image upload vs. video embed URL; CSRF hidden field; inline validation errors

- [ ] 17. Admin — Manage Blog Posts
  - [ ] 17.1 Create `app/Controllers/Admin/BlogController.php` with `index()`, `create()`, `store()`, `edit(int $id)`, `update(int $id)`, and `destroy(int $id)` methods
  - [ ] 17.2 Implement `store()`: validate CSRF; validate required fields; generate unique slug; save article with status (draft/published) and publication date
  - [ ] 17.3 Create `app/Views/admin/blog/index.php`: paginated table sorted by `published_at` descending with edit and delete buttons; show status badge (Draft/Published)
  - [ ] 17.4 Create `app/Views/admin/blog/form.php`: fields for title, content (textarea), author, publication date, and status dropdown (draft/published); CSRF hidden field; inline validation errors

- [ ] 18. Admin — Manage Contact Messages
  - [ ] 18.1 Create `app/Controllers/Admin/MessagesController.php` with `index()` (paginated list) and `show(int $id)` (view single message, mark as read) methods
  - [ ] 18.2 Implement `show()`: fetch message by ID; call `ContactModel::markRead(id)` to set `is_read = 1`; render message detail view
  - [ ] 18.3 Create `app/Views/admin/messages/index.php`: paginated table sorted by `submitted_at` descending; unread messages visually highlighted; columns for name, email, date, and read status
  - [ ] 18.4 Create `app/Views/admin/messages/show.php`: full message display with sender name, email, message body, and submission timestamp

- [ ] 19. Admin — Site Settings
  - [ ] 19.1 Create `app/Controllers/Admin/SettingsController.php` with `index()` (render settings form), `update()` (save site settings), `createUser()` (render new user form), and `storeUser()` (save new admin user) methods
  - [ ] 19.2 Implement `update()`: validate CSRF; validate fields; handle logo upload via `FileUploader` (JPEG/PNG/WebP only); call `SiteSettingsModel::save()`
  - [ ] 19.3 Implement `storeUser()`: validate CSRF; validate username, email, password; hash password with `password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12])`; save to `admin_users`
  - [ ] 19.4 Create `app/Views/admin/settings/index.php`: form for church name, tagline, contact email, phone, address, Google Maps embed, logo upload, and social media URLs; CSRF hidden field; inline validation errors
  - [ ] 19.5 Create `app/Views/admin/settings/user_form.php`: form for new admin username, email, and password; CSRF hidden field; inline validation errors

- [ ] 20. Security Hardening
  - [ ] 20.1 Set all security headers in `public/index.php`: `Content-Security-Policy`, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`
  - [ ] 20.2 Verify `Session::start()` sets `cookie_httponly`, `cookie_secure`, `cookie_samesite=Strict`, and `use_strict_mode`
  - [ ] 20.3 Verify all view templates escape output with `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`
  - [ ] 20.4 Verify all model methods use PDO prepared statements with no raw string interpolation into SQL
  - [ ] 20.5 Add a `storage/uploads/.htaccess` disabling PHP execution in the upload directory
  - [ ] 20.6 Verify `FileUploader` uses `finfo_file()` for MIME validation (not client-supplied `$_FILES['type']`) and generates UUID-based filenames

- [ ] 21. Error Handling
  - [ ] 21.1 Create an `ErrorController` that renders 404, 405, 403, and 500 error pages using the public layout
  - [ ] 21.2 Implement global exception handling in `public/index.php`: catch `PDOException` (log to `storage/logs/error.log`, show generic message in production, full trace in development); catch CSRF mismatch (403); catch unmatched routes (404)
  - [ ] 21.3 Create error view templates: `app/Views/errors/404.php`, `403.php`, `405.php`, `500.php` with navigation and user-friendly messages


- [ ] 22. Unit Tests
  - [ ] 22.1 Create `tests/Unit/Core/ValidatorTest.php`: test `required`, `email`, `positiveNumber`, `sanitizeString`, `passes()`, and `errors()` with specific valid and invalid inputs
  - [ ] 22.2 Create `tests/Unit/Core/SlugGeneratorTest.php`: test `generate()` with titles containing spaces, special characters, uppercase letters, and Unicode; test `generateUnique()` appends numeric suffix on collision
  - [ ] 22.3 Create `tests/Unit/Core/PaginatorTest.php`: test `offset()`, `totalPages()`, `hasPrev()`, `hasNext()` with specific N and P values including edge cases (N=0, P=1)
  - [ ] 22.4 Create `tests/Unit/Core/CsrfGuardTest.php`: test `generateToken()` returns a 64-char hex string; test `validateToken()` returns true for matching token and false for non-matching token
  - [ ] 22.5 Create `tests/Unit/Core/FileUploaderTest.php`: test rejection of disallowed MIME types and oversized files; test acceptance of valid files
  - [ ] 22.6 Create `tests/Unit/Models/BlogModelTest.php`: test `findPublished()` excludes draft articles; test `findBySlug()` returns correct article
  - [ ] 22.7 Create `tests/Unit/Models/EventModelTest.php`: test `findUpcoming()` returns events in ascending order; test `findPast()` returns events in descending order
  - [ ] 22.8 Create `tests/Unit/Models/SermonModelTest.php`: test `search()` returns sermons matching title or preacher; test `findBySlug()` returns correct sermon

- [ ] 23. Property-Based Tests
  - [ ] 23.1 Write property test for Paginator correctness — `tests/Property/PaginatorPropertyTest.php`
    - **Validates: Requirements 3.6, 5.4, 7.1, 7.3**
    - For any `N` in [0..1000] and `P` in [1..50]: `totalPages() == ceil(N/P)`, `offset() == (page-1)*P`, no page exceeds `P` items
  - [ ] 23.2 Write property test for Search result containment — `tests/Property/SearchPropertyTest.php`
    - **Validates: Requirements 3.4, 3.5, 20.2**
    - For any query `q` of length >= 2, every returned item contains `q` (case-insensitive) in a searchable field
  - [ ] 23.3 Write property test for Event ordering invariant — `tests/Property/EventOrderingPropertyTest.php`
    - **Validates: Requirements 4.1, 4.2**
    - For any set of events, upcoming list is strictly ascending by `event_date`; past list is strictly descending
  - [ ] 23.4 Write property test for Slug URL-safety — `tests/Property/SlugPropertyTest.php`
    - **Validates: Requirements 13.2, 17.4**
    - For any non-empty title, `generate()` returns a non-empty string matching `^[a-z0-9][a-z0-9-]*[a-z0-9]$`
  - [ ] 23.5 Write property test for Slug uniqueness — `tests/Property/SlugPropertyTest.php` (additional property)
    - **Validates: Requirements 13.2, 17.4**
    - For any sequence of titles producing the same base slug, `generateUnique()` returns a slug not already in the table
  - [ ] 23.6 Write property test for Form validation rejects invalid input — `tests/Property/ValidatorPropertyTest.php`
    - **Validates: Requirements 8.3, 9.3**
    - For any submission with a missing required field, invalid email, or amount <= 0: `passes()` returns false and `errors()` contains the invalid field
  - [ ] 23.7 Write property test for Password hash round-trip — `tests/Property/HasherPropertyTest.php`
    - **Validates: Requirements 11.5, 19.4**
    - For any password of length >= 1: `password_verify(pass, password_hash(pass, PASSWORD_BCRYPT))` returns true; different password returns false
  - [ ] 23.8 Write property test for CSRF token uniqueness and validation — `tests/Property/CsrfPropertyTest.php`
    - **Validates: Requirements 22.3**
    - Two successive `generateToken()` calls return different tokens; any non-matching token string fails `validateToken()`
  - [ ] 23.9 Write property test for Input sanitization removes HTML special characters — `tests/Property/ValidatorPropertyTest.php` (additional property)
    - **Validates: Requirements 22.1**
    - For any string containing `<`, `>`, `"`, `'`, or `&`, `sanitizeString()` returns a string without those raw characters
  - [ ] 23.10 Write property test for File uploader rejects invalid MIME types and oversized files — `tests/Property/FileUploaderPropertyTest.php`
    - **Validates: Requirements 13.3, 13.4, 16.1, 16.2, 19.2**
    - For any file with a disallowed MIME type or size exceeding the limit, `upload()` throws a validation exception
  - [ ] 23.11 Write property test for Draft articles excluded from public listings — `tests/Property/BlogDraftPropertyTest.php`
    - **Validates: Requirements 7.4**
    - For any blog article with `status = 'draft'`, it does not appear in `BlogModel::findPublished()` results
  - [ ] 23.12 Write property test for Router resolves registered routes correctly — `tests/Property/RouterPropertyTest.php`
    - **Validates: Requirements 24.1**
    - For any route registered with a given method and path, `Router::resolve(method, path)` returns the exact `[ControllerClass, methodName]` pair
  - [ ] 23.13 Write property test for Theme toggle is an involution — `tests/Property/ThemeTogglePropertyTest.js` (Jest + fast-check)
    - **Validates: Requirements 21.2, 21.3**
    - For any initial theme ('light' or 'dark'), calling `toggle()` twice restores the original theme and `localStorage` value
  - [ ] 23.14 Write property test for Important announcements are visually distinguished — `tests/Property/AnnouncementPropertyTest.php`
    - **Validates: Requirements 6.2**
    - For any announcement with `is_important = 1`, rendered HTML contains importance indicator CSS class; absent for `is_important = 0`
  - [ ] 23.15 Write property test for Search query length validation — `tests/Property/SearchLengthPropertyTest.php`
    - **Validates: Requirements 20.5**
    - For any query of length < 2, Search_Module returns a validation error and does not execute a database query

- [ ] 24. Integration Tests
  - [ ] 24.1 Create `tests/Integration/ContactFormTest.php`: full flow against in-memory SQLite — submit valid contact form, verify record stored and success JSON returned; submit invalid form, verify 422 and error JSON
  - [ ] 24.2 Create `tests/Integration/DonationFormTest.php`: full flow — submit valid donation, verify record stored and thank-you JSON; submit invalid amount, verify 422 and error JSON
  - [ ] 24.3 Create `tests/Integration/AuthFlowTest.php`: login with valid credentials, verify session created and redirect to dashboard; login with invalid credentials 5 times, verify lockout message; logout, verify session destroyed
  - [ ] 24.4 Create `tests/Integration/AdminCrudTest.php`: admin login, create sermon, verify appears in public sermon listing; delete sermon, verify removed from listing and audio file deleted from disk; search across all content types, verify grouped results

- [ ] 25. JavaScript Tests (Jest + fast-check)
  - [ ] 25.1 Set up `package.json` with Jest and fast-check dev dependencies; configure Jest to handle ES modules from `public/assets/js/`
  - [ ] 25.2 Create `tests/Property/ThemeTogglePropertyTest.js`: property test for theme toggle involution (Property 13) using `fc.constantFrom('light', 'dark')` with 100 runs
  - [ ] 25.3 Create `tests/Unit/ThemeModuleTest.js`: unit tests for `ThemeModule.getPreferred()` (returns stored value or OS preference), `apply()` (sets `data-theme` attribute and `localStorage`), and `toggle()` (switches theme)

- [ ] 26. Accessibility and Responsive Design Verification
  - [ ] 26.1 Verify all `<img>` elements in all view templates have non-empty `alt` attributes
  - [ ] 26.2 Verify all public view templates use semantic HTML5 elements: `<header>`, `<nav>`, `<main>`, `<article>`, `<section>`, `<footer>`
  - [ ] 26.3 Verify all interactive elements (buttons, links, form fields) have visible focus indicators (Bootstrap default or custom CSS `:focus` styles)
  - [ ] 26.4 Verify the public layout uses Bootstrap 5 responsive breakpoints: `col-12` (320px+), `col-md-6` (768px+), `col-lg-4`/`col-lg-3` (1200px+)
  - [ ] 26.5 Run an HTML validator check on all page templates to confirm correct semantic structure

- [ ] 27. Final Integration and Smoke Testing
  - [ ] 27.1 Run the full PHPUnit test suite (`vendor/bin/phpunit`) and confirm all Unit, Property, and Integration tests pass
  - [ ] 27.2 Run the Jest test suite (`npm test`) and confirm all JavaScript tests pass
  - [ ] 27.3 Start a local PHP development server (`php -S localhost:8000 -t public/`) and manually verify each public page renders correctly with Bootstrap 5 layout
  - [ ] 27.4 Manually verify the admin panel: login, create/edit/delete a sermon, event, announcement, gallery item, blog post; view a contact message; update site settings
  - [ ] 27.5 Manually verify dark/light mode toggle persists across page reloads and respects `prefers-color-scheme` on first visit
  - [ ] 27.6 Manually verify the search bar returns grouped results and shows "No results found" for unmatched queries
  - [ ] 27.7 Verify CSRF protection: submit a form without a CSRF token and confirm a 403 response is returned
  - [ ] 27.8 Verify rate limiting: submit 5 failed login attempts and confirm the lockout message appears; wait 15 minutes (or manually reset the `rate_limits` table) and confirm login is re-enabled


## Notes

- **Technology stack**: PHP 8+, SQLite (PDO), HTML5, CSS3, Bootstrap 5 (CDN), Vanilla JS (AJAX fetch). No PHP framework — pure MVC from scratch.
- **Testing libraries**: PHPUnit + Eris for PHP property-based tests (minimum 100 iterations per property); Jest + fast-check for JavaScript property tests.
- **Execution order**: Tasks 1–6 must be completed before any controller or view work. Tasks 7–19 can be parallelized once the base classes exist. Tasks 20–21 should be applied as a final pass before testing begins.
- **File storage**: All uploaded files go to `storage/uploads/` which is outside the web root. Serve files through a PHP download controller, never via direct HTTP access.
- **Database**: A single SQLite file at `storage/database/church.db`. Run `storage/database/seed.php` once on first deployment to create tables and the default admin user.
- **Environment config**: Copy `.env.example` to `.env` and fill in values. The `app/Config/config.php` file reads from this. Never commit `.env` to version control.
- **CSRF tokens**: Embedded as a hidden `<input>` in all HTML forms and as a `<meta name="csrf-token">` tag in the layout for AJAX requests (read via `document.querySelector('meta[name="csrf-token"]').content`).
- **Slug edge cases**: Single-character titles after stripping special characters should still produce a valid slug. The `SlugGenerator` must handle Unicode input gracefully.
- **Rate limiter storage**: Uses the `rate_limits` SQLite table (not file-based or in-memory) so it survives server restarts.
- **Bootstrap 5**: Loaded from CDN (`cdn.jsdelivr.net`). The CSP `script-src` and `style-src` directives already whitelist this CDN.
- **Property test 23.13**: Requires a DOM environment (jsdom) in Jest since it manipulates `document.documentElement` and `localStorage`. Configure Jest with `testEnvironment: 'jsdom'`.
