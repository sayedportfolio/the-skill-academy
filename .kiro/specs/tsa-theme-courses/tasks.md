# Implementation Plan: TSA Theme Courses

## Overview

Implement the five theme files that make up the public course experience: `courses.css`, two template parts (`course-card.php`, `course-enquiry-cta.php`), two root templates (`archive-tsa_course.php`, `single-tsa_course.php`), and the supporting additions to `functions.php`. All work is inside the custom `tsa-theme` WordPress theme. The CPT `tsa_course` and all nine meta keys are already registered by `tsa-core` and require no changes here.

Work follows the approved dependency order: stylesheet first, then `functions.php` additions, then the two template parts, then the two root templates.

---

## Tasks

- [ ] 1. Create `assets/css/pages/courses.css` with all course component styles
  - Create the directory `assets/css/pages/` and the file `assets/css/pages/courses.css` inside `tsa-theme/`
  - Add a file-header comment: handle `tsa-theme-courses`, feature name, version
  - Section 1 — Course archive layout: `.tsa-courses-archive` and `.tsa-courses-archive__header` with section padding using `--tsa-space-12` on desktop and `--tsa-space-8` on mobile
  - Section 2 — Course grid: `.tsa-courses-grid` mobile-first — single column base, two columns at 768 px, three columns at 992 px; gap tokens `--tsa-space-6` / `--tsa-space-8`; breakpoint literals commented with token names
  - Section 3 — Empty state: `.tsa-courses-empty-state` centred text, `--tsa-space-12` vertical padding, `--tsa-color-cream` background
  - Section 4 — Course card base: `.tsa-course-card` flex column; `__image` with `aspect-ratio: 16 / 9; overflow: hidden`; `__body` flex column, `padding: var(--tsa-space-6)`; `__action` with `margin-top: auto`
  - Section 5 — Card interactive states: hover `box-shadow: var(--tsa-shadow-md); transform: translateY(-2px); transition: … var(--tsa-transition-base)`; title link `color: var(--tsa-color-teal)` with darkened-teal hover via `color-mix()`
  - Section 6 — Reduced motion: `@media (prefers-reduced-motion: reduce)` removing transform and setting `transition-duration: 0.01ms` on `.tsa-course-card`
  - Section 7 — Course detail layout: `.tsa-course-detail` prose column `max-width: 72ch` centred; adjacent `.tsa-course-meta__section` elements spaced with `margin-block-start: var(--tsa-space-10)`
  - Section 8 — Course detail typography: `.tsa-course-detail__title` `font-size: var(--tsa-text-3xl)` mobile, `var(--tsa-text-4xl)` at 992 px; `font-weight: var(--tsa-font-weight-bold)`
  - Section 9 — Enquiry CTA: `.tsa-enquiry-cta` background `--tsa-color-cream`, border-radius `--tsa-radius-lg`, padding `--tsa-space-10 --tsa-space-6`; tablet+ flex row with heading/text left, button right
  - Section 10 — Share actions: `.tsa-share-actions__list` flex wrap gap `--tsa-space-3`; each control `min-height: 44px; min-width: 44px; padding: var(--tsa-space-3) var(--tsa-space-4)`
  - Section 11 — Text overflow protection: `word-break: break-word; overflow-wrap: break-word` on `.tsa-course-card__title`, `.tsa-course-card__excerpt`, `.tsa-course-detail__title`, `.tsa-course-content`
  - Section 12 — Related courses grid: `.tsa-related-courses__grid` using `grid-template-columns: repeat(auto-fill, minmax(260px, 1fr))`
  - Use ONLY CSS custom properties from `style.css` for every colour, spacing, font, radius, shadow, z-index, and transition — no raw hex values
  - Do NOT include styles for global header, footer, breadcrumb, or pagination
  - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5, 4.6, 12.1, 12.4, 12.5, 12.6, 12.7, 13.1, 13.2, 13.3, 13.4, 13.5, 14.1, 14.2, 14.3, 14.4, 14.5, 14.6, 15.3, 15.5, 15.9, 15.10_

