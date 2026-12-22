# Agro Pharma Backend

Laravel and Filament backend for the Agro Pharma OEM platform. This application serves two interfaces from one codebase:

- A versioned JSON API for the public website and future integrations.
- A Filament administration panel for managing content, products, inquiries, and other business modules.

The Product Catalog and Lead Management modules are implemented and undergoing user acceptance testing. Other domain modules remain in planning. See `.agents/project_status.md` for current progress and `.agents/crude_modules.md` for approved and draft module designs.

## Current implementation status

Implemented:

- MySQL/MariaDB application baseline with Filament authentication
- Versioned `/api/v1` API protected by rotatable `X-API-Key` values
- Shared API response envelopes, exception handling, and per-key rate limiting
- Product Catalog database schema and applied development migrations
- Five Product Catalog Filament resources
- Product-owned Crop Sections managed from each Brand Product row
- Six public catalog endpoints plus the system status endpoint
- Lead Management contact and published-product submission APIs
- Filament Lead review resources with separate contact and product workflows
- OpenAPI 3.1 contract and environment-gated Swagger UI
- Local public-disk uploads for development thumbnails and MSDS files

In progress or deferred:

- Product Catalog user acceptance testing with real content
- Lead Management user acceptance testing and production CAPTCHA or Turnstile
- Catalog-specific automated tests
- Restricted Filament roles and policies beyond the current trusted administrator
- Production object storage and deployment configuration
- Remaining OEM, content, settings, careers, events, and testimonial modules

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
API_RATE_LIMIT_PER_MINUTE=600
API_SUBMISSION_PER_MINUTE=5
API_SUBMISSION_PER_HOUR=20
API_SUBMISSION_GLOBAL_PER_MINUTE=120
```

`API_KEYS` accepts comma-separated values so a new key can be introduced before removing an old key during rotation.

Set the same value in the Next.js server environment without a `NEXT_PUBLIC_` prefix:

```dotenv
AGRO_BACKEND_URL=https://backend.example.com
AGRO_BACKEND_API_KEY=generated-key
```

A server-only Next.js request can then attach the key:

```ts
const response = await fetch(`${process.env.AGRO_BACKEND_URL}/api/v1/catalog/brand-products`, {
  headers: {
    Accept: 'application/json',
    'X-API-Key': process.env.AGRO_BACKEND_API_KEY!,
  },
});
```

All `/api/v1` routes fail closed when no server key is configured and return HTTP 401 for a missing or invalid key. Laravel's `/up` infrastructure health endpoint remains outside API-key middleware.

The access policy is:

- Public website content needs no end-user login but is fetched through the authenticated Next.js server boundary.
- Public form submissions use the same server key plus Form Request validation, dedicated submission rate limits, and an empty-only honeypot. Add CAPTCHA or Turnstile before production.
- Filament continues to use session authentication at `/admin`.
- Future customer, distributor, or mobile APIs can add Laravel Sanctum bearer tokens separately.
- The shared key is an access boundary, not a replacement for HTTPS or bot protection. API reads are also limited per configured key; tune `API_RATE_LIMIT_PER_MINUTE` for expected Next.js traffic.

All API routes are versioned under `/api/v1` and split into module files under `routes/api/`.

Current endpoints:

```text
GET /api/v1/status
GET /api/v1/catalog/filters
GET /api/v1/catalog/brand-products
GET /api/v1/catalog/brand-products/{slug}
GET /api/v1/catalog/technical-grade
GET /api/v1/catalog/bulk-products
GET /api/v1/catalog/exports
POST /api/v1/contact-enquiries
POST /api/v1/product-leads
```

Brand Product lists support search, category, and Crop Section `crop_slug` filters, plus sorting and pagination. Filter crop options contain only `name` and `slug`, and are derived from Crop Sections belonging to published products. Brand Product detail returns ordered, flat `crop_sections`. Technical Grade, Bulk Products, and Exports expose their independent table-oriented schemas. Only published records are returned.

## Lead Management API

The Next.js `/contact-us` page submits a general enquiry to `POST /api/v1/contact-enquiries`. When the page is opened as `/contact-us?product=agro-shield-50-wp`, Next.js includes that slug and submits to `POST /api/v1/product-leads`. Both calls must run through server-only Next.js code so the API key remains private.

General contact request:

```json
{
  "full_name": "Priya Sharma",
  "email": "priya.sharma@example.com",
  "message": "Please contact me about your contract manufacturing capabilities.",
  "terms_accepted": true,
  "website": ""
}
```

Product lead request:

```json
{
  "full_name": "Priya Sharma",
  "email": "priya.sharma@example.com",
  "message": "Please share pricing and availability for this product.",
  "terms_accepted": true,
  "website": "",
  "product_slug": "agro-shield-50-wp"
}
```

`full_name` and `email` accept at most 255 characters, `email` must be RFC-valid, and `message` must contain 10-5000 characters. `terms_accepted` must be `true`. The optional `website` honeypot must be empty. Product leads require a published product slug; unknown and draft slugs return HTTP 422.

A successful submission returns HTTP 201:

```json
{
  "data": {
    "id": 205,
    "status": "new",
    "submitted_at": "2026-12-19T09:35:00+00:00"
  },
  "success": true,
  "message": null
}
```

Configured submission limits are 5 per minute and 20 per hour for each normalized email, route, and API-key combination, plus 120 per minute for each API-key and route. Client metadata uses the direct transport connection only; callers must not send or depend on `X-Client-IP`. CAPTCHA or Turnstile remains required before production. No public `GET` endpoints expose contact enquiries or product leads.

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

Expected error statuses include 401, 403, 404, 422, 429, and 500. Production responses hide internal exception details.

## OpenAPI and Swagger

The maintained OpenAPI 3.1 contract is stored at `resources/openapi/openapi.yaml`. Validate it with:

```bash
npm run openapi:lint
```

To enable Swagger UI locally, set:

```dotenv
OPENAPI_DOCS_ENABLED=true
```

Then build the frontend assets and visit `http://localhost:8000/docs/api`:

