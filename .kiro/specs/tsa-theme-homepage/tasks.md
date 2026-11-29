# Implementation Plan: TSA Theme Homepage

## Overview

Implement the homepage for The Skill Academy WordPress theme. This creates `front-page.php`, seven dedicated section template parts under `template-parts/home/`, a page-specific stylesheet at `assets/css/pages/home.css`, and a conditional enqueue addition to `functions.php`. All implementation targets `wordpress/wp-content/themes/tsa-theme/`. The global header, footer, mobile drawer, and design tokens are already in place and must not be re-implemented.

## Tasks

- [ ] 1. Create `assets/css/pages/home.css` with all homepage section styles
  - Create the file at `wordpress/wp-content/themes/tsa-theme/assets/css/pages/home.css`
  - Implement the base `.tsa-section` block with mobile-first `padding-block` using `--tsa-space-10`, scaling to `--tsa-space-12` at ≥ 768 px and `--tsa-space-16` at ≥ 992 px
  - Implement `.tsa-hero` full-width layout: teal background, single-column mobile grid, two-equal-column desktop grid at ≥ 992 px, `.tsa-hero__heading` at `--tsa-text-4xl`, `.tsa-hero__graphic` CSS placeholder gradient, `.tsa-hero__actions` flex with `flex-wrap`
  - Implement `.tsa-institute-intro__inner` CSS Grid: single column mobile, `3fr 2fr` split at ≥ 992 px
  - Implement `.tsa-courses-grid` responsive grid: 1-col mobile, 2-col at ≥ 768 px, 3-col at ≥ 992 px; `list-style: none`
  - Implement `.tsa-course-card` with `position: relative`, hover lift, `focus-within` outline, overlay link `position: absolute; inset: 0`, image placeholder gradient, `aspect-ratio: 3/2` on both `.tsa-course-card__img` and `.tsa-course-card__img-placeholder`
  - Implement `.tsa-career-preview__grid` responsive grid: 1-col mobile, 2-col at ≥ 768 px, 3-col at ≥ 992 px, 5-col at ≥ 1200 px; left border accent on `.tsa-career-card`
  - Implement `.tsa-skills-value` with `--tsa-color-cream` background and `.tsa-skills-value__grid` 1-col mobile, 3-col at ≥ 768 px
  - Implement `.tsa-announcements-preview` with `--tsa-color-aqua` background and `.tsa-announcements-grid` 1-col mobile, 3-col at ≥ 768 px
  - Implement `.tsa-enquiry-cta` teal background, centered text, `.tsa-enquiry-cta__inner` max-width 640 px centred; `.tsa-btn--lg` with `min-height: 48px` and appropriate padding
  - Implement `.motion-reveal` entrance animation in a `prefers-reduced-motion: no-preference` block: `opacity: 0`, `translateY(20px)`, transition using `--tsa-transition-slow`; `.motion-reveal.is-visible` restores both; stagger delay via `calc(var(--stagger-index, 0) * 70ms)`; reduced-motion block sets `opacity: 1; transform: none; transition: none`
  - Implement `.tsa-btn` hover/focus-visible transitions within `--tsa-transition-fast`; `translateY(-1px)` on hover; `outline` on `:focus-visible`
  - Add `.tsa-home > *` overflow guard: `max-width: 100%; overflow-x: hidden`
  - Use only Design Token CSS custom properties — no hardcoded colour hex values
  - _Requirements: Req 1.4, Req 2.8, Req 3.5, Req 5.6, Req 7.4, Req 8.6, Req 9.1–9.5, Req 9.7, Req 10.1–10.6, Req 11.4, Req 11.9, Req 14.5_

