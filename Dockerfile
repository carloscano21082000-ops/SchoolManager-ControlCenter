FROM php:8.4-apache

# ==========================================
# 1. DEPENDENCIAS DEL SISTEMA
# ==========================================

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    libsqlite3-dev \
    libpq-dev \
    && rm -rf /var/lib/apt/lists/*

# ==========================================
# 2. EXTENSIONES PHP
# ==========================================

RUN docker-php-ext-configure intl

RUN docker-php-ext-install -j$(nproc) \
    pdo_mysql \
    pdo_sqlite \
    pdo_pgsql \
    zip \
    intl

# ==========================================
# 3. INSTALAR COMPOSER
# ==========================================

COPY --from=composer:latest \
    /usr/bin/composer \
    /usr/bin/composer

# ==========================================
# 4. DIRECTORIO DE LARAVEL
# ==========================================

WORKDIR /var/www/html

COPY . .

# ==========================================
# 5. INSTALAR DEPENDENCIAS
# ==========================================

RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    --prefer-dist

# ==========================================
# 6. PREPARAR DIRECTORIOS
# ==========================================

RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

RUN chown -R www-data:www-data \
    storage \
    bootstrap/cache

RUN chmod -R 775 \
    storage \
    bootstrap/cache

# ==========================================
# 7. CONFIGURAR APACHE
# ==========================================

RUN a2enmod rewrite

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri \
    -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf

RUN sed -ri \
    -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# ==========================================
# 8. PUERTO
# ==========================================

EXPOSE 80

# ==========================================
# 9. INICIAR SERVIDOR
# ==========================================

CMD ["apache2-foreground"]