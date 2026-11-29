# Implementation Plan: TSA Theme — Career & Updates Section

## Overview

Implement the complete Career & Updates section of `tsa-theme`: one hub page template, five archive templates, five single-post templates, three shared template parts, one CSS file, one JavaScript file, one PHP helper/hook file, and the required modifications to `functions.php`. All files are added under `wordpress/wp-content/themes/tsa-theme/`. The five custom post types and their meta keys are already registered in the `tsa-core` plugin and must not be modified here.

The implementation order follows the dependency chain in the approved spec: CSS tokens and helper functions must exist before template parts; template parts must exist before the templates that call them.

---

## Tasks

- [ ] 1. Create `assets/css/pages/career-updates.css` and `assets/js/career-updates.js`
  - Create `assets/css/pages/career-updates.css` with all nine CSS sections from the design: file header/documentation comment, hub layout, archive listing layout, item card styles, source attribution styles, share buttons, single-post detail layout, responsive breakpoint rules, and `prefers-reduced-motion` overrides.
  - Use only CSS custom properties (e.g. `var(--tsa-color-teal)`) for all brand colours — no raw hex values for brand UI elements.
  - Apply BEM class names exactly as defined in the design's BEM Class Reference tables (`tsa-cu-*` prefix).
  - Create `assets/js/career-updates.js` with the Copy Link clipboard handler: read `data-copy-url` from the Copy Link button, call `navigator.clipboard.writeText()`, populate the sibling `[role="status"]` aria-live span with "Link copied!" on success and the failure message on catch. Wrap in a `DOMContentLoaded` listener.
  - _Requirements: 5.6, 5.7, 5.9, 5.10, 14.1–14.7_

- [ ] 2. Create `inc/career-updates.php`
  - [ ] 2.1 Define the `TSA_CU_POSTS_PER_PAGE` constant (value: 10).
    - _Requirements: 2.3_
  - [ ] 2.2 Implement `tsa_get_career_updates_label( string $type ): string`
    - Map each post type key (`tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`) to its approved display label ("Latest Job", "Career Opportunity", "News & Update", "Article & Guidance", "Institute Announcement").
    - Return an empty string for unrecognised keys.
    - _Requirements: 3.8, 6.2, 7.2, 8.2, 9.2, 10.2_
  - [ ] 2.3 Implement `tsa_format_cu_date( string $meta_value, string $format ): string`
    - Parse `$meta_value` with `strtotime()`; return empty string if `strtotime()` returns `false`.
    - Format the timestamp with `date_i18n( $format, $timestamp )` and return the result.
    - _Requirements: 3.4, 3.5, 6.5, 7.5, 8.3, 9.3, 10.5, 10.6_
  - [ ] 2.4 Implement `tsa_cu_is_inactive_status( string $status_key, int $post_id ): bool`
    - Call `get_post_meta( $post_id, $status_key, true )`.
    - Return `true` when the value is anything other than the string `'active'` (including empty string).
    - _Requirements: 6.3, 6.4, 7.3, 7.4, 11.5, 11.8_
  - [ ] 2.5 Implement `tsa_enqueue_career_updates_assets()` and hook it to `wp_enqueue_scripts` at priority 20
    - Enqueue `career-updates.css` (handle `tsa-cu-style`, dependency `tsa-theme-style`) and `career-updates.js` (handle `tsa-cu-script`, strategy `defer`, in footer) only when `is_singular(['tsa_job','tsa_opportunity','tsa_news','tsa_article','tsa_announcement'])`, `is_post_type_archive(['tsa_job','tsa_opportunity','tsa_news','tsa_article','tsa_announcement'])`, or `is_page('career-updates')` returns true.
    - _Requirements: 14.1_
  - [ ]* 2.6 Write unit tests for `inc/career-updates.php` helper functions
    - Test `tsa_get_career_updates_label()` with all five valid keys and one invalid key.
    - Test `tsa_format_cu_date()` with a valid date string, an invalid/malformed string, and an empty string.
    - Test `tsa_cu_is_inactive_status()` with `active`, `closed`, `expired`, `withdrawn`, `archived`, and empty string values.
    - _Requirements: 3.4, 3.8, 6.3, 6.4_