- [ ] 2. Add course-related additions to `functions.php`
  - [ ] 2.1 Register the `tsa-course-card` image size in `tsa_theme_setup()`
    - Add `add_image_size( 'tsa-course-card', 600, 338, true )` inside the existing `tsa_theme_setup()` callback in `functions.php`
    - _Requirements: 3.3, 3.4_

  - [ ] 2.2 Add conditional enqueue of `courses.css` inside `tsa_enqueue_assets()`
    - Add an `if ( is_post_type_archive('tsa_course') || is_singular('tsa_course') )` block inside the existing `tsa_enqueue_assets()` callback
    - Inside the block call `wp_enqueue_style( 'tsa-theme-courses', TSA_THEME_URL . '/assets/css/pages/courses.css', array( 'tsa-theme-components' ), TSA_THEME_VERSION )`
    - Confirm the `tsa-theme-components` handle is registered (or add a note if it is provided by the `tsa-theme-global` spec that it must be registered before this enqueue runs)
    - _Requirements: 12.2, 12.3_

  - [ ] 2.3 Add `document_title_parts` filter callback for SEO title on course singular views
    - Define `tsa_course_document_title( $title_parts )` in `functions.php`, guarded by `post_type_exists('tsa_course')`
    - Inside: check `is_singular('tsa_course')`, read `_tsa_seo_title` via `get_post_meta()`, fall back to `get_the_title()` when empty, replace `$title_parts['title']` with `esc_html()` of the resolved value, return the parts array
    - Register: `add_filter( 'document_title_parts', 'tsa_course_document_title', 10 )`
    - _Requirements: 5.4, 11.1, 11.3_

  - [ ] 2.4 Add `wp_head` action callback for SEO meta description on course singular views
    - Define `tsa_course_meta_description()` in `functions.php`, guarded by `post_type_exists('tsa_course')`
    - Inside: check `is_singular('tsa_course')`; read `_tsa_seo_description`, fall back to `get_the_excerpt()` when empty; output `<meta name="description" content="…">` with value through `esc_attr()`
    - Guard with priority 1 and a check that no SEO plugin has already added a meta description (use `has_action` on a standard SEO plugin hook or a theme constant that can be toggled off)
    - Register: `add_action( 'wp_head', 'tsa_course_meta_description', 1 )`
    - _Requirements: 5.5, 11.2, 11.4, 11.5_

  - [ ]* 2.5 Write property test for conditional `courses.css` enqueue (Property 12)
    - **Property 12: courses.css is enqueued on course pages and not on other pages**
    - **Validates: Requirements 12.3**
    - Use WP_Mock + PHPUnit; call `do_action('wp_enqueue_scripts')` with mocked `is_post_type_archive` and `is_singular` returning true/false across a dataset; assert `wp_style_is('tsa-theme-courses', 'enqueued')` matches expectation

