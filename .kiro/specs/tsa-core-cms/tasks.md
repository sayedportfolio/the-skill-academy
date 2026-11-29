# Implementation Plan: TSA Core CMS Admin Layer

## Overview

Implement the WordPress admin editorial interface for the `tsa-core` plugin. The work adds meta boxes, admin list columns, and expiry/deadline notices for all six custom post types. All new code lives under `wordpress/wp-content/plugins/tsa-core/admin/` and is loaded only when `is_admin()` returns `true`. The plugin's existing `includes/` classes are not modified.

Language: PHP (WordPress plugin, following WordPress Coding Standards).

## Tasks

- [x] 1. Create `admin/class-tsa-admin-constants.php` — shared status constants
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/class-tsa-admin-constants.php`.
  - Declare a non-instantiable class `TSA_Admin_Constants` guarded by `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
  - Define a class constant `JOB_OPPORTUNITY_STATUSES` as a PHP array containing exactly these five strings in this order: `'active'`, `'closed'`, `'expired'`, `'withdrawn'`, `'archived'`.
  - No hooks, no `register()` method, no instantiation.
  - _Requirements: 12.1, 12.4_

- [x] 2. Create `admin/class-tsa-meta-box-base.php` — abstract base class
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/class-tsa-meta-box-base.php`.
  - Declare an `abstract class TSA_Meta_Box_Base` with `protected string $post_type`, `protected string $nonce_action`, `protected string $nonce_name`.
  - Declare three abstract methods: `public static function register(): void`, `protected function register_meta_boxes(): void`, `protected function save_meta( int $post_id ): void`.
  - Implement `protected function pre_save_checks( int $post_id ): bool` — returns `false` if nonce is absent/invalid (`wp_verify_nonce()`), if the user lacks `current_user_can( 'edit_post', $post_id )`, if `wp_is_post_autosave()` returns true, or if `wp_is_post_revision()` returns a truthy value; otherwise returns `true`.
  - Implement `protected function sanitize_text( string $key ): string` — returns `sanitize_text_field( wp_unslash( $_POST[ $key ] ?? '' ) )`.
  - Implement `protected function sanitize_textarea( string $key ): string` — returns `sanitize_textarea_field( wp_unslash( $_POST[ $key ] ?? '' ) )`.
  - Implement `protected function sanitize_url( string $key ): string` — returns `esc_url_raw( wp_unslash( $_POST[ $key ] ?? '' ) )`.
  - Implement `protected function sanitize_date( string $key ): string` — validates the value from `$_POST` matches `/^\d{4}-\d{2}-\d{2}$/` and can be parsed by `\DateTime::createFromFormat('Y-m-d', $value)`; returns the validated string or `''`.
  - Implement `protected function sanitize_status( string $key ): string` — checks the submitted value is in `TSA_Admin_Constants::JOB_OPPORTUNITY_STATUSES` using `in_array( $value, ..., true )`; returns the value or `''`.
  - Implement `protected function sanitize_course_id( string $key ): int` — takes the submitted value as `absint`, calls `get_post( $id )`, confirms the post exists and `get_post_type( $id ) === 'tsa_course'` and `get_post_status( $id ) === 'publish'`; returns the ID or `0`.
  - Implement `protected function render_nonce_field(): void` — calls `wp_nonce_field( $this->nonce_action, $this->nonce_name )`.
  - _Requirements: 3.1, 3.2, 3.3, 3.10, 3.11, 12.2_

- [x] 3. Create `admin/meta-boxes/class-tsa-course-meta-box.php`
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/meta-boxes/class-tsa-course-meta-box.php`.
  - Declare `class TSA_Course_Meta_Box extends TSA_Meta_Box_Base`.
  - Constructor sets `$this->post_type = 'tsa_course'`, `$this->nonce_action = 'tsa_save_course_meta'`, `$this->nonce_name = 'tsa_course_meta_nonce'`.
  - Implement `public static function register(): void` — instantiates `static()` and binds `add_meta_boxes` → `register_meta_boxes()` and `save_post_tsa_course` → `save_meta()`.
  - Implement `register_meta_boxes()` — registers two meta boxes using `add_meta_box()`: `tsa_course_details` ("Course Details", normal context) and `tsa_course_seo` ("SEO", normal context).
  - The Course Details render callback outputs `render_nonce_field()` then one labelled `<input type="text">` or `<textarea>` per field, using `esc_attr( get_post_meta( $post->ID, $key, true ) )` for text inputs and `esc_textarea( get_post_meta( ... ) )` for textareas. Fields: `_tsa_course_audience` (text), `_tsa_course_eligibility` (textarea), `_tsa_course_prerequisites` (textarea), `_tsa_course_duration` (text), `_tsa_course_schedule` (textarea), `_tsa_course_delivery_mode` (text), `_tsa_course_location` (text), `_tsa_course_certificate` (textarea), `_tsa_course_modules` (textarea).
  - The SEO render callback outputs `_tsa_seo_title` (text input) and `_tsa_seo_description` (textarea).
  - **No fee field of any kind is registered, rendered, or saved anywhere in this class.**
  - Implement `save_meta( int $post_id ): void` — calls `pre_save_checks()`; on `false` returns immediately; then calls `update_post_meta()` for each field using the matching sanitizer: `sanitize_text()` for text inputs, `sanitize_textarea()` for textareas. SEO fields use the same pattern.
  - All user-visible strings (labels, box titles) pass through `esc_html__( '...', 'tsa-core' )` or `__( '...', 'tsa-core' )`.
  - _Requirements: 1.1, 1.2, 1.9, 1.10, 2.1, 2.2, 2.7, 3.1–3.11, 4.1, 4.2, 4.5, 5.1, 5.2, 17.2, 18.1, 18.2_

