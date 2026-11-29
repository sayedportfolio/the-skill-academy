# Design Document — TSA Core CMS Admin Layer

## Overview

This document describes the technical design for the WordPress admin CMS layer of the `tsa-core` plugin. The feature adds the editorial interface that sits on top of the already-registered custom post types, taxonomies, and meta keys.

The scope covers three tightly related sub-systems:

1. **Meta boxes** — structured input panels on each CPT edit screen for every meta key defined in `class-tsa-meta.php`.
2. **Admin list columns** — meaningful custom columns on each CPT list screen (status, deadline, source, last-verified date, and type-specific fields).
3. **Status and expiry notices** — admin notices that warn editors when a deadline has passed or a display-until date has expired.

All admin code lives exclusively under `wordpress/wp-content/plugins/tsa-core/admin/` and is loaded only when `is_admin()` returns `true`. No admin class files are included on public frontend requests.

**Property-based testing assessment:** The save handlers perform per-field sanitization on arbitrary user-supplied strings (text, URLs, dates, statuses), and the renderers escape arbitrary stored values into HTML. These are pure input-to-output transformations with universal properties (for example, "for any string input, the stored value equals the sanitizer applied to that input"), so property-based testing is applicable to the save handlers and escaping logic. Rendering, hook wiring, and column registration are tested with examples and smoke tests. The Testing Strategy section uses a dual approach: property-based tests for sanitization and escaping logic, and example-based tests for rendering, hook wiring, and notices.

---

## Architecture

### Guiding principles

- **Admin-only loading.** The main plugin loader gates all admin class file inclusions inside an `is_admin()` conditional. No admin code is included on public requests.
- **One base class for shared behaviour.** A `TSA_Meta_Box_Base` abstract class centralises nonce verification, capability checking, autosave/revision skipping, and per-type sanitization helpers. CPT-specific meta box classes extend it and provide only the parts that differ.
- **One meta box class per CPT.** Each CPT has a dedicated class that knows exactly which meta keys belong to it, how each field is rendered, and how each field is sanitized on save.
- **One unified admin columns class.** All six CPT list-screen column registrations, renderers, and sortable-column declarations live in a single `TSA_Admin_Columns` class. This avoids six nearly identical column classes and centralises the `pre_get_posts` sorting handler.
- **One notices class.** A `TSA_Admin_Notices` class handles all three expiry/deadline notice hooks (jobs, opportunities, announcements) in one place.
- **Shared status constants in one place.** A `TSA_Admin_Constants` class exposes the allowed status value list so that both the meta box renderer and the save handler always reference the same source of truth.
- **WordPress Coding Standards throughout.** All PHP follows WPCS conventions: snake_case for functions and variables, PascalCase for class names, context-appropriate escaping at every output point, sanitization at every save point, nonces via `wp_nonce_field` / `wp_verify_nonce`.

### Component relationship diagram

```mermaid
classDiagram
    class tsa_core_php {
        tsa_core_load()
    }
    class TSA_Admin_Constants {
        STATUS_VALUES
    }
    class TSA_Meta_Box_Base {
        <<abstract>>
        post_type
        nonce_action
        nonce_name
        register()
        register_meta_boxes()
        save_meta()
        pre_save_checks()
        sanitize_text()
        sanitize_textarea()
        sanitize_url()
        sanitize_date()
        sanitize_status()
        sanitize_course_id()
        render_nonce_field()
        get_field_value()
    }
    class TSA_Course_Meta_Box
    class TSA_Job_Meta_Box
    class TSA_Opportunity_Meta_Box
    class TSA_News_Meta_Box
    class TSA_Article_Meta_Box
    class TSA_Announcement_Meta_Box
    class TSA_Admin_Columns
    class TSA_Admin_Notices

    tsa_core_php --> TSA_Admin_Constants : requires (admin only)
    tsa_core_php --> TSA_Meta_Box_Base : requires (admin only)
    TSA_Meta_Box_Base <|-- TSA_Course_Meta_Box
    TSA_Meta_Box_Base <|-- TSA_Job_Meta_Box
    TSA_Meta_Box_Base <|-- TSA_Opportunity_Meta_Box
    TSA_Meta_Box_Base <|-- TSA_News_Meta_Box
    TSA_Meta_Box_Base <|-- TSA_Article_Meta_Box
    TSA_Meta_Box_Base <|-- TSA_Announcement_Meta_Box
    TSA_Admin_Constants <-- TSA_Meta_Box_Base : references STATUS_VALUES
    tsa_core_php --> TSA_Admin_Columns : requires (admin only)
    tsa_core_php --> TSA_Admin_Notices : requires (admin only)
```

### Directory layout

```text
wordpress/wp-content/plugins/tsa-core/
├── tsa-core.php                            main loader (gated requires)
├── includes/
│   ├── post-types/class-tsa-post-types.php
│   ├── taxonomies/class-tsa-taxonomies.php
│   ├── meta/class-tsa-meta.php
│   └── enquiry/class-tsa-enquiry.php
└── admin/
    ├── class-tsa-admin-constants.php       shared constants (status values)
    ├── class-tsa-meta-box-base.php         abstract base class
    ├── meta-boxes/
    │   ├── class-tsa-course-meta-box.php
    │   ├── class-tsa-job-meta-box.php
    │   ├── class-tsa-opportunity-meta-box.php
    │   ├── class-tsa-news-meta-box.php
    │   ├── class-tsa-article-meta-box.php
    │   └── class-tsa-announcement-meta-box.php
    ├── class-tsa-admin-columns.php         all CPT list columns in one class
    └── class-tsa-admin-notices.php         expiry/deadline notices
```

