# ============================================================
# Church Web App — Dockerfile
# ============================================================
# Multi-stage build:
#   1. composer-deps  — installs Composer production dependencies
#   2. app            — final PHP-FPM image served by Nginx proxy
#
# PHP version : 8.2-fpm-alpine (small, up-to-date, matches composer.json "^8.0")
# Web server  : Nginx reverse proxy (runs in a separate container)
# Database    : SQLite (file inside the container / volume)
# ============================================================

# -------------------------------------------------------
# Stage 1 — Composer dependency installer
# -------------------------------------------------------
FROM composer:2.7 AS composer-deps

WORKDIR /app

# Copy only what Composer needs so this layer is cached efficiently.
COPY composer.json composer.lock ./

# Install production dependencies only (no dev packages).
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# -------------------------------------------------------
# Stage 2 — Production application image
# -------------------------------------------------------
FROM php:8.2-fpm-alpine

# -------------------------------------------------------
# System packages + PHP extensions
# -------------------------------------------------------
# sqlite-dev   : headers + pkg-config file (.pc) needed to compile
#                the pdo_sqlite extension via docker-php-ext-install
# sqlite-libs  : runtime shared library (pulled in by sqlite-dev)
# After compilation the -dev headers are removed to keep the image small.
RUN apk add --no-cache sqlite-dev \
    && docker-php-ext-install pdo_sqlite \
    && apk del sqlite-dev \
    && rm -rf /tmp/*

# -------------------------------------------------------
# PHP-FPM configuration
# -------------------------------------------------------
# Override the default pool to listen on a TCP socket so Nginx
# can reach it over the Docker network (simpler than a Unix socket
# when both services run as separate containers).
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/php/php.ini  /usr/local/etc/php/conf.d/app.ini

# -------------------------------------------------------
# Application code
# -------------------------------------------------------
WORKDIR /var/www/html

# Copy the full application first …
COPY . .

# … then overwrite vendor/ with the production build from stage 1.
COPY --from=composer-deps /app/vendor ./vendor

# -------------------------------------------------------
# Directory permissions
# -------------------------------------------------------
# Create every writable directory the app needs so the build
# succeeds even when git hasn't tracked empty folders.
# Then hand ownership to www-data (the PHP-FPM user).
RUN mkdir -p \
        storage/database \
        storage/logs \
        storage/uploads/gallery \
        storage/uploads/gallery_image \
        storage/uploads/logos \
        storage/uploads/sermons \
        public/uploads/gallery \
        public/uploads/gallery_image \
        public/uploads/logo \
        public/uploads/sermon_audio \
    && chown -R www-data:www-data storage public/uploads \
    && chmod -R 775 storage public/uploads

# -------------------------------------------------------
# Database bootstrap
# -------------------------------------------------------
# If the SQLite file does not exist yet we run the seed script so
# there is always at least the schema + default admin account.
# The database file lives in storage/database/ which is mounted as
# a Docker volume at runtime, so this only takes effect when the
# volume is brand-new.
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]
