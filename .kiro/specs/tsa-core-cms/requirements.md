# Requirements Document

## Introduction

This feature adds the WordPress admin CMS layer to the `tsa-core` plugin for The Skill Academy website. The plugin already registers six custom post types (`tsa_course`, `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`), five taxonomies, and all custom meta fields via `register_post_meta()`. What is missing is the editorial interface that lets CMS users enter, view, and manage those fields in the WordPress admin.

The feature covers three tightly related concerns:

1. **Meta boxes** — structured input panels on each post-type edit screen for every meta key defined in `class-tsa-meta.php`, following the field specifications in Document 10 (Database & API Spec).
2. **Admin list columns** — meaningful custom columns on each post-type list screen (status, deadline, source, last-verified date) so editors can triage content without opening individual records.
3. **Job and Opportunity status/expiry management** — a controlled-value status field, deadline display, and admin notices that warn editors when a deadline has passed but status has not been updated.

All implementation must follow WordPress coding standards, use nonces and capability checks on every save, sanitize every input, escape every output, and never expose private data publicly or through REST endpoints.

## Glossary

- **CPT**: Custom Post Type — one of the six registered types: `tsa_course`, `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`.
- **Meta Box**: A WordPress admin UI panel rendered on the post edit screen that provides input fields for custom metadata.
- **Meta Key**: A stable machine-readable string used as the key when storing post metadata in `wp_postmeta`. All keys for this project are defined in `class-tsa-meta.php` and Document 10.
- **Admin List Screen**: The WordPress `edit.php` screen listing all records of a CPT (e.g., `edit.php?post_type=tsa_job`).
- **Admin Column**: A sortable or non-sortable column added to an Admin List Screen to display a metadata value alongside the post title.
- **Status Field**: The `_tsa_job_status` or `_tsa_opportunity_status` meta key, which records the real-world availability of a job or opportunity. Allowed values: `active`, `closed`, `expired`, `withdrawn`, `archived`. This is distinct from the WordPress `post_status`.
- **Deadline**: The `_tsa_job_deadline` or `_tsa_opportunity_deadline` meta key, storing the application or enquiry cutoff date as a date string.
- **Last-Verified Date**: The `_tsa_job_verified_at` or `_tsa_opportunity_verified_at` meta key (also `_tsa_news_verified_at`), recording when a content owner last confirmed the information is current.
- **Nonce**: A WordPress one-time token used to verify that a form submission originates from a legitimate admin page request.
- **Capability Check**: A call to `current_user_can()` to confirm the acting user has permission to perform an action before it is executed.
- **Sanitize**: Processing untrusted input to remove or encode unsafe content before storage.
- **Escape**: Encoding stored or computed values at the point of output to prevent injection.
- **Admin_Layer**: The WordPress admin PHP classes and hooks that implement meta boxes, columns, and status notices in this feature.
- **TSA_Core**: The project-owned site functionality plugin at `wordpress/wp-content/plugins/tsa-core/`.

---

## Requirements

### Requirement 1: Meta Box Registration and Rendering

**User Story:** As a CMS editor, I want structured input panels on each post edit screen, so that I can enter and update the custom metadata fields for a content record without having to work in raw database tools.

#### Acceptance Criteria

