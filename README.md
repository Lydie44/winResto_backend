# WinResto Backend

Backend API for the WinResto platform built with Laravel and Stancl Tenancy.

## Stack

- PHP 8.3+
- Laravel 13
- MySQL
- Stancl Tenancy v3
- Vite + Tailwind (assets)

## Prerequisites

- PHP 8.3 or newer
- Composer 2+
- Node.js 20+
- npm 10+
- MySQL 8+

## Quick Start

1. Install dependencies:

```bash
composer install
npm install
```

2. Prepare environment:

```bash
cp .env.example .env
php artisan key:generate
```

3. Configure DB values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=winresto
DB_USERNAME=root
DB_PASSWORD=
```

4. Run migrations:

```bash
php artisan migrate
```

5. Start local development:

```bash
composer run dev
```

This starts Laravel server, queue listener, logs stream and Vite.

## Useful Commands

```bash
php artisan test
php artisan route:list
php artisan migrate:status
composer run test
npm run build
```

## Routing Notes

- Central app home: `GET /` from `routes/web.php`
- Tenant demo endpoint: `GET /tenant-home` from `routes/tenant.php`
- `routes/tenant.php` is loaded through `App\\Providers\\TenancyServiceProvider`

Important: avoid defining the same path in both central and tenant route files unless you also scope by domain to prevent route conflicts.

## Multi-Tenancy Notes

- Tenant middleware used:
	- `InitializeTenancyByDomain`
	- `PreventAccessFromCentralDomains`
- Tenancy provider is registered in `bootstrap/providers.php`.

## Project Structure (key folders)

- `app/Models/Central` central-context models
- `app/Models/Tenant` tenant-context models
- `database/migrations` schema migrations
- `routes/web.php` central web routes
- `routes/api.php` central API routes
- `routes/tenant.php` tenant routes

## Team Workflow

1. Create feature branch from `main`.
2. Keep migrations backward-safe when possible.
3. Run `php artisan test` before each PR.
4. Include route or DB changes in PR description.

## Known Local Warning

If you see `Failed loading C:\\php\\ext\\php_xdebug.dll`, it is a local PHP extension setup issue and does not block app runtime. Disable xdebug in local php.ini or fix extension path.

## Next Improvements

- Add real API endpoint documentation (OpenAPI or Postman)
- Add CI pipeline with test + lint checks
- Add seeders for faster onboarding and demo data
