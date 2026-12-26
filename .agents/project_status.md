# Project Status & Progress Tracker

This file tracks the current development baseline, completed modules, and upcoming plans. Read it at the beginning of each development session and update it whenever a module, feature, endpoint, setup step, or configuration baseline changes.

---

## 🚀 Current Project Baseline

| Feature / Stack Component | Status | Details |
| :--- | :--- | :--- |
| **Laravel Version** | Installed | Laravel 13.x on PHP 8.4; required `intl` and `zip` extensions are installed. |
| **Filament Panel** | Configured | Filament v5.x at `/admin`, using `AdminPanelProvider` |
| **Database** | Configured | MySQL is the default; MariaDB is supported through `DB_CONNECTION=mariadb`. SQLite is not used. |
| **API Foundation** | Implemented | Versioned API routes are registered under `/api/v1`; `/api/v1/status` is the initial system endpoint. |
| **API Access Control** | Implemented | `/api/v1` is protected by a fail-closed `X-API-Key` middleware for server-side Next.js requests; comma-separated keys support rotation. |
| **API Resources** | Implemented | `ApiResource` provides the standard success response metadata. |
| **Global Error Handling** | Implemented | Centralized JSON API exception responses are configured in `bootstrap/app.php`. |
| **Admin Provisioning** | Implemented | The seeder creates or updates the configured admin only when `ADMIN_PASSWORD` is supplied. |
| **Admin Password Recovery** | Implemented | `php artisan admin:reset-password` securely prompts for a new password. |
| **Code Formatting** | Configured | Laravel Pint is used for PSR-12/PER formatting. |
| **Documentation** | Maintained | `README.md` documents setup, architecture, API conventions, and admin recovery. |
| **OpenAPI / Swagger** | Implemented | OpenAPI 3.1 documents all current endpoints; environment-gated Swagger UI is available at `/docs/api`. |

---

## 🔑 Development Access

- **Filament panel:** `http://localhost:8000/admin`
- **Default admin email:** `admin@agro.com`
- **Password:** Never stored in tracked files. Set `ADMIN_PASSWORD` temporarily before seeding or run `php artisan admin:reset-password` for an existing account.

Do not run `migrate:fresh` or empty the users table merely to recover an administrator password. Use the reset command so existing data remains intact.

---

## 📊 Modules & Progress Tracker

### 1. Product Catalog Module
- **Status:** ✅ Implemented / User Testing In Progress
- **Features:** Four fixed catalog groups with separate schemas: Brand Products, Technical Grade, Bulk Products, and Exports. Dynamic flat categories exist within each group. Each Brand Product owns ordered Crop Sections with a crop name, backend-generated slug, and optional application details. Brand Products also include ordered text-based features/advantages, reorderable rich technical sections, one thumbnail, one MSDS PDF, publication status, backend relevance ordering, and random same-category related products. Decorative feature icons are owned statically by Next.js and are not backend data.
- **API:** Six API-key-protected catalog endpoints provide filters, lists, and Brand Product details. Crop filter options are derived only from Crop Sections on published products, and detail responses expose flat `crop_sections`.
- **Filament:** Five resources provide catalog, category, and table-data administration. Crop Sections are managed only from the dedicated Brand Product related-record page reached by the `Crop Sections` row action.
- **API Documentation:** OpenAPI 3.1 and Swagger UI are implemented and must remain synchronized with endpoint changes.

### 2. OEM & R&D Capabilities
- **Status:** Static Next.js Content / No Backend Planned Now
- **Features:** Capability, certification, private-labeling, facility, and R&D presentation content remains owned by the frontend. No database schema, public API, or Filament workflow is planned in the current scope.

### 3. News & Media Module
- **Status:** ✅ Implemented / User Testing In Progress
- **Features:** One shared category master partitioned into `news` and `event` groups; rich News Posts with inline images, featured/author/read-time/publication/SEO fields; rich Events with repeatable ordered schedules and statuses `draft`, `published`, `cancelled`, and `completed`; and one unified gallery with an optional event relation, global visibility, active state, and separate event/global ordering. Event records intentionally have no SEO fields. All five migrations are applied.
- **API:** Six API-key-protected, read-throttled endpoints expose active categories, paginated published news, published news detail with sanitized HTML and up to six related posts, paginated published events, visible event detail with schedules and active event gallery images, and the paginated active global gallery. Requests use strict query validation and the standard envelope. There are no landing, ticketing, registration, or RSVP APIs.
- **Filament:** Four `News & Media` resources provide `News Posts`, `Events`, `Categories`, and `Image Gallery`. Rich editors support inline public-disk image attachments. Event gallery images can also appear globally without duplicate uploads.
- **API Documentation:** All six paths, exact filters/defaults/enums/limits, category/news/event/schedule/gallery schemas, nullable fields, sanitized HTML examples, pagination, API-key security, and applicable 401/404/422/429/500 responses are documented in OpenAPI 3.1 and Swagger UI.

