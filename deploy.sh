#!/bin/bash

# Laravel Production Deployment Script
echo "Starting production deployment..."

# Install production dependencies
composer install --no-dev --optimize-autoloader --no-interaction

# Generate optimized autoloader
composer dump-autoload --optimize --no-dev

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Run migrations
php artisan migrate --force --no-interaction

# Create storage link
php artisan storage:link

# Optimize for production
php artisan optimize

# Set secure permissions
find storage -type f -exec chmod 644 {} \;
find storage -type d -exec chmod 755 {} \;
find bootstrap/cache -type f -exec chmod 644 {} \;
find bootstrap/cache -type d -exec chmod 755 {} \;
chmod 644 .env

echo "Production deployment completed!"