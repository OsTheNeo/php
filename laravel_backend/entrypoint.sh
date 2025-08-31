#!/usr/bin/env bash
set -e

cd /var/www

if [ ! -f artisan ]; then
  echo "ERROR: artisan not found in /var/www"
  ls -la
  exit 1
fi

# Ensure .env exists
if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
fi

# Generate app key if missing
if [ -f .env ] && ! grep -q "^APP_KEY=" .env; then
  php artisan key:generate --force || true
fi

# Wait for DB if configured
if [ -n "$DB_HOST" ]; then
  echo "Waiting for DB $DB_HOST:${DB_PORT:-5432}..."
  until php -r "try{new PDO('pgsql:host='.getenv('DB_HOST').';port='.(getenv('DB_PORT')?:'5432').';dbname='.getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);}catch(Exception \$e){exit(1);}"; do
    sleep 2
  done
fi

# Run migrations safely
php artisan migrate --force || true

exec "$@"