- [ ] 3. Modify `functions.php` to load `inc/career-updates.php`
  - Add `require_once TSA_THEME_DIR . '/inc/career-updates.php';` after the existing `require_once` calls for `template-functions.php` and `template-tags.php`.
  - Do not alter any existing lines in `functions.php`; append only the new `require_once` line within the "Load template helpers" section.
  - Verify the file still parses cleanly (no PHP syntax errors).
  - _Requirements: 14.1_

- [ ] 4. Create `template-parts/career-updates/source-attribution.php`
  - Accept `'source_name'` and `'source_url'` through `$args` (WordPress 5.5+ template part args).
  - Implement the three rendering cases exactly as specified in the design:
    - Case 1 (both non-empty): render `<p class="tsa-cu-source">` containing a `<span class="tsa-cu-source__label">Source:</span>` and an `<a class="tsa-cu-source__link">` with `href="<?php echo esc_url( $source_url ); ?>"`, `target="_blank"`, `rel="noopener noreferrer"`, and an `aria-label` that appends "(opens in a new tab)" to the link text.
    - Case 2 (name only, URL empty): render the same `<p>` with the label and a `<span class="tsa-cu-source__name">` containing `esc_html( $source_name )` — no `<a>` element.
    - Case 3 (both empty): output nothing — no wrapper, no label, no empty string.
  - Escape `$source_name` with `esc_html()` and `$source_url` with `esc_url()` at the point of output.
  - _Requirements: 4.1–4.6, 12.1, 12.2_

- [ ] 5. Create `template-parts/career-updates/share-buttons.php`
  - Obtain `$permalink` via `get_permalink()` and `$title` via `get_the_title()` server-side; apply `rawurlencode()` to both before interpolating into sharing URLs.
  - Render a `<div class="tsa-cu-share">` containing a share label and a `<ul class="tsa-cu-share__list">` with four `<li class="tsa-cu-share__item">` elements.
  - WhatsApp: `<a>` with `href="https://api.whatsapp.com/send?text={encoded_title}%20{encoded_url}"`, `target="_blank"`, `rel="noopener noreferrer"`, `aria-label="Share on WhatsApp"`, class `tsa-cu-share__btn tsa-cu-share__btn--whatsapp`.
  - Facebook: `<a>` with `href="https://www.facebook.com/sharer/sharer.php?u={encoded_url}"`, same target/rel, `aria-label="Share on Facebook"`, class `--facebook`.
  - LinkedIn: `<a>` with `href="https://www.linkedin.com/sharing/share-offsite/?url={encoded_url}"`, same target/rel, `aria-label="Share on LinkedIn"`, class `--linkedin`.
  - Copy Link: `<button type="button" class="tsa-cu-share__btn tsa-cu-share__btn--copy" data-copy-url="<?php echo esc_attr( $permalink ); ?>" aria-label="Copy page link">`.
  - Immediately after the button list, render `<span class="tsa-cu-share__confirmation" role="status" aria-live="polite"></span>` (empty by default; populated by `career-updates.js`).
  - Escape all dynamic values: `esc_url()` on sharing `href` attributes, `esc_attr()` on `data-copy-url`, `rawurlencode()` on query parameter values before they are passed to `esc_url()`.
  - _Requirements: 5.1–5.10, 12.1–12.3, 13.4, 13.8_

