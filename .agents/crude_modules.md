# Crude MVP Modules List (Draft Concepts)

This file contains the initial draft concepts and schema suggestions for all modules, collected from pre-discussion wireframes. **These are not final** and will be refined and iterated module-by-module before implementation.

---

## 1. Lead Management Module (Approved / Implemented)
* **Description:** API-key-protected public contact and product-specific lead submissions stored for review in Filament. There are no public lead read endpoints.

### A. Contact Enquiries
* **Table:** `contact_inquiries`
* **Submission Fields:** `full_name`, `email`, `message`, `terms_accepted`, optional empty `website` honeypot, direct transport metadata, `status`, `internal_notes`, and timestamps.
* **Statuses:** `new`, `in_progress`, `resolved`, `spam`; default `new`.

### B. Product Leads
* **Table:** `product_leads`
* **Submission Fields:** The contact enquiry fields plus the submitted published `product_slug`.
* **Product Reference:** `product_id` is nullable and uses `nullOnDelete`; `product_name_snapshot` preserves the product name captured at submission time.
* **Statuses:** `new`, `contacted`, `qualified`, `won`, `lost`, `spam`; default `new`.
* Product submissions accept only a currently published product slug. An invalid or draft slug fails validation with HTTP 422.

### C. API and Abuse Controls
* `POST /api/v1/contact-enquiries` creates a general contact enquiry.
* `POST /api/v1/product-leads` creates a lead for a published Brand Product.
* Both requests require `full_name` (max 255), an RFC-valid `email` (max 255), `message` (10-5000 characters), and `terms_accepted: true`. Product leads also require `product_slug` (max 255).
* `website` is an optional honeypot and must be empty when supplied.
* Successful submissions return HTTP 201 with the standard envelope and `data.id`, `data.status` (`new`), and `data.submitted_at`.
* Submission limits are configurable at 5 per minute and 20 per hour for each normalized email, route, and API-key combination, plus a 120-per-minute API-key and route ceiling.
* Client metadata comes only from the direct transport connection. There is no forwarded `X-Client-IP` contract.

### D. Filament Workflow
* The `Leads` navigation group contains `Contact Enquiries` and `Product Leads` resources.
* Resources support index and review workflows only. Submission identity, content, product reference, snapshot, and metadata are immutable.
* Administrators may edit only `status` and `internal_notes`; public deletion or read APIs are not exposed.

---

## 2. Careers & Job Portal Module (Approved / Implemented)

The Careers domain is implemented in three tables. Its public content and application APIs require the server-side API key. Careers migrations await execution and the module awaits UAT.

### A. Departments
* **Table:** `departments`.
* **Fields:** Unique `name` and `slug`, nullable `description`, non-negative `sort_order`, `is_active`, and timestamps.
* Active departments are ordered by configured order, name, then identifier. The public count includes only currently open jobs. An active department may have zero open jobs. A department cannot be deactivated while it owns a publicly open job.

### B. Job Openings
* **Table:** `job_openings` with a required Department relation.
* **Content:** Required title with a unique slug, short description, display location plus nullable city/region/two-letter country, work mode (`on_site`, `hybrid`, `remote`), employment type (`full_time`, `part_time`, `contract`, `internship`), sanitized rich `overview`, `primary_duties`, and `qualifications`, publication/deadline fields, configured order, and nullable SEO title/description.
* **Workflow:** Status is `draft`, `published`, or `closed`. Drafts may be incomplete. Published/closed records require public content and an active department. Publishing sets the publication time when omitted; future publication and publishing after the deadline are rejected.
* **Visibility:** Lists expose only publicly open jobs: published, already released, deadline not passed, active department. Detail also exposes closed and deadline-expired published jobs after release, with `is_accepting_applications: false`. Drafts, future publications, and jobs in inactive departments remain private.
* **Related Jobs:** Detail returns up to three other publicly open jobs, preferring the same department before configured/newest ordering.

