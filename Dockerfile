# syntax=docker/dockerfile:1

## ---------- Stage 1: PHP dependencies ----------
FROM composer:2 AS vendor

WORKDIR /app

COPY database/ database/
COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-plugins \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader \
    --ignore-platform-reqs

## ---------- Stage 2: application image ----------
FROM php:8.3-fpm-alpine AS app

WORKDIR /var/www/html

# System packages + PHP extensions required by the app
# (pdo_mysql: db, gd/zip: maatwebsite/excel, bcmath/mbstring/exif/pcntl: Laravel defaults)
RUN apk add --no-cache \
        libpng libpng-dev \
        libzip libzip-dev \
        libjpeg-turbo libjpeg-turbo-dev \
        freetype freetype-dev \
        icu-libs icu-dev \
        oniguruma oniguruma-dev \
        shadow \
    && docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache \
    && apk del --no-cache libpng-dev libzip-dev libjpeg-turbo-dev freetype-dev icu-dev oniguruma-dev

COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zzz-custom.ini

# Run as a non-root user matching the host UID where possible
ARG UID=1000
ARG GID=1000
RUN addgroup -g ${GID} www && adduser -D -u ${UID} -G www www

COPY --chown=www:www . .
COPY --from=vendor --chown=www:www /app/vendor ./vendor

RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www:www storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

USER www

EXPOSE 9000

ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]
