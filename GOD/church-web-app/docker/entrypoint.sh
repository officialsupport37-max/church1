#!/bin/sh
# ============================================================
# Docker entrypoint — Church Web App
#
# 1. Create writable runtime directories
# 2. Bootstrap SQLite database on first start
# 3. Start PHP-FPM as a background daemon
# 4. Exec Nginx in the foreground (becomes PID 1)
# ============================================================
set -e

APP_DIR="/var/www/html"
DB_FILE="${APP_DIR}/storage/database/church.db"

echo "[entrypoint] Starting Church Web App..."

# -------------------------------------------------------
# 1. Ensure runtime directories exist and are writable
# -------------------------------------------------------
mkdir -p \
    "${APP_DIR}/storage/database" \
    "${APP_DIR}/storage/logs" \
    "${APP_DIR}/storage/uploads/gallery" \
    "${APP_DIR}/storage/uploads/gallery_image" \
    "${APP_DIR}/storage/uploads/logos" \
    "${APP_DIR}/storage/uploads/sermons" \
    "${APP_DIR}/public/uploads/gallery" \
    "${APP_DIR}/public/uploads/gallery_image" \
    "${APP_DIR}/public/uploads/logo" \
    "${APP_DIR}/public/uploads/sermon_audio"

chown -R www-data:www-data \
    "${APP_DIR}/storage" \
    "${APP_DIR}/public/uploads"
chmod -R 775 \
    "${APP_DIR}/storage" \
    "${APP_DIR}/public/uploads"

# Create socket directory
mkdir -p /run
chown www-data:www-data /run

# -------------------------------------------------------
# 2. Bootstrap database on first run
# -------------------------------------------------------
if [ ! -f "${DB_FILE}" ]; then
    echo "[entrypoint] No database found — running seed script..."
    php "${APP_DIR}/storage/database/seed.php" || \
        echo "[entrypoint] WARNING: seed.php failed — check logs"
    echo "[entrypoint] Database bootstrapped."
else
    echo "[entrypoint] Existing database found."
fi

# -------------------------------------------------------
# 3. Start PHP-FPM in the background
# -------------------------------------------------------
echo "[entrypoint] Starting PHP-FPM..."
php-fpm -D

# -------------------------------------------------------
# 4. Start Nginx in the foreground (PID 1)
# -------------------------------------------------------
echo "[entrypoint] Starting Nginx..."
exec nginx -g "daemon off;"