---

## Components and Interfaces

### 1. `TSA_Admin_Constants`

**File:** `admin/class-tsa-admin-constants.php`

A non-instantiable utility class. Its sole purpose is to hold shared constant values so they cannot drift between the select renderer and the save handler.

| Member | Kind | Description |
|---|---|---|
| `STATUS_VALUES` | class constant | The allowed real-world status values for `tsa_job` and `tsa_opportunity`: `active`, `closed`, `expired`, `withdrawn`, `archived`. Order is intentional — `active` first so it appears at the top of the select dropdown. |

No hooks. No registration. Referenced by `TSA_Meta_Box_Base` (both in the status select renderer and in `sanitize_status`) and by `TSA_Admin_Columns` (when mapping status values to CSS classes).

---

### 2. `TSA_Meta_Box_Base` (abstract)

**File:** `admin/class-tsa-meta-box-base.php`

Abstract base class inherited by every CPT meta box class. Provides shared helper methods so that each CPT class only implements the parts that differ.

**Properties:**

| Property | Visibility | Description |
|---|---|---|
| `post_type` | protected string | The CPT slug this meta box class serves (e.g. `tsa_job`). Set by the child constructor. |
| `nonce_action` | protected string | Unique nonce action string per CPT (e.g. `tsa_save_job_meta`). |
| `nonce_name` | protected string | The nonce field's name attribute (e.g. `tsa_job_meta_nonce`). |

**Abstract methods (each child must implement):**

| Method | Description |
|---|---|
| `register()` | Static entry point called by the main loader. Instantiates the class and binds the `add_meta_boxes` and `save_post_{post_type}` hooks. |
| `register_meta_boxes()` | Registers this CPT's meta boxes with WordPress via `add_meta_box()`, one call per logical box. |
| `save_meta( $post_id )` | The save handler. Runs all pre-save guards, then reads each field from the request, sanitizes it with the appropriate helper, and persists it via the WordPress meta API. |

**Concrete helper methods:**

| Method | Description |
|---|---|
| `pre_save_checks( $post_id )` | Runs all four save guards in order and returns a boolean. Returns false (abort) if any of: the nonce is absent or fails verification; the current user lacks `edit_post` capability on this post; the request is an autosave; or the request is a post revision. Also returns false for bulk-edit and quick-edit requests where the meta boxes are not part of the submission. |
| `sanitize_text( $key )` | Reads a plain text value from the request, applies the WordPress text-field sanitizer, and returns the result. Returns an empty string if the key is absent. |
| `sanitize_textarea( $key )` | Reads a multi-line value from the request, applies the WordPress textarea-field sanitizer, and returns the result. Returns an empty string if absent. |
| `sanitize_url( $key )` | Reads a URL value from the request, applies the WordPress raw URL escaper, and returns the result. Returns an empty string if absent. |
| `sanitize_date( $key )` | Reads a date value from the request. Validates it strictly against the `YYYY-MM-DD` shape (four digits, hyphen, two digits, hyphen, two digits) and additionally confirms it is a real calendar date. Returns the value on success; returns an empty string on absence or any mismatch. |
| `sanitize_status( $key )` | Reads a status value from the request. Compares it strictly (type and value) against every entry in `TSA_Admin_Constants::STATUS_VALUES`. Returns the value if it matches one; returns an empty string otherwise. |
| `sanitize_course_id( $key )` | Reads the announcement course ID from the request. Requires a positive integer; then verifies the referenced post exists, is of type `tsa_course`, and is published. Returns the ID on success; returns zero otherwise. |
| `render_nonce_field()` | Emits the nonce field inside each meta box render callback, using `wp_nonce_field()` with the child's `nonce_action` and `nonce_name`. |
| `get_field_value( $post_id, $key )` | Returns the single stored meta value for a key, or an empty string when none is stored. Used by render callbacks so optional fields with no value render empty rather than pre-filled. |

**Hook binding pattern (prose):** Each child class's static `register()` method creates one instance of itself, then binds the instance's `register_meta_boxes` callback to the `add_meta_boxes` action and the instance's `save_meta` callback to the `save_post_{post_type}` action, using the child's `post_type` value to compose the hook name.

---

### 3. CPT Meta Box Classes

Each class extends `TSA_Meta_Box_Base`, sets its `post_type`, `nonce_action`, and `nonce_name` in a constructor, then implements the three abstract methods. All user-visible strings pass through translation functions with the `tsa-core` text domain.

#### `TSA_Course_Meta_Box`

**File:** `admin/meta-boxes/class-tsa-course-meta-box.php`

Registers two meta boxes on `tsa_course`:

| Box ID | Title | Context | Priority |
|---|---|---|---|
| `tsa_course_details` | Course Details | normal | default |
| `tsa_course_seo` | SEO | normal | default |

**Course Details box fields:**

| Meta key | Label | Input type |
|---|---|---|
| `_tsa_course_audience` | Intended Audience | single-line text |
| `_tsa_course_eligibility` | Eligibility | multi-line textarea |
| `_tsa_course_prerequisites` | Prerequisites | multi-line textarea |
| `_tsa_course_duration` | Duration | single-line text |
| `_tsa_course_schedule` | Schedule / Batch | multi-line textarea |
| `_tsa_course_delivery_mode` | Delivery Mode | single-line text |
| `_tsa_course_location` | Location | single-line text |
| `_tsa_course_certificate` | Certificate Details | multi-line textarea |
| `_tsa_course_modules` | Syllabus / Modules | multi-line textarea |

