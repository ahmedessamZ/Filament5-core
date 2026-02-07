#!/bin/bash

# Wait for MySQL to be ready before running migrations
echo "Waiting for MySQL to be ready..."
/usr/local/bin/wait-for-it.sh mysql:3306 --timeout=60 --strict -- echo "MySQL is up!"

echo "MySQL is up and running!"

# Navigate to the application directory
cd /var/www || exit

# Copy .env.example to .env if .env doesn't exist
if [ ! -f .env ]; then
    echo "Copying .env.example to .env..."
    cp .env.example .env
else
    echo ".env file already exists. Skipping copy."
fi


# Check if APP_KEY is not set and generate a new key
if ! grep -q "^APP_KEY=" .env || [ -z "$(grep '^APP_KEY=' .env | cut -d '=' -f2)" ]; then
    echo "Generating application key..."
    php artisan key:generate
else
    echo "Application key already set."
fi

# Check if database exists, if not create it
echo "Checking if database ${DB_DATABASE} exists..."
DB_EXISTS=$(mysql -h mysql -u${DB_USERNAME} -p${DB_PASSWORD} -e "SHOW DATABASES LIKE '${DB_DATABASE}';" | grep "${DB_DATABASE}" > /dev/null; echo $?)
if [ $DB_EXISTS -ne 0 ]; then
    echo "Database ${DB_DATABASE} does not exist. Creating..."
    mysql -h mysql -u${DB_USERNAME} -p${DB_PASSWORD} -e "CREATE DATABASE ${DB_DATABASE};"
else
    echo "Database ${DB_DATABASE} already exists."
fi

# Install Composer dependencies (using update to regenerate lock file for Laravel 12 upgrade)
echo "Removing old composer.lock to regenerate for Laravel 12..."
rm -f composer.lock

echo "Running Composer update (without scripts to avoid errors during upgrade)..."
composer update --no-interaction --with-all-dependencies --no-scripts

echo "Installing Filament upgrade tool..."
composer require filament/upgrade:"^4.0" -W --dev --no-scripts

echo "Running Filament v4 automated upgrade script..."
vendor/bin/filament-v4 --no-interaction

echo "Running composer dump-autoload..."
composer dump-autoload --optimize

# Run database migrations
echo "Running database migrations..."
php artisan migrate --force

# Run database seeding (optional)
php artisan db:seed --force

# Run Filament upgrade commands
echo "Running Filament upgrade commands..."
php artisan filament:upgrade
php artisan filament:assets

# Generate Shield permissions and create Super Admin (Shield v4)
echo "Setting up Filament Shield v4..."
php artisan shield:generate --all --panel=admin
php artisan shield:super-admin --panel=admin


# Clear and cache configurations
echo "Clearing and caching configurations..."
php artisan cache:clear
php artisan config:clear

echo "Storage:link..."
php artisan storage:link

# Set proper permissions
echo "Setting permissions..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Check if APP_KEY is not set and generate a new key
if ! grep -q "^APP_KEY=" .env || [ -z "$(grep '^APP_KEY=' .env | cut -d '=' -f2)" ]; then
    echo "Generating application key..."
    php artisan key:generate
else
    echo "Application key already set."
fi

# Run npm install and build
echo "Running npm install and build..."
npm install
npm run build

echo "Initialization complete!"