1. THE Admin_Layer SHALL register one or more meta boxes on the edit screen of each CPT using `add_meta_box()`, hooked to `add_meta_boxes`.
2. WHEN an editor opens a `tsa_course` edit screen, THE Admin_Layer SHALL render input fields for every course meta key defined in `class-tsa-meta.php`: `_tsa_course_audience`, `_tsa_course_eligibility`, `_tsa_course_prerequisites`, `_tsa_course_duration`, `_tsa_course_schedule`, `_tsa_course_delivery_mode`, `_tsa_course_location`, `_tsa_course_certificate`, `_tsa_course_modules`, `_tsa_seo_title`, and `_tsa_seo_description`.
3. WHEN an editor opens a `tsa_job` edit screen, THE Admin_Layer SHALL render input fields for every job meta key: `_tsa_job_employer`, `_tsa_job_role`, `_tsa_job_location`, `_tsa_job_work_mode`, `_tsa_job_eligibility`, `_tsa_job_vacancies`, `_tsa_job_original_date`, `_tsa_job_deadline`, `_tsa_job_verified_at`, `_tsa_job_source_name`, `_tsa_job_source_url`, `_tsa_job_apply_url`, `_tsa_job_status`, `_tsa_seo_title`, and `_tsa_seo_description`.
4. WHEN an editor opens a `tsa_opportunity` edit screen, THE Admin_Layer SHALL render input fields for every opportunity meta key: `_tsa_opportunity_provider`, `_tsa_opportunity_location`, `_tsa_opportunity_work_mode`, `_tsa_opportunity_eligibility`, `_tsa_opportunity_compensation`, `_tsa_opportunity_original_date`, `_tsa_opportunity_deadline`, `_tsa_opportunity_verified_at`, `_tsa_opportunity_source_name`, `_tsa_opportunity_source_url`, `_tsa_opportunity_action_url`, `_tsa_opportunity_status`, `_tsa_seo_title`, and `_tsa_seo_description`.
5. WHEN an editor opens a `tsa_news` edit screen, THE Admin_Layer SHALL render input fields for: `_tsa_news_source_name`, `_tsa_news_source_url`, `_tsa_news_original_date`, `_tsa_news_verified_at`, `_tsa_seo_title`, and `_tsa_seo_description`.
6. WHEN an editor opens a `tsa_article` edit screen, THE Admin_Layer SHALL render input fields for: `_tsa_article_byline`, `_tsa_article_sources`, `_tsa_seo_title`, and `_tsa_seo_description`.
7. WHEN an editor opens a `tsa_announcement` edit screen, THE Admin_Layer SHALL render input fields for: `_tsa_announcement_course_id`, `_tsa_announcement_start_at`, `_tsa_announcement_end_at`, `_tsa_announcement_display_until`, `_tsa_announcement_contact`, `_tsa_seo_title`, and `_tsa_seo_description`.
8. THE Admin_Layer SHALL NOT render a fees input field on any CPT edit screen, because course fees are excluded from Release 1 per the approved PRD.
9. THE Admin_Layer SHALL group related meta fields into logically named meta box sections (for example, a "Course Details" box and a separate "SEO" box for `tsa_course`), to reduce visual clutter for editors.
10. WHEN an editor views a meta box, THE Admin_Layer SHALL display each field's current saved value as the default input value.

---

### Requirement 2: Meta Box Input Field Types

**User Story:** As a CMS editor, I want each meta field to use an appropriate HTML input type, so that I can enter data in a consistent, validated format rather than free-text guessing.

#### Acceptance Criteria

1. THE Admin_Layer SHALL render `<input type="text">` for single-line string fields: employer, role, location, work mode, vacancies, source name, provider, compensation, byline, delivery mode, certificate, audience.
2. THE Admin_Layer SHALL render `<textarea>` for multi-line string fields: eligibility, prerequisites, modules, schedule, article sources, announcement contact, main SEO description fields.
3. THE Admin_Layer SHALL render `<input type="url">` for URL fields: `_tsa_job_source_url`, `_tsa_job_apply_url`, `_tsa_opportunity_source_url`, `_tsa_opportunity_action_url`, `_tsa_news_source_url`.
4. THE Admin_Layer SHALL render `<input type="date">` for date fields: `_tsa_job_original_date`, `_tsa_job_deadline`, `_tsa_job_verified_at`, `_tsa_opportunity_original_date`, `_tsa_opportunity_deadline`, `_tsa_opportunity_verified_at`, `_tsa_news_original_date`, `_tsa_news_verified_at`, `_tsa_announcement_start_at`, `_tsa_announcement_end_at`, `_tsa_announcement_display_until`.
5. THE Admin_Layer SHALL render a `<select>` dropdown for the status fields `_tsa_job_status` and `_tsa_opportunity_status`, containing exactly the five allowed option values: `active`, `closed`, `expired`, `withdrawn`, `archived`, plus an empty default option prompting selection.
6. THE Admin_Layer SHALL render a `<select>` or searchable post-selector for `_tsa_announcement_course_id` that lists published `tsa_course` records by title, allowing the editor to associate an announcement with a specific course.
7. WHERE a field is optional and no value has been saved, THE Admin_Layer SHALL render the input as empty rather than pre-filling a fabricated default value.

---

### Requirement 3: Meta Box Save Handler

