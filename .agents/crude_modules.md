# Crude MVP Modules List (Draft Concepts)

This file contains the initial draft concepts and schema suggestions for all modules, collected from pre-discussion wireframes. **These are not final** and will be refined and iterated module-by-module before implementation.

---

## 1. Contact Inquiries Module
* **Description:** Public B2B contact form submissions stored in DB and managed via Filament.
* **Database Fields:**
  * `name` (String, Required)
  * `email` (String, Required, Email)
  * `message` (Text, Required)
  * `terms_accepted` (Boolean, Required)
  * `status` (Enum: `new`, `in_progress`, `resolved`, Default: `new`)
  * `ip_address` (String, Nullable, for spam prevention)
* **Filament Configuration:**
  * Group: Leads / Inquiries
  * Columns: name, email, status (badge), created_at
  * Actions: View, Edit Status, Delete

---

## 2. Careers & Job Portal Module
Divided into 3 tables:

### A. Departments (Master Table)
* **Fields:**
  * `title` (String, Required)
  * `slug` (String, Unique)
  * `is_active` (Boolean, Default: true)

### B. Jobs / Career Openings
* **Fields:**
  * `title` (String, Required)
  * `slug` (String, Unique)
  * `department_id` (Foreign Key to Departments)
  * `location` (String, Default: "Bhopal, Madhya Pradesh, India")
  * `employment_type` (Enum: `full_time`, `part_time`, `contract`, `remote`)
  * `contract_type` (String, e.g., "Permanent Position")
  * `overview` (Rich Text)
  * `duties` (Rich Text / Repeater)
  * `qualifications` (Rich Text / Repeater)
  * `application_deadline` (Date, Nullable)
  * `is_active` (Boolean, Default: true)

### C. Job Applications
* **Fields:**
  * `job_id` (Foreign Key to Jobs, Disabled in Admin Form)
  * `full_name` (String, Required)
  * `email` (String, Required, Email)
  * `phone` (String, Nullable)
  * `resume_path` (File Upload, PDF/DOCX allowed, max 5MB)
  * `cover_letter` (Text, Nullable)
  * `status` (Enum: `applied`, `shortlisted`, `interviewed`, `rejected`, `hired`, Default: `applied`)

---

## 3. Blog System & Newsletter Subscriptions

### A. Newsletter Subscriptions
* **Fields:**
  * `email` (String, Required, Unique)
  * `status` (Enum: `subscribed`, `unsubscribed`, Default: `subscribed`)
  * `subscribed_at` (Timestamp, Default: now)
* **Filament Polish:** Export CSV action to sync with newsletter services.

### B. Blog Categories (Master)
* **Fields:**
  * `name` (String, Required)
  * `slug` (String, Unique)
  * `is_active` (Boolean, Default: true)

### C. Blog Posts
* **Fields:**
  * `title` (String, Required)
  * `slug` (String, Unique)
  * `category_id` (Foreign Key to Blog Categories)
  * `featured_image` (Image Upload)
  * `excerpt` (Text, Nullable)
  * `content` (Rich Text, Required)
  * `author_name` (String, Default: "Full Name")
  * `read_time` (Integer, minutes)
  * `published_at` (Date, Default: now)
  * `is_published` (Boolean, Default: true)
  * `meta_title` (String, Nullable)
  * `meta_description` (Text, Nullable)

---

## 4. Events & Registrations Module

### A. Event Categories (Master)
* **Fields:**
  * `name` (String, Required)
  * `slug` (String, Unique)
  * `is_active` (Boolean, Default: true)

### B. Events
* **Fields:**
  * `title` (String, Required)
  * `slug` (String, Unique)
  * `event_category_id` (Foreign Key to Event Categories)
  * `event_date` (DateTime, Required)
  * `location` (String, Required)
  * `description` (Rich Text, Required)
  * `status` (Enum: `upcoming`, `sold_out`, `completed`, `cancelled`, Default: `upcoming`)
  * `max_seats` (Integer, Nullable)
  * `is_active` (Boolean, Default: true)

### C. Event Registrations / RSVPs
* **Fields:**
  * `event_id` (Foreign Key to Events)
  * `name` (String, Required)
  * `email` (String, Required, Email)
  * `phone` (String, Nullable)
  * `seats_booked` (Integer, Default: 1)
  * `status` (Enum: `confirmed`, `cancelled`, `attended`, Default: `confirmed`)

---

## 5. Product Catalog Module (Approved Crop Sections Refactor / Implemented)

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

## 6. Testimonials & Reviews Module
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
