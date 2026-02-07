# Use the official PHP image as the base
FROM php:8.3-fpm

# Set working directory
WORKDIR /var/www

# Install system dependencies (removed: ffmpeg, image optimization tools, git, nano, build-essential)
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    zip \
    unzip \
    curl \
    cron \
    supervisor \
    dos2unix \
    procps \
    libmagickwand-dev \
    libicu-dev \
    netcat-traditional \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions in one layer
RUN docker-php-ext-install pdo_mysql zip exif pcntl intl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd

# Install Redis extension via PECL
RUN pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /tmp/pear

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy php.ini configuration file
COPY ./docker/php/php.ini /usr/local/etc/php/php.ini

COPY ./docker/php/wait-for-it.sh /usr/local/bin/wait-for-it.sh
RUN chmod +x /usr/local/bin/wait-for-it.sh

# Copy application code
COPY . /var/www

# Note: Composer dependencies will be installed at runtime via init.sh
# This allows for dynamic dependency resolution and better error visibility

# Configurations for Supervisor and Cron
COPY ./docker/php/supervisord/supervisord.conf /etc/supervisor/
COPY ./docker/php/supervisord/scripts/* /etc/supervisor/conf.d/
COPY ./docker/php/crons/* /etc/cron.d/

# Create directories and touch log files
RUN mkdir -p storage/logs storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && touch /var/log/cron.log storage/logs/crontab.log storage/logs/supervisord.log \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Fix encryption issues for the schedule file and add it to crontab
RUN dos2unix /etc/cron.d/schedule \
    && crontab /etc/cron.d/schedule \
    && chmod 0644 /etc/cron.d/schedule \
    && service cron restart

# Expose PHP-FPM port
EXPOSE 9000

# Copy the init script into the container
COPY ./docker/php/init.sh /usr/local/bin/init.sh

# Ensure it has execute permissions
RUN chmod +x /usr/local/bin/init.sh

# Start Supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]