**User Story:** As a CMS editor, I want my meta box changes to be saved securely when I update a post, so that the entered data is persisted without risk of unauthorized writes or data corruption.

#### Acceptance Criteria

1. WHEN a post is saved, THE Admin_Layer SHALL verify a nonce generated and embedded in each meta box render callback before processing any save operation for that meta box, using `wp_verify_nonce()`.
2. IF the nonce is absent or invalid for a meta box, THEN THE Admin_Layer SHALL abort the save for that meta box's fields and not update any associated meta key.
3. WHEN a post is saved, THE Admin_Layer SHALL call `current_user_can( 'edit_post', $post_id )` and abort the save if the check fails.
4. WHEN saving a plain text string field, THE Admin_Layer SHALL apply `sanitize_text_field()` before passing the value to `update_post_meta()`.
5. WHEN saving a multi-line text field, THE Admin_Layer SHALL apply `sanitize_textarea_field()` before passing the value to `update_post_meta()`.
6. WHEN saving a URL field, THE Admin_Layer SHALL apply `esc_url_raw()` before passing the value to `update_post_meta()`.
7. WHEN saving a date field, THE Admin_Layer SHALL validate the value matches the `YYYY-MM-DD` format and store an empty string if the value is absent or malformed, rather than storing an invalid date.
8. WHEN saving the status field, THE Admin_Layer SHALL validate the submitted value is one of the five allowed values (`active`, `closed`, `expired`, `withdrawn`, `archived`) and store an empty string if the value is not in that set.
9. WHEN saving `_tsa_announcement_course_id`, THE Admin_Layer SHALL validate the submitted value is a positive integer referencing a post of type `tsa_course` and store zero if the reference is invalid or missing.
10. THE Admin_Layer SHALL skip saving during autosave (`wp_is_post_autosave()`), post revisions (`wp_is_post_revision()`), and bulk-edit requests.
11. THE Admin_Layer SHALL hook all save logic to the `save_post_{post_type}` action to restrict processing to the relevant CPT.

---

### Requirement 4: Output Escaping in Meta Boxes

**User Story:** As a site administrator, I want all values rendered inside meta box HTML to be properly escaped, so that stored content cannot inject scripts or markup into the admin interface.

#### Acceptance Criteria

1. WHEN THE Admin_Layer renders a text input value attribute, THE Admin_Layer SHALL wrap the stored value with `esc_attr()`.
2. WHEN THE Admin_Layer renders a textarea value, THE Admin_Layer SHALL wrap the stored value with `esc_textarea()`.
3. WHEN THE Admin_Layer renders a URL input value attribute, THE Admin_Layer SHALL wrap the stored value with `esc_url()`.
4. WHEN THE Admin_Layer renders option values in a select element, THE Admin_Layer SHALL wrap each option value with `esc_attr()` and each option label with `esc_html()`.
5. THE Admin_Layer SHALL use `wp_nonce_field()` to render nonce inputs inside each meta box, rather than generating nonce HTML manually.

---

### Requirement 5: Course Meta Box — Fee Field Exclusion

**User Story:** As a project maintainer, I want the course edit screen to have no fees input field, so that unconfirmed fee information cannot be accidentally published, in accordance with the PRD exclusion.

#### Acceptance Criteria

1. THE Admin_Layer SHALL NOT register, render, or save any meta key named `_tsa_course_fee`, `_tsa_course_fees`, `fee`, or any variation thereof for the `tsa_course` CPT.
2. THE Admin_Layer SHALL NOT display any label, input, or hint text related to fees on the `tsa_course` edit screen.
3. IF a future change request attempts to add a fees field, THE Admin_Layer's implementation SHALL require a separate approved requirement before that field is introduced.

---

### Requirement 6: Admin List Columns — Jobs

**User Story:** As a CMS editor managing job listings, I want the job list screen to show status, deadline, employer, and last-verified date as columns, so that I can triage and prioritize records without opening each one.

#### Acceptance Criteria