- [ ] 2. Update `functions.php` to conditionally enqueue `home.css`
  - Open `wordpress/wp-content/themes/tsa-theme/functions.php`
  - Inside the existing `tsa_enqueue_assets()` function, after the main stylesheet enqueue, add a conditional block: `if ( is_front_page() ) { wp_enqueue_style( 'tsa-home-style', TSA_THEME_URL . '/assets/css/pages/home.css', array( 'tsa-theme-style' ), TSA_THEME_VERSION ); }`
  - Verify `TSA_THEME_URL` and `TSA_THEME_VERSION` constants are already defined; do not redefine them
  - Add the `add_image_size( 'tsa-card', 600, 400, true )` call in the theme setup function (or confirm it already exists); this registered size is required by `courses-overview.php`
  - _Requirements: Req 1.4, Req 14.1_

- [ ] 3. Create `template-parts/home/hero.php`
  - Create the file at `wordpress/wp-content/themes/tsa-theme/template-parts/home/hero.php`
  - Implement the section structure: `<section class="tsa-hero" aria-labelledby="tsa-hero-heading">`
  - Render `<h1 id="tsa-hero-heading">` using `esc_html( get_bloginfo( 'description' ) )` with a `<!-- TODO: replace with approved copy -->` comment
  - Render primary CTA `<a>` linking to `esc_url( get_post_type_archive_link( 'tsa_course' ) )` with `aria-label` via `esc_attr_e()`
  - Render secondary CTA `<a>` linking to `esc_url( home_url( '/contact/' ) )` with `aria-label` via `esc_attr_e()`
  - Render `.tsa-hero__graphic` with `aria-hidden="true"` and a `<!-- DEPENDENCY: hero graphic not yet supplied -->` comment; no `<img>` element until asset is provided
  - Add `.motion-reveal` to the content and `.motion-reveal motion-reveal--delay-1` to the graphic column
  - Do NOT include fabricated stats, testimonials, placement claims, or employment promises
  - _Requirements: Req 2.1–2.10, Req 11.2–11.3, Req 12.1–12.4_

- [ ] 4. Create `template-parts/home/institute-intro.php`
  - Create the file at `wordpress/wp-content/themes/tsa-theme/template-parts/home/institute-intro.php`
  - Implement `<section class="tsa-section tsa-institute-intro" aria-labelledby="tsa-intro-heading">`
  - Render `<h2 id="tsa-intro-heading">` with `esc_html_e( 'About The Skill Academy', 'tsa-theme' )` and a `<!-- TODO: replace with approved section heading -->` comment
  - Render body `<p>` with `<!-- TODO: approved institute overview text -->` and a `<!-- DEPENDENCY: institute overview paragraph — not yet supplied -->` comment; do not invent any copy
  - Render "Learn more about us" link to `esc_url( home_url( '/about/' ) )`
  - Add `aria-hidden="true"` to the decorative graphic `<div>`; apply `.motion-reveal` to content column and `.motion-reveal motion-reveal--delay-1` to graphic column
  - _Requirements: Req 3.1–3.5, Req 11.2, Req 12.1–12.4_

- [ ] 5. Create `template-parts/home/courses-overview.php`
  - Create the file at `wordpress/wp-content/themes/tsa-theme/template-parts/home/courses-overview.php`
  - Build `WP_Query` with args: `post_type => 'tsa_course'`, `post_status => 'publish'`, `posts_per_page => 6`, `no_found_rows => true`, `ignore_sticky_posts => true`, `update_post_meta_cache => true`, `update_post_term_cache => false`, `orderby => 'date'`, `order => 'DESC'`
  - Render `<section class="tsa-section tsa-courses-overview" aria-labelledby="tsa-courses-heading">` with `<h2 id="tsa-courses-heading">`
  - In the `have_posts()` branch: render `<div class="tsa-courses-grid" role="list">`, iterate cards with `role="listitem"`, `class="tsa-course-card motion-reveal"`, `data-stagger="<?php echo esc_attr( $stagger_index ); ?>"`
  - For each card: render featured image with `get_the_post_thumbnail( get_the_ID(), 'tsa-card', [ 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ] )` or CSS placeholder `<div class="tsa-course-card__img-placeholder" aria-hidden="true">` when no thumbnail
  - Render card `<h3>` with `the_title()`, conditionally render `<p class="tsa-course-card__summary">` only when `tsa_get_excerpt(160)` returns a non-empty string
  - Render overlay `<a class="tsa-course-card__link">` with `position: absolute; inset: 0` href `esc_url( get_permalink() )` and `aria-label` from `esc_attr( sprintf( __( 'View course: %s', 'tsa-theme' ), get_the_title() ) )`; include `<span class="screen-reader-text">` with same string
  - Call `wp_reset_postdata()` after the loop
  - In the empty branch: render approved fallback message and `<a>` to `esc_url( home_url( '/contact/' ) )`; no empty card skeletons
  - Render "View all courses" link to `esc_url( get_post_type_archive_link( 'tsa_course' ) )`
  - _Requirements: Req 4.1–4.11, Req 11.2, Req 11.5, Req 12.1–12.4, Req 13.1–13.3, Req 14.1–14.4_

