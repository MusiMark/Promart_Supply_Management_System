FROM php:8.2-apache

# 1. Change Apache's Document Root to Laravel's public folder
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 2. Enable Apache mod_rewrite for Laravel routing
RUN a2enmod rewrite

# 3. Install system dependencies, PHP extensions, AND Node.js 20
RUN apt-get update && apt-get install -y \
    git curl unzip libpq-dev libonig-dev libzip-dev zip sqlite3 libsqlite3-dev \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring zip \
    && rm -rf /var/lib/apt/lists/*

# 4. Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# 5. Copy all application files & fix subfolder structure immediately if needed
COPY . .
RUN if [ -d "Laravel" ]; then cp -rn Laravel/. . && rm -rf Laravel; fi
RUN rm -f public/hot

# 6. Install PHP dependencies & optimize autoloader
RUN composer install --no-dev --optimize-autoloader --prefer-dist --no-interaction

# 7. Install frontend dependencies & build Vite manifest.json
RUN npm install && npm run build

# 8. Create .env if missing and clear stale caches
RUN cp -n .env.example .env || true
RUN php artisan config:clear && \
    php artisan route:clear && \
    php artisan view:clear

# 9. Ensure SQLite database directory & file exist
RUN mkdir -p database && touch database/database.sqlite

# 10. Generate fresh storage symlink
RUN rm -rf public/storage && php artisan storage:link

# 11. Set permissions for Apache (www-data)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database /var/www/html/public

EXPOSE 80

CMD ["apache2-foreground"]
