# Implementation Plan: TSA Theme Static Pages

## Overview

Implements the six static/fallback PHP templates, one scoped CSS file, the About page meta box, the Contact Details settings page, the conditional stylesheet enqueue, and the search post-type exclusion hook. All work targets `wordpress/wp-content/themes/tsa-theme/` and `wordpress/wp-content/plugins/tsa-core/`. No new database tables; all content flows through WordPress core APIs.

## Tasks

- [ ] 1. Create `assets/css/pages/static.css` with all scoped styles
  - Create the directory `wordpress/wp-content/themes/tsa-theme/assets/css/pages/` and the file `static.css`
  - Declare a file-level comment block: package `TSA_Theme`, description "Styles scoped to static and fallback page templates"
  - Write the `.tsa-prose` block: `max-width: min(70ch, 100%)`, paragraph spacing `1em` bottom margin, heading spacing (`1.5em` top / `0.5em` bottom for `h2`–`h4`), list indentation `1.5em`, link colour `var(--tsa-color-teal)` with underline, hover darkens; scope all rules strictly inside `.tsa-prose` to avoid leaking
  - Write About page section rules: `.tsa-about__section` soft background panels using `var(--tsa-color-aqua)` and `var(--tsa-color-cream)` at reduced opacity; `var(--tsa-space-12)` between sections on desktop, `var(--tsa-space-10)` on mobile; `.tsa-about__cta` centered button row with `var(--tsa-space-6)` gap; mobile: buttons stack full-width
  - Write Contact page rules: `.tsa-contact__methods` two-column grid on `min-width: 768px` (label ≈ 140 px, value: remaining), single-column stacked on mobile; `.tsa-contact__method` row spacing `var(--tsa-space-4)` with bottom border using the neutral border token; `.tsa-contact__form-wrapper` top margin `var(--tsa-space-12)`; privacy link paragraph in small-text sizing and muted colour
  - Write Search page rules: `.tsa-search-results` vertical list with `var(--tsa-space-6)` gap; `.tsa-search-result` horizontal card layout extending `.tsa-card`; `.tsa-badge` flush-right on desktop, below title on mobile; title links teal + underline-on-hover; excerpt in `var(--tsa-color-text-muted)` and `type-small`; `.tsa-search-empty` centered column with `var(--tsa-space-20)` vertical padding; `.tsa-search-empty__links` flex row on desktop, stacked on mobile
  - Add a `@media (prefers-reduced-motion: reduce)` block at end of file that suppresses any About section entrance-transition animations and sets an immediate visible state; preserve all focus-ring and contrast states
  - Confirm no raw hex values appear anywhere in the file — all colours via `var(--tsa-…)` tokens; all spacing via `var(--tsa-space-…)` tokens; breakpoints at 768 px and 992 px only
  - _Requirements: 11.1, 11.2, 11.3, 11.4, 11.5, 11.6, 11.7, 11.8, 12.8_

