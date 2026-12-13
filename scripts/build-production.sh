#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

php_version="$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;' )"
php_major="$(php -r 'echo PHP_MAJOR_VERSION;' )"
php_minor="$(php -r 'echo PHP_MINOR_VERSION;' )"

if (( php_major < 8 || (php_major == 8 && php_minor < 2) )); then
    echo "Production build requires PHP 8.2 or newer. Current: PHP ${php_version}" >&2
    exit 1
fi

composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --optimize-autoloader

npm ci
npm run build

php artisan optimize

if [[ "${DEPLOY_MIGRATE:-0}" == "1" ]]; then
    php artisan migrate --force
fi

echo "Production build completed successfully."