- [x] 4. Create `admin/meta-boxes/class-tsa-job-meta-box.php`
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/meta-boxes/class-tsa-job-meta-box.php`.
  - Declare `class TSA_Job_Meta_Box extends TSA_Meta_Box_Base`.
  - Constructor sets `$this->post_type = 'tsa_job'`, nonce action `'tsa_save_job_meta'`, nonce name `'tsa_job_meta_nonce'`.
  - Implement `register()` binding `add_meta_boxes` and `save_post_tsa_job`.
  - Implement `register_meta_boxes()` — registers three boxes: `tsa_job_details` ("Job Details", normal), `tsa_job_source` ("Source & Verification", normal), `tsa_job_seo` ("SEO", normal).
  - Job Details render callback: `render_nonce_field()`, then fields: `_tsa_job_employer` (text), `_tsa_job_role` (text), `_tsa_job_location` (text), `_tsa_job_work_mode` (text), `_tsa_job_eligibility` (textarea), `_tsa_job_vacancies` (text), `_tsa_job_deadline` (`<input type="date">`), `_tsa_job_status` (`<select>` with empty default + five options from `TSA_Admin_Constants::JOB_OPPORTUNITY_STATUSES`, using `selected()` helper, with each `option value` wrapped in `esc_attr()` and each label in `esc_html()`).
  - Source & Verification render callback: `_tsa_job_source_name` (text), `_tsa_job_source_url` (`<input type="url">` with value via `esc_url()`), `_tsa_job_apply_url` (`<input type="url">`), `_tsa_job_original_date` (date input), `_tsa_job_verified_at` (date input). The nonce is already emitted in the first box; do not emit it again.
  - SEO render callback: `_tsa_seo_title` (text), `_tsa_seo_description` (textarea).
  - Implement `save_meta()` — `pre_save_checks()` guard, then `update_post_meta()` for each field: text fields → `sanitize_text()`, textarea → `sanitize_textarea()`, URL fields → `sanitize_url()`, date fields → `sanitize_date()`, status → `sanitize_status()`.
  - All UI strings wrapped in `__()` / `esc_html__()` with text domain `'tsa-core'`.
  - _Requirements: 1.1, 1.3, 1.9, 1.10, 2.1–2.5, 2.7, 3.1–3.11, 4.1–4.5, 12.1–12.5, 17.2, 18.1, 18.2_

- [x] 5. Create `admin/meta-boxes/class-tsa-opportunity-meta-box.php`
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/meta-boxes/class-tsa-opportunity-meta-box.php`.
  - Declare `class TSA_Opportunity_Meta_Box extends TSA_Meta_Box_Base`.
  - Constructor: `$this->post_type = 'tsa_opportunity'`, nonce action `'tsa_save_opportunity_meta'`, nonce name `'tsa_opportunity_meta_nonce'`.
  - Implement `register()` binding `add_meta_boxes` and `save_post_tsa_opportunity`.
  - Implement `register_meta_boxes()` — three boxes: `tsa_opportunity_details` ("Opportunity Details", normal), `tsa_opportunity_source` ("Source & Verification", normal), `tsa_opportunity_seo` ("SEO", normal).
  - Opportunity Details render callback: `render_nonce_field()`, then: `_tsa_opportunity_provider` (text), `_tsa_opportunity_location` (text), `_tsa_opportunity_work_mode` (text), `_tsa_opportunity_eligibility` (textarea), `_tsa_opportunity_compensation` (text), `_tsa_opportunity_deadline` (date input), `_tsa_opportunity_status` (select with same five options + empty default as jobs).
  - Source & Verification render callback: `_tsa_opportunity_source_name` (text), `_tsa_opportunity_source_url` (url input, `esc_url()`), `_tsa_opportunity_action_url` (url input), `_tsa_opportunity_original_date` (date input), `_tsa_opportunity_verified_at` (date input).
  - SEO render callback: `_tsa_seo_title` (text), `_tsa_seo_description` (textarea).
  - Implement `save_meta()` — same sanitizer mapping as jobs (text, textarea, url, date, status fields handled identically).
  - All UI strings via `__()` / `esc_html__()` with `'tsa-core'`.
  - _Requirements: 1.1, 1.4, 1.9, 1.10, 2.1–2.5, 2.7, 3.1–3.11, 4.1–4.5, 12.1–12.5, 17.2, 18.1, 18.2_