### 4. B2B Lead Management
- **Status:** ✅ Implemented / User Testing In Progress
- **Features:** Separate `contact_inquiries` and `product_leads` submissions with immutable contact content and direct-transport metadata. Contact statuses are `new`, `in_progress`, `resolved`, and `spam`; product statuses are `new`, `contacted`, `qualified`, `won`, `lost`, and `spam`. Product leads keep a nullable `product_id` with `nullOnDelete` and a durable `product_name_snapshot`. Configurable abuse controls apply limits of 5 submissions per minute and 20 per hour per normalized email, route, and API key, plus a 120-per-minute API-key and route ceiling; the optional `website` field is an empty-only honeypot.
- **API:** API-key-protected `POST /api/v1/contact-enquiries` and `POST /api/v1/product-leads` return the standard HTTP 201 submission envelope. Product leads accept only published product slugs. No public lead read endpoints or forwarded `X-Client-IP` contract exist.
- **Filament:** The `Leads` navigation group provides index/review-only `Contact Enquiries` and `Product Leads` resources. Submitted fields are immutable; administrators may edit only status and internal notes.
- **API Documentation:** Both submission endpoints, exact request validation, success envelopes, and error responses are documented in OpenAPI 3.1 and Swagger UI.

### 5. Global Site Settings
- **Status:** ✅ Implemented / User Testing In Progress
- **Features:** Singleton branding, contact, footer, social links, and global SEO fallback values. Local public-disk uploads cover the header logo, footer logo, favicon, and default Open Graph image. Backend navigation, generic pages, and live chat are outside this module; Next.js retains static navigation, page structure, decorative assets, and page-specific SEO. Product Catalog and News Posts retain their backend SEO fields; Events intentionally do not have backend SEO fields.
- **API:** API-key-protected `GET /api/v1/site-settings` uses the read throttle and returns the nested standard envelope. The required singleton is not recreated at read time, so a missing row returns HTTP 404.
- **Filament:** `Settings > Global Site Settings` is a direct singleton page with the approved fields and uploads; it has no generic list/create/delete workflow.
- **API Documentation:** The exact response schema, success example, inherited API-key security, and 401/404/429/500 responses are documented in OpenAPI 3.1 and Swagger UI.

### 6. Newsletter Subscriptions
- **Status:** ✅ Implemented / User Testing In Progress
- **Features:** Unique normalized subscriptions with subscribed/unsubscribed state, recorded consent, footer source, subscription lifecycle timestamps, and direct-transport metadata. New subscriptions, unchanged already-subscribed addresses, and reactivations are idempotent from the caller's perspective.
- **API:** API-key-protected `POST /api/v1/newsletter-subscriptions` uses strict validation, the empty-only honeypot, and existing submission throttles. Every accepted outcome returns HTTP 200 with constant `data.status: accepted`. There is no public read or unsubscribe endpoint.
- **Filament:** `Leads > Newsletter Subscriptions` is index/review only; all submitted and metadata fields are read-only, and only `status` is editable.
- **API Documentation:** The strict request, constant response, success example, inherited API-key security, and 401/422/429/500 responses are documented in OpenAPI 3.1 and Swagger UI.

