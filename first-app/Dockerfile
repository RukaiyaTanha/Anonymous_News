
# Stage 1: Build frontend assets
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build


# Stage 2: Laravel application
FROM php:8.3-cli-alpine

WORKDIR /var/www/html

# Install system dependencies and PostgreSQL support
RUN apk add --no-cache libpq \
    && apk add --no-cache --virtual .build-deps \
       $PHPIZE_DEPS \
       postgresql-dev \
       libzip-dev \
       oniguruma-dev \
       icu-dev \
    && docker-php-ext-install \
       pdo_pgsql \
       mbstring \
       zip \
       intl \
       bcmath \
       opcache \
    && apk del .build-deps

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy Laravel application
COPY . .

# Copy compiled frontend assets
COPY --from=frontend /app/public/build ./public/build

# Prepare Laravel directories
RUN mkdir -p storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Install production dependencies
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# Expose Render's application port
EXPOSE 10000

# Run migrations and start Laravel
CMD ["sh", "-c", "php artisan migrate --force && php artisan config:cache && php artisan view:cache && exec php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