- [ ] 6. Create `template-parts/home/skills-value.php`
  - Create the file at `wordpress/wp-content/themes/tsa-theme/template-parts/home/skills-value.php`
  - Implement `<section class="tsa-section tsa-skills-value" aria-labelledby="tsa-skills-heading">`
  - Render `<h2 id="tsa-skills-heading">` with `esc_html_e( 'Why Practical Skills Matter', 'tsa-theme' )` and `<!-- TODO: replace with approved section heading -->`
  - Render three `.tsa-skills-value__item.motion-reveal` blocks each with `data-stagger="0/1/2"`, icon `<div aria-hidden="true">`, `<h3>` and `<p>` body all marked `<!-- TODO: approved item copy — no stats, no income promises -->`
  - Do NOT include "guaranteed", statistics, employment promises, or placement rates
  - _Requirements: Req 5.1–5.6, Req 11.2, Req 12.1_

- [ ] 7. Create `template-parts/home/career-updates-preview.php`
  - Create the file at `wordpress/wp-content/themes/tsa-theme/template-parts/home/career-updates-preview.php`
  - Declare `$has_any_items = false;` before the first query
  - Execute five separate `WP_Query` instances in sequence, one per post type (`tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`), each with `posts_per_page => 1`, `no_found_rows => true`, `ignore_sticky_posts => true`, `orderby => 'date'`, `order => 'DESC'`
  - For `tsa_job` add `meta_query` excluding `_tsa_job_status` values `closed/expired/withdrawn/archived`; for `tsa_opportunity` add `meta_query` excluding `_tsa_opportunity_status` same values; omit `meta_query` for the remaining three types
  - In each `have_posts()` block: set `$has_any_items = true`, render `<article class="tsa-career-card tsa-career-card--{type} motion-reveal" data-stagger="{0–4}">` with plain-text `<span class="tsa-career-card__category">` label, `<h3>` title via `the_title()`, `<time>` with `datetime` from `esc_attr( get_the_date( 'Y-m-d' ) )` and human-readable date via `esc_html( get_the_date( 'j F Y' ) )`, and read-more `<a>` with `aria-label` via `esc_attr( sprintf() )`
  - Call `wp_reset_postdata()` and `unset()` the query variable after each loop
  - After all five queries, render the all-empty state `<div>` only when `$has_any_items === false`
  - Render "Explore Career &amp; Updates" link to `esc_url( home_url( '/career-updates/' ) )`
  - Render `<section>` with `aria-labelledby="tsa-career-heading"` and `<h2 id="tsa-career-heading">`
  - _Requirements: Req 6.1–6.10, Req 11.2, Req 11.6, Req 12.1–12.4, Req 13.4, Req 14.2–14.3_

