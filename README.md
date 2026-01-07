# Hotel Management System (Laravel)

This repository contains a scaffold for a Hotel Management System built for Laravel with MySQL.

Quick start (recommended):

1. Create a fresh Laravel app in this folder (if you haven't already):

```bash
composer create-project --prefer-dist laravel/laravel .
```

2. Copy the files from this scaffold into your Laravel app (they are already placed for convenience).

3. Build and run services with Docker Compose (MySQL + PHP + Nginx):

```bash
docker compose up -d --build
```

4. Install composer dependencies (if needed):

```bash
docker compose exec app composer install
```

5. Copy the example env and set the DB host to `db`:

```bash
cp .env.example .env
```

6. Run migrations and seeders:

```bash
docker compose exec app php artisan migrate --seed
```

7. Visit the app at http://localhost:8080

Files added by this scaffold:
- `docker-compose.yml`, `docker/php/Dockerfile`, `docker/nginx/default.conf`
- `app/Models` (Room, Customer, Booking)
- `app/Http/Controllers` (RoomController, CustomerController, BookingController)
- `database/migrations` (rooms, customers, bookings)
- `database/seeders` (seed sample data)
- `routes/web.php` (basic routes)
- `resources/views` (Blade views)

Notes:
- This is a scaffold/starting point. You still need to create a full Laravel install (step 1) or run `composer install` to fetch framework files.
- After installing Laravel, ensure file permissions and `.env` are configured correctly.