- [ ] 3. Create `template-parts/course/course-card.php`
  - [ ] 3.1 Write the course card template part
    - Create the directory `template-parts/course/` and the file `course-card.php` inside it
    - At the top, resolve the post object: check `get_query_var('course_post')`; if set, assign to `$post` and call `setup_postdata( $post )`; otherwise use the global `$post`; cache `$post_id = get_the_ID()`
    - Render `<article class="tsa-card tsa-course-card">`
    - Inside, render `<div class="tsa-course-card__image">`: when `has_post_thumbnail( $post_id )` is true render `get_the_post_thumbnail( $post_id, 'tsa-course-card' )`; when false render an inline SVG placeholder with `aria-hidden="true"` and the modifier class `tsa-course-card__image--placeholder` on the wrapper; never output a bare `<img>` with an empty or missing `src`
    - Render `<div class="tsa-course-card__body">` containing:
      - `<h3 class="tsa-course-card__title">` with an `<a class="tsa-course-card__title-link">` whose `href` is `esc_url( get_permalink( $post_id ) )`, whose `aria-label` is `esc_attr( sprintf( __( 'View %s', 'tsa-theme' ), get_the_title( $post_id ) ) )`, and whose visible text is `esc_html( get_the_title( $post_id ) )`
      - `<p class="tsa-course-card__excerpt">` echoing `tsa_get_excerpt( 160 )` (already escaped internally)
      - `<a class="tsa-btn tsa-btn--secondary tsa-course-card__action" href="…">` with `esc_url( get_permalink( $post_id ) )` and visible label output with `esc_html_e( 'View Course', 'tsa-theme' )`
    - Close `</div>` (body) and `</article>`
    - Do NOT display fees, duration, eligibility criteria, certificates, batch status, "Popular", "Best", or "Trending" labels; ALL dynamic values escaped at the point of output
    - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 3.6, 3.7, 3.8, 3.9, 3.10, 3.11, 15.2, 15.6, 16.1, 16.2, 16.3, 16.7, 16.8_

  - [ ]* 3.2 Write property test for card title link href equals `get_permalink()` (Property 3)
    - **Property 3: Course card title link href equals get_permalink()**
    - **Validates: Requirements 3.5, 3.8**
    - WP_Mock + PHPUnit dataset: courses with varying slugs and IDs; capture rendered card HTML; assert `href` of `.tsa-course-card__title-link` equals `esc_url( get_permalink( $post->ID ) )`

  - [ ]* 3.3 Write property test for card title link `aria-label` contains the course title (Property 4)
    - **Property 4: Course card title link aria-label contains the course title**
    - **Validates: Requirements 3.6**
    - Dataset includes titles with `<`, `>`, `"`, `&`, and `'` characters; assert `aria-label` attribute contains the escaped title text

  - [ ]* 3.4 Write property test for `tsa_get_excerpt()` character limit (Property 5)
    - **Property 5: tsa_get_excerpt never exceeds the character limit**
    - **Validates: Requirements 3.7**
    - PHPUnit unit test with dataset of short, exact-length, long, and multibyte strings; assert `mb_strlen( tsa_get_excerpt( 160 ) ) <= 160` for every input

  - [ ]* 3.5 Write property test for XSS escaping on card output (Property 11, card fields)
    - **Property 11: Dynamic output never contains unescaped HTML special characters**
    - **Validates: Requirements 16.1, 16.2, 16.3, 16.8**
    - Course title containing `<script>alert(1)</script>`; assert rendered card HTML contains `&lt;script&gt;` and not the raw string

- [ ] 4. Create `template-parts/course/course-enquiry-cta.php`
  - [ ] 4.1 Write the enquiry CTA template part
    - Create `template-parts/course/course-enquiry-cta.php` inside the existing `template-parts/course/` directory
    - Add a guard at the top: check `get_the_ID()` returns a non-zero integer and `get_post_type()` equals `'tsa_course'`; set a boolean flag `$has_course_context`
    - Render `<section class="tsa-enquiry-cta" aria-label="<?php esc_attr_e( 'Enquire about this course', 'tsa-theme' ); ?>">`
    - Inside, render `<div class="tsa-container tsa-enquiry-cta__inner">` containing:
      - `<h2 class="tsa-enquiry-cta__heading">` with `esc_html_e( 'Interested in this course?', 'tsa-theme' )`
      - `<p class="tsa-enquiry-cta__text">` with a brief invitation string using `esc_html_e()` — no employment guarantees, placement claims, or salary references in the string
      - When `$has_course_context` is true: `<a class="tsa-btn tsa-btn--primary tsa-enquiry-cta__btn" href="<?php echo esc_url( add_query_arg( 'course', absint( get_the_ID() ), home_url( '/contact/' ) ) ); ?>">` with `esc_html_e( 'Enquire now', 'tsa-theme' )` as the label
      - When `$has_course_context` is false: a plain link to `esc_url( home_url( '/contact/' ) )` without the `course` query parameter
    - The `course` query parameter value MUST always originate from `absint( get_the_ID() )` — never from `$_GET`, `$_POST`, or any user-supplied input
    - Close `</div>` and `</section>`
    - _Requirements: 8.1, 8.2, 8.3, 8.4, 8.5, 8.6, 8.7, 15.4, 16.2, 16.7, 18.1, 18.2, 18.3, 18.4_

  - [ ]* 4.2 Write property test for Enquiry CTA URL construction (Property 8)
    - **Property 8: Enquiry CTA URL always encodes the current post's integer ID**
    - **Validates: Requirements 8.3, 18.1, 18.2**
    - WP_Mock + PHPUnit dataset: valid `tsa_course` post IDs (1, 42, 9999), post ID 0, and a non-`tsa_course` post type; assert the rendered `href` matches `esc_url( add_query_arg( 'course', absint( $id ), home_url('/contact/') ) )` for valid cases and falls back to plain `/contact/` for invalid cases

