#!/bin/sh
set -e

if [ ! -f "/var/www/html/.env" ]; then
  cp /var/www/html/.env.example /var/www/html/.env
fi

php artisan key:generate --force --quiet

if [ -n "$DB_HOST" ] && [ -n "$DB_USERNAME" ] && [ -n "$DB_PASSWORD" ]; then
  echo "Waiting for database $DB_HOST..."
  until mysqladmin ping -h "$DB_HOST" -u "$DB_USERNAME" --password="$DB_PASSWORD" --silent; do
    sleep 2
  done
fi

php artisan cache:clear
php artisan config:clear
php artisan route:clear

if [ "${APP_ENV}" != "production" ]; then
  php artisan migrate --force --seed --no-interaction || true
fi

exec "$@"