- [ ] 6. Create `template-parts/career-updates/item-card.php`
  - Accept `$args['post']` (WP_Post object) and `$args['type']` (post type key string); optionally accept `$args['heading_level']` (string, default `'h3'`).
  - Call `setup_postdata( $args['post'] )` at the top; call `wp_reset_postdata()` before closing.
  - Render the card using the BEM structure: `tsa-cu-card` root, `tsa-cu-card__type-label`, heading element (level from `$args['heading_level']`) with class `tsa-cu-card__title` containing `<a class="tsa-cu-card__title-link">` linking to `get_permalink( $post )`, `tsa-cu-card__excerpt`, `tsa-cu-card__meta` row.
  - Type label: call `tsa_get_career_updates_label( $args['type'] )` and render the result via `esc_html()`.
  - Excerpt: use `get_post_field( 'post_excerpt', $post->ID )` with a fallback to `get_post_field( 'post_content', $post->ID )`; trim to 160 characters with `mb_substr()` and append `'…'` if longer; output via `esc_html()`.
  - Publication date: render via `get_the_date( 'j F Y', $post )`.
  - Deadline (conditional): read `get_post_meta( $post->ID, '_tsa_' . $type_suffix . '_deadline', true )`. Render `<span class="tsa-cu-card__deadline">` only when non-empty. Apply `--overdue` modifier when `strtotime( $deadline ) < time()` and status is `active`.
  - Source name (conditional): read the matching `_tsa_*_source_name` meta; render `<span class="tsa-cu-card__source">` only when non-empty.
  - "Read more" link: always rendered; `aria-label="Read more about <?php echo esc_attr( get_the_title( $post ) ); ?>"`.
  - Apply all escaping rules: `esc_html()` for text, `esc_url()` for URLs, `esc_attr()` for attributes.
  - Never output a field's container or label when its value is empty/false/null.
  - _Requirements: 3.1–3.11, 11.7, 12.1, 12.2, 13.1, 13.3, 14.3_

- [ ] 7. Checkpoint — verify template parts are individually consistent
  - Ensure `source-attribution.php`, `share-buttons.php`, and `item-card.php` have no PHP syntax errors (run `php -l` on each).
  - Confirm each template part reads exclusively from `$args` and does not read from global `$post` directly (except the deliberate `setup_postdata()` call in item-card).
  - Ensure all tests in task 2.6 pass if they have been run.
  - Ask the user if any questions arise before proceeding to full-page templates.

- [ ] 8. Create `page-career-updates.php` (hub page template)
  - Add the WordPress template comment header: `Template Name: Career & Updates Hub`.
  - Render in this order: `tsa_header()`, global breadcrumb part (Home → Career & Updates), `<h1>` from `get_the_title()`, intro paragraph from `the_content()`, category navigation `<nav class="tsa-cu-hub__category-nav">` with five `<a>` links to the five archive URLs, then five `<section>` preview blocks.
  - For each of the five preview sections: construct an independent `WP_Query` using `TSA_CU_POSTS_PER_PAGE`, `post_status => 'publish'`, `orderby => 'date'`, `order => 'DESC'`, and — for `tsa_job` and `tsa_opportunity` only — a `meta_query` restricting `_tsa_*_status` to `'active'` using `'='` comparator and `'CHAR'` type.
  - Each section is a `<section id="{category-slug}" class="tsa-cu-hub__section">` containing an `<h2>` section title, a "View all" link, the card loop using `get_template_part( 'template-parts/career-updates/item-card', null, [ 'post' => $post, 'type' => $post_type ] )`, and an empty-state `<p class="tsa-cu-hub__empty">` message when the query returns zero posts.
  - Call `wp_reset_postdata()` after each section's loop.
  - Render `tsa_footer()` at the bottom.
  - Apply all output escaping rules.
  - _Requirements: 1.1–1.10, 11.3, 11.4, 12.1, 12.5, 13.1, 13.2, 13.7, 14.1, 14.2, 15.2, 15.3, 16.1, 16.2_

