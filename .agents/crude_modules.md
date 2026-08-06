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

## 5. Product Catalog Module (Agro-Chemical Specific)

### A. Product Categories
* **Fields:**
  * `name` (String, Required)
  * `slug` (String, Unique)
  * `description` (Text, Nullable)
  * `banner_image` (Image Upload)

### B. Crops
* **Fields:**
  * `name` (String, Required)
  * `slug` (String, Unique)
  * `icon` (Image Upload)

### C. Products
* **Fields:**
  * `title` (String, Required)
  * `slug` (String, Unique)
  * `category_id` (Foreign Key to Product Categories)
  * `image` (Image Upload)
  * `short_description` (Text, Nullable)
  * `description` (Rich Text, Nullable)
  * `tags` (Array/TagsInput, for Systemic, Post-emergence, etc.)
  * `active_ingredient` (String, e.g., "Imazethapyr 10%")
  * `formulation` (String, e.g., "SL (Soluble Liquid)")
  * `packaging` (String, e.g., "1L, 5L, 20L")
  * `registration_no` (String, Nullable)
  * `technical_sheet_pdf` (File Upload, PDF)
  * **Many-to-Many Crops Mapping:** Pivot relation with Crops table.
  * **Key Benefits:** Repeater fields (List of benefits).
  * **Technical Specs:** KeyValue fields (Property -> Value).

### D. Dosage & Application Guides
* **Relation:** `HasMany` relation under Product resource.
* **Fields:**
  * `crop_id` (Foreign Key to Crops)
  * `dosage_rate` (String, e.g., "1.0 - 1.2 L/ha")
  * `timing` (String, e.g., "18-25 days after sowing")
  * `method` (String, e.g., "Foliar Spray")

### E. Sample / Consultation Requests
* **Fields:**
  * `product_id` (Foreign Key to Products, Nullable)
  * `request_type` (Enum: `sample`, `consultation`)
  * `name` (String, Required)
  * `email` (String, Required, Email)
  * `phone` (String, Required)
  * `message` (Text, Nullable)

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
