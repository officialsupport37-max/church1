# ============================================================
# Church Web App — Dockerfile
# ============================================================
# Single self-contained container:
#   - Nginx  (serves static files + proxies PHP to FPM)
#   - PHP-FPM (runs the application on 127.0.0.1:9000)
#
# The container exposes HTTP on port 80. The global nginx proxy
# forwards traffic here (prefix-stripped), or you can publish
# port 8080 directly for standalone testing.
# ============================================================

# -------------------------------------------------------
# Stage 1 — Composer dependency installer
# -------------------------------------------------------
FROM composer:2.7 AS composer-deps

WORKDIR /app

COPY composer.json composer.lock ./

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
# sqlite-dev   : headers + pkg-config file needed to compile pdo_sqlite
# nginx        : serves static files and fronts PHP-FPM
RUN apk add --no-cache nginx sqlite-dev \
    && docker-php-ext-install pdo_sqlite opcache \
    && apk del sqlite-dev \
    && rm -rf /tmp/*

# -------------------------------------------------------
# PHP-FPM + PHP configuration
# -------------------------------------------------------
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/zz-app.conf
COPY docker/php/php.ini /usr/local/etc/php/conf.d/app.ini

# -------------------------------------------------------
# Nginx configuration (inside this container)
# -------------------------------------------------------
# Alpine nginx ships a default.conf that claims port 80.
# Remove it so our site.conf is the only server block.
RUN rm -f /etc/nginx/http.d/default.conf
COPY docker/nginx/site.conf /etc/nginx/http.d/site.conf

# -------------------------------------------------------
# Application code
# -------------------------------------------------------
WORKDIR /var/www/html

COPY . .
COPY --from=composer-deps /app/vendor ./vendor

# -------------------------------------------------------
# Writable directories + permissions
# -------------------------------------------------------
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

# Entrypoint: boots PHP-FPM then runs Nginx in the foreground
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["entrypoint.sh"]