**SEO box fields:**

| Meta key | Label | Input type |
|---|---|---|
| `_tsa_seo_title` | SEO Title | single-line text |
| `_tsa_seo_description` | SEO Description | multi-line textarea |

**Fee field:** No fee field is registered, rendered, or saved — not now and not as a commented-out placeholder.

**Save:** Each field's save uses the sanitizer matching its input type (single-line text uses the text sanitizer; multi-line uses the textarea sanitizer). SEO fields follow the same mapping.

---

#### `TSA_Job_Meta_Box`

**File:** `admin/meta-boxes/class-tsa-job-meta-box.php`

Registers three meta boxes on `tsa_job`:

| Box ID | Title | Context | Priority |
|---|---|---|---|
| `tsa_job_details` | Job Details | normal | default |
| `tsa_job_source` | Source & Verification | normal | default |
| `tsa_job_seo` | SEO | normal | default |

**Job Details box fields:**

| Meta key | Label | Input type |
|---|---|---|
| `_tsa_job_employer` | Employer / Issuer | single-line text |
| `_tsa_job_role` | Role / Post Name | single-line text |
| `_tsa_job_location` | Location | single-line text |
| `_tsa_job_work_mode` | Work Arrangement | single-line text |
| `_tsa_job_eligibility` | Eligibility | multi-line textarea |
| `_tsa_job_vacancies` | Vacancies | single-line text |
| `_tsa_job_deadline` | Application Deadline | date |
| `_tsa_job_status` | Status | select (5 options + empty default) |

**Source & Verification box fields:**

| Meta key | Label | Input type |
|---|---|---|
| `_tsa_job_source_name` | Source Organisation | single-line text |
| `_tsa_job_source_url` | Source URL | URL |
| `_tsa_job_apply_url` | Application URL | URL |
| `_tsa_job_original_date` | Original Publication Date | date |
| `_tsa_job_verified_at` | Last Verified Date | date |

**SEO box fields:** `_tsa_seo_title` (single-line text), `_tsa_seo_description` (multi-line textarea).

**Save:** the status field uses `sanitize_status`; URL fields use `sanitize_url`; date fields use `sanitize_date`; all other fields use the text or textarea sanitizer per their input type.

---

#### `TSA_Opportunity_Meta_Box`

**File:** `admin/meta-boxes/class-tsa-opportunity-meta-box.php`

Registers three meta boxes on `tsa_opportunity`:

| Box ID | Title | Context | Priority |
|---|---|---|---|
| `tsa_opportunity_details` | Opportunity Details | normal | default |
| `tsa_opportunity_source` | Source & Verification | normal | default |
| `tsa_opportunity_seo` | SEO | normal | default |

**Opportunity Details box fields:**

| Meta key | Label | Input type |
|---|---|---|
| `_tsa_opportunity_provider` | Provider / Organisation | single-line text |
| `_tsa_opportunity_location` | Location | single-line text |
| `_tsa_opportunity_work_mode` | Work Arrangement | single-line text |
| `_tsa_opportunity_eligibility` | Eligibility / Prerequisites | multi-line textarea |
| `_tsa_opportunity_compensation` | Compensation / Stipend | single-line text |
| `_tsa_opportunity_deadline` | Deadline | date |
| `_tsa_opportunity_status` | Status | select (5 options + empty default) |

**Source & Verification box fields:**

| Meta key | Label | Input type |
|---|---|---|
| `_tsa_opportunity_source_name` | Source Organisation | single-line text |
| `_tsa_opportunity_source_url` | Source URL | URL |
| `_tsa_opportunity_action_url` | Application / Information URL | URL |
| `_tsa_opportunity_original_date` | Original Publication Date | date |
| `_tsa_opportunity_verified_at` | Last Verified Date | date |

**SEO box fields:** `_tsa_seo_title` (single-line text), `_tsa_seo_description` (multi-line textarea).

Save rules mirror those for jobs.

---

#### `TSA_News_Meta_Box`

**File:** `admin/meta-boxes/class-tsa-news-meta-box.php`

Registers two meta boxes on `tsa_news`:

| Box ID | Title | Context | Priority |
|---|---|---|---|
| `tsa_news_source` | Source & Attribution | normal | default |
| `tsa_news_seo` | SEO | normal | default |

**Source & Attribution box fields:**

| Meta key | Label | Input type |
|---|---|---|
| `_tsa_news_source_name` | Publisher / Source Name | single-line text |
| `_tsa_news_source_url` | Source URL | URL |
| `_tsa_news_original_date` | Original Publication Date | date |
| `_tsa_news_verified_at` | Last Verified Date | date |

**SEO box fields:** `_tsa_seo_title` (single-line text), `_tsa_seo_description` (multi-line textarea).

---

#### `TSA_Article_Meta_Box`

**File:** `admin/meta-boxes/class-tsa-article-meta-box.php`

Registers two meta boxes on `tsa_article`:

| Box ID | Title | Context | Priority |
|---|---|---|---|
| `tsa_article_authorship` | Authorship | normal | default |
| `tsa_article_seo` | SEO | normal | default |

**Authorship box fields:**

| Meta key | Label | Input type |
|---|---|---|
| `_tsa_article_byline` | Byline | single-line text |
| `_tsa_article_sources` | References / Sources | multi-line textarea |