- [ ] 8. Create `template-parts/home/announcements-preview.php`
  - Create the file at `wordpress/wp-content/themes/tsa-theme/template-parts/home/announcements-preview.php`
  - Build `WP_Query` with args: `post_type => 'tsa_announcement'`, `post_status => 'publish'`, `posts_per_page => 3`, `no_found_rows => true`, `ignore_sticky_posts => true`, `update_post_meta_cache => false`, `update_post_term_cache => false`, `orderby => 'date'`, `order => 'DESC'`
  - At the top, perform the query; if `! $announcements->have_posts()`: call `wp_reset_postdata()` and `return;` immediately — emit no HTML at all
  - In the populated branch: render `<section class="tsa-section tsa-announcements-preview" aria-labelledby="tsa-announcements-heading">` with `<h2 id="tsa-announcements-heading">`
  - Iterate up to 3 cards: `<article class="tsa-announcement-card motion-reveal" data-stagger="{index}">`, `<h3>` via `the_title()`, optional `<p>` via `tsa_get_excerpt(160)` guarded by `if ( $excerpt )`, `<time>` with `datetime` and human-readable date, read-more `<a>` with `aria-label`
  - Call `wp_reset_postdata()` after the loop
  - Render "View all announcements" link to `esc_url( home_url( '/career-updates/announcements/' ) )`
  - Do NOT render fabricated batch dates or intake numbers
  - _Requirements: Req 7.1–7.8, Req 1.6, Req 11.2, Req 12.1–12.4, Req 13.2_

- [ ] 9. Create `template-parts/home/enquiry-cta.php`
  - Create the file at `wordpress/wp-content/themes/tsa-theme/template-parts/home/enquiry-cta.php`
  - Implement `<section class="tsa-section tsa-enquiry-cta" aria-labelledby="tsa-cta-heading">`
  - Render `<h2 id="tsa-cta-heading">` with `esc_html_e( 'Ready to get started?', 'tsa-theme' )` and `<!-- TODO: replace with approved section heading -->`
  - Render `<p class="tsa-enquiry-cta__body">` with `<!-- TODO: replace with approved supporting text — no response-time promise -->`
  - Render `<a class="tsa-btn tsa-btn--primary tsa-btn--lg">` linking to `esc_url( home_url( '/contact/' ) )` with `aria-label` via `esc_attr_e()` and button text `esc_html_e( 'Contact Us', 'tsa-theme' )`
  - Add `.motion-reveal` to the inner wrapper
  - Do NOT include any specific response-time commitment
  - _Requirements: Req 8.1–8.9, Req 11.2, Req 11.9, Req 12.1–12.4_

- [ ] 10. Create `front-page.php` and wire all template parts together
  - Create the file at `wordpress/wp-content/themes/tsa-theme/front-page.php`
  - Call `get_header()` at the top
  - Open `<main id="main-content" class="tsa-home">` immediately after (this is the skip-link target from `header.php`)
  - Call `get_template_part()` for each section in the approved order: `template-parts/home/hero`, `template-parts/home/institute-intro`, `template-parts/home/courses-overview`, `template-parts/home/skills-value`, `template-parts/home/career-updates-preview`, `template-parts/home/announcements-preview`, `template-parts/home/enquiry-cta`
  - Close `</main>` and call `get_footer()`
  - Add a PHP doc-block comment identifying the template: `Template Name` is not needed for `front-page.php` (WordPress activates it automatically); add a `@package TSA_Theme` comment
  - Verify that `front-page.php` contains no inline query or business logic — all logic lives in the individual template parts
  - _Requirements: Req 1.1–1.7, Req 11.1_

- [ ] 11. Extend `assets/js/main.js` with the Intersection Observer animation module
  - Open `wordpress/wp-content/themes/tsa-theme/assets/js/main.js`
  - Append a self-invoking IIFE module at the end of the file
  - Inside the IIFE: check `window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches`; if true, call `classList.add('is-visible')` on all `.motion-reveal` elements and return
  - Otherwise, instantiate `IntersectionObserver` with `threshold: 0.1` and `rootMargin: '0px 0px -40px 0px'`
  - In the observer callback: read `el.dataset.stagger`, set `--stagger-index` CSS custom property via `el.style.setProperty()`, call `el.classList.add('is-visible')`, and call `observer.unobserve(el)` (animate once only)
  - Call `observer.observe(el)` for every `.motion-reveal` element in the document
  - Do not create a new script file; this module is appended to the already-enqueued `main.js`
  - _Requirements: Req 10.1–10.4_

