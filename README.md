# Agro Pharma Backend

Laravel and Filament backend for the Agro Pharma OEM platform. This application serves two interfaces from one codebase:

- A versioned JSON API for the public website and future integrations.
- A Filament administration panel for managing content, products, inquiries, and other business modules.

The Product Catalog, Lead Management, Global Site Settings, Newsletter Subscriptions, News & Media, and Careers modules are implemented and awaiting or undergoing user acceptance testing. Testimonials are deferred. OEM/R&D presentation content remains static in Next.js, with no backend planned now. See `.agents/project_status.md` for current progress and `.agents/crude_modules.md` for approved and draft module designs.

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
- Global Site Settings singleton read API and direct Filament settings page
- Idempotent Newsletter Subscription API and index/review-only Filament resource
- News & Media domain code with shared categories, rich News Posts, scheduled Events, and a unified image gallery
- Four News & Media Filament resources and six API-key-protected read endpoints
- Careers Departments, Job Openings, private Job Applications, three Filament resources, and four API-key-protected endpoints
- OpenAPI 3.1 contract and environment-gated Swagger UI
- Local public-disk uploads for development catalog, site-settings, News & Media, and rich-editor files

In progress or deferred:

- Product Catalog user acceptance testing with real content
- Lead Management user acceptance testing and production CAPTCHA or Turnstile
- Global Site Settings and Newsletter Subscriptions user acceptance testing
- News & Media user acceptance testing
- Careers user acceptance testing
- Catalog-specific and News & Media automated tests
- Restricted Filament roles and policies beyond the current trusted administrator
- Persistent production object storage and deployment configuration, including private Careers resume storage
- CAPTCHA or Turnstile for Careers applications before production
- Testimonials and Reviews module (deferred)
- OEM/R&D capability content remains static in Next.js; no backend module is planned now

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
GET /api/v1/news-media/categories
GET /api/v1/news-media/news
GET /api/v1/news-media/news/{slug}
GET /api/v1/news-media/events
GET /api/v1/news-media/events/{slug}
GET /api/v1/news-media/gallery
GET /api/v1/site-settings
GET /api/v1/careers/departments
GET /api/v1/careers/jobs
GET /api/v1/careers/jobs/{slug}
POST /api/v1/careers/jobs/{slug}/applications
POST /api/v1/contact-enquiries
POST /api/v1/product-leads
POST /api/v1/newsletter-subscriptions
```

Brand Product lists support search, category, and Crop Section `crop_slug` filters, plus sorting and pagination. Filter crop options contain only `name` and `slug`, and are derived from Crop Sections belonging to published products. Brand Product detail returns ordered, flat `crop_sections`. Technical Grade, Bulk Products, and Exports expose their independent table-oriented schemas. Only published records are returned.

## Careers API

All Careers calls require `X-API-Key`. Read routes use the read throttle; applications use the submission throttle. Requests reject unknown query, body, and file fields with HTTP 422.

- `GET /api/v1/careers/departments` returns active departments ordered by configured order, name, then identifier. Each item contains `name`, `slug`, nullable `description`, and `open_jobs_count`; departments with zero open jobs remain visible.
- `GET /api/v1/careers/jobs` returns only publicly open jobs. Filters are `search`, exact `department` slug, `work_mode` (`on_site`, `hybrid`, `remote`), `employment_type` (`full_time`, `part_time`, `contract`, `internship`), `sort`, `page`, and `per_page` (default 12, maximum 48). Sort accepts `relevance`, `newest`, `deadline_asc`, `title_asc`, or `title_desc`.
- `GET /api/v1/careers/jobs/{slug}` returns an already released published or closed job in an active department. It includes the list facts, structured `location` (`display`, `city`, `region`, `country`), sanitized `overview`, `primary_duties`, and `qualifications` HTML, nullable `meta_title` and `meta_description`, and up to three related publicly open jobs. Expired published and closed jobs remain visible with `is_accepting_applications: false`.
- `POST /api/v1/careers/jobs/{slug}/applications` accepts applications only for a currently open route job. Duplicate applications are allowed and throttled. No public endpoint reads applications or exposes a resume URL.

A multipart application accepts exactly `full_name`, `email`, `phone`, optional `cover_letter` up to 5000 characters, literal `terms_accepted=true`, optional empty `website`, and required `resume`. The resume must be PDF, DOC, or DOCX and no larger than 5 MiB. Submit from server-only Next.js code so the API key stays private:

```bash
curl -X POST "$AGRO_BACKEND_URL/api/v1/careers/jobs/senior-formulation-scientist/applications" \
  -H "X-API-Key: $AGRO_BACKEND_API_KEY" \
  -H "Accept: application/json" \
  -F "full_name=Priya Sharma" \
  -F "email=priya.sharma@example.com" \
  -F "phone=+91 98765 43210" \
  -F "cover_letter=I would like to apply for this role." \
  -F "terms_accepted=true" \
  -F "website=" \
  -F "resume=@./resume.pdf;type=application/pdf"