**SEO box fields:** `_tsa_seo_title` (single-line text), `_tsa_seo_description` (multi-line textarea).

---

#### `TSA_Announcement_Meta_Box`

**File:** `admin/meta-boxes/class-tsa-announcement-meta-box.php`

Registers two meta boxes on `tsa_announcement`:

| Box ID | Title | Context | Priority |
|---|---|---|---|
| `tsa_announcement_details` | Announcement Details | normal | default |
| `tsa_announcement_seo` | SEO | normal | default |

**Announcement Details box fields:**

| Meta key | Label | Input type |
|---|---|---|
| `_tsa_announcement_course_id` | Related Course | select (published tsa_course records by title, plus an empty "none" option) |
| `_tsa_announcement_start_at` | Start / Event Date | date |
| `_tsa_announcement_end_at` | End Date | date |
| `_tsa_announcement_display_until` | Display Until | date |
| `_tsa_announcement_contact` | Contact Instruction | multi-line textarea |

**SEO box fields:** `_tsa_seo_title` (single-line text), `_tsa_seo_description` (multi-line textarea).

**Save:** the course ID uses `sanitize_course_id`, which verifies the ID refers to a published `tsa_course` post before storing it, and stores zero otherwise. Date fields use `sanitize_date`; the contact field uses the textarea sanitizer.

---

### 4. `TSA_Admin_Columns`

**File:** `admin/class-tsa-admin-columns.php`

Handles all six CPT list screens in one class. Registers its hooks in a static `register()` method called from the main loader.

**Hooks registered:**

| Hook | Handler | Purpose |
|---|---|---|
| `manage_tsa_course_posts_columns` | `columns_course` | Register course columns |
| `manage_tsa_course_posts_custom_column` | `render_course_column` | Render course cell |
| `manage_tsa_job_posts_columns` | `columns_job` | Register job columns |
| `manage_tsa_job_posts_custom_column` | `render_job_column` | Render job cell |
| `manage_edit-tsa_job_sortable_columns` | `sortable_job_columns` | Declare sortable job columns |
| `manage_tsa_opportunity_posts_columns` | `columns_opportunity` | Register opportunity columns |
| `manage_tsa_opportunity_posts_custom_column` | `render_opportunity_column` | Render opportunity cell |
| `manage_edit-tsa_opportunity_sortable_columns` | `sortable_opportunity_columns` | Declare sortable opportunity columns |
| `manage_tsa_news_posts_columns` | `columns_news` | Register news columns |
| `manage_tsa_news_posts_custom_column` | `render_news_column` | Render news cell |
| `manage_tsa_article_posts_columns` | `columns_article` | Register article columns |
| `manage_tsa_article_posts_custom_column` | `render_article_column` | Render article cell |
| `manage_tsa_announcement_posts_columns` | `columns_announcement` | Register announcement columns |
| `manage_tsa_announcement_posts_custom_column` | `render_announcement_column` | Render announcement cell |
| `pre_get_posts` | `handle_sortable_query` | Modify the main list query for status/deadline sorting |

**Why these hooks:** the `manage_{type}_posts_columns` filter adds the custom column headers; the `manage_{type}_posts_custom_column` action renders each cell; the `manage_edit-{type}_sortable_columns` filter marks columns as clickable sort toggles; and `pre_get_posts` is the canonical WordPress hook to translate an `orderby` request into a meta-based ordering before the SQL is built.

**Column definitions per CPT:**

| CPT | Added columns | Column key and data source |
|---|---|---|
| `tsa_course` | Delivery Mode, Duration, Course Category | delivery mode from `_tsa_course_delivery_mode`; duration from `_tsa_course_duration`; category from first `tsa_course_category` term |
| `tsa_job` | Status, Deadline, Employer, Last Verified | status from `_tsa_job_status`; deadline from `_tsa_job_deadline`; employer from `_tsa_job_employer`; verified from `_tsa_job_verified_at` |
| `tsa_opportunity` | Status, Deadline, Type, Last Verified | status from `_tsa_opportunity_status`; deadline from `_tsa_opportunity_deadline`; type from first `tsa_opportunity_type` term; verified from `_tsa_opportunity_verified_at` |
| `tsa_news` | Source, Original Date, Last Verified | source from `_tsa_news_source_name`; original date from `_tsa_news_original_date`; verified from `_tsa_news_verified_at` |
| `tsa_article` | Byline, Topic | byline from `_tsa_article_byline`; topic from first `tsa_article_topic` term |
| `tsa_announcement` | Type, Start Date, Display Until | type from first `tsa_announcement_type` term; start date from `_tsa_announcement_start_at`; display until from `_tsa_announcement_display_until` |

**Method responsibilities:**