1. THE Admin_Layer SHALL add the following custom columns to the `tsa_job` list screen via the `manage_tsa_job_posts_columns` filter: Status, Deadline, Employer, Last Verified.
2. WHEN THE Admin_Layer renders the Status column for a job, THE Admin_Layer SHALL display the stored `_tsa_job_status` value and visually distinguish `active` (e.g., a green indicator) from `closed`, `expired`, `withdrawn`, and `archived` states using CSS classes, without relying on colour as the sole indicator.
3. WHEN THE Admin_Layer renders the Deadline column for a job, THE Admin_Layer SHALL display the stored `_tsa_job_deadline` date in a human-readable format (DD Mon YYYY) or display a dash if no deadline is set.
4. WHEN THE Admin_Layer renders the Employer column, THE Admin_Layer SHALL display the stored `_tsa_job_employer` value or a dash if none is set.
5. WHEN THE Admin_Layer renders the Last Verified column, THE Admin_Layer SHALL display the stored `_tsa_job_verified_at` date in DD Mon YYYY format or a dash.
6. THE Admin_Layer SHALL output all column cell values through `esc_html()` before rendering.

---

### Requirement 7: Admin List Columns — Career Opportunities

**User Story:** As a CMS editor managing opportunities, I want the opportunity list screen to show status, deadline, opportunity type, and last-verified date, so that I can quickly identify items needing review.

#### Acceptance Criteria

1. THE Admin_Layer SHALL add the following custom columns to the `tsa_opportunity` list screen: Status, Deadline, Type, Last Verified.
2. WHEN THE Admin_Layer renders the Status column for an opportunity, THE Admin_Layer SHALL display the stored `_tsa_opportunity_status` value with the same visual state indicators used for jobs.
3. WHEN THE Admin_Layer renders the Deadline column, THE Admin_Layer SHALL display `_tsa_opportunity_deadline` in DD Mon YYYY format or a dash.
4. WHEN THE Admin_Layer renders the Type column, THE Admin_Layer SHALL display the first assigned `tsa_opportunity_type` taxonomy term or a dash if none is assigned.
5. WHEN THE Admin_Layer renders the Last Verified column, THE Admin_Layer SHALL display `_tsa_opportunity_verified_at` in DD Mon YYYY format or a dash.
6. THE Admin_Layer SHALL escape all column output with `esc_html()`.

---

### Requirement 8: Admin List Columns — News & Updates

**User Story:** As a CMS editor managing news items, I want the news list screen to show source name and original publication date, so that I can verify attribution at a glance.

#### Acceptance Criteria

1. THE Admin_Layer SHALL add the following custom columns to the `tsa_news` list screen: Source, Original Date, Last Verified.
2. WHEN THE Admin_Layer renders the Source column, THE Admin_Layer SHALL display the stored `_tsa_news_source_name` value or a dash.
3. WHEN THE Admin_Layer renders the Original Date column, THE Admin_Layer SHALL display `_tsa_news_original_date` in DD Mon YYYY format or a dash.
4. WHEN THE Admin_Layer renders the Last Verified column, THE Admin_Layer SHALL display `_tsa_news_verified_at` in DD Mon YYYY format or a dash.
5. THE Admin_Layer SHALL escape all column output with `esc_html()`.

---

### Requirement 9: Admin List Columns — Courses

**User Story:** As a CMS editor managing courses, I want the course list screen to show delivery mode and duration, so that I can confirm key facts are populated before publishing.

#### Acceptance Criteria

1. THE Admin_Layer SHALL add the following custom columns to the `tsa_course` list screen: Delivery Mode, Duration, Course Category.
2. WHEN THE Admin_Layer renders the Delivery Mode column, THE Admin_Layer SHALL display the stored `_tsa_course_delivery_mode` value or a dash.
3. WHEN THE Admin_Layer renders the Duration column, THE Admin_Layer SHALL display the stored `_tsa_course_duration` value or a dash.
4. WHEN THE Admin_Layer renders the Course Category column, THE Admin_Layer SHALL display the first assigned `tsa_course_category` taxonomy term or a dash.
5. THE Admin_Layer SHALL escape all column output with `esc_html()`.

---

### Requirement 10: Admin List Columns — Articles

**User Story:** As a CMS editor managing articles, I want the article list screen to show the byline and article topic, so that I can confirm authorship and categorisation without opening each record.

#### Acceptance Criteria

1. THE Admin_Layer SHALL add the following custom columns to the `tsa_article` list screen: Byline, Topic.
2. WHEN THE Admin_Layer renders the Byline column, THE Admin_Layer SHALL display the stored `_tsa_article_byline` value or a dash if none is set.
3. WHEN THE Admin_Layer renders the Topic column, THE Admin_Layer SHALL display the first assigned `tsa_article_topic` taxonomy term or a dash.
4. THE Admin_Layer SHALL escape all column output with `esc_html()`.

