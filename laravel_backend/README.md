# Senior Promotion Project – PHP + Laravel Rewrite

This directory contains a minimal **Laravel 11** implementation of the original Java + Spring assignment.

## Key Points

* **Endpoint parity** – `/api/orders?startDate=YYYY-MM-DD&endDate=YYYY-MM-DD` returns the same aggregated order view that the Spring `/orders` endpoint produced.
* **Database schema** – migrations replicate the original Flyway SQL. Simply run `php artisan migrate`.
* **Performance tests, Docker, JMeter & Git history** – remain **untouched** in the root project (`../`).

## Getting Started (local)

```bash
# 1. Install dependencies
composer install

# 2. Configure your database
cp .env.example .env
# edit DB_* vars if needed
php artisan key:generate

# 3. Create schema & seed (optional)
php artisan migrate
# php artisan tinker --execute "\SombrAInc\Database\Seeders\DatabaseSeeder::run();"

# 4. Serve
php artisan serve
# GET http://127.0.0.1:8000/api/orders?startDate=2025-01-01&endDate=2025-01-31
```

> **Note**: If you need the random‑data population PL/pgSQL function from the original project, you can copy‑paste it into a new Laravel migration or call it directly – the query layer is unchanged.