| Method | Responsibility |
|---|---|
| `register()` | Binds all fifteen hooks listed above. |
| `columns_course` / `columns_job` / `columns_opportunity` / `columns_news` / `columns_article` / `columns_announcement` | Each receives the default column array and returns it with the CPT's custom columns inserted after the title column. |
| `render_course_column` / `render_job_column` / `render_opportunity_column` / `render_news_column` / `render_article_column` / `render_announcement_column` | Each receives the current column key and post ID; switches on the column key and delegates to the appropriate shared helper, echoing the escaped result. |
| `sortable_job_columns` / `sortable_opportunity_columns` | Each receives the sortable column array and returns it with the status and deadline column keys added, mapped to their meta-key sort identifiers. |
| `handle_sortable_query( $query )` | Guards the query (main admin query, correct screen, recognised orderby), then sets the meta key and orders by meta value. See logic below. |
| `format_date( $value )` | Converts a stored `YYYY-MM-DD` value into the human-readable `DD Mon YYYY` display format, or returns a dash when empty or malformed. |
| `status_cell( $status )` | Returns the HTML-escaped status value wrapped in a labelled span with a CSS class derived from the value, so `active` is visually distinguished from the other four states without relying on colour alone. |
| `taxonomy_cell( $post_id, $taxonomy )` | Returns the first term name assigned to the post for that taxonomy, or a dash if none. |
| `meta_cell( $post_id, $meta_key )` | Returns the HTML-escaped stored meta value, or a dash if empty. |

**Status cell rendering (prose):** the `status_cell` helper wraps the status value in a span carrying two CSS classes: a generic status class and a value-specific modifier class (for example, `tsa-status tsa-status--active`). The visible text is the human-readable status label, and a visually hidden span additionally identifies the state in text, so colour is never the sole indicator. The CSS rules for the five state classes are output as a small inline style block on the relevant admin list screens only, added through the `admin_print_styles` action and gated to the job and opportunity list-screen IDs. This avoids a separate stylesheet dependency for what amounts to a few rules.

**Sortable query handling (prose):** `handle_sortable_query` runs on every `pre_get_posts` call but exits early unless all of the following hold: the query is the main query, the request context is an admin list screen, the queried post type is `tsa_job` or `tsa_opportunity`, and the requested orderby matches one of the declared sortable identifiers. When all guards pass, it sets the query's meta key to the status or deadline meta key corresponding to the orderby, and sets the ordering to meta value. Because dates are stored as `YYYY-MM-DD`, lexicographic meta-value ordering produces correct chronological ordering.

**Date formatting (prose):** `format_date` parses the stored value against the strict `YYYY-MM-DD` shape using the site timezone as a parsing reference; on success it returns the value formatted as day, abbreviated month, four-digit year (e.g. `15 Jun 2025`); on any parse failure or empty input it returns a dash.

---

### 5. `TSA_Admin_Notices`

**File:** `admin/class-tsa-admin-notices.php`

Handles three notice types. All are hooked to `admin_notices`, which fires on every admin screen. Each handler checks the current screen and the global post object before rendering anything.

**Method responsibilities:**

| Method | Responsibility |
|---|---|
| `register()` | Binds each of the three notice handlers to the `admin_notices` action. |
| `maybe_show_job_deadline_notice()` | Renders the job deadline warning when applicable. |
| `maybe_show_opportunity_deadline_notice()` | Renders the opportunity deadline warning when applicable. |
| `maybe_show_announcement_display_until_notice()` | Renders the announcement display-until info notice when applicable. |
| `get_current_post()` | Returns the global post object on a post edit screen, or null otherwise. |
| `deadline_has_passed( $date_string )` | Returns whether the given date, interpreted in the site's configured timezone, is before the current moment. |

**`maybe_show_job_deadline_notice()` logic flow (prose):**

1. Call the WordPress current-screen API and confirm the screen's post type is `tsa_job` and the screen base is the post edit screen. Return early otherwise.
2. Obtain the current post object via `get_current_post()`; return early if absent.
3. Read the stored job status and deadline meta values.
4. If the status is not `active`, return without rendering. This covers the four non-active statuses regardless of the deadline date.
5. If the deadline value is empty, return without rendering.
6. Evaluate `deadline_has_passed` on the deadline value; if the deadline has not passed, return without rendering.
7. Otherwise, output a WordPress admin notice div using the `notice-warning` class and the dismissible convention, whose message states that the application deadline has passed and prompts the editor to update the status field.

**`maybe_show_opportunity_deadline_notice()` logic flow (prose):** identical structure, but the screen post type check is `tsa_opportunity`, the meta keys are the opportunity status and deadline, and the message identifies the item as an opportunity rather than a job.

**`maybe_show_announcement_display_until_notice()` logic flow (prose):**

1. Confirm the screen's post type is `tsa_announcement` and the screen base is the post edit screen. Return early otherwise.
2. Obtain the current post object; return early if absent.
3. Confirm the post's WordPress status is `publish`; return early for any other status (draft, pending, etc.).
4. Read the stored display-until value; return early if empty.
5. Evaluate `deadline_has_passed`; if not passed, return without rendering.
6. Otherwise, output an admin notice div using the `notice-info` class and the dismissible convention, advising that the display-until date has passed and the editor should decide whether to unpublish or update the announcement.

**`deadline_has_passed()` logic (prose):** the method parses the date string against the strict `YYYY-MM-DD` shape, constructing the deadline as an end-of-day timestamp (23:59:59 on the deadline date) in the site's configured timezone. It then compares that against the current moment, also in the site's configured timezone, via the WordPress timezone API (`wp_timezone()`). If the parse fails, the method returns false, so a malformed stored date never triggers a spurious notice. Using the site's configured timezone avoids false positives near midnight boundaries: an editor whose site runs on a non-UTC timezone sees warnings based on local midnight, not UTC midnight.

---

### 6. Changes to `tsa-core.php`

The main loader function `tsa_core_load()` currently requires the four `includes/` class files unconditionally. The change adds a conditional block after those requires, evaluated only when the current request is an admin request.

Inside that block, the loader requires the admin class files in dependency order:

