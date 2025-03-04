#!/bin/sh

cd /home/publicc1/public_html/


git pull origin master

composer install --ignore-platform-reqs

php artisan migrate --force

php artisan optimze:clear
