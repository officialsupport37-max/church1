#!/bin/sh
# ============================================================
# Docker entrypoint for the Church Web App container.
#
# Responsibilities
# ----------------
# 1. Ensure storage directories exist and are writable.
# 2. Bootstrap the SQLite database (run seed.php) if the
#    database file doesn't exist yet.
# 3. Exec the CMD (php-fpm) so it becomes PID 1.
# ============================================================

set -e

DB_FILE="/var/www/html/storage/database/church.db"
APP_DIR="/var/www/html"

echo "[entrypoint] Starting Church Web App container..."

# -------------------------------------------------------
# 1. Ensure required directories exist
# -------------------------------------------------------
mkdir -p "${APP_DIR}/storage/database"
mkdir -p "${APP_DIR}/storage/logs"
mkdir -p "${APP_DIR}/storage/uploads/gallery"
mkdir -p "${APP_DIR}/storage/uploads/gallery_image"
mkdir -p "${APP_DIR}/storage/uploads/logos"
mkdir -p "${APP_DIR}/storage/uploads/sermons"
mkdir -p "${APP_DIR}/public/uploads/gallery"
mkdir -p "${APP_DIR}/public/uploads/gallery_image"
mkdir -p "${APP_DIR}/public/uploads/logo"
mkdir -p "${APP_DIR}/public/uploads/sermon_audio"
chown -R www-data:www-data "${APP_DIR}/storage" "${APP_DIR}/public/uploads"
chmod -R 775 "${APP_DIR}/storage" "${APP_DIR}/public/uploads"

# -------------------------------------------------------
# 2. Bootstrap database if it does not exist yet
# -------------------------------------------------------
if [ ! -f "${DB_FILE}" ]; then
    echo "[entrypoint] Database not found. Running seed script..."
    php "${APP_DIR}/storage/database/seed.php" || {
        echo "[entrypoint] WARNING: seed.php failed. Check logs."
    }
    echo "[entrypoint] Database bootstrapped."
else
    echo "[entrypoint] Existing database found at ${DB_FILE}."
fi

# -------------------------------------------------------
# 3. Hand off to CMD (php-fpm)
# -------------------------------------------------------
echo "[entrypoint] Starting PHP-FPM..."
exec "$@"
