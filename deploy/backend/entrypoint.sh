#!/bin/sh
set -e

cd /var/www

# Never serve stale Vite dev-server assets in production.
rm -f public/hot

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=' .env; then
    printf '\nAPP_KEY=\n' >> .env
fi

if ! grep -qE '^APP_KEY=base64:.+' .env; then
    php artisan key:generate --force
fi

mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

exec php-fpm