- [ ] 5. Create `archive-tsa_course.php`
  - [ ] 5.1 Write the course archive template
    - Create `archive-tsa_course.php` at the root of `tsa-theme/`
    - Call `get_header()` at the top; open `<main id="main-content" role="main" class="tsa-courses-archive">`
    - Render `<div class="tsa-courses-archive__header"><h1>` with `esc_html( tsa_page_title() )` `</h1></div>`
    - Build the `WP_Query` with: `post_type => 'tsa_course'`, `post_status => 'publish'`, `posts_per_page => get_option('posts_per_page')`, `paged => get_query_var('paged') ?: 1`, `no_found_rows => false`, `update_post_meta_cache => true`, `update_post_term_cache => false`
    - If `$courses_query->have_posts()`: open `<div class="tsa-courses-grid tsa-courses-archive__grid">`, loop calling `get_template_part( 'template-parts/course/course-card' )`, close `</div>`, then `set_query_var( 'tsa_query', $courses_query )` and `get_template_part( 'template-parts/global/pagination' )`
    - Else: render `<div class="tsa-courses-empty-state">` with `<h2>` "No courses are currently available", `<p>` inviting contact, and `<a>` link to `esc_url( home_url( '/contact/') )` with label "Contact the institute" — no fabricated course names or availability dates
    - Call `wp_reset_postdata()` after the loop; close `</main>` and call `get_footer()`
    - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 1.7, 1.8, 2.1, 2.2, 2.3, 2.4, 2.5, 4.1, 16.2, 17.1_

  - [ ]* 5.2 Write property test for archive card count matching query result count (Property 1)
    - **Property 1: Archive card count matches query result count**
    - **Validates: Requirements 1.5**
    - Integration test dataset: 0, 1, 5, and `posts_per_page + 1` published courses; assert rendered `.tsa-course-card` element count equals the query's returned post count

  - [ ]* 5.3 Write property test for empty archive state (Property 2)
    - **Property 2: Empty archive renders no course cards**
    - **Validates: Requirements 1.6, 2.1, 2.2, 2.3, 2.4, 2.5**
    - Zero published courses seeded; assert zero `.tsa-course-card` elements and exactly one `.tsa-courses-empty-state` element in rendered output

  - [ ]* 5.4 Write property test for draft post exclusion from archive (Property 9, archive)
    - **Property 9: Archive and related-courses queries never surface non-published posts**
    - **Validates: Requirements 1.4, 17.1**
    - Seed one draft and one published `tsa_course`; assert only the published card appears; assert draft post ID is absent from all rendered `href` values

- [ ] 6. Checkpoint — verify template parts and archive before building the detail page
  - Ensure all tests pass, ask the user if questions arise.
  - Confirm `template-parts/course/course-card.php` renders correctly when called from the archive loop
  - Confirm `courses.css` loads on the archive page and not on a standard WordPress page
  - Confirm the empty state renders when no published courses exist
  - Confirm `template-parts/course/course-enquiry-cta.php` renders without errors when included directly

