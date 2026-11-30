<?php

/**
 * Application Configuration
 *
 * All paths are computed relative to this file's location using dirname().
 * Environment-specific values are read from environment variables with safe defaults.
 */

// ---------------------------------------------------------------------------
// Environment
// ---------------------------------------------------------------------------

/** Application environment: 'production' | 'development' */
define('APP_ENV', getenv('APP_ENV') !== false ? getenv('APP_ENV') : 'production');

// ---------------------------------------------------------------------------
// Paths (computed from this file's location — never hardcoded)
// ---------------------------------------------------------------------------

/** Absolute path to the project root (two levels up from app/Config/) */
$projectRoot = dirname(__DIR__, 2);

/** Absolute path to the SQLite database file */
define('DB_PATH', $projectRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'church.db');

/** Absolute path to the uploads directory (inside public/ for direct web access) */
define('UPLOAD_DIR', $projectRoot . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR);

/** Absolute path to the storage root directory */
define('STORAGE_DIR', $projectRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR);

/** Absolute path to the logs directory */
define('LOG_DIR', $projectRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR);

// ---------------------------------------------------------------------------
// Security
// ---------------------------------------------------------------------------

/**
 * Session secret used for HMAC-based operations.
 * Override via SESSION_SECRET environment variable in production.
 */
define('SESSION_SECRET', getenv('SESSION_SECRET') !== false ? getenv('SESSION_SECRET') : 'change-me-in-production-use-a-long-random-string');

/**
 * Whether the app is running behind an HTTPS proxy.
 * Set HTTPS_PROXY=1 in the container environment when the upstream proxy
 * terminates TLS so secure-cookie settings work correctly over plain HTTP
 * between the proxy and the app container.
 */
define('BEHIND_HTTPS_PROXY', getenv('HTTPS_PROXY') === '1' || getenv('HTTPS_PROXY') === 'true');

// ---------------------------------------------------------------------------
// Application URL
// ---------------------------------------------------------------------------

/** Base URL of the application (no trailing slash) */
define('APP_URL', getenv('APP_URL') !== false ? getenv('APP_URL') : 'http://localhost:8000');

// ---------------------------------------------------------------------------
// Content Security Policy
// ---------------------------------------------------------------------------

/**
 * Full CSP header value.
 * Applied on every response in public/index.php via:
 *   header("Content-Security-Policy: " . CSP_POLICY);
 */
define('CSP_POLICY',
    "default-src 'self'; " .
    "script-src 'self' https://cdn.jsdelivr.net 'unsafe-inline'; " .
    "style-src 'self' https://cdn.jsdelivr.net 'unsafe-inline'; " .
    "img-src 'self' data: https:; " .
    "frame-src https://www.youtube.com https://www.youtube-nocookie.com https://www.google.com https://meet.google.com https://www.tiktok.com; " .
    "font-src 'self' https://cdn.jsdelivr.net; " .
    "connect-src 'self' https:;"
);
