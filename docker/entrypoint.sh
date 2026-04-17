#!/usr/bin/env sh
set -eu

APP_PATH="/app"

cd "$APP_PATH"

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

mkdir -p storage/app/public/backoffice/branding
mkdir -p storage/app/public/backoffice/avatar

if [ "${AUTO_STORAGE_LINK:-true}" = "true" ]; then
    desired_target="../storage/app/public"

    if [ -e public/storage ] && [ ! -L public/storage ]; then
        echo "public/storage exists and is not a symlink, skipping AUTO_STORAGE_LINK."
    else
        current_target="$(readlink public/storage 2>/dev/null || true)"

        if [ "$current_target" != "$desired_target" ]; then
            rm -f public/storage
            ln -s "$desired_target" public/storage
        fi
    fi
fi

if [ "${AUTO_CACHE_MANAGE:-false}" = "true" ]; then
    if [ "${AUTO_CACHE_CLEAR:-true}" = "true" ]; then
        php artisan optimize:clear --ansi || true
    fi

    if [ "${AUTO_CACHE_WARM:-true}" = "true" ]; then
        if [ "${CACHE_WARM_CONFIG:-true}" = "true" ]; then
            php artisan config:cache --ansi || true
        fi

        if [ "${CACHE_WARM_ROUTE:-true}" = "true" ]; then
            php artisan route:cache --ansi || true
        fi

        if [ "${CACHE_WARM_EVENTS:-true}" = "true" ]; then
            php artisan event:cache --ansi || true
        fi

        if [ "${CACHE_WARM_VIEW:-true}" = "true" ]; then
            php artisan view:cache --ansi || true
        fi
    fi
fi

exec "$@"
