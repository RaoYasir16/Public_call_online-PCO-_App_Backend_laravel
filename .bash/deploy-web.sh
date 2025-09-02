#!/bin/bash

# Get the directory where this script is located
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(dirname "$SCRIPT_DIR")"

# Base directory for logs
LOG_BASE_DIR="${PROJECT_DIR}/storage/logs/deployments"

# Create timestamp for log file
TIMESTAMP=$(date '+%Y-%m-%d_%H-%M-%S')
LOG_FILENAME="${TIMESTAMP}-deploy.log"
LOG_FILE="${LOG_BASE_DIR}/${LOG_FILENAME}"

# Function to log messages
log_message() {
    local message="$1"
    local timestamp=$(date '+%Y-%m-%d %H:%M:%S')
    echo "[${timestamp}] deploy.INFO: ${message}" | tee -a "$LOG_FILE"
}

# Create deployments log directory if it doesn't exist
mkdir -p "$LOG_BASE_DIR" || {
    echo "ERROR: Could not create log directory $LOG_BASE_DIR"
    exit 1
}

# Check if project directory exists
if [ ! -d "$PROJECT_DIR" ]; then
    echo "ERROR: Project directory $PROJECT_DIR does not exist" | tee -a "$LOG_FILE"
    exit 1
fi

# Start deployment
log_message "========== Starting deployment =========="
log_message "Log file: $LOG_FILE"
log_message "Timestamp: $TIMESTAMP"
log_message "Project directory: $PROJECT_DIR"

# 1. Navigate to project
cd "$PROJECT_DIR" || {
    log_message "FAILED: Could not change directory to $PROJECT_DIR"
    exit 1
}

log_message "Current directory: $(pwd)"
log_message "Git status: $(git status --short | head -5)"

# 2. Git pull
log_message "Running: git pull origin master"
if git pull origin master >> "$LOG_FILE" 2>&1; then
    log_message "Git pull successful"
    GIT_EXIT_CODE=0
    log_message "Latest commit: $(git log --oneline -1)"
else
    log_message "Git pull failed with exit code $?"
    GIT_EXIT_CODE=1
fi

# 3. Composer install
log_message "Running: composer install"
if composer install --ignore-platform-reqs --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader >> "$LOG_FILE" 2>&1; then
    log_message "Composer install successful"
    COMPOSER_EXIT_CODE=0
else
    log_message "Composer install failed with exit code $?"
    COMPOSER_EXIT_CODE=1
fi

# 4. Database migrations
log_message "Running: php artisan migrate --force"
if php artisan migrate --force >> "$LOG_FILE" 2>&1; then
    log_message "Migrations successful"
    MIGRATE_EXIT_CODE=0
else
    log_message "Migrations failed with exit code $?"
    MIGRATE_EXIT_CODE=1
fi

# 5. Optimization commands
log_message "Running optimization sequence"
{
    php artisan optimize:clear
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan optimize
} >> "$LOG_FILE" 2>&1

OPTIMIZE_EXIT_CODE=$?
if [ $OPTIMIZE_EXIT_CODE -eq 0 ]; then
    log_message "Optimization successful"
else
    log_message "Optimization failed with exit code $OPTIMIZE_EXIT_CODE"
fi

# 6. Clean up old log files (keep last 30 days)
log_message "Cleaning up old deployment logs (keeping last 30 days)"
find "$LOG_BASE_DIR" -name "*.log" -type f -mtime +30 -delete >> "$LOG_FILE" 2>&1

# Summary
log_message "========== Deployment Summary =========="
log_message "Git pull: $( [ $GIT_EXIT_CODE -eq 0 ] && echo 'SUCCESS' || echo 'FAILED' )"
log_message "Composer: $( [ $COMPOSER_EXIT_CODE -eq 0 ] && echo 'SUCCESS' || echo 'FAILED' )"
log_message "Migrations: $( [ $MIGRATE_EXIT_CODE -eq 0 ] && echo 'SUCCESS' || echo 'FAILED' )"
log_message "Optimization: $( [ $OPTIMIZE_EXIT_CODE -eq 0 ] && echo 'SUCCESS' || echo 'FAILED' )"
log_message "Log file: $LOG_FILE"
log_message "========== Deployment completed =========="

# Also log to main laravel.log for quick reference
MAIN_LOG="${PROJECT_DIR}/storage/logs/laravel.log"
if [ -w "$MAIN_LOG" ]; then
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] deploy.INFO: Deployment completed. Log: $LOG_FILENAME" >> "$MAIN_LOG"
fi

# Exit with error if any critical step failed
if [ $GIT_EXIT_CODE -ne 0 ] || [ $COMPOSER_EXIT_CODE -ne 0 ] || [ $MIGRATE_EXIT_CODE -ne 0 ]; then
    log_message "DEPLOYMENT FAILED - Critical errors occurred"
    exit 1
else
    log_message "DEPLOYMENT SUCCESSFUL"
    exit 0
fi
