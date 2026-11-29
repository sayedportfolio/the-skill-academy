# Implementation Plan: TSA SEO & Accessibility

## Overview

This plan implements two cross-cutting capability layers on top of the already-completed theme and plugin. Tasks follow the dependency order: accessibility CSS → accessibility PHP → theme wiring → SEO class → plugin wiring. Each step builds directly on the previous one, with property-based tests wired in close to the implementation they validate.

## Tasks

- [ ] 1. Create `assets/css/utilities/accessibility.css` in `tsa-theme`
  - Create the file at `wordpress/wp-content/themes/tsa-theme/assets/css/utilities/accessibility.css`
  - **Section 1 — Focus-visible styles:** add `:focus-visible` rules for `a`, `button`, `input`, `select`, `textarea`, and `[tabindex]` using `outline: 2px solid var(--tsa-color-teal); outline-offset: 2px`. Add `:focus:not(:focus-visible)` rule to suppress the browser default only where `:focus-visible` is supported, without ever setting `outline: none` unconditionally.
  - **Section 2 — Skip link reveal:** add `.tsa-skip-link` rule with `position: fixed`, high `z-index`, `transform: translateX(-100%)` default, and `:focus` state restoring `transform: translateX(0)` with a CSS transition using `var(--tsa-transition-standard)`. Use brand-palette background (`var(--tsa-color-teal)`) with contrasting text meeting WCAG 2.2 AA.
  - **Section 3 — SR-only utility:** add `.sr-only` rule with the full clip-rect technique: `position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0`.
  - **Section 4 — Reduced-motion override:** add `@media (prefers-reduced-motion: reduce)` block setting `animation-duration`, `animation-iteration-count`, `transition-duration`, and `transition-delay` to `0.01ms` for `*`, `*::before`, and `*::after`.
  - **Section 5 — Interactive-state overrides under reduced motion:** add a second `@media (prefers-reduced-motion: reduce)` block ensuring button hover/active states retain colour or border differentiation without positional transforms.
  - _Requirements: 9.1–9.5, 10.1–10.6, 11.1, 12.1–12.5_