1. The constants class (no dependencies).
2. The abstract meta box base class (depends on constants).
3. Each of the six CPT meta box classes (all depend on the base class).
4. The columns class (independent; no base-class dependency).
5. The notices class (independent).

Immediately after the requires, the loader calls each admin class's static `register()` method so the hooks are bound before WordPress processes further hook-registered callbacks.

No changes are needed to the activation or deactivation routines: the admin layer registers no rewrite-affecting content, so the existing activation flush remains sufficient.

The existing `includes/` classes are not modified. The admin layer is purely additive and reads from the meta keys that `class-tsa-meta.php` already registers.

**Loading sequence (prose):** when WordPress fires `plugins_loaded`, the loader runs. On a public frontend request, only the four include files are loaded and the admin directory is never touched. On an admin request, the same four include files load first (post types, taxonomies, meta, enquiry), followed by the admin files in the order above, followed by each admin class's `register()` call binding its hooks. This satisfies the requirement that admin class files are not included on public frontend requests.

**Hook interaction diagram:**

```mermaid
flowchart TD
    PL[plugins_loaded] --> LOAD[tsa_core_load]
    LOAD --> PT[TSA_Post_Types::register]
    LOAD --> TX[TSA_Taxonomies::register]
    LOAD --> MT[TSA_Meta::register]
    LOAD --> EQ[TSA_Enquiry::register]
    LOAD --> ADMIN{is_admin?}
    ADMIN -- Yes --> CMB[TSA_Course_Meta_Box::register]
    ADMIN -- Yes --> JMB[TSA_Job_Meta_Box::register]
    ADMIN -- Yes --> OMB[TSA_Opportunity_Meta_Box::register]
    ADMIN -- Yes --> NMB[TSA_News_Meta_Box::register]
    ADMIN -- Yes --> AMB[TSA_Article_Meta_Box::register]
    ADMIN -- Yes --> ANMB[TSA_Announcement_Meta_Box::register]
    ADMIN -- Yes --> COL[TSA_Admin_Columns::register]
    ADMIN -- Yes --> NOT[TSA_Admin_Notices::register]
    CMB --> AMB_HOOK[add_meta_boxes + save_post_tsa_course]
    JMB --> JMB_HOOK[add_meta_boxes + save_post_tsa_job]
    COL --> COL_HOOKS[manage_*_columns + pre_get_posts]
    NOT --> NOT_HOOKS[admin_notices x3]
```

---

## Data Models

No new data structures or database tables are introduced. The admin layer reads from and writes to the meta keys already registered by `class-tsa-meta.php`, stored in the standard WordPress post meta table via the standard get and update meta APIs.

The one structural addition within the admin layer is the shared status-values constant in `TSA_Admin_Constants`, which acts as the single source of truth for the five allowed status values. It is referenced by the status select renderer, the status save sanitizer, and the column status cell helper, so all three remain consistent by construction.

**Announcement course selector data flow:** the course selector in the announcement meta box needs the set of published `tsa_course` posts. At render time, the meta box runs a standard post query for published course records ordered by title ascending, without pagination limits, and builds the select's option list from the ID and title of each result. This query executes only on the `tsa_announcement` edit screen.

**Meta value lifecycle (prose):** an editor enters a value in a meta box field and updates the post. The save handler validates and sanitizes the submitted value per the field's type, then writes it via the update meta API. On the next render, the meta box reads the stored value and displays it as the input's default. When a field is optional and nothing has been saved, the input renders empty. Invalid submissions (malformed dates, disallowed statuses, non-course IDs) are stored as empty values or zero rather than being persisted as-is, so the editor sees a blank field and can re-enter a correct value.

---

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Saved text equals sanitized input

*For any* string submitted to a single-line text meta field (with a valid nonce, capable user, and non-autosave request), the value stored in post meta is exactly the result of applying the WordPress text-field sanitizer to the submitted string.

**Validates: Requirements 3.4**

### Property 2: Saved textarea content equals sanitized input

*For any* string submitted to a multi-line meta field, the stored value is exactly the result of applying the WordPress textarea-field sanitizer to the submitted string.

**Validates: Requirements 3.5**

### Property 3: Saved URL equals raw-escaped input

*For any* string submitted to a URL meta field, the stored value is exactly the result of applying the WordPress raw URL escaper to the submitted string.

**Validates: Requirements 3.6**

### Property 4: Date fields accept only valid YYYY-MM-DD values

*For any* string submitted to a date meta field, the stored value is either the identical string when it matches the strict `YYYY-MM-DD` shape and is a real calendar date, or the empty string otherwise.

**Validates: Requirements 3.7**

### Property 5: Status fields accept only the five allowed values

*For any* string submitted to a status meta field, the stored value is either one of the five allowed values (`active`, `closed`, `expired`, `withdrawn`, `archived`) when the submitted string strictly equals one of them, or the empty string otherwise. No synonym (including `open`) is ever stored.

**Validates: Requirements 3.8, 12.2, 12.3, 12.5**

### Property 6: Invalid nonce or capability aborts all writes

*For any* save request where the nonce is absent, invalid, or the current user lacks the edit capability for the post, no meta key handled by that meta box is written.

**Validates: Requirements 3.1, 3.2, 3.3**

### Property 7: Rendered input values are escaped copies of stored values

*For any* stored meta value, the rendered meta box output contains the corresponding escaping function applied to that value in the field's value attribute (attribute-escaped for text and URL inputs, textarea-escaped for textareas, URL-escaped for URL inputs).