- [ ] 2. Add About page meta box and Contact Details settings to `tsa-core`
  - [ ] 2.1 Create `wordpress/wp-content/plugins/tsa-core/admin/class-tsa-about-meta-box.php`
    - Define class `TSA_About_Meta_Box` with a static `register()` method that calls `add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_box' ) )` and `add_action( 'save_post', array( __CLASS__, 'save' ) )`
    - `add_meta_box()` method: calls WordPress core `add_meta_box()` for the `page` post type with the display callback below, but only when `get_post_type( $post ) === 'page'` and (`get_page_template_slug( $post->ID ) === 'page-about.php'` or `$post->post_name === 'about'`)
    - `render()` callback: outputs a nonce field with action `tsa_about_meta_save` and three `<textarea>` fields for keys `tsa_about_mission`, `tsa_about_vision`, `tsa_about_approach`; each pre-populated with `esc_textarea( get_post_meta( $post->ID, '{key}', true ) )`
    - `save()` handler: guard with `defined('DOING_AUTOSAVE') && DOING_AUTOSAVE` early return; verify nonce with action `tsa_about_meta_save`; check `current_user_can( 'edit_post', $post_id )`; sanitize each textarea with `sanitize_textarea_field()`; write via `update_post_meta()`
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_
  - [ ] 2.2 Create `wordpress/wp-content/plugins/tsa-core/admin/class-tsa-contact-settings.php`
    - Define class `TSA_Contact_Settings` with a static `register()` method hooking `admin_menu` → `add_settings_page()` and `admin_init` → `register_settings()`
    - `add_settings_page()`: calls `add_options_page()` restricted to `manage_options`
    - `register_settings()`: registers five options `tsa_contact_phone`, `tsa_contact_whatsapp_url`, `tsa_contact_email`, `tsa_contact_address`, `tsa_contact_maps_url` using `register_setting()` with sanitize callbacks: `sanitize_text_field` for phone and address, `sanitize_email` + `is_email()` validation for email (call `add_settings_error()` and discard on failure), `esc_url_raw()` for the two URL fields (discard if the sanitized value differs from the raw input)
    - `render_page()`: outputs the settings form with `settings_fields()`, `do_settings_sections()`, and `submit_button()`; wrap in `<div class="wrap">`
    - `render_field_{key}()` callbacks: each outputs the appropriate `<input>` or `<textarea>` using `esc_attr( get_option( '{key}' ) )` for the value
    - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5_
  - [ ] 2.3 Require both new admin classes from `tsa-core.php` inside `tsa_core_load()`
    - Add two `require_once` lines in `tsa_core_load()`: `TSA_CORE_DIR . 'admin/class-tsa-about-meta-box.php'` and `TSA_CORE_DIR . 'admin/class-tsa-contact-settings.php'`
    - Call `TSA_About_Meta_Box::register()` and `TSA_Contact_Settings::register()` after requiring their files
    - _Requirements: 2.1, 4.1_
  - [ ]* 2.4 Write unit tests for meta box and settings save handlers
    - Test: meta box display condition returns true for the About page slug and `page-about.php` template, false for other pages
    - Test: `save()` with a valid nonce and `edit_post` capability stores sanitized value; rejects nonce failure; rejects insufficient capability
    - Test: `save()` with an XSS textarea payload stores the stripped value, not the raw HTML
    - Test: contact settings sanitize callback discards an invalid email and calls `add_settings_error()`; stores a valid email
    - Test: contact settings sanitize callback discards a malformed URL and stores an empty string; stores a valid HTTPS URL
    - _Requirements: 2.3, 2.4, 2.5, 4.2, 4.3, 4.4_

- [ ] 3. Update `functions.php` — conditional enqueue and search hook
  - [ ] 3.1 Add conditional enqueue of `static.css` inside `tsa_enqueue_assets()`
    - After the existing `wp_enqueue_style` calls, add a conditional block: if any of `is_page_template('page-about.php')`, `is_page_template('page-contact.php')`, `is_page_template('page-privacy-policy.php')`, `is_singular('post')`, `is_search()`, or `is_page() && ! is_page_template('page-about.php') && ! is_page_template('page-contact.php') && ! is_page_template('page-privacy-policy.php')` is true, call `wp_enqueue_style( 'tsa-theme-static', TSA_THEME_URL . '/assets/css/pages/static.css', array( 'tsa-theme-components' ), TSA_THEME_VERSION )`
    - Confirm the dependency handle `tsa-theme-components` matches the handle registered in `functions.php` for `components.css`; adjust if the existing handle name differs
    - _Requirements: 11.9_
  - [ ] 3.2 Add `pre_get_posts` callback in `inc/template-functions.php`
    - Define function `tsa_exclude_cpts_from_search( WP_Query $query )`: guard with `! is_admin() && $query->is_search() && $query->is_main_query()`; inside the guard call `$query->set( 'post_type', array( 'post', 'page', 'tsa_course' ) )`; return early otherwise without touching the query
    - Hook it: `add_action( 'pre_get_posts', 'tsa_exclude_cpts_from_search' )`
    - _Requirements: 10.1, 10.2, 10.3, 10.4, 10.5_
  - [ ]* 3.3 Write unit tests for the enqueue conditional and the `pre_get_posts` callback
    - Test: `tsa_exclude_cpts_from_search` sets `post_type` to `['post','page','tsa_course']` when `is_search` and `is_main_query` and `!is_admin` are all true
    - Test: callback does not alter the query when `is_admin()` is true
    - Test: callback does not alter the query when `is_main_query()` is false
    - _Requirements: 10.2, 10.3, 10.4_

