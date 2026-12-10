#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"

# Bind Apache to Render's dynamic PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage and cache directories exist with proper permissions
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Ensure storage symlink exists
rm -rf public/storage
php artisan storage:link || true

# Cache Laravel config, routes, and views using runtime env vars
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations and optional initial seeding against MySQL
if [ -n "${DB_HOST:-}" ]; then
    php artisan migrate --force

    if [ "${SEED_DATABASE:-false}" = "true" ]; then
        USER_COUNT=$(php -r "
            require 'vendor/autoload.php';
            \$app = require 'bootstrap/app.php';
            \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
            echo \App\Models\User::count();
        " 2>/dev/null || echo "1")
        if [ "$USER_COUNT" = "0" ]; then
            php artisan db:seed --force
        fi
    fi
fi

exec apache2-foreground