- [ ] 9. Create the five archive templates
  - [ ] 9.1 Create `archive-tsa_job.php`
    - Construct `WP_Query` with `post_type => 'tsa_job'`, `post_status => 'publish'`, `posts_per_page => TSA_CU_POSTS_PER_PAGE`, `paged`, `orderby => 'date'`, `order => 'DESC'`, `no_found_rows => false`, and `meta_query` restricting `_tsa_job_status = 'active'`.
    - Render: header, breadcrumb (Home → Career & Updates → Latest Jobs), `<h1>Latest Jobs</h1>`, category description paragraph, card loop using `item-card` template part, empty state if zero results, global pagination part, footer.
    - _Requirements: 2.1–2.10, 11.1, 12.1, 13.1, 13.7, 14.1, 14.2, 15.1, 16.1_
  - [ ] 9.2 Create `archive-tsa_opportunity.php`
    - Same structure as 9.1 but `post_type => 'tsa_opportunity'` with `meta_query` restricting `_tsa_opportunity_status = 'active'`. Breadcrumb: Home → Career & Updates → Career Opportunities.
    - _Requirements: 2.1–2.10, 11.2, 12.1, 13.1, 13.7, 14.1, 14.2, 15.1, 16.1_
  - [ ] 9.3 Create `archive-tsa_news.php`
    - Same structure but `post_type => 'tsa_news'`; no status `meta_query`. Breadcrumb: Home → Career & Updates → News & Updates.
    - _Requirements: 2.1–2.4, 2.7–2.10, 12.1, 13.1, 13.7, 14.1, 14.2, 15.1, 16.1_
  - [ ] 9.4 Create `archive-tsa_article.php`
    - `post_type => 'tsa_article'`; no status `meta_query`. Breadcrumb: Home → Career & Updates → Articles & Guidance.
    - _Requirements: 2.1–2.4, 2.7–2.10, 12.1, 13.1, 13.7, 14.1, 14.2, 15.1, 16.1_
  - [ ] 9.5 Create `archive-tsa_announcement.php`
    - `post_type => 'tsa_announcement'`; no status `meta_query`. Breadcrumb: Home → Career & Updates → Institute Announcements.
    - _Requirements: 2.1–2.4, 2.7–2.10, 12.1, 13.1, 13.7, 14.1, 14.2, 15.1, 16.1_