- [ ] 4. Create `page.php` — generic page fallback template
  - Create `wordpress/wp-content/themes/tsa-theme/page.php`
  - File header comment: `@package TSA_Theme`; no `Template Name:` tag so WordPress selects it automatically as the fallback for all Pages without an assigned template
  - Structure: `get_header()` → `<main id="main-content">` → `<div class="tsa-container">` → `get_template_part( 'template-parts/global/breadcrumb' )` → `while ( have_posts() ) : the_post();` loop containing `<h1><?php echo esc_html( get_the_title() ); ?></h1>` then `the_content()` → `endwhile` → close `.tsa-container` and `</main>` → `get_footer()`
  - Add no invented structural copy, section headings, or hardcoded text beyond the loop functions
  - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5, 6.6, 6.7, 6.8, 12.1, 12.2, 13.1, 13.2_

- [ ] 5. Create `single.php` — generic post fallback template
  - Create `wordpress/wp-content/themes/tsa-theme/single.php`
  - File header comment: `@package TSA_Theme`
  - Structure: `get_header()` → `<main id="main-content">` → `<div class="tsa-container">` → `get_template_part( 'template-parts/global/breadcrumb' )` → `while ( have_posts() ) : the_post();` loop containing: `<h1><?php echo esc_html( get_the_title() ); ?></h1>`, then `<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>`, then `the_content()` → `endwhile` → close `.tsa-container` and `</main>` → `get_footer()`
  - Add no comments section, author bio, or social sharing (Requirement 7.8); those are reserved for a future `single-post.php` specialist template
  - _Requirements: 7.1, 7.2, 7.3, 7.4, 7.5, 7.6, 7.7, 7.8, 12.1, 12.2, 13.1, 13.2_

- [ ] 6. Create `page-privacy-policy.php`
  - Create `wordpress/wp-content/themes/tsa-theme/page-privacy-policy.php`
  - File header comment must include `Template Name: Privacy Policy` and `@package TSA_Theme`
  - Structure: `get_header()` → `<main id="main-content">` → `<div class="tsa-container">` → `get_template_part( 'template-parts/global/breadcrumb' )` → loop → `<h1><?php echo esc_html( get_the_title() ); ?></h1>` → `<div class="tsa-prose"><?php the_content(); ?></div>` → end loop → close `.tsa-container` and `</main>` → `get_footer()`
  - Add no hardcoded privacy wording, section labels, or structural headings; `the_content()` is the sole source of all visible text
  - Do not call `get_the_privacy_policy_link()` within this template (it is the destination, not a linker); that call belongs in `page-contact.php` and the footer
  - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.6, 5.7, 5.8, 5.9, 12.1, 12.2, 13.1, 13.2_

- [ ] 7. Checkpoint — verify foundation files
  - Ensure all tests pass. Confirm `static.css` has no raw hex values (run `grep -P "#[0-9a-fA-F]{3,8}" static.css`). Confirm `page.php` and `single.php` have no `Template Name:` header comment. Confirm `page-privacy-policy.php` declares `Template Name: Privacy Policy`. Ask the user if any questions arise before continuing.

- [ ] 8. Create `page-about.php`
  - [ ] 8.1 Implement the `page-about.php` template file
    - Create `wordpress/wp-content/themes/tsa-theme/page-about.php`
    - File header comment must include `Template Name: About` and `@package TSA_Theme`
    - Structure (in order): `get_header()` → `<main id="main-content">` → `<div class="tsa-container tsa-about">` → `get_template_part( 'template-parts/global/breadcrumb' )` → standard WordPress loop (`while ( have_posts() ) : the_post();`) enclosing `<h1>` and `the_content()`; inside the loop, when `get_the_content()` is empty emit the HTML comment `<!-- TODO: Institute overview copy required from authorized representative -->` as the only content of the intro section and nothing visible → `endwhile`
    - After the loop, retrieve `$mission = get_post_meta( get_the_ID(), 'tsa_about_mission', true )`, `$vision = get_post_meta( get_the_ID(), 'tsa_about_vision', true )`, `$approach = get_post_meta( get_the_ID(), 'tsa_about_approach', true )`
    - For each field: if non-empty, render `<section class="tsa-about__section tsa-about__section--{modifier}"><h2 class="tsa-about__section-heading">…</h2><div class="tsa-about__section-body"><?php echo esc_html( $field ); ?></div></section>`; if empty, emit `<!-- TODO: {Field name} required from authorized representative -->` and omit the section wrapper entirely — no empty container, no visible whitespace
    - Render CTA block: `<section class="tsa-about__cta"><div class="tsa-about__cta-actions"><a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="tsa-btn tsa-btn--primary">…</a><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="tsa-btn tsa-btn--secondary">…</a></div></section>`
    - Close `.tsa-container` and `</main>` → `get_footer()`
    - Add no invented facts, founding date, faculty details, statistics, awards, or accreditations anywhere in the template file
    - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 1.7, 1.8, 1.9, 1.10, 1.11, 1.12, 1.13, 2.6, 12.1, 12.2, 12.7, 13.1, 13.2, 14.1_
  - [ ]* 8.2 Write integration tests for `page-about.php`
    - Test: template renders `<main id="main-content">` and exactly one `<h1>`
    - Test: breadcrumb contains "Home" (linked) and the page title (current, no link)
    - Test: all three custom field values present → all three `<section>` blocks render with correct `<h2>` text, escaped
    - Test: all three custom field values absent → no `<section>` wrappers in output; HTML comment placeholders present in source
    - Test: only mission present → mission section renders; vision and approach absent with their comments
    - Test: CTA block contains anchors to `/courses/` and `/contact/`
    - Test: title string containing `<script>alert(1)</script>` renders as `&lt;script&gt;alert(1)&lt;/script&gt;` in `<h1>`
    - Test: empty page body → HTML comment placeholder in source, no visible paragraph
    - _Requirements: 1.1–1.13, 2.6, 13.1, 14.1_

