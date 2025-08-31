FROM php:8.2-cli

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev zip curl \
    && docker-php-ext-install pdo pdo_pgsql


# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy all project files into the container
COPY . .

# Install PHP dependencies
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Ensure storage and cache folders are writable
RUN chmod -R 775 storage bootstrap/cache || true

# Expose port 8000
EXPOSE 8000

# Run Laravel server
CMD ["php", "artisan", "migrate", "&&", "php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