- [ ] 7. Create `single-tsa_course.php`
  - [ ] 7.1 Set up page shell and retrieve all meta values
    - Create `single-tsa_course.php` at the root of `tsa-theme/`
    - Call `get_header()`; open `<main id="main-content" role="main" class="tsa-course-detail">`
    - Call `get_template_part( 'template-parts/global/breadcrumb' )` (dependency from `tsa-theme-global`; note in a comment that this part does not yet exist)
    - Inside the WordPress `while ( have_posts() ) { the_post(); }` loop, retrieve all nine course meta values in a single batch near the top via nine `get_post_meta( get_the_ID(), '_tsa_course_{field}', true )` calls, assigning each to a named variable (e.g. `$modules`, `$audience`, etc.)
    - _Requirements: 5.1, 5.2, 5.7, 6.1_

  - [ ] 7.2 Render hero section, full description, and conditional meta sections
    - Render `<div class="tsa-course-detail__hero">` containing `<h1 class="tsa-course-detail__title">` with `esc_html( get_the_title() )` and `<p class="tsa-course-detail__summary">` with `esc_html( get_the_excerpt() )`
    - Render `<div class="tsa-course-content">` containing `the_content()`
    - For each of the nine Optional_Fields in the approved order (modules, audience, eligibility, prerequisites, duration, schedule, delivery_mode, location, certificate):
      - Use `if ( '' !== trim( (string) $field_var ) )` as the condition
      - Render `<section class="tsa-course-meta__section">` with `<h2 class="tsa-course-meta__label">` using the approved section heading and `<div class="tsa-course-meta__value">` containing the value
      - Plain-string fields (duration, schedule, delivery_mode, location): escape with `esc_html()`
      - Rich-text fields (modules, audience, eligibility, prerequisites, certificate): pass through `wp_kses_post()`
      - When value is empty/not set: omit the section entirely — no empty heading, no "TBD" placeholder
    - Do NOT render a fees section; do NOT hardcode any string implying guaranteed employment, placement, income, or outcomes; do NOT hardcode certificate accreditation claims
    - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5, 6.6, 6.7, 6.8, 6.9, 6.10, 6.11, 6.12, 6.13, 6.14, 7.1, 7.2, 7.3, 7.4, 7.5, 15.1, 15.7, 16.1, 16.4, 16.5, 16.8_

  - [ ] 7.3 Include Enquiry CTA and render share actions
    - After the meta sections, call `get_template_part( 'template-parts/course/course-enquiry-cta' )`
    - Render `<section class="tsa-share-actions" aria-label="Share this course">` containing `<ul class="tsa-share-actions__list">` with four `<li class="tsa-share-actions__item">` elements in this order: WhatsApp, Facebook, LinkedIn, Copy Link
    - WhatsApp: `<a class="tsa-share-actions__link" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( get_the_title() . ' ' . get_permalink() ) ); ?>" target="_blank" rel="noopener noreferrer">` with visible label "Share on WhatsApp"
    - Facebook: `<a … href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener noreferrer">` with visible label "Share on Facebook"
    - LinkedIn: `<a … href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener noreferrer">` with visible label "Share on LinkedIn"
    - Copy Link: `<button class="tsa-share-actions__copy-btn" data-url="<?php echo esc_attr( get_permalink() ); ?>">Copy link</button>` plus a sibling `<span class="screen-reader-text tsa-share-actions__feedback" aria-live="polite"></span>`
    - All share URLs are derived from `get_permalink()` only — never from `$_SERVER['REQUEST_URI']` or user input; all external anchors carry `target="_blank" rel="noopener noreferrer"` and have visible label text
    - _Requirements: 8.7, 9.1, 9.2, 9.3, 9.4, 9.5, 9.6, 9.8, 9.9, 9.10, 15.5, 16.2, 16.3, 16.6_

  - [ ] 7.4 Implement Copy Link JavaScript in `assets/js/main.js`
    - In the existing `assets/js/main.js`, add an event listener for `.tsa-share-actions__copy-btn` using event delegation from `document`
    - On click: read `button.dataset.url`; attempt `navigator.clipboard.writeText(url)`; if the Clipboard API is unavailable or rejects, fall back to `document.execCommand('copy')` on a temporary textarea; if both fail, show "Unable to copy — please copy the URL manually" in the feedback span
    - On success: set the button's `textContent` to "Copied!" and update the `aria-live` sibling span with the same text; after 1 500 ms restore the original label and clear the span; feedback MUST NOT rely on colour alone
    - _Requirements: 9.6, 9.7, 9.10_

  - [ ] 7.5 Render related courses section
    - After the share actions, resolve the related-courses IDs: `get_post_meta( get_the_ID(), '_tsa_related_courses', true )`; normalise with `wp_parse_id_list()`; remove the current post ID with `array_diff()`
    - If the resulting array is empty, skip the section entirely (no heading, no empty container)
    - Otherwise run `WP_Query` with `post_type => 'tsa_course'`, `post_status => 'publish'`, `post__in => array_map( 'absint', $related_ids )`, `posts_per_page => 3`, `orderby => 'post__in'`; if `have_posts()` is false, skip the section entirely
    - Render `<section class="tsa-related-courses">` with `<h2>` "Related courses", then a `<div class="tsa-related-courses__grid">` loop calling `set_query_var( 'course_post', $post )` and `get_template_part( 'template-parts/course/course-card' )` per post
    - Call `wp_reset_postdata()` after the loop; close `</section>`; close the main `while` loop; close `</main>`; call `get_footer()`
    - _Requirements: 10.1, 10.2, 10.3, 10.4, 10.5, 17.4_

  - [ ]* 7.6 Write property test for conditional meta sections (Property 6)
    - **Property 6: Conditional meta sections appear if and only if the meta value is non-empty**
    - **Validates: Requirements 6.5, 6.6, 6.7, 6.8, 6.9, 6.10, 6.11, 6.12, 6.13, 6.14**
    - Integration test; dataset covers all nine keys with: empty string, whitespace-only string, `'0'`, and a non-empty value; assert each section's presence/absence matches the condition

  - [ ]* 7.7 Write property test for content section DOM order (Property 7)
    - **Property 7: Course detail section DOM order matches the specified render sequence**
    - **Validates: Requirements 6.1**
    - Integration test with all meta fields populated; assert section DOM order via sequential selector checks matching the 14-step render sequence

  - [ ]* 7.8 Write property test for related courses self-exclusion (Property 10)
    - **Property 10: Related courses section never includes the current course**
    - **Validates: Requirements 10.5**
    - Integration test: include current post ID in `_tsa_related_courses`; assert no `.tsa-course-card` with an `href` matching the current post's permalink appears in the related section

  - [ ]* 7.9 Write property test for draft exclusion in related-courses query (Property 9, related)
    - **Property 9: Archive and related-courses queries never surface non-published posts**
    - **Validates: Requirements 10.2, 17.4**
    - Integration test: related IDs include one draft and one published course; assert only the published card appears in the related section

  - [ ]* 7.10 Write property test for XSS escaping on detail page output (Property 11, detail fields)
    - **Property 11: Dynamic output never contains unescaped HTML special characters**
    - **Validates: Requirements 16.1, 16.2, 16.3, 16.4, 16.8**
    - Course title, excerpt, and all nine plain-string meta fields set to values containing `<script>alert(1)</script>`; assert all rendered output contains only HTML entity equivalents