- [ ] 9. Create `page-contact.php`
  - [ ] 9.1 Implement the `page-contact.php` template file
    - Create `wordpress/wp-content/themes/tsa-theme/page-contact.php`
    - File header comment must include `Template Name: Contact` and `@package TSA_Theme`
    - Structure: `get_header()` → `<main id="main-content">` → `<div class="tsa-container tsa-contact">` → loop → `<h1><?php echo esc_html( get_the_title() ); ?></h1>` → `the_content()` → end loop
    - Contact-methods section: `<section class="tsa-contact__methods"><h2 class="tsa-contact__methods-heading">…</h2>` then one conditional block per option key, using `get_option( '{key}' )`: phone → `<a href="tel:<?php echo esc_attr( $phone ); ?>" aria-label="Call the institute at <?php echo esc_attr( $phone ); ?>"><?php echo esc_html( $phone ); ?></a>`; WhatsApp URL → `<a href="<?php echo esc_url( $wa ); ?>">WhatsApp</a>`; email → `<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>`; address → `<address><?php echo esc_html( $address ); ?></address>`; maps URL → `<a href="<?php echo esc_url( $maps ); ?>" rel="noopener noreferrer">View on map</a>`; for each absent value emit `<!-- TODO: {field} required -->` and render nothing visible
    - Enquiry form: `<?php get_template_part( 'template-parts/forms/enquiry-form', null, array( 'context' => 'general' ) ); ?>`
    - Privacy link: retrieve `$privacy_url = get_privacy_policy_url()`; render `<p class="tsa-contact__privacy-link"><a href="<?php echo esc_url( $privacy_url ); ?>">Privacy Policy</a></p>` only when `$privacy_url` is non-empty; omit the paragraph entirely otherwise
    - Close `.tsa-container` and `</main>` → `get_footer()`
    - Add no fabricated phone, email, WhatsApp, address, map link, or social URL
    - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 3.6, 3.7, 3.8, 3.9, 3.10, 4.6, 4.7, 4.8, 4.9, 4.10, 4.11, 4.12, 12.1, 12.2, 12.4, 13.1, 13.2, 14.2_
  - [ ]* 9.2 Write integration tests for `page-contact.php`
    - Test: all five option values present → all five contact elements render with correctly escaped attributes and text
    - Test: phone option empty → no `<a href="tel:…">` in output; HTML comment placeholder in source
    - Test: enquiry form included via `get_template_part` with `context = 'general'` in args array
    - Test: `get_privacy_policy_url()` returns a URL → privacy link renders using `esc_url()`
    - Test: `get_privacy_policy_url()` returns empty string → privacy link paragraph absent
    - Test: email option value containing `"><img src=x>` renders escaped in both `href` attribute and visible text
    - _Requirements: 3.5, 3.7, 3.8, 4.7–4.12, 12.4, 13.1, 14.2_

