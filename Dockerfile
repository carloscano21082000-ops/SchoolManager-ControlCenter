FROM php:8.4-apache

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libzip-dev \
    libicu-dev \
    libonig-dev

RUN docker-php-ext-configure intl

RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    zip \
    intl

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader

RUN cp .env.example .env || true

RUN echo "APP_DEBUG=true" >> .env

RUN echo "APP_ENV=local" >> .env

RUN php artisan key:generate || true

RUN chown -R www-data:www-data storage bootstrap/cache || true

RUN a2enmod rewrite

# APUNTAR APACHE A PUBLIC
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf

RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

EXPOSE 80

RUN php artisan optimize:clear || true
RUN php artisan view:clear || true
RUN php artisan route:clear || true
RUN php artisan config:clear || true

CMD ["apache2-foreground"]
