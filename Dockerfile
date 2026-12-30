# ---------- Tahap 1: build aset frontend (Vite + Tailwind) ----------
FROM node:22-slim AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci || npm install
COPY . .
RUN mkdir -p public/build && (npm run build || echo "PERINGATAN: build Vite gagal, situs akan memakai Tailwind CDN")

# ---------- Tahap 2: aplikasi (PHP 8.3 + Apache, DocumentRoot = public/) ----------
FROM php:8.3-apache
ENV COMPOSER_ALLOW_SUPERUSER=1

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libzip-dev ca-certificates \
    && docker-php-ext-install pdo_mysql zip opcache \
    && a2enmod rewrite headers remoteip deflate \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
RUN rm -rf public/build
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --optimize --no-dev \
    && chown -R www-data:www-data storage bootstrap/cache \
    && cp docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf \
    && cp docker/security.conf /etc/apache2/conf-available/zz-app-security.conf \
    && a2enconf zz-app-security \
    && cp docker/php-production.ini /usr/local/etc/php/conf.d/zz-production.ini \
    && cp docker/entrypoint.sh /usr/local/bin/entrypoint.sh \
    && sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["entrypoint.sh"]
