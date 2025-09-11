#!/bin/bash

# Install netcat for health checks
apt-get update && apt-get install -y netcat-traditional

# Wait for MySQL to be ready
echo "Waiting for MySQL to be ready..."
while ! nc -z exam_system_mysql 3306; do
  sleep 2
  echo "Still waiting for MySQL..."
done

echo "MySQL is ready!"

# Change to Laravel directory
cd /var/www

# Install dependencies if vendor doesn't exist
if [ ! -d "vendor" ]; then
    echo "Installing Composer dependencies..."
    composer install --optimize-autoloader --no-dev
fi

# Generate app key if not set
if grep -q "APP_KEY=$" .env || grep -q "APP_KEY=base64:$" .env; then
    echo "Generating application key..."
    php artisan key:generate
fi

# Cache configuration
echo "Caching configuration..."
php artisan config:cache

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Seed database
echo "Seeding database..."
php artisan db:seed --force

# Set proper permissions
chown -R www-data:www-data /var/www
chmod -R 755 /var/www/storage
chmod -R 755 /var/www/bootstrap/cache

# Start Laravel development server
echo "Starting Laravel server on port 8000..."
exec php artisan serve --host=0.0.0.0 --port=8000