### C. Job Applications
* **Table:** `job_applications` with the job relation, unique public reference, job/department snapshots, applicant fields, private resume metadata, nullable cover letter, consent, direct IP/user-agent metadata, internal notes, timestamps, and status (`applied`, `shortlisted`, `interviewed`, `rejected`, `hired`, `spam`).
* **Submission:** `POST /api/v1/careers/jobs/{slug}/applications` accepts multipart `full_name`, RFC-valid `email`, required `phone`, optional `cover_letter` up to 5000 characters, literal `terms_accepted: true`, optional empty `website` honeypot, and one required PDF/DOC/DOCX resume up to 5 MiB. Unknown body or file fields fail validation.
* **Acknowledgement:** Accepted submissions return HTTP 201 with only `reference`, constant public status `received`, and `submitted_at`. Duplicate applications are allowed and throttled. The internal workflow starts at `applied`.
* **Privacy:** There are no public application read endpoints and no public resume URL. Resumes use private local storage under the Careers prefix, metadata comes from the direct connection, and failed writes clean up uploaded files. Email notifications are deferred.

### D. Public API and Frontend Boundary
* `GET /api/v1/careers/departments` returns active ordered departments with open-job counts.
* `GET /api/v1/careers/jobs` supports `search`, exact department slug, work mode, employment type, sort (`relevance`, `newest`, `deadline_asc`, `title_asc`, `title_desc`), and pagination (`per_page` default 12, maximum 48).
* `GET /api/v1/careers/jobs/{slug}` returns list facts, sanitized rich content, SEO fields, and related jobs.
* All requests reject unknown inputs, use the standard API envelope, require `X-API-Key`, and use read or submission throttling as appropriate.
* Next.js owns canonical URLs, sitemap inclusion, Open Graph output, and JobPosting JSON-LD. It maps `published_at` to `datePosted`, `application_deadline` to `validThrough`, structured location/work/employment facts to schema.org values, and omits or adjusts application actions when `is_accepting_applications` is false.
* The Careers hero, culture content, and Life at Willowood section are static Next.js content and assets. They are not backend-managed.

### E. Filament
* `Careers > Departments` manages department content, active state, and ordering.
* `Careers > Job Openings` manages draft/published/closed openings, rich content, location, publication/deadline, ordering, and SEO fields.
* `Careers > Job Applications` is authenticated, index/review only. Submitted applicant/job/resume metadata is immutable; administrators may update only status and internal notes. `Download Resume` is an authenticated private action and no public file URL is exposed.

### F. Adjacent Static Frontend Decisions
* The Careers hero, culture content, and Life at Willowood section remain static Next.js content.
* OEM and R&D capability pages also remain static Next.js content. No OEM/R&D backend module is planned for the current scope.

---

## 3. News & Media and Newsletter Subscriptions

### A. Newsletter Subscriptions (Approved / Implemented)
* **Table:** `newsletter_subscriptions`.
* **Fields:** Unique normalized `email`; `status` (`subscribed` or `unsubscribed`, default `subscribed`); required `terms_accepted`; source fixed to `footer`; `subscribed_at`; nullable `unsubscribed_at`; direct-transport `ip_address` and `user_agent`; timestamps.
* **API:** API-key-protected `POST /api/v1/newsletter-subscriptions` uses the submission throttle. The strict request accepts only RFC-valid `email` (max 255), literal `terms_accepted: true`, and optional empty-only `website`; additional fields return HTTP 422.
* **Idempotence:** A new address is created, an already-subscribed address remains unchanged, and an unsubscribed address is reactivated with refreshed consent, source, subscription time, and direct-transport metadata. All three outcomes return HTTP 200 with the same standard envelope and constant `data.status: accepted`, so the response does not reveal prior subscription state.
* **Boundaries:** There is no public read or unsubscribe endpoint. Metadata comes only from the direct transport connection; no forwarded client-IP contract exists.
* **Filament:** `Leads > Newsletter Subscriptions` is index/review only. Email, consent, source, timestamps, and transport metadata are read-only; administrators may edit only `status`. There is no create, delete, or CSV export workflow.

### B. News & Media (Approved / Implemented)

