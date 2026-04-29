# 02 — Project Setup Commands

## Create Project
```bash
composer create-project laravel/laravel regenerative-agency
cd regenerative-agency
cp .env.example .env
php artisan key:generate
```

## Configure Database
Update `.env`:
```env
APP_NAME="Ian Design Agency"
APP_URL=http://regenerative-agency.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=regenerative_agency
DB_USERNAME=root
DB_PASSWORD=
```

Then:
```bash
php artisan migrate
```

## Install Filament
```bash
composer require filament/filament
php artisan filament:install --panels
php artisan make:filament-user
```

## Frontend
```bash
npm install
npm run dev
```

## Storage
```bash
php artisan storage:link
```

## Queue
```bash
php artisan queue:table
php artisan migrate
php artisan queue:work
```

`.env`:
```env
QUEUE_CONNECTION=database
```

## Recommended Folders
```bash
mkdir -p app/Actions app/Services
mkdir -p resources/views/{pages,services,packages,products,case-studies,blog,components/site}
mkdir -p docs
```

## Git
```bash
git init
git add .
git commit -m "chore: initial Laravel project setup"
git branch -M main
git checkout -b develop
```

## Production Optimization
```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
