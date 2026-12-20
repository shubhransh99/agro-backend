# Agro Pharma Backend Workspace Rules

This file defines the project-specific rules, style guidelines, and conventions for the Agro Pharma OEM Backend codebase. All code edits, command executions, and architectural designs must adhere to these rules.

## 0. Context, State & Documentation Management
- **Rule:** Before starting any new development, refactoring, or planning, you MUST read `.agents/project_status.md` to check the current project state, completed features, and operational notes.
- **Rule:** When you complete a module, add a feature, or change configuration baselines, you MUST update `.agents/project_status.md` to keep the progress history accurate for subsequent chats.
- **Rule:** Keep `README.md` and other relevant documentation synchronized whenever setup steps, environment variables, commands, API endpoints, architecture, or developer workflows change.
- **Rule:** Never record real passwords, secret keys, or database credentials in documentation or tracked source files.
- **Rule:** Refer to `.agents/crude_modules.md` for the draft list of MVP modules. We MUST decide on which module to build next and iterate on its schema/conventions with the user BEFORE writing any domain-module code. The draft list is not final and will change based on active scenarios.
- **Rule:** User-approved requirements and project Figma designs are authoritative. Competitor websites, screenshots, and documents are reference material only for understanding industry terminology and common data; do not copy or treat their layout, content hierarchy, naming, or behavior as the final design unless the user explicitly approves it.

## 1. Tech Stack
- **Framework:** Laravel 13.x (PHP 8.4)
- **Database:** MySQL/MariaDB for development, testing, and production (no SQLite)
- **Admin Panel:** Filament v5 (using Panels, Widgets, and Actions)
- **API:** The backend serves versioned public APIs alongside the Filament admin panel.
- **API Response:** Standard JSON API responses using Laravel API Resources (`JsonResource`)

## 2. Code Conventions & Standards
- Follow PSR-12/PER coding standards. Keep code clean and linted using Laravel Pint (`./vendor/bin/pint`).
- Use practical parameter and return type hints for clarity, especially on public methods. PHP `declare(strict_types=1);` declarations are not required.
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
- Version public application APIs under `/api/v1`. Keep controllers and resources organized by API version and domain module as the API grows.
- The Next.js frontend consumes Laravel APIs only from server-side code and authenticates with the configured `X-API-Key` header. Never expose this key in browser code or a `NEXT_PUBLIC_` environment variable.
- Protect application API routes with the `api.key` middleware. Keep `/up` available separately for infrastructure health checks.
- Public content does not require end-user authentication. Public submissions still require Form Request validation, appropriate rate limits, and bot protection.
- Continue using Filament session authentication for `/admin`. If customer, distributor, mobile, or third-party authentication is needed later, add Laravel Sanctum bearer tokens to dedicated routes rather than replacing the server API-key boundary.
- API keys must be supplied through environment configuration, support rotation, and never be committed. HTTPS and abuse prevention remain required.
- Controllers should be grouped into subfolders module-wise under `app/Http/Controllers/Api/` (e.g. `app/Http/Controllers/Api/V1/Catalog/`).
- Wrap all model/collection responses in standard API Resources (`JsonResource`).
- Maintain an OpenAPI 3.1 specification and Swagger UI for every API module. API documentation is part of the endpoint implementation, not a later optional task.
- Every endpoint change must update its OpenAPI documentation in the same change, including the method/path, `X-API-Key` security requirement, path/query parameters, request schema, response envelope, pagination metadata where applicable, status codes, validation errors, and realistic examples.
- Keep reusable success, error, pagination, and security schemas centralized in the OpenAPI components section. Validate the generated or authored OpenAPI document before considering an API task complete.
- Swagger UI should be available for development and staging. Production exposure must be explicitly enabled and protected; never embed a real API key in the specification or documentation UI.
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
