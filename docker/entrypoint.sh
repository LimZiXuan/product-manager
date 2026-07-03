#!/bin/sh
set -e

if [ ! -f "vendor/autoload.php" ]; then
    echo "Vendor directory missing, run composer install." >&2
    exit 1
fi

if [ -z "$(php artisan --version 2>/dev/null)" ]; then
    echo "Unable to bootstrap Laravel." >&2
    exit 1
fi

if [ ! -f ".env" ]; then
    cp .env.example .env
fi

if ! grep -q "^APP_KEY=base64" .env 2>/dev/null; then
    php artisan key:generate --force
fi

echo "Waiting for database at ${DB_HOST:-mysql}:${DB_PORT:-3306}..."
until php artisan db:show > /dev/null 2>&1; do
    sleep 2
done

php artisan migrate --force
php artisan storage:link || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