### 7. Careers & Job Portal
- **Status:** ✅ Implemented / User Testing In Progress
- **Features:** Active ordered Departments; draft/published/closed Job Openings with structured location, work mode, employment type, sanitized rich content, publication/deadline rules, SEO fields, and up to three related open jobs; and private Job Applications with references, immutable applicant/job snapshots, consent, direct metadata, review statuses, and resume metadata. Duplicate applications are allowed and email notifications are deferred. All three migrations are applied.
- **API:** Four API-key-protected endpoints provide active departments with open-job counts, paginated publicly open jobs with exact filters/sorts, published/closed visible detail, and strict multipart application submission. Application responses expose only `reference`, constant status `received`, and `submitted_at`; there are no public application reads or resume URLs. Read and submission throttles apply.
- **Filament:** `Careers > Departments` and `Careers > Job Openings` provide management workflows. `Careers > Job Applications` is authenticated and review only; submitted fields are immutable, only status/internal notes are editable, and `Download Resume` streams the private file through an authenticated action.
- **API Documentation:** OpenAPI 3.1 documents all four paths, exact filters/defaults/enums/limits, department/job/location/detail/related schemas, sanitized HTML, strict multipart binary validation, pagination, security inheritance, HTTP 201 acknowledgement, and applicable 401/404/422/429/500 responses.
- **Frontend Boundary:** Next.js owns the Careers hero, culture and Life at Willowood content, canonical URLs, sitemap inclusion, Open Graph metadata, and JobPosting JSON-LD mapping. Backend `published_at` maps to `datePosted`, deadline to `validThrough`, and location/work/employment/acceptance facts support structured data.

### 8. Testimonials & Reviews
- **Status:** 💤 Deferred / Future
- **Features:** No Testimonials database, API, or Filament workflow is implemented in the current scope.

---

## 📝 Baseline Change Log

### 2026-12-14
- Standardized checked-in database configuration on MySQL/MariaDB and removed SQLite artifacts.
- Removed the tracked database connectivity script containing development credentials.
- Replaced the placeholder user seeder with environment-driven `admin@agro.com` provisioning.
- Added a secure interactive command for resetting an existing admin password.
- Registered versioned API routing and added the API status endpoint/resource foundation.
- Removed the mandatory `declare(strict_types=1);` rule while retaining practical type hints.
- Replaced the Laravel boilerplate README with project setup and architecture documentation.
- Added a rule requiring documentation updates when project behavior or setup changes.
- Confirmed the Product Catalog as the first domain module and revised its draft against the supplied Figma/reference screens.
- Defined Brand Products, Technical Grade, Bulk Products, and Exports as separate catalog datasets with dynamic flat categories.
- Added mandatory OpenAPI 3.1 and Swagger maintenance rules for every API module.
- Refined Product Catalog Draft v3 using the project Figma and user decisions; original/competitor material was consulted only for common industry data fields such as MSDS and crop application details.
- Simplified Product Catalog Approval Draft v4 by removing backend-managed feature icons; Next.js owns static decorative icons.
- Clarified that approved requirements and project Figma are authoritative; competitor references must not determine or be copied as the final design.
- Implemented Product Catalog v4 across 11 domain tables/models, six read APIs, six Filament resources, API-key access, sanitized rich content, public uploads, OpenAPI 3.1, and environment-gated Swagger UI.
- Applied the catalog migrations during local testing and installed PHP 8.4 `intl` and `zip`; Composer platform requirements now pass.

### 2026-12-18
- Replaced the global Crop master and legacy image-based crop schema with product-owned Crop Sections while retaining the physical `product_crop_recommendations` table name.
- Added and applied a forward structural migration for the confirmed-empty Crop tables; prior migration history remains intact and schema rollback cannot recover dropped data.
- Moved Crop Section administration to a dedicated Brand Product related-record page and row action, leaving five Product Catalog navigation resources.
- Updated catalog crop filtering, published-product filter options, Brand Product detail resources, OpenAPI, and README to the flat Crop Sections contract.
- Verified the applied schema has no global `crops` or recommendation-image table; transaction-rolled-back smoke testing confirmed Crop Section slug generation, published filter options, and flat detail output.

### 2026-12-19
- Implemented Lead Management with separate Contact Enquiry and Product Lead submission tables, status workflows, immutable submissions, internal notes, and direct-transport metadata.
- Added API-key-protected `POST /api/v1/contact-enquiries` and `POST /api/v1/product-leads`; product leads resolve published products and preserve `product_name_snapshot` when the nullable product relation is deleted.
- Added configurable per-email and API-key submission throttles plus the empty-only `website` honeypot. No public lead read endpoints or forwarded client-IP contract were added.
- Added index/review-only Contact Enquiries and Product Leads resources under the Filament `Leads` navigation group.
- Updated OpenAPI 3.1, Swagger coverage, README integration guidance, and repository module documentation.
- Applied both Lead Management migrations and verified rolled-back HTTP smoke flows for successful contact/product submissions, strict validation, API-key failure, published-product enforcement, throttling, and product snapshot retention after deletion.

