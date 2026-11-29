FROM php:8.3-fpm-alpine

# Install system dependencies, GD libraries, PostgreSQL client/PDO, and Node.js + npm
RUN apk add --no-cache \
    nginx \
    bash \
    postgresql-dev \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    nodejs \
    npm \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_pgsql intl zip mbstring opcache gd

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project files
COPY . .

# Create Laravel directories before Composer runs scripts
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache

# Install PHP dependencies without running build-time post-install scripts
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Build frontend assets with Vite
RUN npm ci && npm run build && rm -rf node_modules

# Nginx config listening on Render's PORT (default 10000) and startup script
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

EXPOSE 10000

CMD ["/usr/local/bin/start.sh"]