- [ ] 8. Final checkpoint — full integration check
  - Ensure all tests pass, ask the user if questions arise.
  - Confirm `single-tsa_course.php` renders a published course with all meta fields populated, in the correct section order
  - Confirm conditional meta sections are absent when their meta values are empty
  - Confirm the enquiry CTA link URL contains `?course={post_id}` with the correct integer ID
  - Confirm share action hrefs use `get_permalink()` and are correctly URL-encoded
  - Confirm the related courses section is absent when no related IDs are stored

---

## Notes

- Tasks marked with `*` are optional and can be skipped for a faster MVP delivery
- The breadcrumb template part (`template-parts/global/breadcrumb.php`) and pagination template part (`template-parts/global/pagination.php`) are dependencies from the `tsa-theme-global` spec and do not yet exist. Tasks 5.1 and 7.1 reference them; they can be scaffolded as empty stubs if the global spec has not been completed first
- The `tsa-theme-components` stylesheet handle (dependency for `courses.css` enqueue in task 2.2) is registered by the `tsa-theme-global` spec. If that spec has not run yet, the enqueue will log a warning; the courses stylesheet will still load but without the dependency chain guarantee
- No course names, fees, durations, syllabuses, or eligibility data are hardcoded anywhere in these templates; all content comes from CMS-stored fields
- Property tests in tasks 3.2–3.5, 4.2, 5.2–5.4, and 7.6–7.10 use WP_Mock + PHPUnit with Pest datasets; this requires a local test runner configured for the WordPress context
- The Copy Link clipboard implementation in task 7.4 handles both modern Clipboard API and legacy `execCommand` fallbacks, plus a graceful failure message

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1"] },
    { "id": 1, "tasks": ["2.1", "2.2", "2.3", "2.4"] },
    { "id": 2, "tasks": ["2.5", "3.1"] },
    { "id": 3, "tasks": ["3.2", "3.3", "3.4", "3.5", "4.1"] },
    { "id": 4, "tasks": ["4.2", "5.1"] },
    { "id": 5, "tasks": ["5.2", "5.3", "5.4"] },
    { "id": 6, "tasks": ["6"] },
    { "id": 7, "tasks": ["7.1"] },
    { "id": 8, "tasks": ["7.2"] },
    { "id": 9, "tasks": ["7.3"] },
    { "id": 10, "tasks": ["7.4", "7.5"] },
    { "id": 11, "tasks": ["7.6", "7.7", "7.8", "7.9", "7.10"] },
    { "id": 12, "tasks": ["8"] }
  ]
}
```
