# ---------- Tahap 1: build aset Vite/Tailwind ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# ---------- Tahap 2: PHP-FPM + Nginx ----------
FROM php:8.4-fpm-alpine

RUN apk add --no-cache nginx supervisor gettext unzip git libpq-dev \
    && docker-php-ext-install pdo_pgsql opcache \
    && rm -rf /var/cache/apk/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install dependency dulu supaya layer-nya bisa di-cache
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache public/uploads/foto \
    && chown -R www-data:www-data storage bootstrap/cache public/uploads

COPY docker/nginx.conf.template /etc/nginx/templates/default.conf.template
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/start.sh /start.sh
RUN sed -i 's/\r$//' /start.sh && chmod +x /start.sh

ENV PORT=10000
EXPOSE 10000

CMD ["/start.sh"]
