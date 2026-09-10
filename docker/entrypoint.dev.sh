#!/bin/sh
set -e

git config --global --add safe.directory /var/www/html

if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist
fi

exec "$@"
