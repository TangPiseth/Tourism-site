# Cambodia Travel Platform

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Vite](https://img.shields.io/badge/Vite-6.x-646CFF?logo=vite&logoColor=white)](https://vitejs.dev/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A Laravel-based tourism web app for discovering Cambodian destinations by province, browsing attractions and accommodations, and managing content through an admin panel.

## Why This Project

- Organized tourism browsing by province
- Authenticated user experience with profile management
- Admin-focused CRUD workflows for tourism data
- Seeded development data for fast onboarding

## Core Capabilities

- Public pages: welcome, about, contact
- Authenticated content browsing:
  - Provinces
  - Attractions
  - Accommodations
- Admin dashboard with resource management:
  - Provinces
  - Attractions
  - Accommodations
  - Users
  - Reviews

## Stack

- Backend: Laravel 12, PHP 8.2+
- Frontend: Blade, Vite, Tailwind CSS, Bootstrap, Sass
- Auth: Laravel Breeze
- Database: MySQL (or other Laravel-supported SQL database)

## Quick Start

1. Clone and enter project

```bash
git clone <your-repo-url>
cd tourism-site
```

2. Install dependencies

```bash
composer install
npm install
```

3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

4. Set database in `.env` and migrate

```bash
php artisan migrate --seed
```

5. Run app

```bash
php artisan serve
npm run dev
```

Open: `http://127.0.0.1:8000`

## Optional: Single Command Dev Run

```bash
composer run dev
```

Note for Windows: `php artisan pail` uses `pcntl` and may fail. This does not block the app server or Vite.

## Secure Admin Seeder

The admin account is seeded without hardcoded public credentials.

- `SEED_ADMIN_EMAIL` (default: `admin@example.com`)
- `SEED_ADMIN_PASSWORD` (default: auto-generated random value)

If not provided, a random password is generated and printed during seeding. Store it safely.

Example `.env` overrides before running `migrate --seed`:

```env
SEED_ADMIN_EMAIL=admin@yourdomain.com
SEED_ADMIN_PASSWORD=ChangeThisToAStrongPassword
```

## Security Checklist Before Going Public

- Do not commit `.env` (already ignored)
- Rotate credentials if `.env` was ever exposed
- Keep `APP_DEBUG=false` in production
- Use HTTPS and secure database credentials
- Restrict admin account access and enforce strong passwords

## Routes Snapshot

- `/` landing page
- `/home` authenticated home
- `/provinces`, `/attractions`, `/accommodations` authenticated browsing
- `/admin/*` admin resources
- `/about`, `/contact` static pages

## Testing

```bash
php artisan test
```

## Project Layout

- `app/Models` domain entities
- `app/Http/Controllers` web and admin controllers
- `database/migrations` schema changes
- `database/seeders` initial/sample data
- `resources/views` Blade templates
- `routes/web.php` route definitions

## License

MIT
