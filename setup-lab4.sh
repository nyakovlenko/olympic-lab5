#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")"
[ -f .env ] || cp .env.example .env
composer install
# Install official Breeze package; reuse its login controller and request without overwriting Bootstrap views or routes.
composer require laravel/breeze --dev
BREEZE=vendor/laravel/breeze/stubs/default/app/Http
mkdir -p app/Http/Requests/Auth
cp "$BREEZE/Requests/Auth/LoginRequest.php" app/Http/Requests/Auth/LoginRequest.php
cp "$BREEZE/Controllers/Auth/AuthenticatedSessionController.php" app/Http/Controllers/Auth/AuthenticatedSessionController.php
# Keep the existing key on subsequent runs.
if ! grep -q '^APP_KEY=base64:' .env; then php artisan key:generate; fi
php artisan migrate
php artisan db:seed --class=Lab4Seeder
php artisan tinker --execute='\App\Models\User::where("email", "admin@example.test")->firstOrFail()->forceFill(["is_admin" => true])->save();'
if [ ! -e public/storage ] && [ ! -L public/storage ]; then php artisan storage:link; fi
php artisan route:list --except-vendor
printf '\nReady: php artisan serve\n'