---

### Requirement 11: Admin List Columns — Institute Announcements

**User Story:** As a CMS editor managing announcements, I want the announcement list screen to show announcement type, start date, and display-until date, so that I can identify time-sensitive notices at a glance.

#### Acceptance Criteria

1. THE Admin_Layer SHALL add the following custom columns to the `tsa_announcement` list screen: Type, Start Date, Display Until.
2. WHEN THE Admin_Layer renders the Type column, THE Admin_Layer SHALL display the first assigned `tsa_announcement_type` taxonomy term or a dash.
3. WHEN THE Admin_Layer renders the Start Date column, THE Admin_Layer SHALL display `_tsa_announcement_start_at` in DD Mon YYYY format or a dash.
4. WHEN THE Admin_Layer renders the Display Until column, THE Admin_Layer SHALL display `_tsa_announcement_display_until` in DD Mon YYYY format or a dash.
5. THE Admin_Layer SHALL escape all column output with `esc_html()`.

---

### Requirement 12: Status Field Integrity for Jobs and Opportunities

**User Story:** As a project maintainer, I want the status field for jobs and opportunities to only accept the five approved values, so that invalid or inconsistent states cannot enter the database.

#### Acceptance Criteria

1. THE Admin_Layer SHALL define the allowed status values as an explicit PHP array constant or class property: `['active', 'closed', 'expired', 'withdrawn', 'archived']`.
2. WHEN a save handler receives a submitted status value, THE Admin_Layer SHALL check the value against the allowed list using strict comparison and reject any value not in the list.
3. IF a submitted status value is not in the allowed list, THEN THE Admin_Layer SHALL store an empty string for that meta key rather than the invalid value.
4. THE Admin_Layer SHALL use this same allowed-values list in both the save handler and the select field renderer, so that the two are always consistent.
5. THE Admin_Layer SHALL NOT permit the value `open` or any other synonym for `active` as a valid status value.

---

### Requirement 13: Expired Deadline Admin Notices for Jobs

**User Story:** As a CMS editor, I want to see a warning notice when I open a job that has a passed deadline but whose status is still set to `active`, so that I can update the status before visitors see stale information.

#### Acceptance Criteria

1. WHEN an editor opens a `tsa_job` edit screen where `_tsa_job_deadline` is a past date and `_tsa_job_status` is `active`, THE Admin_Layer SHALL display a WordPress admin notice at the top of the page.
2. THE notice SHALL state that the application deadline has passed and prompt the editor to update the status field.
3. THE notice SHALL use the WordPress `notice-warning` CSS class and be dismissible per WordPress admin notice conventions.
4. WHEN `_tsa_job_status` is `closed`, `expired`, `withdrawn`, or `archived`, THE Admin_Layer SHALL NOT display the deadline warning notice, regardless of the deadline date.
5. WHEN `_tsa_job_deadline` is empty, THE Admin_Layer SHALL NOT display the deadline warning notice.
6. THE Admin_Layer SHALL compare dates using the site's configured timezone rather than raw UTC, to avoid false positives near midnight boundaries.

---

### Requirement 14: Expired Deadline Admin Notices for Opportunities

**User Story:** As a CMS editor, I want to see a warning notice when I open an opportunity that has a passed deadline but is still active, so that I can update it before the public site displays stale information.

#### Acceptance Criteria

1. WHEN an editor opens a `tsa_opportunity` edit screen where `_tsa_opportunity_deadline` is a past date and `_tsa_opportunity_status` is `active`, THE Admin_Layer SHALL display the same style of admin warning notice as for jobs.
2. THE notice SHALL identify the item type as an opportunity and prompt the editor to update the status field.
3. WHEN `_tsa_opportunity_status` is `closed`, `expired`, `withdrawn`, or `archived`, THE Admin_Layer SHALL NOT display the warning notice.
4. WHEN `_tsa_opportunity_deadline` is empty, THE Admin_Layer SHALL NOT display the warning notice.
5. THE Admin_Layer SHALL use the site's configured timezone for date comparison.

---

### Requirement 15: Expired Display-Until Admin Notice for Announcements

