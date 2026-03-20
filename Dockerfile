FROM php:8.3-fpm

# Set working directory
WORKDIR /var/www

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Create system user to run Composer and Artisan Commands
RUN useradd -G www-data,root -u 1000 -d /home/ipais ipais
RUN mkdir -p /home/ipais/.composer && \
    chown -R ipais:ipais /home/ipais

# Set permissions
COPY --chown=ipais:www-data . /var/www
RUN chmod -R 775 /var/www/storage /var/www/bootstrap/cache

USER ipais

EXPOSE 9000
CMD ["php-fpm"]
