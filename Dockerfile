FROM php:8.1-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libzip-dev \
    unzip \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache modules
RUN a2enmod rewrite

# Copy Apache virtual host configuration
COPY config/vhost.conf /etc/apache2/sites-available/000-default.conf

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY composer.json ./
COPY public/ ./public/
COPY src/ ./src/

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install dependencies (if any)
RUN composer install --no-dev --optimize-autoloader --no-interaction 2>/dev/null || true

# Expose port 8080 (App Runner default)
EXPOSE 8080

# Configure Apache to listen on port 8080
RUN sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html

CMD ["apache2-foreground"]
