# Laravel Project Deployment

This guide describes how to deploy the Laravel project using a simple set of commands.

## 🛠️ Deployment Steps Here

Run the following commands on your server from the Laravel project root directory:

```bash
# Pull latest code from the staging branch
git pull origin staging

# Install/update Composer dependencies
composer install --no-interaction --prefer-dist --optimize-autoloader

# Run database migrations
php artisan migrate --force

# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Clear All
php artisan optimize:clear