- [ ] 10. Create `search.php`
  - [ ] 10.1 Implement the `search.php` template file
    - Create `wordpress/wp-content/themes/tsa-theme/search.php`
    - File header comment: `@package TSA_Theme`
    - Structure: `get_header()` → `<main id="main-content">` → `<div class="tsa-container tsa-search">`
    - **Results branch** (`if ( have_posts() )`): render `<h1 class="tsa-search__header">Search results for: <?php echo esc_html( get_search_query() ); ?></h1>` → `<ul class="tsa-search-results">` → loop: each result as `<li><article class="tsa-search-result">` containing `<h2 class="tsa-search-result__title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>`, `<p class="tsa-search-result__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>`, and `<div class="tsa-search-result__meta"><span class="tsa-badge"><?php $pto = get_post_type_object( get_post_type() ); echo $pto ? esc_html( $pto->labels->singular_name ) : ''; ?></span></div>` → `endwhile` → `</ul>` → `get_template_part( 'template-parts/global/pagination' )`
    - **Empty-state branch** (`else`): when `get_search_query()` is empty string, render `<section class="tsa-search-empty"><h2 class="tsa-search-empty__heading">Enter a search term to find what you are looking for</h2>` and `get_search_form()`; when `get_search_query()` is non-empty, render the full empty state with heading, suggestion, two navigation links, and the search form
    - Do not create a new `WP_Query` instance; use the global `$wp_query` populated by WordPress (and already filtered by the `pre_get_posts` callback from task 3.2)
    - Add no fabricated result titles, course names, or placeholder content
    - Close `.tsa-container` and `</main>` → `get_footer()`
    - _Requirements: 8.1, 8.2, 8.3, 8.4, 8.5, 8.6, 8.7, 8.8, 8.9, 9.1, 9.2, 9.3, 9.4, 9.5, 12.1, 12.2, 12.5, 13.1, 13.2, 14.4_
  - [ ]* 10.2 Write integration tests for `search.php`
    - Test: results present → each result renders as `<article class="tsa-search-result">` with linked `<h2>`, excerpt, and post-type badge
    - Test: post-type badge text matches `singular_name` for `post`, `page`, and `tsa_course`
    - Test: `have_posts()` false + non-empty query → empty state renders with query echoed back (escaped), two navigation links, and search form
    - Test: no query string (empty `get_search_query()`) → "enter a term" empty state; no "results for ''" text
    - Test: XSS payload in search query → appears escaped in `<h1>` and empty-state heading
    - Test: `get_search_form()` output present in empty state
    - Test: `get_post_type_object()` returning null → badge renders with no text, no PHP notice
    - _Requirements: 8.3–8.9, 9.1–9.5, 12.5, 13.1_

- [ ] 11. Final checkpoint — run static checks and confirm wiring
  - Run PHPCS with the WordPress ruleset against the six new template files, `tsa-core/admin/class-tsa-about-meta-box.php`, `tsa-core/admin/class-tsa-contact-settings.php`, the modified `functions.php`, and `inc/template-functions.php`. All `WordPress.Security.EscapeOutput` sniff violations must be zero.
  - Confirm no `echo` on a raw `get_option()` or `get_post_meta()` return exists: `grep -rn "echo.*get_option\|echo.*get_post_meta" tsa-theme/ tsa-core/`.
  - Confirm `static.css` contains no raw hex values: `grep -P "#[0-9a-fA-F]{3,8}" assets/css/pages/static.css`.
  - Ensure all automated tests pass. Ask the user if any questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for a faster MVP build.
- Each task references specific requirements from `requirements.md` for traceability.
- No property-based tests apply — the design document confirms property-based testing is not applicable to WordPress PHP template rendering.
- The dependency order from the user is reflected in the wave graph: CSS and plugin admin classes first, then functions.php hooks, then the simplest templates, then those with admin-data dependencies.
- Checkpoint tasks 7 and 11 carry no task numbers and are placed in their own waves.
- The `pre_get_posts` callback (task 3.2) must be in place before `search.php` (task 10) is tested end-to-end; they appear in separate waves accordingly.

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1", "2.1", "2.2"] },
    { "id": 1, "tasks": ["2.3"] },
    { "id": 2, "tasks": ["2.4", "3.1", "3.2"] },
    { "id": 3, "tasks": ["3.3", "4", "5", "6"] },
    { "id": 4, "tasks": ["7"] },
    { "id": 5, "tasks": ["8.1", "9.1"] },
    { "id": 6, "tasks": ["8.2", "9.2", "10.1"] },
    { "id": 7, "tasks": ["10.2"] },
    { "id": 8, "tasks": ["11"] }
  ]
}
```