### 2026-12-20
- Implemented the Global Site Settings singleton with nested public API output and the direct `Settings > Global Site Settings` Filament page for approved branding, contact, footer, social, and global SEO fallback fields.
- Implemented idempotent Newsletter Subscriptions with strict consent and honeypot validation, existing submission throttles, direct-transport metadata, reactivation, and a constant accepted HTTP 200 response.
- Added the index/review-only `Leads > Newsletter Subscriptions` Filament resource; only subscription status is editable.
- Added OpenAPI 3.1 coverage for `GET /api/v1/site-settings` and `POST /api/v1/newsletter-subscriptions`, including exact schemas, examples, security inheritance, and expected statuses.
- Updated the README and module documentation with frontend ownership boundaries: no backend navigation, generic pages, or live chat; page-specific SEO stays in Next.js, Product SEO remains unchanged, and News/Blog SEO is deferred.
- Both migrations were applied successfully. Rolled-back smoke testing verified singleton reads/enforcement, settings file replacement cleanup, strict newsletter validation, identical first/repeat/reactivation responses, unchanged duplicate metadata, lifecycle timestamps, direct metadata refresh, and API-key failure.

### 2026-12-21
- Implemented News & Media with shared `news`/`event` categories, rich News Posts, rich Events, repeatable schedules, and a unified event/global image gallery.
- Added the four `News & Media` Filament resources: `News Posts`, `Events`, `Categories`, and `Image Gallery`. Event-managed images can be shown globally without duplicate uploads, with independent event and global ordering.
- Added six API-key-protected, read-throttled endpoints for categories, news list/detail, event list/detail, and the global gallery. The APIs use strict filters, standard envelopes, sanitized rendered rich HTML, and pagination where applicable.
- Added complete OpenAPI 3.1 coverage for News & Media, including strict query contracts, schemas, examples, pagination, security inheritance, and applicable error responses.
- Confirmed frontend boundaries: Next.js owns layouts, static assets, sharing, canonical URLs, JSON-LD, sitemaps, and event metadata. No landing-page composition, ticketing, registration, or RSVP backend behavior was added.
- Rich-editor attachments and News & Media images currently use Laravel's local public disk; persistent production object storage remains follow-up work.
- Applied all five News & Media migrations. Rolled-back runtime smoke testing verified category grouping, News publication/order/read time/related content, sanitized authorized inline images, Event chronological filtering versus configured schedule order, cancelled detail visibility, unified gallery ordering and draft metadata privacy, strict query/API-key failures, and rollback-safe file cleanup.

### 2026-12-22
- Documented the implemented Careers domain: active Departments, draft/published/closed Job Openings, and private Job Applications with review workflow and authenticated resume downloads.
- Added OpenAPI 3.1 coverage for active departments, paginated open jobs, visible job detail, and strict multipart applications, including exact filters, schemas, examples, pagination, API-key security, and applicable errors.
- Recorded the frontend boundary: Next.js owns Careers hero/culture/Life at Willowood content, canonical URLs, sitemap, Open Graph, and JobPosting JSON-LD; OEM/R&D remains static frontend content with no backend planned now.
- Applied all three Careers migrations. Rolled-back runtime smoke testing verified Department open-job counts, job visibility/filtering/SEO/sanitization/related jobs, closed detail behavior, strict multipart PDF applications, duplicate references, snapshots, private resume storage/download, invalid extension/consent/extra field rejection, closed-job rejection, API-key failure, and rollback-safe private-file cleanup. Testimonials remain deferred. No deployment work was performed.

---

## ⚠️ Known Follow-up Work

- Production deployment and persistent object storage are intentionally deferred; development uploads currently use Laravel's local public disk. Careers resumes must move to production-grade private object storage before production.
- Add CAPTCHA or Turnstile to public Lead Management and Careers application forms before production; API-key authentication, rate limits, and honeypots do not replace bot verification.
- Filament currently has one trusted administrator with full application access. Add resource policies before introducing restricted admin roles.
- `composer audit --locked` currently reports 108 advisories affecting 22 locked packages. Review and upgrade dependencies as a dedicated task before production deployment.
