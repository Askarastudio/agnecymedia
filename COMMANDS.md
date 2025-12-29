# 🚀 Command Shortcuts - INSIA Media ERP

Quick reference for commonly used commands during development and deployment.

## 📋 Table of Contents

1. [Setup & Installation](#setup--installation)
2. [Development](#development)
3. [Database](#database)
4. [Cache & Optimization](#cache--optimization)
5. [Testing](#testing)
6. [Production](#production)
7. [Maintenance](#maintenance)
8. [Troubleshooting](#troubleshooting)

---

## Setup & Installation

### Initial Setup
```bash
# Clone repository
git clone <repository-url> insiamedia-erp
cd insiamedia-erp

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate --seed
php artisan storage:link

# Build frontend
npm run dev
```

### Quick Start (All-in-One)
```bash
composer install && npm install && cp .env.example .env && php artisan key:generate && php artisan migrate --seed && php artisan storage:link && npm run dev
```

---

## Development

### Run Development Server
```bash
# Backend (Terminal 1)
php artisan serve
# Access: http://localhost:8000

# Frontend (Terminal 2)
npm run dev
```

### Hot Reload Development
```bash
# One command for both
php artisan serve & npm run dev
```

### Code Quality
```bash
# Fix code style (Laravel Pint)
./vendor/bin/pint

# Check code style
./vendor/bin/pint --test

# Static analysis (if installed)
./vendor/bin/phpstan analyse
```

---

## Database

### Migrations
```bash
# Run migrations
php artisan migrate

# Run migrations with seeding
php artisan migrate --seed

# Fresh migration (drop all tables and re-run)
php artisan migrate:fresh --seed

# Rollback last migration
php artisan migrate:rollback

# Rollback all migrations
php artisan migrate:reset

# Check migration status
php artisan migrate:status
```

### Seeders
```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=UserSeeder

# Fresh with specific seeder
php artisan migrate:fresh --seed --seeder=UserSeeder
```

### Database Backup
```bash
# Manual backup
mysqldump -u root -p insiamedia_erp > backup_$(date +%Y%m%d_%H%M%S).sql

# Restore from backup
mysql -u root -p insiamedia_erp < backup_20240115_120000.sql
```

---

## Cache & Optimization

### Clear Cache
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# One-liner to clear all
php artisan cache:clear && php artisan config:clear && php artisan route:clear && php artisan view:clear
```

### Optimization for Production
```bash
# Cache everything
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# One-liner for production optimization
php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan optimize
```

### Clear Compiled Files
```bash
# Clear compiled class
php artisan clear-compiled

# Rebuild autoload
composer dump-autoload
```

---

## Testing

### Run Tests
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/EmployeeControllerTest.php

# Run tests with coverage
php artisan test --coverage

# Run tests in parallel
php artisan test --parallel
```

### Database Testing
```bash
# Create test database
php artisan migrate --env=testing

# Run tests with specific database
php artisan test --env=testing
```

---

## Production

### Deployment
```bash
# Pull latest code
git pull origin main

# Update dependencies
composer install --optimize-autoloader --no-dev
npm ci && npm run build

# Run migrations
php artisan migrate --force

# Clear and cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Restart services
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

### One-Command Deploy
```bash
git pull origin main && \
composer install --optimize-autoloader --no-dev && \
npm ci && npm run build && \
php artisan migrate --force && \
php artisan config:cache && \
php artisan route:cache && \
php artisan view:cache && \
php artisan optimize && \
sudo systemctl restart php8.2-fpm && \
sudo systemctl restart nginx
```

### Build Assets for Production
```bash
# Build optimized assets
npm run build

# Check build output
ls -lh public/build
```

---

## Maintenance

### Maintenance Mode
```bash
# Enable maintenance mode
php artisan down

# Enable with secret bypass token
php artisan down --secret="maintenance-bypass-token"
# Access: https://erp.insiamedia.com/maintenance-bypass-token

# Enable with custom message
php artisan down --message="System maintenance in progress"

# Disable maintenance mode
php artisan up
```

### Queue Management
```bash
# Run queue worker
php artisan queue:work

# Run queue worker with specific queue
php artisan queue:work --queue=high,default

# Restart queue workers
php artisan queue:restart

# Clear all failed jobs
php artisan queue:flush

# View failed jobs
php artisan queue:failed
```

### Logs
```bash
# View Laravel log (real-time)
tail -f storage/logs/laravel.log

# View last 100 lines
tail -n 100 storage/logs/laravel.log

# Clear logs
> storage/logs/laravel.log
```

---

## Troubleshooting

### Permission Issues
```bash
# Fix storage permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# If running as different user
sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Composer Issues
```bash
# Clear composer cache
composer clear-cache

# Update composer
composer self-update

# Reinstall dependencies
rm -rf vendor
composer install
```

### NPM Issues
```bash
# Clear npm cache
npm cache clean --force

# Remove node_modules and reinstall
rm -rf node_modules package-lock.json
npm install
```

### Database Connection Issues
```bash
# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check database configuration
php artisan config:show database
```

### Session Issues
```bash
# Clear sessions
php artisan session:clear

# Recreate sessions table
php artisan session:table
php artisan migrate
```

---

## Quick Helpers

### Artisan Shortcuts
```bash
# List all routes
php artisan route:list

# List routes with specific name/method
php artisan route:list --name=employees
php artisan route:list --method=GET

# Generate IDE helper (if installed)
php artisan ide-helper:generate
php artisan ide-helper:models

# Create new files
php artisan make:controller ExampleController
php artisan make:model Example
php artisan make:migration create_examples_table
php artisan make:seeder ExampleSeeder
php artisan make:request ExampleRequest
```

### Tinker (Interactive Shell)
```bash
# Start Tinker
php artisan tinker

# Example commands in Tinker
>>> User::count()
>>> Employee::where('status', 'active')->get()
>>> $user = User::find(1)
>>> $user->roles
```

### Git Helpers
```bash
# Check status
git status

# Quick commit
git add .
git commit -m "feat: add new feature"
git push origin develop

# Create feature branch
git checkout -b feature/new-feature
```

---

## Environment-Specific Commands

### Development
```bash
# Run with debugging
APP_DEBUG=true php artisan serve

# Watch for file changes
npm run dev
```

### Staging
```bash
# Deploy to staging
git push staging main
ssh staging "cd /var/www/insiamedia-erp && ./deploy.sh"
```

### Production
```bash
# Deploy to production
git push production main
ssh production "cd /var/www/insiamedia-erp && ./deploy.sh"

# Check production logs
ssh production "tail -f /var/www/insiamedia-erp/storage/logs/laravel.log"
```

---

## Daily Development Workflow

### Morning Setup
```bash
# Pull latest changes
git pull origin develop

# Update dependencies (if needed)
composer install
npm install

# Run migrations (if any)
php artisan migrate

# Start dev servers
php artisan serve & npm run dev
```

### Before Commit
```bash
# Check code style
./vendor/bin/pint --test

# Run tests
php artisan test

# Clear caches
php artisan cache:clear
php artisan config:clear
```

### End of Day
```bash
# Commit changes
git add .
git commit -m "feat: description of what you did"
git push origin feature/your-branch
```

---

## Useful Aliases (Optional)

Add to your `.bashrc` or `.zshrc`:

```bash
# Laravel aliases
alias pa="php artisan"
alias pas="php artisan serve"
alias pam="php artisan migrate"
alias pamf="php artisan migrate:fresh --seed"
alias pac="php artisan cache:clear"
alias pat="php artisan test"

# Composer aliases
alias ci="composer install"
alias cu="composer update"
alias cda="composer dump-autoload"

# NPM aliases
alias ni="npm install"
alias nd="npm run dev"
alias nb="npm run build"

# Git aliases
alias gs="git status"
alias ga="git add ."
alias gc="git commit -m"
alias gp="git push"
alias gl="git log --oneline -10"
```

---

## Performance Monitoring

```bash
# Check PHP-FPM status
sudo systemctl status php8.2-fpm

# Check Nginx status
sudo systemctl status nginx

# Check MySQL status
sudo systemctl status mysql

# Monitor system resources
htop
```

---

## Security Commands

```bash
# Check for security advisories
composer audit
npm audit

# Update dependencies with security patches
composer update --with-all-dependencies
npm audit fix

# Generate new APP_KEY (caution: invalidates sessions)
php artisan key:generate
```

---

**Pro Tip:** Create a `Makefile` in your project root with these commands for even faster access!

Example `Makefile`:
```makefile
.PHONY: install dev test deploy

install:
	composer install && npm install && php artisan migrate --seed

dev:
	php artisan serve & npm run dev

test:
	php artisan test

deploy:
	git pull && composer install --no-dev && npm ci && npm run build && php artisan migrate --force && php artisan optimize
```

Then run:
```bash
make install
make dev
make test
make deploy
```

---

**Happy Coding! 🚀**
