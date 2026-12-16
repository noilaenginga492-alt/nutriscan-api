FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git unzip libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN touch database/database.sqlite && chmod -R 775 storage bootstrap/cache database

CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}