- [ ] 10. Create the five single-post templates
  - [ ] 10.1 Create `single-tsa_job.php`
    - Read `_tsa_job_status`; call `tsa_cu_is_inactive_status()`.
    - Render order: header, breadcrumb (Home → Career & Updates → Latest Jobs → [Title]), Expired_Notice (`<div class="tsa-cu-expired-notice tsa-cu-expired-notice--{status}" role="alert">` naming the status in text) when inactive, `<h1>` title + "Latest Job" label + publication date, deadline-passed warning when status is `active` but `strtotime( _tsa_job_deadline ) < time()`, `the_content()`, conditional meta grid for employer/role/location/work_mode/eligibility/vacancies/deadline/verified_at (each rendered only when `get_post_meta()` returns non-empty), apply link (suppressed when inactive), `source-attribution` template part, `share-buttons` template part, footer.
    - Suppress apply link `<a>` entirely when status is inactive (requirements 11.8).
    - _Requirements: 6.1–6.11, 11.5–11.8, 12.1, 12.4, 13.1–13.2, 13.5–13.6, 13.9, 14.1, 14.7, 15.5, 16.1–16.4_
  - [ ] 10.2 Create `single-tsa_opportunity.php`
    - Same pattern as 10.1 but for `tsa_opportunity`: read `_tsa_opportunity_status`, use opportunity meta keys, render `tsa_opportunity_type` taxonomy term label when set, action link suppressed when inactive.
    - Breadcrumb: Home → Career & Updates → Career Opportunities → [Title].
    - _Requirements: 7.1–7.10, 11.5, 11.8, 12.1, 12.4, 13.1–13.2, 13.5–13.6, 13.9, 14.1, 14.7, 15.5, 16.1_
  - [ ] 10.3 Create `single-tsa_news.php`
    - Render: header, breadcrumb (Home → Career & Updates → News & Updates → [Title]), `<h1>` title + "News & Update" label + publication date, original publication date (conditional, with "Originally published:" label), last verified date (conditional, with "Last verified:" label), `tsa_news_topic` taxonomy terms (conditional), `the_content()`, `source-attribution` part, `share-buttons` part, footer.
    - _Requirements: 8.1–8.10, 12.1, 12.4, 13.1–13.2, 13.9, 14.1, 14.7, 15.5, 16.1, 16.2_
  - [ ] 10.4 Create `single-tsa_article.php`
    - Render: header, breadcrumb (Home → Career & Updates → Articles & Guidance → [Title]), `<h1>` + "Article & Guidance" label + publication date, modified date (conditional when modified ≠ published, label "Updated:"), `tsa_article_topic` taxonomy terms (conditional), byline (conditional on `_tsa_article_byline`, label "By:", note DATA-OD-17 pending decision in a PHP comment), `the_content()` with full WP filters, references section (conditional on `_tsa_article_sources`, rendered via `wp_kses_post()`), `share-buttons` part, footer.
    - _Requirements: 9.1–9.10, 12.1, 12.4, 13.1–13.2, 13.9, 14.1, 14.7, 16.1, 16.2_
  - [ ] 10.5 Create `single-tsa_announcement.php`
    - Render: header, breadcrumb (Home → Career & Updates → Institute Announcements → [Title]), official-institute-notice badge (`<div class="tsa-cu-official-notice">` with text "Official Institute Announcement"), `<h1>` + `tsa_announcement_type` term label (conditional) + publication date, may-no-longer-be-current notice (conditional: `_tsa_announcement_display_until` non-empty and `strtotime()` < `time()`; skip if `strtotime()` returns false), start/end dates (each conditional), `the_content()`, related course link (conditional: `_tsa_announcement_course_id` non-zero, validated as published `tsa_course` via `get_post()` checks), contact/enquiry section (conditional on `_tsa_announcement_contact`), `share-buttons` part, footer.
    - Validate related course: `get_post( $course_id )` must return a `WP_Post` with `post_type === 'tsa_course'` and `post_status === 'publish'`; omit link entirely on any failure.
    - _Requirements: 10.1–10.13, 12.1, 12.4, 13.1–13.3, 13.9, 14.1, 14.7, 15.4, 16.1, 16.2, 16.5_

- [ ] 11. Checkpoint — full PHP syntax and integration check
  - Run `php -l` on all 16 new/modified PHP files.
  - Confirm all five archive templates reference `TSA_CU_POSTS_PER_PAGE` and that the constant is defined in `inc/career-updates.php`.
  - Confirm `functions.php` loads `inc/career-updates.php` and no existing functionality is broken.
  - Ensure all tests pass if they have been run.
  - Ask the user if any questions arise before proceeding to property-based tests.