- [x] 6. Create `admin/meta-boxes/class-tsa-news-meta-box.php`
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/meta-boxes/class-tsa-news-meta-box.php`.
  - Declare `class TSA_News_Meta_Box extends TSA_Meta_Box_Base`.
  - Constructor: `$this->post_type = 'tsa_news'`, nonce action `'tsa_save_news_meta'`, nonce name `'tsa_news_meta_nonce'`.
  - Implement `register()` binding `add_meta_boxes` and `save_post_tsa_news`.
  - Implement `register_meta_boxes()` — two boxes: `tsa_news_source` ("Source & Attribution", normal), `tsa_news_seo` ("SEO", normal).
  - Source & Attribution render callback: `render_nonce_field()`, then: `_tsa_news_source_name` (text), `_tsa_news_source_url` (url input, `esc_url()`), `_tsa_news_original_date` (date input), `_tsa_news_verified_at` (date input).
  - SEO render callback: `_tsa_seo_title` (text), `_tsa_seo_description` (textarea).
  - Implement `save_meta()` — `pre_save_checks()` guard, then `sanitize_text()` for source name, `sanitize_url()` for source URL, `sanitize_date()` for both date fields, `sanitize_text()` / `sanitize_textarea()` for SEO fields.
  - _Requirements: 1.1, 1.5, 1.9, 1.10, 2.1–2.4, 2.7, 3.1–3.11, 4.1–4.5, 17.2, 18.1, 18.2_

- [x] 7. Create `admin/meta-boxes/class-tsa-article-meta-box.php`
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/meta-boxes/class-tsa-article-meta-box.php`.
  - Declare `class TSA_Article_Meta_Box extends TSA_Meta_Box_Base`.
  - Constructor: `$this->post_type = 'tsa_article'`, nonce action `'tsa_save_article_meta'`, nonce name `'tsa_article_meta_nonce'`.
  - Implement `register()` binding `add_meta_boxes` and `save_post_tsa_article`.
  - Implement `register_meta_boxes()` — two boxes: `tsa_article_authorship` ("Authorship", normal), `tsa_article_seo` ("SEO", normal).
  - Authorship render callback: `render_nonce_field()`, then: `_tsa_article_byline` (text input), `_tsa_article_sources` (textarea).
  - SEO render callback: `_tsa_seo_title` (text), `_tsa_seo_description` (textarea).
  - Implement `save_meta()` — `pre_save_checks()` guard, `sanitize_text()` for byline and SEO title, `sanitize_textarea()` for sources and SEO description.
  - _Requirements: 1.1, 1.6, 1.9, 1.10, 2.1, 2.2, 2.7, 3.1–3.11, 4.1, 4.2, 4.5, 17.2, 18.1, 18.2_