- [ ] 12. Checkpoint — verify all files exist and PHP is error-free
  - Confirm all ten new/modified files are present under `wordpress/wp-content/themes/tsa-theme/`
  - Run `php -l` (PHP syntax check) on each PHP file created in tasks 2–10 to confirm zero syntax errors
  - Confirm `home.css` contains no hardcoded colour hex values (all colours via `var(--tsa-*)`)
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 13. Write PHPUnit integration tests for query and rendering behaviour
  - [ ] 13.1 Write integration test: `front-page.php` loads without fatal error on a WordPress install with zero CPT posts
    - Use the WP test framework; set up a test with no published posts of any type, call the template, assert no PHP errors
    - _Requirements: Req 1.7, Req 13_
  - [ ]* 13.2 Write unit test: `tsa_get_excerpt(160)` correctly truncates strings longer than 160 characters
    - Assert the returned string is ≤ 160 characters and is HTML-escaped
    - _Requirements: Req 4.4, Req 12.1_
  - [ ]* 13.3 Write integration test: courses `WP_Query` with zero `tsa_course` posts triggers the fallback branch
    - Assert `have_posts()` returns `false` and the fallback message text is present in template output
    - _Requirements: Req 4.3, Req 13.1_
  - [ ]* 13.4 Write integration test: announcements template part emits no HTML when zero `tsa_announcement` posts exist
    - Capture output of `get_template_part('template-parts/home/announcements-preview')` with zero posts; assert empty string
    - _Requirements: Req 7.2, Req 1.6_
  - [ ]* 13.5 Write integration test: jobs `WP_Query` excludes posts where `_tsa_job_status` is `closed`
    - Publish one `tsa_job` with `_tsa_job_status = closed`; assert it does not appear in the career preview output
    - _Requirements: Req 6.6_
  - [ ]* 13.6 Write integration test: opportunities `WP_Query` excludes posts where `_tsa_opportunity_status` is `expired`
    - Publish one `tsa_opportunity` with `_tsa_opportunity_status = expired`; assert it does not appear in the career preview output
    - _Requirements: Req 6.6_

- [ ] 14. Final checkpoint — full verification pass
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP delivery
- All PHP files follow WordPress Coding Standards; use tabs for indentation
- All content marked `<!-- TODO -->` is an intentional placeholder awaiting approved copy from Sayed or the content owner — do not replace with invented text
- The `tsa_get_excerpt()` helper is defined in `inc/template-functions.php` and already returns escaped output; call it without additional escaping
- The `tsa-card` image size (600 × 400 hard-crop) must be registered in `functions.php` before `courses-overview.php` will serve correctly-sized thumbnails
- The `announcements-preview.php` early `return;` relies on PHP's ability to exit an included file — this is standard WordPress template part behaviour
- Property-based testing is not applicable to this feature (WordPress PHP template rendering, WP_Query, HTML output, CSS, JS DOM animation — no pure functions with large input spaces suited to universal property quantification)
- Manual functional tests from Document 11 (TSA-FUN-011, TSA-FUN-012, TSA-FUN-016) must be run against a live WordPress install after all tasks complete; they cannot be automated via PHPUnit

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1"] },
    { "id": 1, "tasks": ["2", "3", "4", "6", "9"] },
    { "id": 2, "tasks": ["5", "7", "8"] },
    { "id": 3, "tasks": ["10", "11"] },
    { "id": 4, "tasks": ["12"] },
    { "id": 5, "tasks": ["13.1"] },
    { "id": 6, "tasks": ["13.2", "13.3", "13.4", "13.5", "13.6"] },
    { "id": 7, "tasks": ["14"] }
  ]
}
```
