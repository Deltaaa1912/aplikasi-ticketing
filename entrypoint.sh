#!/bin/sh
set -e

# Wait for database to be reachable (external DB)
if [ -n "$DB_HOST" ]; then
  echo "Waiting for database at $DB_HOST:$DB_PORT..."
  until nc -z "$DB_HOST" "$DB_PORT" 2>/dev/null; do
    echo "Database is unavailable - sleeping"
    sleep 2
  done
  echo "Database is available!"
fi

# Generate app key if not set
if [ -z "$APP_KEY" ]; then
  echo "Generating APP_KEY..."
  php artisan key:generate --ansi
fi

# Run migrations
echo "Running migrations..."
php artisan migrate --force --ansi

# Cache configurations
echo "Caching configurations..."
php artisan config:cache --ansi
php artisan route:cache --ansi
php artisan view:cache --ansi

# Fix permissions
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Start PHP-FPM
exec php-fpm