The implemented module uses one shared category master and separate news, event, schedule, and gallery records. It does not include event landing-page composition, ticketing, registrations, or RSVPs.

#### Shared Categories
* **Table:** `news_media_categories`.
* **Fields:** `group` (`news` or `event`), `name`, slug unique within the group, nullable description, non-negative `sort_order`, `is_active`, and timestamps.
* Active categories are exposed through `GET /api/v1/news-media/categories`, optionally filtered by exact `group`. Ordering is group, configured order, name, then identifier.

#### News Posts
* **Fields:** News category, title, unique slug, nullable excerpt, featured image, Filament rich content with inline image attachments, author name/avatar, computed read time, status (`draft` or `published`), featured flag, non-negative `sort_order`, nullable publication timestamp, nullable `meta_title`, nullable `meta_description`, and timestamps.
* Publishing requires the public content fields. Read time is calculated from rich-content text. First publication can fill the publication timestamp automatically.
* `GET /api/v1/news-media/news` returns published posts and accepts `search`, exact news-category slug, `featured`, `sort`, `page`, and `per_page`. Relevance order is featured first, configured order, newest publication, then identifier. Explicit sorts are `newest`, `oldest`, `title_asc`, and `title_desc`.
* `GET /api/v1/news-media/news/{slug}` returns a published post with sanitized rendered HTML, SEO fields, and up to six relevance-ordered published posts from the same category.

#### Events and Schedules
* **Event Fields:** Event category, title, unique slug, nullable excerpt, featured image, location, Filament rich content with inline image attachments, status (`draft`, `published`, `cancelled`, or `completed`), non-negative `sort_order`, and timestamps. Events intentionally have no SEO fields.
* **Schedules:** Each event has repeatable, reorderable schedule rows with required `starts_at`, nullable `ends_at`, and a configured order. Non-draft events require at least one schedule.
* `GET /api/v1/news-media/events` returns published events with schedules and accepts exact event-category slug, `upcoming`, `from`, `to`, `sort`, `page`, and `per_page`. Upcoming defaults to true. Default `soonest` and explicit `latest` use the event's first schedule; title sorts are also available.
* `GET /api/v1/news-media/events/{slug}` exposes published, cancelled, and completed events with at least one schedule. It returns sanitized rendered HTML, ordered schedules, and active event gallery images.

#### Unified Image Gallery
* **Table:** `gallery_images` with nullable event relation, image, required alternative text, nullable caption, `is_active`, `show_in_global_gallery`, event-specific order, global order, and timestamps.
* Event images are managed inline on Events and can be enabled for the global gallery without uploading a duplicate file. The standalone Image Gallery resource can create global images and optionally associate them with an event.
* Event detail uses active images in event order. `GET /api/v1/news-media/gallery` uses only active images enabled globally and orders them by global order, then identifier.

#### Administration, API, and Boundaries
* Filament provides four resources under `News & Media`: `News Posts`, `Events`, `Categories`, and `Image Gallery`.
* All six read endpoints require the server-side API key, use the read throttle, reject unknown query parameters, and return the standard response envelope. Lists include Laravel pagination metadata.
* Rich content is rendered through the backend sanitizer before API delivery. Featured images, gallery files, author avatars, and rich-editor attachments currently use Laravel's local public disk.
* Next.js owns page layout, static/decorative assets, sharing controls, canonical URLs, JSON-LD, sitemap generation, and event metadata generation. News-specific SEO values come from the news detail API; events have no backend SEO fields.

---

## 4. Product Catalog Module (Approved Crop Sections Refactor / Implemented)

The user-approved requirements and supplied project Figma screens define this module. Competitor screenshots/documents are reference material only for common agrochemical terminology and possible data points such as composition, dilution, PHI, and MSDS. Their layouts, headings, navigation, naming, and content hierarchy are not the product design and must not be copied unless separately approved.

This module has four fixed catalog groups. Their categories are dynamic and flat; there are no subcategories. Each group has a distinct item schema and must not be modeled as flags on Brand Products.

