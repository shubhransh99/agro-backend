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

### 2. OEM & R&D Capabilities Module
- **Status:** 💤 Not Started
- **Features:** Capacity details, ISO/WHO-GMP certifications, and private-labeling details.

### 3. Events & News Module
- **Status:** 💤 Not Started
- **Features:** Expo schedules and booth details, blog posts, and case studies.

### 4. B2B Lead Management
- **Status:** ✅ Implemented / User Testing In Progress
- **Features:** Separate `contact_inquiries` and `product_leads` submissions with immutable contact content and direct-transport metadata. Contact statuses are `new`, `in_progress`, `resolved`, and `spam`; product statuses are `new`, `contacted`, `qualified`, `won`, `lost`, and `spam`. Product leads keep a nullable `product_id` with `nullOnDelete` and a durable `product_name_snapshot`. Configurable abuse controls apply limits of 5 submissions per minute and 20 per hour per normalized email, route, and API key, plus a 120-per-minute API-key and route ceiling; the optional `website` field is an empty-only honeypot.
- **API:** API-key-protected `POST /api/v1/contact-enquiries` and `POST /api/v1/product-leads` return the standard HTTP 201 submission envelope. Product leads accept only published product slugs. No public lead read endpoints or forwarded `X-Client-IP` contract exist.
- **Filament:** The `Leads` navigation group provides index/review-only `Contact Enquiries` and `Product Leads` resources. Submitted fields are immutable; administrators may edit only status and internal notes.
- **API Documentation:** Both submission endpoints, exact request validation, success envelopes, and error responses are documented in OpenAPI 3.1 and Swagger UI.

### 5. Global Site Settings
- **Status:** 💤 Not Started
- **Features:** Contact details, company logo, and SEO configuration.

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

---

## ⚠️ Known Follow-up Work

- Production deployment and persistent object storage are intentionally deferred; development uploads currently use Laravel's local public disk.
- Add CAPTCHA or Turnstile to public Lead Management forms before production; API-key authentication, rate limits, and the honeypot do not replace bot verification.
- Filament currently has one trusted administrator with full application access. Add resource policies before introducing restricted admin roles.
- `composer audit --locked` currently reports 108 advisories affecting 22 locked packages. Review and upgrade dependencies as a dedicated task before production deployment.
