#!/bin/sh
set -e

php artisan migrate --force
# Cached at start, not at build, because config comes from runtime env vars.
php artisan optimize

exec "$@"