### A. Catalog Categories (Shared Master)
* **Fields:**
  * `catalog_group` (Enum: `brand_products`, `technical_grade`, `bulk_products`, `exports`)
  * `name` (String, Required)
  * `slug` (String, unique within catalog group)
  * `description` (Text, Nullable)
  * `sort_order` (Integer, Default: 0)
  * `is_active` (Boolean, Default: true)
* Categories can be created, renamed, reordered, enabled, and disabled through Filament.

### B. Brand Products
* **Fields:**
  * `category_id` (Foreign Key to a `brand_products` category)
  * `name` (String, Required; displayed exactly as entered)
  * `slug` (String, Unique)
  * `thumbnail_image` (Single Image Upload; may be empty while draft, required before publishing)
  * `msds_path` (Single PDF Upload; may be empty while draft, required before publishing)
  * `short_description` (Text, Nullable)
  * `formulation` (String, Nullable)
  * `pack_sizes` (JSON Array, Nullable)
  * `registration_no` (String, Nullable)
  * `status` (Enum: `draft`, `published`, Default: `draft`)
  * `sort_order` (Integer, Default: 0; controls relevance order)
  * `meta_title` (String, Nullable)
  * `meta_description` (Text, Nullable)
* There is no separate brand master in the current scope. Willowood is the site/company brand; each product name is stored and displayed as entered.
* Only one product thumbnail is managed. Other decorative product imagery remains static in the frontend for now.

### C. Product Active Ingredients
* **Relation:** Product `HasMany` active ingredient rows.
* **Fields:**
  * `product_id`
  * `name`
  * `concentration` (String, Nullable)
  * `sort_order`

### D. Product Features & Advantages
* **Relation:** Product `HasMany` ordered visual highlight content.
* **Fields:**
  * `product_id`
  * `type` (Enum: `feature`, `advantage`)
  * `title`
  * `description` (Text, Nullable)
  * `sort_order`
* Icons are not stored or returned by the backend. Next.js owns any static icon selection and presentation for these items.

