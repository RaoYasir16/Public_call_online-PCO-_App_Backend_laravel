#!/bin/sh

cd /home/publicc1/public_html/


git pull origin master

composer install --ignore-platform-reqs --no-dev --no-interaction --prefer-dist --optimize-autoloader

php artisan migrate --force

php artisan optimize:clear

php artisan config:cache

php artisan route:cache

php artisan view:cache

php artisan optimize
