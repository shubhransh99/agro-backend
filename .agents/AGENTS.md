# Agro Pharma Backend Workspace Rules

This file defines the project-specific rules, style guidelines, and conventions for the Agro Pharma OEM Backend codebase. All code edits, command executions, and architectural designs must adhere to these rules.

## 0. Context & State Management
- **Rule:** Before starting any new development, refactoring, or planning, you MUST read `.agents/project_status.md` to check the current project state, completed features, and credentials.
- **Rule:** When you complete a module, add a feature, or change configuration baselines, you MUST update `.agents/project_status.md` to keep the progress history accurate for subsequent chats.
- **Rule:** Refer to `.agents/crude_modules.md` for the draft list of MVP modules. We MUST decide on which module to build next and iterate on its schema/conventions with the user BEFORE writing any code. The draft list is not final and will change based on active scenarios.

## 1. Tech Stack
- **Framework:** Laravel 13.x (PHP 8.4)
- **Database:** MySQL/MariaDB for development and production (no SQLite)
- **Admin Panel:** Filament v5 (using Panels, Widgets, and Actions)
- **API Response:** Standard JSON API responses using Laravel API Resources (`JsonResource`)

## 2. Code Conventions & Standards
- Follow PSR-12/PER coding standards. Keep code clean and linted using Laravel Pint (`./vendor/bin/pint`).
- Strict typing: Use parameter and return typehints in all new classes/methods. Every new PHP class/file must include `declare(strict_types=1);` at the top of the file.
- Models:
  - Models must remain in the default `app/Models` directory.
  - Define explicit Eloquent relationship return types (e.g., `BelongsTo`, `HasMany`, `BelongsToMany`).
  - Declare proper `$casts` for dates, JSON arrays, and booleans.
- Service Layer & SOLID Principles:
  - Controllers must be thin and only handle HTTP requests, input validation (using FormRequests), and response delivery (using JSON API Resources).
  - All business logic, database queries, and data processing must be encapsulated in Service classes (`app/Services/`).
  - Adhere to SOLID principles (e.g., Single Responsibility Principle: each service handles one distinct domain action/flow).
- Migrations:
  - Define foreign keys clearly using `foreignId('...') ->constrained() ->cascadeOnDelete()`.
  - Use appropriate indexes for searchable columns (e.g. slugs, status).

## 3. API Guidelines
- All API routes must be placed in `routes/api.php` but divided into section-based subfiles under a `routes/api/` folder (e.g. `routes/api/catalog.php`) and imported.
- Controllers should be grouped into subfolders module-wise under `app/Http/Controllers/Api/` (e.g. `app/Http/Controllers/Api/Catalog/`).
- Wrap all model/collection responses in standard API Resources (`JsonResource`).
- Standardize response envelope:
  - Success responses: `{ "success": true, "data": ..., "message": null }`
  - Error responses: `{ "success": false, "message": "Short error title/summary", "errors": ... }`
- Error & Exception Handling:
  - Ensure API returns structured JSON error responses with correct HTTP status codes.
  - Handle all exceptions globally in `bootstrap/app.php` to ensure no raw HTML stacks or default Laravel layout errors leak.
  - Return HTTP 422 for validation errors, HTTP 404 for model/resource not found, HTTP 401 for unauthenticated, HTTP 403 for unauthorized, and HTTP 500 for unexpected system exceptions.
  - In production (`config('app.debug') === false`), hide detailed internal database/exception messages for 500 errors and return a generic system error message.

## 4. Filament CMS Rules
- Keep resource forms organized. Group fields in `Section` or `Grid` layouts.
- Auto-generate slugs where appropriate in Filament forms (e.g., automatically fill slug from name/title).
- Handle uploads (images, PDFs) using Filament's file upload options with proper disk storage.

## 5. Git & Commit Guidelines
- Use conventional commits format:
  - `feat: ...` for new features
  - `fix: ...` for bug fixes
  - `docs: ...` for documentation
  - `style: ...` for code formatting changes
  - `refactor: ...` for code refactoring
  - `test: ...` for adding/fixing tests