**Validates: Requirements 4.1, 4.2, 4.3**

### Property 8: Rendered inputs default to saved values, or empty

*For any* meta key and any stored value, rendering the meta box produces an input whose default value equals the stored value; and for any meta key with no stored value, the input's default value is empty.

**Validates: Requirements 1.10, 2.7**

### Property 9: Column cells show value or dash

*For any* post and any column, the rendered cell either displays the post's stored meta value or taxonomy term in the specified human-readable format (dates as day, abbreviated month, year), or a single dash when the value is empty, absent, or malformed.

**Validates: Requirements 6.3, 6.4, 6.5, 7.3, 7.4, 7.5, 8.2, 8.3, 8.4, 9.2, 9.3, 10.2, 11.3, 11.4**

### Property 10: Status cells carry a value-derived class

*For any* allowed status value, the rendered status column cell contains a CSS class derived from that status value, so every state is visually distinguishable without colour alone.

**Validates: Requirements 6.2, 7.2**

### Property 11: All column output is HTML-escaped

*For any* stored meta value or taxonomy term name, the rendered column cell output is exactly the value passed through the HTML escaper, never the raw value.

**Validates: Requirements 6.6, 7.6, 8.5, 9.5, 10.4, 11.5**

### Property 12: Deadline notice appears exactly when conditions hold