- [x] 8. Create `admin/meta-boxes/class-tsa-announcement-meta-box.php`
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/meta-boxes/class-tsa-announcement-meta-box.php`.
  - Declare `class TSA_Announcement_Meta_Box extends TSA_Meta_Box_Base`.
  - Constructor: `$this->post_type = 'tsa_announcement'`, nonce action `'tsa_save_announcement_meta'`, nonce name `'tsa_announcement_meta_nonce'`.
  - Implement `register()` binding `add_meta_boxes` and `save_post_tsa_announcement`.
  - Implement `register_meta_boxes()` — two boxes: `tsa_announcement_details` ("Announcement Details", normal), `tsa_announcement_seo` ("SEO", normal).
  - Announcement Details render callback: `render_nonce_field()`, then:
    - `_tsa_announcement_course_id`: a `<select>` populated via `WP_Query( [ 'post_type' => 'tsa_course', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ] )`. First option is `<option value="0">— None —</option>`. Each course option uses `esc_attr( $course->ID )` as value and `esc_html( get_the_title( $course ) )` as label. Use `selected()` to mark the saved ID.
    - `_tsa_announcement_start_at` (date input)
    - `_tsa_announcement_end_at` (date input)
    - `_tsa_announcement_display_until` (date input)
    - `_tsa_announcement_contact` (textarea)
  - SEO render callback: `_tsa_seo_title` (text), `_tsa_seo_description` (textarea).
  - Implement `save_meta()` — `pre_save_checks()` guard, then: `sanitize_course_id()` for `_tsa_announcement_course_id`, `sanitize_date()` for the three date fields, `sanitize_textarea()` for contact, `sanitize_text()` / `sanitize_textarea()` for SEO fields.
  - _Requirements: 1.1, 1.7, 1.9, 1.10, 2.4, 2.6, 2.7, 3.1–3.11, 3.9, 4.1–4.5, 17.2, 18.1, 18.2_

- [~] 9. Checkpoint — verify meta boxes load without fatal errors
  - Activate the plugin on a local WordPress install and confirm wp-admin loads without a fatal error or white screen.
  - Open each of the six CPT edit screens and confirm the expected meta box sections appear with no PHP warnings in `debug.log`.
  - Confirm the `tsa_course` edit screen has no fee-related input, label, or placeholder text anywhere.
  - Ensure all tests pass, ask the user if questions arise.

- [x] 10. Create `admin/class-tsa-admin-columns.php`
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/class-tsa-admin-columns.php`.
  - Declare `class TSA_Admin_Columns` guarded by `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
  - Implement `public static function register(): void` — instantiates `static()` and registers all hooks listed below.
  - **Column definition methods** (each receives `array $columns` and returns `array`):
    - `columns_course()`: add `tsa_delivery_mode` ("Delivery Mode"), `tsa_duration` ("Duration"), `tsa_course_category` ("Course Category").
    - `columns_job()`: add `tsa_status` ("Status"), `tsa_deadline` ("Deadline"), `tsa_employer` ("Employer"), `tsa_verified` ("Last Verified").
    - `columns_opportunity()`: add `tsa_status` ("Status"), `tsa_deadline` ("Deadline"), `tsa_opp_type` ("Type"), `tsa_verified` ("Last Verified").
    - `columns_news()`: add `tsa_source` ("Source"), `tsa_original_date` ("Original Date"), `tsa_verified` ("Last Verified").
    - `columns_article()`: add `tsa_byline` ("Byline"), `tsa_article_topic` ("Topic").
    - `columns_announcement()`: add `tsa_ann_type` ("Type"), `tsa_start_date` ("Start Date"), `tsa_display_until` ("Display Until").
  - **Column render methods** (`render_{type}_column( string $column, int $post_id ): void`):
    - `render_course_column()`: `tsa_delivery_mode` → `meta_cell( $post_id, '_tsa_course_delivery_mode' )`; `tsa_duration` → `meta_cell( $post_id, '_tsa_course_duration' )`; `tsa_course_category` → `taxonomy_cell( $post_id, 'tsa_course_category' )`.
    - `render_job_column()`: `tsa_status` → `echo status_cell( get_post_meta( $post_id, '_tsa_job_status', true ) )`; `tsa_deadline` → `echo esc_html( format_date( get_post_meta( $post_id, '_tsa_job_deadline', true ) ) )`; `tsa_employer` → `meta_cell( $post_id, '_tsa_job_employer' )`; `tsa_verified` → `echo esc_html( format_date( get_post_meta( $post_id, '_tsa_job_verified_at', true ) ) )`.
    - `render_opportunity_column()`: `tsa_status` → `status_cell()` using `_tsa_opportunity_status`; `tsa_deadline` → `format_date` on `_tsa_opportunity_deadline`; `tsa_opp_type` → `taxonomy_cell( $post_id, 'tsa_opportunity_type' )`; `tsa_verified` → `format_date` on `_tsa_opportunity_verified_at`.
    - `render_news_column()`: source → `meta_cell( $post_id, '_tsa_news_source_name' )`; original date → `format_date` on `_tsa_news_original_date`; verified → `format_date` on `_tsa_news_verified_at`.
    - `render_article_column()`: byline → `meta_cell( $post_id, '_tsa_article_byline' )`; topic → `taxonomy_cell( $post_id, 'tsa_article_topic' )`.
    - `render_announcement_column()`: type → `taxonomy_cell( $post_id, 'tsa_announcement_type' )`; start date → `format_date` on `_tsa_announcement_start_at`; display until → `format_date` on `_tsa_announcement_display_until`.
  - **Sortable column declarations**:
    - `sortable_job_columns( array $columns ): array` — adds `'tsa_status' => 'tsa_status'` and `'tsa_deadline' => 'tsa_deadline'`.
    - `sortable_opportunity_columns( array $columns ): array` — adds `'tsa_status' => 'tsa_status'` and `'tsa_deadline' => 'tsa_deadline'`.
  - **`handle_sortable_query( \WP_Query $query ): void`** — guard: `! is_admin() || ! $query->is_main_query()` → return. Determine `$post_type = $query->get( 'post_type' )`. Only proceed for `tsa_job` or `tsa_opportunity`. Map `orderby` → `meta_key`: `'tsa_status'` → `'_tsa_{type}_status'`, `'tsa_deadline'` → `'_tsa_{type}_deadline'`. Set `$query->set( 'meta_key', $meta_key )` and `$query->set( 'orderby', 'meta_value' )`.
  - **Private helpers**:
    - `private function format_date( string $value ): string` — `\DateTime::createFromFormat('Y-m-d', $value)` → `$date->format('d M Y')`, or `'—'` on failure/empty.
    - `private function status_cell( string $status ): string` — if empty, returns `'—'`; otherwise returns `'<span class="tsa-status tsa-status--' . esc_attr( $status ) . '">' . esc_html( ucfirst( $status ) ) . '<span class="screen-reader-text">(' . esc_html( $status ) . ')</span></span>'`.
    - `private function taxonomy_cell( int $post_id, string $taxonomy ): string` — calls `get_the_terms( $post_id, $taxonomy )`; returns `esc_html( $terms[0]->name )` or `'—'`.
    - `private function meta_cell( int $post_id, string $meta_key ): string` — returns `esc_html( get_post_meta( $post_id, $meta_key, true ) )` or `'—'` if the value is an empty string.
  - **Status CSS** — bind `admin_print_styles` to a private method `print_status_styles()` that uses `get_current_screen()` to check the screen ID matches one of `edit-tsa_job` or `edit-tsa_opportunity` before `echo`-ing an inline `<style>` block with colour rules for `tsa-status--active` (green), and muted colours for `closed`/`expired`/`withdrawn`/`archived`.
  - All column header strings via `__( '...', 'tsa-core' )`.
  - _Requirements: 6.1–6.6, 7.1–7.6, 8.1–8.5, 9.1–9.5, 10.1–10.4, 11.1–11.5, 16.1–16.5, 17.2, 18.1, 18.2_

- [x] 11. Create `admin/class-tsa-admin-notices.php`
  - Create the file `wordpress/wp-content/plugins/tsa-core/admin/class-tsa-admin-notices.php`.
  - Declare `class TSA_Admin_Notices` guarded by `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
  - Implement `public static function register(): void` — instantiates `static()` and binds `admin_notices` to `maybe_show_job_deadline_notice`, `maybe_show_opportunity_deadline_notice`, and `maybe_show_announcement_display_until_notice`.
  - Implement `private function get_current_post(): ?\WP_Post` — returns `$GLOBALS['post'] ?? null`.
  - Implement `private function deadline_has_passed( string $date_string ): bool`:
    - `\DateTime::createFromFormat( 'Y-m-d', $date_string, wp_timezone() )` — return `false` on failure.
    - `$deadline->setTime( 23, 59, 59 )`.
    - `$now = new \DateTime( 'now', wp_timezone() )`.
    - Return `$now > $deadline`.
  - Implement `public function maybe_show_job_deadline_notice(): void`:
    1. `$screen = get_current_screen(); if ( ! $screen || $screen->post_type !== 'tsa_job' || $screen->base !== 'post' ) return;`
    2. `$post = $this->get_current_post(); if ( ! $post ) return;`
    3. Read `_tsa_job_status` and `_tsa_job_deadline` from post meta.
    4. If `$status !== 'active'` or `$deadline` is empty, return.
    5. If `$this->deadline_has_passed( $deadline )`, output: `<div class="notice notice-warning is-dismissible"><p><?php esc_html_e( 'The application deadline for this job has passed. Please update the Status field.', 'tsa-core' ); ?></p></div>`.
  - Implement `public function maybe_show_opportunity_deadline_notice(): void` — same logic as job notice but reads `_tsa_opportunity_status`, `_tsa_opportunity_deadline`, and checks `$screen->post_type === 'tsa_opportunity'`. Message identifies the item as an opportunity.
  - Implement `public function maybe_show_announcement_display_until_notice(): void`:
    1. Guard: `$screen->post_type === 'tsa_announcement'` and `$screen->base === 'post'`.
    2. `$post = $this->get_current_post(); if ( ! $post ) return;`
    3. If `$post->post_status !== 'publish'`, return.
    4. Read `_tsa_announcement_display_until`; if empty, return.
    5. If `$this->deadline_has_passed( $display_until )`, output a `notice-info` dismissible notice advising the display-until date has passed.
  - _Requirements: 13.1–13.6, 14.1–14.5, 15.1–15.4, 17.2, 18.1, 18.2_

