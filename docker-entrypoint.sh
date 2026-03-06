#!/bin/bash

# Exit immediately if a command exits with a non-zero status
set -e

# Run migrations
php artisan migrate --force

# Create storage link if it doesn't exist
php artisan storage:link || true

# Cache configuration, routes, and views for performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Generate Swagger documentation if needed
php artisan l5-swagger:generate

# Start Apache in the foreground
exec apache2-foreground
