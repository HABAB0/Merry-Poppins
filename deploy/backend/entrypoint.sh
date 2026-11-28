#!/bin/sh
set -e

cd /var/www

# Never serve stale Vite dev-server assets from a production container.
rm -f public/hot

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=' .env; then
    printf '\nAPP_KEY=\n' >> .env
fi

if ! grep -q '^APP_KEY=base64:.+' .env; then
    php artisan key:generate --force
fi

mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

# MySQL can accept connections later than the container starts.
attempt=1
until php artisan migrate --force --no-interaction; do
    if [ "$attempt" -ge 30 ]; then
        echo "Database is still unavailable after 30 attempts, exiting."
        exit 1
    fi
    attempt=$((attempt + 1))
    sleep 2
done

exec php-fpm
