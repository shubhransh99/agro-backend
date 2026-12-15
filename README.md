# Agro Pharma Backend

Laravel and Filament backend for the Agro Pharma OEM platform. This application serves two interfaces from one codebase:

- A versioned JSON API for the public website and future integrations.
- A Filament administration panel for managing content, products, inquiries, and other business modules.

The domain modules are still being planned. See `.agents/project_status.md` for current progress and `.agents/crude_modules.md` for draft module ideas.

## Technology

- PHP 8.4
- Laravel 13
- Filament 5
- MySQL or MariaDB
- Laravel API Resources
- Vite and Tailwind CSS

SQLite is not part of the development, testing, or production baseline.

## Requirements

- PHP 8.4 with the extensions required by Laravel, including `pdo_mysql`, `intl`, and `zip`
- Composer
- MySQL 8+ or a compatible MariaDB release
- Node.js and npm

## Local setup

1. Install dependencies and create the environment file:

   ```bash
   composer install
   cp .env.example .env
   npm install
   ```

2. Create a MySQL or MariaDB database. The example environment expects `agro_backend`:

   ```sql
   CREATE DATABASE agro_backend CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Update the `DB_*` values in `.env`, then initialize the application:

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   npm run build
   ```

4. To create or update the initial Filament administrator, temporarily set these values in `.env`:

   ```dotenv
   ADMIN_NAME="Agro Pharma Admin"
   ADMIN_EMAIL=admin@agro.com
   ADMIN_PASSWORD=choose-a-strong-password
   ```

   Then run:

   ```bash
   php artisan db:seed
   ```

   Remove `ADMIN_PASSWORD` from `.env` after seeding if repeated seeding should not reset the account. Never commit real credentials.

5. Start the application in your terminal:

   ```bash
   php artisan serve
   ```

The Filament panel is available at `http://localhost:8000/admin`.

## Recovering the admin password

Do **not** empty the users table or run `migrate:fresh` just because an administrator password was forgotten. Reset only the existing account with the interactive command:

```bash
php artisan admin:reset-password
```

The command defaults to `admin@agro.com`. To reset another account:

```bash
php artisan admin:reset-password user@example.com
```

The password prompt is hidden and requires at least 12 characters.

## API access and security

The Next.js frontend must call Laravel only from server components, server actions, or route handlers. Browser code must not call Laravel directly or receive the shared API key.

Generate a strong key:

```bash
php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
```

Set it in Laravel's `.env`:

```dotenv
API_KEY_HEADER=X-API-Key
API_KEYS=generated-key
```

`API_KEYS` accepts comma-separated values so a new key can be introduced before removing an old key during rotation.

Set the same value in the Next.js server environment without a `NEXT_PUBLIC_` prefix:

```dotenv
AGRO_BACKEND_URL=https://backend.example.com
AGRO_BACKEND_API_KEY=generated-key
```

A server-only Next.js request can then attach the key:

```ts
const response = await fetch(`${process.env.AGRO_BACKEND_URL}/api/v1/products`, {
  headers: {
    Accept: 'application/json',
    'X-API-Key': process.env.AGRO_BACKEND_API_KEY!,
  },
});
```

All `/api/v1` routes fail closed when no server key is configured and return HTTP 401 for a missing or invalid key. Laravel's `/up` infrastructure health endpoint remains outside API-key middleware.

The access policy is:

- Public website content needs no end-user login but is fetched through the authenticated Next.js server boundary.
- Public form submissions use the same server key plus Form Request validation, rate limiting, and CAPTCHA or Turnstile where appropriate.
- Filament continues to use session authentication at `/admin`.
- Future customer, distributor, or mobile APIs can add Laravel Sanctum bearer tokens separately.
- The shared key is an access boundary, not a replacement for HTTPS, throttling, bot protection, or network restrictions.

All API routes are versioned under `/api/v1` and split into module files under `routes/api/`.

Current system endpoint:

```text
GET /api/v1/status
```

Successful resource responses use this envelope:

```json
{
  "data": {},
  "success": true,
  "message": null
}
```

Errors are rendered globally by `bootstrap/app.php`:

```json
{
  "success": false,
  "message": "Error summary",
  "errors": null
}
```

Expected error statuses include 401, 403, 404, 422, and 500. Production responses hide internal exception details.

## Architecture

```text
app/Http/Controllers/Api/   Thin module-specific API controllers
app/Http/Resources/         JSON response resources and envelope metadata
app/Models/                 Eloquent domain models
app/Services/               Business logic and database workflows
app/Filament/               Admin resources, pages, and widgets
routes/api.php               API version and section registration
routes/api/                  Module-specific API routes
```

Controllers should delegate validation to Form Requests, output to API Resources, and business/database workflows to focused service classes.

## Testing

Tests use a separate MySQL database named `agro_backend_test` by default. Create it before running database-dependent tests:

```sql
CREATE DATABASE agro_backend_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Adjust the test database values in `phpunit.xml` for your local environment, then run:

```bash
php artisan test
```

Never point automated tests at the shared development or production database.

## Code quality

Format PHP code with:

```bash
./vendor/bin/pint
```

PHP files do not require `declare(strict_types=1);`. Use practical parameter and return type hints where they improve clarity.

## Development workflow

Repository-specific development rules are in `.agents/AGENTS.md`.

Before implementing a domain module:

1. Read `.agents/project_status.md`.
2. Review the relevant draft in `.agents/crude_modules.md`.
3. Agree on the module schema and behavior before writing code.
4. Update the progress tracker and relevant documentation when implementation or setup changes.

Use conventional commit prefixes such as `feat:`, `fix:`, `docs:`, `refactor:`, and `test:`.
