#!/bin/sh

# Path to Laravel log file
LOG_FILE="/home/publicc1/public_html/storage/logs/laravel.log"

# Function to log messages in Laravel format
log_to_laravel() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] deploy.INFO: $1" >> "$LOG_FILE"
}

# Start deployment
log_to_laravel "========== Starting deployment =========="

# 1. Navigate to project
cd /home/publicc1/public_html/ || {
    log_to_laravel "FAILED: Could not change directory"
    exit 1
}

# 2. Git pull
log_to_laravel "Running: git pull origin master"
git pull origin master >> "$LOG_FILE" 2>&1
GIT_EXIT_CODE=$?
[ $GIT_EXIT_CODE -eq 0 ] && log_to_laravel "Git pull successful" || log_to_laravel "Git pull failed"

# 3. Composer install
log_to_laravel "Running: composer install"
composer install --ignore-platform-reqs --no-dev --no-interaction --prefer-dist --optimize-autoloader >> "$LOG_FILE" 2>&1
COMPOSER_EXIT_CODE=$?
[ $COMPOSER_EXIT_CODE -eq 0 ] && log_to_laravel "Composer install successful" || log_to_laravel "Composer install failed"

# 4. Database migrations
log_to_laravel "Running: php artisan migrate --force"
php artisan migrate --force >> "$LOG_FILE" 2>&1
MIGRATE_EXIT_CODE=$?
[ $MIGRATE_EXIT_CODE -eq 0 ] && log_to_laravel "Migrations successful" || log_to_laravel "Migrations failed"

# 5. Optimization commands
log_to_laravel "Running optimization sequence"
{
    php artisan optimize:clear
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan optimize
} >> "$LOG_FILE" 2>&1

log_to_laravel "========== Deployment completed =========="