### E. Product Rich Content Sections
* **Relation:** Product `HasMany` ordered document-style sections.
* **Fields:**
  * `product_id`
  * `heading` (e.g. `Product Features`, `Method of Application`, `Direction of Use`, `Mode of Action`)
  * `content` (formatted paragraphs, lists, and emphasis edited using Filament's rich editor or an approved TinyMCE-style editor)
  * `sort_order`
* These sections provide flexible technical prose controlled by the approved project design and actual product content. The headings listed above are examples of common industry content, not mandatory competitor-derived sections.
* This is separate from the icon-based Feature/Advantage cards: cards are short visual highlights, while rich sections hold detailed technical copy.
* Section images are not included in the first version.

### F. Product Crop Sections
* **Relation:** A Brand Product `HasMany` ordered Crop Sections. There is no global Crop master.
* **Physical Table:** `product_crop_recommendations` is retained to avoid an unnecessary table rename.
* **Application Model:** `ProductCropSection`.
* **Fields:**
  * `product_id` (Foreign Key to Brand Products; cascade delete)
  * `crop_name` (String, Required)
  * `crop_slug` (String, backend-generated from `crop_name`)
  * `disease` (Text, Nullable; can contain multiple target pest/disease names)
  * `formulation` (String, Nullable)
  * `dilution` (String, Nullable)
  * `phi` (String, Nullable)
  * `sort_order` (Integer, Default: 0)
* Crop Sections have no images, status, separate Crop relation, or additional application fields.
* Filament manages Crop Sections only through the dedicated related-record page reached by the `Crop Sections` action on a Brand Product row. The main Brand Product form does not embed them.

### G. Technical Grade Items
* **Fields:**
  * `category_id` (Foreign Key to a `technical_grade` category)
  * `name` (Product/chemical name)
  * `class_name` (String, Nullable)
  * `cas_number` (String, Nullable)
  * `status` (Enum: `draft`, `published`)
  * `sort_order`

### H. Bulk Product Items
* **Fields:**
  * `category_id` (Foreign Key to a `bulk_products` category)
  * `name`
  * `class_name` (String, Nullable)
  * `formulation` (String, Nullable)
  * `status` (Enum: `draft`, `published`)
  * `sort_order`

### I. Export Product Items
* **Fields:**
  * `category_id` (Foreign Key to an `exports` category)
  * `name`
  * `active_ingredient` (Text, Nullable)
  * `status` (Enum: `draft`, `published`)
  * `sort_order`

### J. API Behavior
* Brand product list supports search, category, Crop Section `crop_slug`, relevance, name ascending, name descending, and pagination.
* Crop filter options contain only `name` and `slug`, are distinct, and come only from Crop Sections that belong to published products.
* Relevance sorts by backend-managed `sort_order`, then product name for stable results.
* Brand product detail includes ordered active ingredients, visual features/advantages, rich content sections, flat ordered `crop_sections`, the public MSDS URL, and related products.
* Related products are selected randomly from published products in the same category and always exclude the current product.
* Draft records never appear in public API responses.
* Technical Grade, Bulk Products, and Exports have independent table endpoints with category, search, relevance/name sorting, and pagination.
* Product consultation links are configured and rendered by the frontend; no consultation endpoint belongs to this module currently.
* Every endpoint must be included in the maintained OpenAPI 3.1 specification and Swagger UI.

### K. Confirmed First-Version Boundaries
* Each Brand Product has one thumbnail and one MSDS PDF. No TDS, labels, brochures, certificates, image gallery, or section images are included initially.
* Draft products may be incomplete; publishing requires the fields necessary for the public detail page, including the thumbnail and MSDS.
* Rich content uses ordered `heading + content` sections. Visual feature/advantage cards remain a separate structure.
* Consultation destinations remain frontend configuration.
* Scheduling and cron-based publishing are not included.

---

## 5. Testimonials & Reviews Module (Deferred / Future)
* **Fields:**
  * `author_name` (String, Required)
  * `designation` (String, Nullable)
  * `company_name` (String, Nullable)
  * `avatar` (Image Upload)
  * `type` (Enum: `text`, `video`, Default: `text`)
  * `quote` (Text, Visible only if `type == text`)
  * `video_url` (String/URL, Visible only if `type == video`)
  * `video_thumbnail` (Image Upload, Visible only if `type == video`)
  * `rating` (Integer: 1 to 5, Default: 5)
  * `sort_order` (Integer, Default: 0, for drag-and-drop table reordering)
  * `is_featured` (Boolean, Default: false)
  * `is_active` (Boolean, Default: true)

---

## 6. Global Site Settings (Approved / Implemented)
* **Scope:** A required singleton stores shared public-site branding, contact details, footer content, social links, and default SEO fallback values.
* **Branding:** Nullable `site_name`, header logo, footer logo, and favicon; required string `logo_link` with `/` as the initial value.
* **Contact & Footer:** Nullable email, phone, WhatsApp number, address, footer description, and copyright text.
* **Social Links:** Nullable Facebook, Instagram, LinkedIn, and YouTube URLs.
* **SEO Defaults:** Nullable default title, description, and Open Graph image. These are global fallbacks only. Next.js continues to own page-specific SEO. Product Catalog and News Posts keep their backend SEO fields; Events intentionally have no backend SEO fields and rely on Next.js metadata generation.
* **API:** API-key-protected `GET /api/v1/site-settings` uses the read throttle and returns nested `branding`, `contact`, `footer`, `social_links`, and `seo_defaults` data in the standard envelope. A missing singleton returns HTTP 404; the public API has no write endpoint.
* **Filament:** `Settings > Global Site Settings` opens the singleton directly. The approved fields and image uploads are managed on that page; there are no generic list/create/delete pages.
* **Frontend Boundary:** Backend-managed navigation, generic pages, and live chat are explicitly excluded. Next.js owns static navigation, page structure, and static decorative assets.
* **Storage:** Uploads use Laravel's local public disk for the current environment. Persistent production object storage and deployment configuration remain deferred.