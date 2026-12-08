#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")"
[ -f .env ] || cp .env.example .env
composer install
if ! grep -q '^APP_KEY=base64:' .env; then php artisan key:generate; fi
php artisan config:clear
php artisan migrate --force
if [ ! -e public/storage ] && [ ! -L public/storage ]; then php artisan storage:link; fi
printf '\nГотово: php artisan serve --port=8002\n'
