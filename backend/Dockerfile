FROM php:8.4-fpm-alpine

WORKDIR /var/www

# ---- System dependencies ----
RUN apk update && apk upgrade && apk add --no-cache \
    nginx \
    supervisor \
    bash \
    curl \
    git \
    unzip \
    mysql-client \
    mariadb-connector-c \
    libzip \
    libpng \
    oniguruma \
    icu-libs

# ---- Build-time deps ----
RUN apk add --no-cache --virtual .build-deps \
    $PHPIZE_DEPS \
    libzip-dev \
    libpng-dev \
    oniguruma-dev \
    icu-dev \
    mariadb-connector-c-dev \
    && docker-php-ext-install pdo_mysql mbstring zip bcmath intl \
    && apk del .build-deps

# ---- Composer ----
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ---- PHP config ----
COPY docker/php.ini /usr/local/etc/php/conf.d/99-custom.ini

# ---- Nginx + Supervisor ----
COPY docker/nginx.conf        /etc/nginx/nginx.conf
COPY docker/supervisord.conf  /etc/supervisor/conf.d/supervisord.conf

# ---- Entrypoint ----
COPY docker/start-container /usr/local/bin/start-container
RUN chmod +x /usr/local/bin/start-container

# ---- Application files ----
COPY . /var/www

# ---- Install PHP dependencies (production) ----
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# ---- Storage permissions ----
RUN mkdir -p /var/log/supervisor \
    && chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

EXPOSE 80

ENTRYPOINT ["start-container"]