```bash
npm run build
```

The raw specification is available at `/docs/openapi.yaml`. Documentation routes return 404 when disabled. In production, enabling the routes still requires an authenticated Filament/web session.

## Product Catalog administration

The Filament `Product Catalog` navigation group provides management for:

- Brand Products, including composition, highlights, rich technical sections, thumbnail, and MSDS
- Crop Sections through the `Crop Sections` action on each Brand Product row; the dedicated page supports create, edit, delete, and drag-and-drop ordering
- Dynamic flat Categories
- Technical Grade items
- Bulk Products
- Export Products

Run pending migrations and ensure the public storage link exists before testing uploads:

```bash
php artisan migrate
php artisan storage:link
```

### Catalog testing workflow

1. Create flat Categories for the required catalog groups.
2. Create a draft Brand Product and add composition, pack sizes, highlights, and technical content sections.
3. Use the `Crop Sections` row action to add and reorder product-specific crop details.
4. Upload a thumbnail and MSDS, then publish the product.
5. Confirm the product appears in `/api/v1/catalog/brand-products`.
6. Confirm its detail response contains flat ordered `crop_sections` and a public `msds_url`.
7. Create and publish Technical Grade, Bulk Product, and Export rows and verify their table endpoints.
8. Use Swagger UI to check filtering, sorting, pagination, 404 handling, and API-key failures.

## Lead Management administration

The Filament `Leads` navigation group contains `Contact Enquiries` and `Product Leads`. Both resources are index/review only: submitted names, email addresses, messages, consent, product references, snapshots, and transport metadata remain immutable. Administrators may update only `status` and `internal_notes`.

Contact Enquiries use `new`, `in_progress`, `resolved`, and `spam`. Product Leads use `new`, `contacted`, `qualified`, `won`, `lost`, and `spam`. If a linked product is later deleted, `product_id` becomes null while `product_name_snapshot` preserves the submitted product context.

### Lead Management UAT checklist

1. Confirm the applied Lead Management migrations and verify both Filament resources open under `Leads`.
2. Submit `/contact-us` with valid data and confirm HTTP 201, status `new`, and a matching Contact Enquiry row.
3. Submit `/contact-us?product=slug` for a published product and confirm the relation and `product_name_snapshot` are stored.
4. Confirm unknown and draft product slugs, invalid email, short messages, unaccepted terms, and a populated `website` field return HTTP 422.
5. Confirm there are no public lead `GET` endpoints and that missing or invalid API keys return HTTP 401.
6. Confirm repeated submissions trigger the per-email minute/hour limits and the API-key route ceiling with HTTP 429.
7. Review both lead types in Filament, update only status and internal notes, and confirm submitted fields cannot be changed.
8. Confirm direct transport metadata is recorded without trusting a caller-supplied `X-Client-IP` value.
9. Add and verify CAPTCHA or Turnstile before production release.

Uploads currently use Laravel's local public disk for development. Persistent production object storage and hosting configuration are intentionally deferred.

## Architecture

```text
app/Http/Controllers/Api/   Thin module-specific API controllers
app/Http/Resources/         JSON response resources and envelope metadata
app/Models/                 Eloquent domain models
app/Services/               Business logic and database workflows
app/Filament/               Admin resources, pages, and widgets
resources/openapi/          Maintained OpenAPI 3.1 contract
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