- [x] 12. Update `tsa-core.php` to load admin classes
  - Modify `wordpress/wp-content/plugins/tsa-core/tsa-core.php`.
  - Inside `tsa_core_load()`, after the four existing `require_once` calls for `includes/`, add an `if ( is_admin() ) { ... }` block that requires the admin files in this exact dependency order:
    1. `admin/class-tsa-admin-constants.php`
    2. `admin/class-tsa-meta-box-base.php`
    3. `admin/meta-boxes/class-tsa-course-meta-box.php`
    4. `admin/meta-boxes/class-tsa-job-meta-box.php`
    5. `admin/meta-boxes/class-tsa-opportunity-meta-box.php`
    6. `admin/meta-boxes/class-tsa-news-meta-box.php`
    7. `admin/meta-boxes/class-tsa-article-meta-box.php`
    8. `admin/meta-boxes/class-tsa-announcement-meta-box.php`
    9. `admin/class-tsa-admin-columns.php`
    10. `admin/class-tsa-admin-notices.php`
  - After the `require_once` calls, still inside the `is_admin()` block, call `::register()` on each class: `TSA_Course_Meta_Box::register()`, `TSA_Job_Meta_Box::register()`, `TSA_Opportunity_Meta_Box::register()`, `TSA_News_Meta_Box::register()`, `TSA_Article_Meta_Box::register()`, `TSA_Announcement_Meta_Box::register()`, `TSA_Admin_Columns::register()`, `TSA_Admin_Notices::register()`.
  - Do not modify `tsa_core_activate()`, `tsa_core_deactivate()`, any constants, or any existing `includes/` require_once calls.
  - _Requirements: 17.1, 17.4, 17.5_