- [ ] 12. Write property-based tests using Eris (`tests/career-updates/`)
  - [ ]* 12.1 Write property test `testStatusExclusionProperty` — Property 1
    - **Property 1: Status exclusion in listing queries**
    - Generate `tsa_job` and `tsa_opportunity` posts with randomly sampled status values from `['active', 'closed', 'expired', 'withdrawn', 'archived']`; run the archive `WP_Query` with the status `meta_query`; assert no post with a non-`active` status appears in the result set.
    - **Validates: Requirements 1.5, 2.5, 2.6, 11.1, 11.2**
  - [ ]* 12.2 Write property test `testExcerptLengthInvariant` — Property 2
    - **Property 2: Excerpt length invariant**
    - Generate arbitrary UTF-8 strings between 1 and 1000 characters; pass to the item-card excerpt-trim logic (extracted into a testable function); assert output length ≤ 160 and ends with `'…'` when input exceeds 160 characters.
    - **Validates: Requirements 3.3**
  - [ ]* 12.3 Write property test `testEmptyMetaProducesNoOutput` — Property 3
    - **Property 3: Empty meta fields produce no output**
    - Generate arbitrary subsets of optional meta keys set to empty string, `null`, or `false`; render the item-card template; assert the HTML output contains no empty container elements, no orphaned label elements, and no placeholder text for those fields.
    - **Validates: Requirements 3.10, 16.1**
  - [ ]* 12.4 Write property test `testExpiredNoticeNamesStatus` — Property 4
    - **Property 4: Expired notice text names the status**
    - Generate arbitrary inactive status values from `['closed', 'expired', 'withdrawn', 'archived']`; render the job single template with that status; assert the Expired_Notice HTML contains the exact status value as a text string and uses `role="alert"`.
    - **Validates: Requirements 6.4, 7.4, 11.5, 11.6**
  - [ ]* 12.5 Write property test `testOutputEscapingXSS` — Property 5
    - **Property 5: Output escaping correctness**
    - Generate arbitrary strings containing HTML special characters (`<`, `>`, `&`, `"`, `'`) and common XSS patterns; pass as meta values through the template rendering pipeline; assert no injected markup or script appears unescaped in the HTML output.
    - **Validates: Requirements 12.1**
  - [ ]* 12.6 Write property test `testShareUrlEncodingRoundTrip` — Property 6
    - **Property 6: Share URL encoding round-trip**
    - Generate arbitrary page title and canonical URL strings including special characters, Unicode, spaces, and slashes; encode with `rawurlencode()`; extract the query parameter from the resulting sharing URL; `urldecode()` the extracted value; assert the decoded value is equivalent to the original input.
    - **Validates: Requirements 12.3**

- [ ] 13. Final checkpoint — ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.

---

## Notes

- Tasks marked with `*` are optional and can be skipped for a faster MVP delivery.
- Property tests (tasks 12.1–12.6) require Eris installed as a dev dependency (`composer require --dev giorgiosironi/eris`).
- Unit tests (task 2.6) use `WP_UnitTestCase` from the WordPress test suite.
- All PHP files follow WordPress Coding Standards (tabs for indentation, Yoda conditions, inline documentation).
- The CSS `assets/css/pages/` subdirectory must be created when writing task 1.
- The design document's `assets/css/career-updates.css` path is overridden by the approved dependency order: the file lives at `assets/css/pages/career-updates.css` and the enqueue path in `tsa_enqueue_career_updates_assets()` must reflect this.
- Enqueueing in task 2.5 must use the path `assets/css/pages/career-updates.css`, not `assets/css/career-updates.css`.
- DATA-OD-17 (byline display policy) is an open decision per the Database & API Specification. Task 10.4 implements the byline field conditionally and adds a PHP comment flagging the pending decision; it does not resolve the decision.
- No REST API endpoints, no custom database tables, no off-the-shelf plugins are added by this feature.
- The five `tsa_*` post types and their meta keys are registered in `tsa-core` and must not be touched here.

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1"] },
    { "id": 1, "tasks": ["2.1", "2.2", "2.3", "2.4"] },
    { "id": 2, "tasks": ["2.5"] },
    { "id": 3, "tasks": ["2.6", "3"] },
    { "id": 4, "tasks": ["4"] },
    { "id": 5, "tasks": ["5"] },
    { "id": 6, "tasks": ["6"] },
    { "id": 7, "tasks": ["7"] },
    { "id": 8, "tasks": ["8"] },
    { "id": 9, "tasks": ["9.1", "9.2", "9.3", "9.4", "9.5"] },
    { "id": 10, "tasks": ["10.1", "10.2", "10.3", "10.4", "10.5"] },
    { "id": 11, "tasks": ["11"] },
    { "id": 12, "tasks": ["12.1", "12.2", "12.3", "12.4", "12.5", "12.6"] },
    { "id": 13, "tasks": ["13"] }
  ]
}
```