*For any* job or opportunity post whose status is `active` and whose deadline is a past date (in the site's configured timezone), the deadline warning notice is rendered on its edit screen; and for any job or opportunity where the status is not `active` or the deadline is empty or in the future, no notice is rendered.

**Validates: Requirements 13.1, 13.4, 13.5, 14.1, 14.3, 14.4**

### Property 13: Announcement notice appears exactly when conditions hold

*For any* announcement post whose post status is `publish` and whose display-until date is in the past, the display-until info notice is rendered; and for any announcement whose post status is not `publish` or whose display-until is empty or in the future, no notice is rendered.

**Validates: Requirements 15.1, 15.3, 15.4**

### Property 14: Sorting modifies only the target query

*For any* admin list request on the job or opportunity list screen ordering by the status or deadline sortable column, the query's ordering is set to the corresponding meta value; and for any other request (any other screen, any other post type, any non-main query), the query is left unmodified.

**Validates: Requirements 16.3, 16.4, 16.5**

### Reflection on property consolidation

Properties 1–3 (per-type sanitization) were kept separate rather than merged because each maps to a distinct sanitizer and a distinct requirement clause; merging them would obscure per-type traceability. Property 9 consolidates what would otherwise be fourteen near-identical per-column properties into a single universal statement, since every column cell follows the same value-or-dash pattern. Property 11 similarly consolidates all six escaping requirements. Property 5 consolidates the three status-validation clauses and the synonym-rejection clause, since all are instances of the same allowed-set membership check. Properties 12 and 13 consolidate positive and negative notice conditions into biconditional form, avoiding four separate properties for show/suppress on each type. Properties 6, 8, and 14 are unique in form and cannot be consolidated further.

---

## Error Handling

**Save handler errors:**

- Failed nonce verification: the save is silently aborted. No data is written.
- Failed capability check: the save is silently aborted.
- Invalid date value: an empty string is stored. The editor sees a blank date input on reload and can re-enter the value.
- Invalid status value: an empty string is stored. The select displays the empty default option on reload.
- Invalid course ID: zero is stored. The selector shows no course selected on reload.
- Autosave, revision, and bulk-edit requests: skipped entirely, with no writes.

**Admin notice errors:**

- If the current-screen API returns null (for example during AJAX requests), all notice handlers return early immediately.
- If the global post is absent or not of the expected post type, handlers return early.
- If date parsing fails on a malformed stored date, the passed-deadline check returns false, so no spurious notices are shown.

**Column render errors:**

- Empty meta value: the cell displays a dash.
- No taxonomy term assigned: the cell displays a dash.
- Malformed date in meta: the cell displays a dash.
- All column output is HTML-escaped before printing.

---

## Testing Strategy

**Dual approach.** Property-based tests cover the sanitization and escaping logic, where input variation across many generated strings reveals edge cases (whitespace-only strings, special characters, near-miss dates, status synonyms). Example-based unit tests cover rendering, hook wiring, and notice behaviour, where a handful of concrete scenarios suffice. Manual verification covers end-to-end admin flows in a browser.

### Property-based tests

Use a PHP property-based testing library appropriate to the project's established test stack. Each property test runs a minimum of 100 generated inputs and is tagged with a comment referencing the design property it validates.

| Property test | Generator | Assertion |
|---|---|---|
| Text sanitizer round-trip (Property 1) | Arbitrary strings including whitespace, entities, scripts | Stored value equals text sanitizer applied to input |
| Textarea sanitizer round-trip (Property 2) | Arbitrary multi-line strings | Stored value equals textarea sanitizer applied to input |
| URL sanitizer round-trip (Property 3) | Arbitrary strings including valid and invalid URLs | Stored value equals raw URL escaper applied to input |
| Date validation (Property 4) | Mix of valid dates and malformed strings (wrong separators, month 13, day 32, empty, whitespace) | Stored value is input when valid, empty string otherwise |
| Status validation (Property 5) | Allowed values, synonyms, random strings, mixed case | Stored value is an allowed value or empty string |
| Rendered escaping (Property 7) | Stored values with quotes, angle brackets, ampersands | Rendered attribute equals escaped value |
| Empty-field rendering (Property 8) | Meta keys with no stored value | Input default is empty |

### Example-based unit tests

| Test | Input | Expected outcome |
|---|---|---|
| Course meta box renders all fields | Open a `tsa_course` edit screen | All nine course fields plus two SEO fields present |
| Job meta box renders all fields | Open a `tsa_job` edit screen | All job fields present, grouped into three boxes |
| Status select contains exactly six options | Render status field | Five allowed values plus one empty default |
| No fee field on course | Render course meta box | No field whose name contains "fee" or "fees" |
| Missing nonce aborts save | Submit without nonce | No meta update occurs |
| Autosave skipped | Autosave request | No meta update occurs |
| Course ID — valid course | Valid published tsa_course ID submitted | That ID is stored |
| Course ID — invalid ID | Non-existent or wrong post-type ID | Zero is stored |
| Course ID — non-integer | String value submitted | Zero is stored |
| Announcement course selector lists published courses | Render announcement meta box with course fixtures | All published courses appear by title |
| Job columns registered | Filter columns on job list screen | Status, Deadline, Employer, Last Verified present |
| Status cell active | Stored status `active` | Cell contains `tsa-status--active` class and label text |
| Date column valid | Stored deadline `2025-06-15` | Cell displays `15 Jun 2025` |
| Date column empty | No deadline stored | Cell displays dash |
| Taxonomy column — term assigned | First term assigned | Term name displayed |
| Taxonomy column — no term | No terms assigned | Dash displayed |
| Sortable query applied | Orderby status on job list screen | Query ordered by status meta value |
| Sortable query not applied elsewhere | Same orderby on a different post-type screen | Query unmodified |
| Job deadline notice shown | Status active, deadline yesterday | Warning notice present |
| Job deadline notice suppressed: status closed | Status closed, deadline yesterday | No notice |
| Job deadline notice suppressed: empty deadline | Status active, no deadline stored | No notice |
| Announcement notice shown | Published, display-until yesterday | Info notice present |
| Announcement notice suppressed: draft | Draft post status, display-until yesterday | No notice |
| Announcement notice suppressed: future | Published, display-until tomorrow | No notice |

### Smoke tests

- Meta box hooks registered for all six CPTs on plugin load in an admin context.
- Save hooks bound to the CPT-specific save actions.
- Admin class files not included on frontend requests (verified by checking the conditional gate).
- All meta keys remain with REST visibility disabled after the admin layer loads; no REST routes registered.

### Manual verification checklist

After implementation, manually verify on a WordPress test install:

- Each CPT edit screen shows the expected meta boxes with no fee field on `tsa_course`.
- Saving each field persists correctly and re-opens with the saved value.
- Status select shows the five values and an empty default.
- Announcement course selector lists published courses; selecting one and saving stores that course's ID.
- Job list screen shows Status, Deadline, Employer, Last Verified columns.
- Clicking Status or Deadline column header sorts the list.
- Opening a job with a past deadline and active status shows the warning notice; changing status to closed and saving removes it.
- Opening a published announcement with a past display-until date shows the info notice.
- No admin code is loaded on a public frontend request.

---

## Design Decisions and Rationale

**One unified columns class vs. six per-CPT column classes.** The column rendering logic for all CPTs shares the same four helpers (date formatting, status cell, taxonomy cell, meta cell). Splitting into six classes would duplicate those helpers or require another shared base class. A single `TSA_Admin_Columns` with six pairs of filter and action hooks is simpler to maintain and easier to audit.

**Abstract base class vs. trait for shared meta box logic.** A trait would work but would scatter the post type, nonce action, and nonce name properties across each concrete class with no enforcement. The abstract base class requires every CPT meta box class to declare the three abstract methods, provides instance-based helpers that can access the child's nonce configuration, and makes the inheritance relationship explicit and readable.

**CPT-specific save hook vs. the generic save hook.** Using the post-type-specific save action means each class only receives save calls for its own CPT. There is no need for an early post-type guard, which reduces the number of functions called per save and keeps each class self-contained.

**Site timezone for date comparison.** The WordPress timezone API (`wp_timezone()`, available since WordPress 5.3) returns the site's configured timezone object based on the timezone string or offset option. Using it ensures that an editor on a non-UTC site sees deadline warnings based on local midnight, not UTC midnight, which avoids false positives near midnight boundaries.

**End-of-day deadline comparison.** Treating a deadline date as passing at end-of-day (23:59:59 in the site timezone) rather than at start-of-day means a job whose deadline is today is not yet flagged as expired. This matches how humans read a deadline date: the opportunity remains open through that day.

**Inline styles for status column colours vs. an enqueued stylesheet.** The status CSS is two to three rules covering five colour-coded states. Registering a separate stylesheet handle, adding a file, and enqueuing it on the right screen adds more code than the CSS itself. An inline style block gated to the relevant screen is proportionate for this scope and avoids a new asset dependency. If the plugin later adds a wider admin style system, these rules can migrate to a proper stylesheet.

**No REST changes.** The existing meta registration already sets REST visibility to false for every key. The admin layer does not register REST routes, does not modify REST response preparation, and does not change any existing registration. Meta values remain private.

**Instance-based meta box classes rather than purely static.** The meta box render and save callbacks need access to the child's configuration (post type, nonce names, field lists). Instantiating once in `register()` and binding instance methods keeps the hooks self-contained while still providing the shared base-class helpers to the instance.