```

A successful submission returns HTTP 201 with only a public acknowledgement:

```json
{
  "data": {
    "reference": "APP-20261222-7HJK3MNP",
    "status": "received",
    "submitted_at": "2026-12-22T10:15:00+00:00"
  },
  "success": true,
  "message": null
}
```

The backend records direct connection metadata. It does not accept caller-controlled client metadata. Email notifications are deferred.

### Careers SEO and static frontend boundary

Next.js owns Careers canonical URLs, sitemap inclusion, Open Graph output, and JobPosting JSON-LD. Map backend `published_at` to `datePosted`, `application_deadline` to `validThrough`, and map `location`, `work_mode`, and `employment_type` to the matching schema.org values. Use `is_accepting_applications` to suppress or adjust application actions for closed or expired jobs. Backend `meta_title` and `meta_description` may drive job-page metadata, with the global site SEO fields as fallbacks.

The Careers hero, culture copy, and Life at Willowood content/assets remain static in Next.js. OEM/R&D capability content is also static in Next.js, with no backend planned now. Testimonials are deferred; there is no Testimonials API or Filament workflow.

## News & Media API

All News & Media endpoints require `X-API-Key`, use the API read throttle, reject unknown query parameters with HTTP 422, and return the standard envelope. Paginated responses also include Laravel `links` and `meta`. The server-only Next.js layer should consume these endpoints; the API key must never reach browser code.

- `GET /api/v1/news-media/categories` returns active shared categories. Optional `group` accepts only `news` or `event`.
- `GET /api/v1/news-media/news` returns published posts. It accepts `search`, an exact news `category` slug, boolean `featured`, `sort`, `page`, and `per_page` (default 6, maximum 48). Sort values are `relevance` (default), `newest`, `oldest`, `title_asc`, and `title_desc`. Relevance puts featured posts first, then uses configured order, newest publication time, and identifier.
- `GET /api/v1/news-media/news/{slug}` returns a published post with sanitized rendered HTML, nullable news SEO fields, and up to six relevance-ordered published posts from the same category. Unknown or unpublished slugs return HTTP 404.
- `GET /api/v1/news-media/events` returns published events that have schedules. It accepts an exact event `category` slug, boolean `upcoming` (default `true`), `from` and `to` dates in `Y-m-d` form, `sort`, `page`, and `per_page` (default 10, maximum 100). `to` cannot precede `from`. Sort values are `soonest` (default), `latest`, `title_asc`, and `title_desc`. Schedule sorting uses `first_starts_at`, the event's earliest schedule, even when another schedule matched the active date filter.
- `GET /api/v1/news-media/events/{slug}` returns a published, cancelled, or completed event with at least one schedule. It includes sanitized rendered HTML, ordered schedules, and active event gallery images. Events intentionally expose no backend SEO fields.
- `GET /api/v1/news-media/gallery` returns active images enabled for the global gallery. It accepts `page` and `per_page` (default 30, maximum 100) and orders by global sort order, then identifier. Each item includes nullable event metadata when the image is linked to an event.

Rich news and event HTML is rendered and sanitized by Laravel before delivery. Featured images, author avatars, gallery images, and rich-editor inline attachments currently use the local public disk and public storage URLs. Persistent production object storage remains required before production; no deployment or storage-provider change is included here.

Next.js owns News & Media page layouts, static and decorative assets, sharing controls, canonical URLs, JSON-LD, sitemap generation, and event metadata generation. News detail may use the backend's nullable `meta_title` and `meta_description`; event metadata remains frontend-generated. The backend does not provide landing-page composition, ticketing, registration, or RSVP behavior.

## News & Media administration and UAT

Filament provides four resources under `News & Media`:

- `Categories` manages the shared category master, group, active state, and ordering. A category group cannot change after news posts or events use it.
- `News Posts` manages drafts and publication, featured state/order, author details, featured media, rich content with inline images, computed read time, publication time, and optional SEO values.
- `Events` manages drafts and public lifecycle statuses, location, featured media, rich content, event ordering, repeatable ordered schedules, and inline gallery images.
- `Image Gallery` manages global images and can optionally link them to an event. Event-managed images can also be enabled globally without duplicate upload; event and global orders remain independent.

The News & Media migrations are applied. UAT should cover:

1. Confirm the applied News & Media migrations, then confirm all four Filament resources open.
2. Create active `news` and `event` categories, verify group-specific ordering, and confirm inactive categories do not appear in the category API.
3. Create a draft News Post with inline images, publish it with required public fields, and verify computed read time, list filters/sorts, sanitized detail HTML, SEO fields, and related-post limit.
4. Create an Event with multiple ordered schedules and gallery images, then verify upcoming/date filters, `first_starts_at`, sort modes, and published detail output.
5. Move an Event through `published`, `cancelled`, and `completed` and confirm detail visibility; confirm drafts and schedule-less events return HTTP 404.
6. Enable an event image for the global gallery and confirm the same upload appears in event and global responses with independent ordering. Verify inactive or global-disabled images are excluded as applicable.
7. Verify pagination defaults and maxima, strict unknown-parameter rejection, invalid enum/date/boolean handling, missing or invalid API keys, read throttling, and 404 behavior through Swagger UI.
8. Verify rich HTML strips unsafe content and that every generated media and attachment URL is reachable through the configured public storage link.
9. Confirm Next.js keeps the API key server-side and owns layouts, static assets, share/canonical/JSON-LD/sitemap behavior, and event metadata.

## Global Site Settings

The server-only Next.js layer reads shared site data from `GET /api/v1/site-settings`. The endpoint requires `X-API-Key`, uses the read throttle, and returns HTTP 404 if the required singleton row is missing. A successful HTTP 200 response uses this shape:

```json
{
  "data": {
    "branding": {
      "site_name": "Agro Pharma",
      "header_logo_url": "https://backend.example.com/storage/site-settings/header-logo.webp",
      "footer_logo_url": "https://backend.example.com/storage/site-settings/footer-logo.webp",
      "logo_link": "/",
      "favicon_url": "https://backend.example.com/storage/site-settings/favicon.png"
    },
    "contact": {
      "email": "info@example.com",
      "phone": "+91 755 555 0100",
      "whatsapp_number": "+91 755 555 0100",
      "address": "Bhopal, Madhya Pradesh, India"
    },
    "footer": {
      "description": "Crop protection and contract manufacturing solutions.",
      "copyright_text": "© 2026 Agro Pharma. All rights reserved."
    },
    "social_links": {
      "facebook": "https://www.facebook.com/agropharma",
      "instagram": "https://www.instagram.com/agropharma",
      "linkedin": "https://www.linkedin.com/company/agropharma",
      "youtube": null
    },
    "seo_defaults": {
      "title": "Agro Pharma | Crop Protection Solutions",
      "description": "Agrochemical products and contract manufacturing services.",
      "og_image_url": "https://backend.example.com/storage/site-settings/default-og.webp"
    }
  },
  "success": true,
  "message": null
}
```

Every leaf value may be `null` except `branding.logo_link`, which is always a string. Administrators manage the approved values and uploads from the direct `Settings > Global Site Settings` Filament page. The singleton has no generic list, create, or delete pages, and there is no public write endpoint.

Global SEO values are fallbacks only. Next.js owns page-specific SEO, static navigation, generic page structure, and static decorative assets. Products and News Posts retain their current backend SEO fields. Events intentionally have no backend SEO fields; Next.js generates event metadata. Backend-managed navigation, generic pages, and live chat are not in scope.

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

## Newsletter Subscriptions API

The footer newsletter form submits through server-only Next.js code to `POST /api/v1/newsletter-subscriptions`. The request requires the private `X-API-Key` and uses the existing submission throttle. Only these fields are accepted:

```json
{
  "email": "priya.sharma@example.com",
  "terms_accepted": true,
  "website": ""
}
```

`email` is required, normalized, RFC-valid, and limited to 255 characters. `terms_accepted` must be the literal value `true`. Optional `website` is an empty-only honeypot. Any additional field, invalid email, unaccepted terms, or populated honeypot returns HTTP 422.

A new address is created. Repeating an already-subscribed address leaves the existing row unchanged. Submitting an unsubscribed address reactivates it, records fresh consent and direct-transport metadata, resets the subscription timestamp, and clears the unsubscribe timestamp. All three accepted outcomes are deliberately indistinguishable and return HTTP 200:

```json
{
  "data": {
    "status": "accepted"
  },
  "success": true,
  "message": null
}
```

The endpoint records only direct transport IP and user-agent metadata; callers must not send or depend on forwarded client-IP headers. There is no public newsletter `GET` or unsubscribe endpoint. Filament provides `Leads > Newsletter Subscriptions` for index/review only. Email, consent, source, timestamps, and transport metadata are read-only; administrators may edit only `status`.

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

## Careers administration and UAT

The Careers migrations are applied. Filament provides:

- `Careers > Departments` for department content, active state, and ordering.
- `Careers > Job Openings` for draft/published/closed openings, structured location, work/employment values, rich content, publication/deadline rules, ordering, and SEO fields.
- `Careers > Job Applications` as an authenticated index/review-only workflow. Submitted applicant, job snapshot, consent, transport, and resume metadata remain immutable; administrators may edit only status and internal notes. `Download Resume` is an authenticated private action and does not create a public resume URL.

### Careers UAT checklist

1. Confirm the applied Careers migrations and all three Filament resources.
2. Create active and inactive Departments, verify ordering and open-job counts, and confirm a department with an open job cannot be deactivated.
3. Create draft, published, expired, and closed Job Openings. Verify only currently open jobs appear in the list, while released expired/closed jobs remain detail-visible and stop accepting applications.
4. Verify every list filter, sort, pagination default/maximum, strict unknown-parameter rejection, missing/invalid API key, throttle, and detail 404 through Swagger UI.
5. Verify detail rich HTML is sanitized, structured location and SEO fields are returned, and related jobs contain no more than three publicly open records.
6. Submit valid PDF, DOC, and DOCX applications and confirm HTTP 201 returns only reference, constant status `received`, and submission time. Confirm duplicates are accepted subject to throttling.
7. Confirm invalid type/size, missing required fields, cover letters over 5000 characters, non-literal consent, populated honeypot, extra fields/files, and non-accepting job slugs return HTTP 422.
8. Confirm applications have no public read endpoint or resume URL. Review one in Filament, change only status/internal notes, and download the resume only through an authenticated admin session.
9. Confirm direct IP/user-agent metadata is stored without trusting caller-supplied metadata, and verify failed application writes do not leave orphaned resume files.
10. Confirm Next.js owns hero/culture/Life at Willowood content, canonical, sitemap, Open Graph, and JobPosting JSON-LD mapping.

Production-grade private object storage and CAPTCHA or Turnstile remain required before release. Email notifications, Testimonials, deployment, and storage-provider changes are not part of this documentation work.

## Global Site Settings administration and UAT

Open `Settings > Global Site Settings` to edit the singleton branding, contact, footer, social-link, and default SEO fallback fields. Logo, favicon, and Open Graph uploads currently use the local public disk.

1. Confirm the applied Global Site Settings migration, then confirm the direct Filament page loads the seeded singleton.
2. Save text, URL, and upload fields and confirm replaced files are handled correctly.
3. Fetch `GET /api/v1/site-settings` with a valid server API key and confirm the nested response matches the saved values.
4. Confirm missing or invalid API keys return HTTP 401 and read throttling returns HTTP 429.
5. Confirm a missing singleton returns HTTP 404 rather than silently creating a replacement.
6. Confirm Next.js uses these SEO values only as fallbacks and keeps page-specific metadata, navigation, pages, and decorative assets in the frontend.

## Newsletter Subscriptions administration and UAT

The Newsletter Subscriptions migration is applied. During UAT:

1. Submit a valid footer subscription and confirm HTTP 200, constant status `accepted`, and a subscribed Filament row under `Leads > Newsletter Subscriptions`.
2. Repeat the same subscribed email and confirm the API returns the same response without changing its stored subscription time or metadata.
3. Change the row to `unsubscribed` in Filament, resubmit it, and confirm it returns to `subscribed` with a refreshed subscription time and direct-transport metadata.
4. Confirm invalid email, `terms_accepted` other than literal `true`, a populated `website`, and every additional request field return HTTP 422.
5. Confirm missing or invalid API keys return HTTP 401 and repeated requests trigger the configured submission limits with HTTP 429.
6. Confirm there is no public read or unsubscribe route and that Filament allows only `status` to change.
7. Confirm the public response never reveals whether the address was new, already subscribed, or reactivated.

Uploads currently use Laravel's local public disk for development. Persistent production object storage and hosting configuration are intentionally deferred; this documentation update does not include deployment work.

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
