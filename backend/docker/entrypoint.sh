#!/bin/sh
# Prepares a fresh clone on first start, then runs the given command.
set -e

[ -f vendor/autoload.php ] || composer install --no-interaction --prefer-dist
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64:' .env || php artisan key:generate --force

php artisan migrate --force

exec "$@"
