FROM dunglas/frankenphp

WORKDIR /app

# ========================
# System Dependencies
# ========================

RUN apt-get update && apt-get install -y \
    git unzip curl zip \
    libzip-dev \
    libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    libpq-dev pkg-config \
    libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        gd \
        zip \
        pcntl \
        pdo \
        pdo_mysql \
        pdo_pgsql \
        intl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

COPY setup/php/conf.d/production.ini /usr/local/etc/php/conf.d/production.ini

# ========================
# Composer
# ========================
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


# ========================
# Composer install (AMAN)
# ========================
COPY composer.json composer.lock ./

# PENTING: disable scripts
RUN composer install \
    # JIKA DI PRODUCTION BOLEH DI ACTIVE KAN INI
    # --no-dev \ 
    --optimize-autoloader \
    --no-interaction \
    --prefer-dist \
    --no-scripts


# ========================
# Copy application source
# ========================
COPY . .

# ========================
# Permission
# ========================

RUN chown -R www-data:www-data /app \
    && chmod -R 775 storage bootstrap/cache

USER www-data

EXPOSE 8000

CMD ["frankenphp", "run", "--config=/app/Caddyfile"]