- [ ] 2. Create `inc/accessibility.php` in `tsa-theme`
  - Create the file at `wordpress/wp-content/themes/tsa-theme/inc/accessibility.php`
  - Add `body_class` filter callback (priority 10) that appends the following context classes when the corresponding WordPress conditional is true:
    - `tsa-is-singular-course` (`is_singular('tsa_course')`)
    - `tsa-is-singular-job` (`is_singular('tsa_job')`)
    - `tsa-is-singular-opportunity` (`is_singular('tsa_opportunity')`)
    - `tsa-is-singular-news` (`is_singular('tsa_news')`)
    - `tsa-is-singular-article` (`is_singular('tsa_article')`)
    - `tsa-is-singular-announcement` (`is_singular('tsa_announcement')`)
    - `tsa-is-archive-career-updates` (when `is_post_type_archive` for `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, or `tsa_announcement`)
    - `tsa-has-featured-image` / `tsa-no-featured-image` (mutually exclusive, singular posts only)
  - Callback must return the modified `$classes` array — no direct output.
  - Define global function `tsa_landmark_attrs( $role, $label = '' )` that returns an escaped HTML attribute string: returns empty string when `$role` is empty; otherwise returns `role="{esc_attr($role)}"` plus, if `$label` is non-empty, ` aria-label="{esc_attr($label)}"`.
  - _Requirements: 13.1–13.4, 14.1–14.5_

  - [ ]* 2.1 Write property tests for `body_class` filter callback
    - **Property 11: Body class callback adds exactly the right context class per post type**
    - **Validates: Requirements 13.2**
    - **Property 12: Featured-image body classes are mutually exclusive**
    - **Validates: Requirements 13.2**
    - Use Eris `elements()` over the six CPT keys and `bool()` for featured-image presence; run 100 iterations each. Place test class in `tests/theme/accessibility/Test_Body_Class.php`.

  - [ ]* 2.2 Write property tests for `tsa_landmark_attrs()`
    - **Property 13: `tsa_landmark_attrs` returns empty string for empty role**
    - **Validates: Requirements 14.3**
    - **Property 14: `tsa_landmark_attrs` includes both role and aria-label when label is provided**
    - **Validates: Requirements 14.1, 14.2**
    - Use Eris `string()` generator including empty string edge cases; run 100 iterations each. Place test class in `tests/theme/accessibility/Test_Landmark_Attrs.php`.

- [ ] 3. Wire accessibility utilities into `tsa-theme/functions.php`
  - Open `wordpress/wp-content/themes/tsa-theme/functions.php`.
  - Add `require_once get_template_directory() . '/inc/accessibility.php';` after the existing `require_once` calls for `inc/template-functions.php` and `inc/template-tags.php`.
  - In the theme's `tsa_enqueue_assets` function (or equivalent `wp_enqueue_scripts` callback), add `wp_enqueue_style( 'tsa-theme-accessibility', get_template_directory_uri() . '/assets/css/utilities/accessibility.css', array( 'tsa-theme-components' ), TSA_THEME_VERSION );` so the stylesheet loads on every public page with a dependency on the components stylesheet.
  - _Requirements: 9.1, 13.1_

- [ ] 4. Add skip link markup to `template-parts/global/header.php`
  - Open `wordpress/wp-content/themes/tsa-theme/template-parts/global/header.php`.
  - Insert `<a class="tsa-skip-link" href="#main-content"><?php esc_html_e( 'Skip to main content', 'tsa-theme' ); ?></a>` as the very first element rendered by the file, before the opening `<header>` landmark, so it is the first focusable element in the page output.
  - Confirm that all public page templates include a `<main id="main-content">` landmark; if any template is missing this `id`, add it.
  - _Requirements: 10.1–10.4_

- [ ] 5. Apply `.sr-only` spans to icon-only controls in `tsa-theme` templates
  - Locate all icon-only interactive controls: mobile menu open button, navigation drawer close button, and any share action buttons.
  - For each control, add a `<span class="sr-only">` element carrying the accessible name (e.g., "Open menu", "Close menu") as a visually hidden child, so screen readers announce the control's purpose.
  - Do not apply `.sr-only` to any focusable skip link; use the transform-based reveal pattern from Task 1 for that element.
  - _Requirements: 11.2, 11.3_

- [ ] 6. Apply `tsa_landmark_attrs()` to major page sections in `tsa-theme` templates
  - In the Career & Updates hub template, add `<?php echo tsa_landmark_attrs( 'region', __( 'Career & Updates', 'tsa-theme' ) ); ?>` to the wrapping section element.
  - In the course listing template, add `<?php echo tsa_landmark_attrs( 'region', __( 'Course Listings', 'tsa-theme' ) ); ?>` to its section wrapper.
  - In the homepage feature sections template, add `tsa_landmark_attrs()` calls with appropriate role and label values to each major section element.
  - _Requirements: 14.4, 14.5_

- [ ] 7. Checkpoint — theme layer complete
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 8. Create `includes/seo/class-tsa-seo.php` in `tsa-core` plugin
  - Create the directory `wordpress/wp-content/plugins/tsa-core/includes/seo/` and the file `class-tsa-seo.php` within it.
  - Implement the `TSA_SEO` class with the following structure:
    - **`__construct()`**: store site name from `get_bloginfo('name')` and title separator from `get_document_title_separator()` as private properties.
    - **`init()`**: call `is_seo_plugin_active()`; if false, register `pre_get_document_title` filter at priority 10 and four `wp_head` actions at priorities 2–5; always register `wp_sitemaps_post_types` filter, `wp_sitemaps_posts_query_args` filter, and `robots_txt` filter — hook `init()` itself to the WordPress `init` action at priority 20.
    - **`is_seo_plugin_active()`** (private): return true if `class_exists('WPSEO_Frontend')`, `class_exists('RankMath')`, or `class_exists('The_SEO_Framework\Load')`.
    - **`get_seo_title( $post_id )`** (private): return `get_post_meta( $post_id, '_tsa_seo_title', true )` if non-empty, else `get_the_title( $post_id )`.
    - **`get_seo_description( $post_id )`** (private): return `_tsa_seo_description` meta if non-empty, else `wp_strip_all_tags( get_the_excerpt( $post_id ) )` if non-empty, else empty string.
    - **`get_canonical_url()`** (private): return `get_permalink()` for singular, `get_post_type_archive_link()` for CPT archives, term archive link for taxonomy archives; return empty string for 404/search/login/preview.
    - **`filter_document_title( $title )`** (private/callback): compose and return the document title per the design's fallback chain (singular CPT/Page → `get_seo_title()`; CPT archive → CPT label; front page → site name alone); append separator + site name for cases 1–2; fall back to site name if the composed string is empty; return value passed through `esc_html()`.
    - **`output_meta_description()`** (private/callback): skip on 404, search, login, admin; resolve description via `get_seo_description()`; skip output if empty; truncate to 160 chars with `mb_substr()`; escape with `esc_attr()`; echo one `<meta name="description">` tag.
    - **`output_canonical_tag()`** (private/callback): skip on 404, search, login, preview; call `get_canonical_url()`; skip if falsy; escape with `esc_url()`; echo one `<link rel="canonical">` tag.
    - **`output_og_tags()`** (private/callback): skip on 404, search, login, admin, preview; derive og:type, og:title, og:description, og:url, og:image per the design's source table; escape `og:title`/`og:description` with `esc_attr()` and `og:url`/`og:image` with `esc_url()`; omit `og:image` and `og:description` when their resolved value is empty.
    - **`output_robots_meta()`** (private/callback): output `<meta name="robots">` only when a noindex condition applies (non-publish status, preview, password-protected without password, or `blog_public = 0`); escape content with `esc_attr()`.
    - **`register_sitemaps( $post_types )`** (private/callback): ensure all six CPT keys are present in the `$post_types` array; return modified array.
    - **`filter_sitemap_query_args( $args, $post_type )`** (private/callback): for `tsa_job` and `tsa_opportunity`, append a `meta_query` condition excluding `_tsa_job_status`/`_tsa_opportunity_status` values of `closed`, `expired`, `withdrawn`, `archived`; merge using `AND` relation with any existing `meta_query`.
    - **`filter_robots_txt( $output, $public )`** (private/callback): when `WP_ENVIRONMENT_TYPE` is `staging` or `development`, prepend `User-agent: *\nDisallow: /\n\n`; append `Disallow: /wp-admin/`, `Disallow: /wp-login.php`, `Disallow: /?preview=`, `Disallow: /?p=` to the `User-agent: *` block; never replace existing content; always return the string.
  - _Requirements: 1.1–1.8, 2.1–2.7, 3.1–3.7, 4.1–4.9, 5.1–5.7, 6.1–6.6, 7.1–7.8, 8.1–8.7_

  - [ ]* 8.1 Write property tests for document title composition
    - **Property 1: Document title always contains site name as suffix**
    - **Validates: Requirements 1.1, 1.5**
    - **Property 2: Title fallback chain**
    - **Validates: Requirements 1.2, 1.3**
    - **Property 3: Document title is never empty**
    - **Validates: Requirements 1.6**
    - **Property 4: Title escaping preserves meaning**
    - **Validates: Requirements 1.8**
    - Use Eris `string()` with Unicode/Bengali range and HTML special characters; run 100 iterations each. Place test class in `tests/seo/Test_Title_Composition.php` and `tests/seo/Test_Title_Escaping.php`.

  - [ ]* 8.2 Write property tests for meta description
    - **Property 5: Description fallback chain**
    - **Validates: Requirements 2.2, 2.3, 2.4**
    - **Property 6: Description length is bounded**
    - **Validates: Requirements 2.5**
    - Use Eris `string()` with multibyte/Bengali characters, 100 iterations each. Place test classes in `tests/seo/Test_Description_Fallback.php` and `tests/seo/Test_Description_Truncation.php`.

  - [ ]* 8.3 Write property tests for OG tags
    - **Property 7: OG type assignment is consistent with post type**
    - **Validates: Requirements 4.2**
    - **Property 8: og:image is omitted when no featured image exists**
    - **Validates: Requirements 4.7**
    - Use Eris `elements()` over the six CPT keys and `bool()` for featured-image presence; 100 iterations each. Place test class in `tests/seo/Test_OG_Tags.php`.

  - [ ]* 8.4 Write property tests for robots.txt filter
    - **Property 9: Robots.txt output is a strict extension of its input**
    - **Validates: Requirements 7.6**
    - **Property 10: Staging environment blocks all crawling**
    - **Validates: Requirements 7.7**
    - Use Eris `string()` over printable ASCII lines for input; 100 iterations each. Place test class in `tests/seo/Test_Robots_Txt.php`.

  - [ ]* 8.5 Write property tests for sitemap query args
    - **Property 15: Sitemap query excludes closed-status jobs and opportunities**
    - **Validates: Requirements 6.3, 6.5**
    - Use Eris `elements()` over `['closed', 'expired', 'withdrawn', 'archived', 'publish', 'draft', 'pending']`; 100 iterations. Place test class in `tests/seo/Test_Sitemap_Query_Args.php`.

- [ ] 9. Write example-based unit tests for `TSA_SEO`
  - [ ] 9.1 Test Plugin Conflict Guard with each of the three SEO plugin classes mocked
    - Verify that when `WPSEO_Frontend`, `RankMath`, or `The_SEO_Framework\Load` is detected, all `wp_head` hooks and the `pre_get_document_title` filter are absent, while `wp_sitemaps_post_types`, `wp_sitemaps_posts_query_args`, and `robots_txt` hooks remain registered.
    - _Requirements: 8.1–8.7_
  - [ ] 9.2 Test canonical tag omission on 404, search, and preview contexts
    - Verify no `<link rel="canonical">` is emitted when `is_404()`, `is_search()`, or `is_preview()` returns true.
    - _Requirements: 3.6, 3.7_
  - [ ] 9.3 Test OG tag omission on 404 context
    - Verify no `og:*` meta tags are present in head output on a 404 page.
    - _Requirements: 4.9_
  - [ ] 9.4 Test robots meta tag output for each noindex condition
    - Verify `<meta name="robots" content="noindex, nofollow">` is present for draft post, preview page, and `blog_public = 0`; verify `<meta name="robots" content="noindex">` for password-protected post; verify no robots meta tag on a normal published post.
    - _Requirements: 5.1–5.6_

- [ ] 10. Checkpoint — SEO class unit tests complete
  - Ensure all automated tests pass, ask the user if questions arise.

- [ ] 11. Load `TSA_SEO` from the main plugin file `tsa-core.php`
  - Open `wordpress/wp-content/plugins/tsa-core/tsa-core.php`.
  - Add `require_once plugin_dir_path( __FILE__ ) . 'includes/seo/class-tsa-seo.php';` with the existing `require_once` block.
  - Instantiate the class and call its init method: `( new TSA_SEO() )->init();` (or store the instance if the existing plugin bootstrap uses an instance registry).
  - _Requirements: 8.1 (guard evaluated at init priority 20)_

- [ ] 12. Final checkpoint — full integration wired
  - Ensure all automated tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for a faster MVP iteration.
- Property tests use the **Eris** library (compatible with PHPUnit) with a minimum of 100 iterations per property.
- Each property test references its property number and the requirements clause it validates.
- The dependency order is intentional: CSS and PHP utility files have no dependencies, theme wiring depends on both, the SEO class is self-contained, and plugin bootstrap depends on the SEO class file existing.
- `get_document_title_separator()` is called in `__construct()` after plugins have loaded (the class is instantiated at `init` priority 20), so the `document_title_separator` filter has already run.
- The `filter_sitemap_query_args` callback uses an additive `meta_query` merge (with `AND` relation) to avoid overwriting any existing query arg modifications from other hooks.
- Loading spinners and form submission feedback states must remain functional under `prefers-reduced-motion`; ensure they communicate state through colour/text rather than animation alone (Section 4 of accessibility.css sets duration to `0.01ms`, not `0`, so JS `transitionend` events still fire).
- Verify WCAG 2.2 AA contrast for the skip link and focus outline manually during QA; automated tools are supplementary only (per AGENTS.md §6).

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1"] },
    { "id": 1, "tasks": ["2.1", "2.2", "3", "4", "5", "6"] },
    { "id": 2, "tasks": ["7"] },
    { "id": 3, "tasks": ["8.1", "8.2", "8.3", "8.4", "8.5", "9.1", "9.2", "9.3", "9.4"] },
    { "id": 4, "tasks": ["10"] },
    { "id": 5, "tasks": ["11"] },
    { "id": 6, "tasks": ["12"] }
  ]
}
```