**User Story:** As a CMS editor, I want to see a notice when I open a published announcement whose display-until date has passed, so that I can decide whether to unpublish or update it.

#### Acceptance Criteria

1. WHEN an editor opens a `tsa_announcement` edit screen where `_tsa_announcement_display_until` is a past date and `post_status` is `publish`, THE Admin_Layer SHALL display a WordPress admin notice advising that the display-until date has passed.
2. THE notice SHALL use the `notice-info` CSS class and be dismissible.
3. WHEN `_tsa_announcement_display_until` is empty, THE Admin_Layer SHALL NOT display this notice.
4. WHEN `post_status` is not `publish` (e.g., draft or pending), THE Admin_Layer SHALL NOT display this notice.

---

### Requirement 16: Admin Column Sortability

**User Story:** As a CMS editor, I want to sort the job and opportunity list screens by status and deadline, so that I can quickly bring the most urgent or outdated records to the top.

#### Acceptance Criteria

1. THE Admin_Layer SHALL register the Status and Deadline columns on the `tsa_job` list screen as sortable columns via `manage_edit-tsa_job_sortable_columns`.
2. THE Admin_Layer SHALL register the Status and Deadline columns on the `tsa_opportunity` list screen as sortable columns via `manage_edit-tsa_opportunity_sortable_columns`.
3. WHEN an editor clicks the Status column header, THE Admin_Layer SHALL modify the list query via the `pre_get_posts` hook to order results by the `_tsa_job_status` or `_tsa_opportunity_status` meta value using `meta_query` with `orderby` set to `meta_value`.
4. WHEN an editor clicks the Deadline column header, THE Admin_Layer SHALL modify the list query to order results by the `_tsa_job_deadline` or `_tsa_opportunity_deadline` meta value.
5. THE Admin_Layer SHALL apply column sorting only on the relevant CPT admin list screen and SHALL NOT modify queries on other screens.

---

### Requirement 17: Code Organisation Within the Plugin

**User Story:** As a developer maintaining the plugin, I want the admin CMS layer to be organized in dedicated class files inside an `admin/` directory, so that admin-only code is separated from core registration code and not loaded on the public frontend.

#### Acceptance Criteria

1. THE TSA_Core plugin SHALL load admin-layer class files only when `is_admin()` returns true.
2. THE Admin_Layer SHALL be implemented in one or more PHP class files located under `wordpress/wp-content/plugins/tsa-core/admin/`.
3. THE Admin_Layer SHALL be organized with at minimum the following logical separation: a class for meta boxes and save handlers, and a class for admin list columns and notices.
4. WHEN the plugin is loaded on a public frontend request, THE Admin_Layer class files SHALL NOT be included, to avoid unnecessary overhead.
5. THE TSA_Core plugin's main loader (`tsa_core_load()`) SHALL require admin class files only inside an `is_admin()` conditional.

---

### Requirement 18: Internationalization of Admin UI Strings

**User Story:** As a developer, I want all admin-facing strings to pass through WordPress translation functions, so that the admin interface can be translated without code changes.

#### Acceptance Criteria

1. THE Admin_Layer SHALL wrap every user-visible string (labels, placeholder text, descriptions, notice messages, column headers) with the appropriate WordPress i18n function: `__()`, `_e()`, or `esc_html__()`.
2. THE Admin_Layer SHALL use `tsa-core` as the text domain for all translation function calls, consistent with the plugin's declared `Text Domain` header.
3. THE Admin_Layer SHALL NOT hard-code admin UI strings outside of translation function wrappers.

---

### Requirement 19: No Public REST Exposure of Meta Box Data

**User Story:** As a site administrator, I want to confirm that the meta fields managed through these meta boxes are not accidentally exposed through public REST endpoints, so that internal editorial metadata stays private.

#### Acceptance Criteria

1. THE Admin_Layer SHALL NOT modify the `show_in_rest` registration of any meta key defined in `class-tsa-meta.php`; all such keys are already registered with `show_in_rest` set to `false`.
2. THE Admin_Layer SHALL NOT register any new REST route or modify existing REST routes as part of meta box or column implementation.
3. WHEN a public REST request is made for a CPT that has meta boxes, THE Admin_Layer SHALL NOT cause any meta key value to appear in the REST response, because those keys are registered with `show_in_rest => false`.
