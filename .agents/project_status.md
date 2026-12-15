# Project Status & Progress Tracker

This file tracks the current development baseline, completed modules, and upcoming plans. Read it at the beginning of each development session and update it whenever a module, feature, endpoint, setup step, or configuration baseline changes.

---

## 🚀 Current Project Baseline

| Feature / Stack Component | Status | Details |
| :--- | :--- | :--- |
| **Laravel Version** | Installed | Laravel 13.x, targeting PHP 8.4 |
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

---

## 🔑 Development Access

- **Filament panel:** `http://localhost:8000/admin`
- **Default admin email:** `admin@agro.com`
- **Password:** Never stored in tracked files. Set `ADMIN_PASSWORD` temporarily before seeding or run `php artisan admin:reset-password` for an existing account.

Do not run `migrate:fresh` or empty the users table merely to recover an administrator password. Use the reset command so existing data remains intact.

---

## 📊 Modules & Progress Tracker

### 1. Product Catalog Module
- **Status:** ⏳ Under Discussion / Planning
- **Features:** Categories/subcategories, formulations, active ingredients, products, crops, dosage guidance, and technical/SDS uploads.

### 2. OEM & R&D Capabilities Module
- **Status:** 💤 Not Started
- **Features:** Capacity details, ISO/WHO-GMP certifications, and private-labeling details.

### 3. Events & News Module
- **Status:** 💤 Not Started
- **Features:** Expo schedules and booth details, blog posts, and case studies.

### 4. B2B Lead Capture / Inquiry System
- **Status:** 💤 Not Started
- **Features:** Product-linked inquiries, Filament review workflow, and email notifications.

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

---

## ⚠️ Known Follow-up Work

- The current local PHP CLI is missing the `intl` and `zip` extensions required by locked packages. Install them before running normal Composer dependency updates.
- `composer audit --locked` currently reports 108 advisories affecting 22 locked packages. Review and upgrade dependencies as a dedicated task before production deployment.
