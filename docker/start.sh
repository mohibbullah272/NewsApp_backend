#!/usr/bin/env sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
  php artisan key:generate --force
fi

php artisan storage:link || true
php artisan migrate --force

php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