- [~] 13. Final checkpoint — full admin layer verification
  - Confirm the plugin activates cleanly on a local WordPress install with no fatal errors, deprecation notices, or entries in `debug.log`.
  - Verify no admin class files are included on a public frontend page load (add temporary `error_log` statements or use Query Monitor to inspect included files, then remove any temporary code).
  - Confirm REST API requests for each CPT (`/wp-json/wp/v2/{route}`) do not return any TSA meta key values.
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP (none in this plan — all tasks are required).
- Tasks 9 and 13 are manual verification checkpoints; they cannot be executed by an automated coding agent and must be performed on a live local WordPress install.
- The design explicitly assessed property-based testing as not applicable to this feature (admin UI rendering and thin CRUD save handlers). No PBT sub-tasks are included.
- All PHP targets WordPress 6.4+ and PHP 8.1+, following WordPress Coding Standards.
- `wp_timezone()` requires WordPress 5.3+, which is satisfied by the plugin's `Requires at least: 6.4` header.
- The `_tsa_announcement_course_id` course selector query runs only on the `tsa_announcement` edit screen (inside the render callback), not on every admin page load.
- Never add a fee field, fee label, or fee placeholder to `tsa_course` under any task in this plan.

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1"] },
    { "id": 1, "tasks": ["2"] },
    { "id": 2, "tasks": ["3", "4", "5", "6", "7", "8"] },
    { "id": 3, "tasks": ["9"] },
    { "id": 4, "tasks": ["10", "11"] },
    { "id": 5, "tasks": ["12"] },
    { "id": 6, "tasks": ["13"] }
  ]
}
```
