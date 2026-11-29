# Implementation Plan: TSA Theme Global Components

## Overview

This plan completes the global shell of the `tsa-theme` custom WordPress theme. Each task targets exactly one file (new or modified), follows the dependency chain in the design document, and maps to named requirements. All work takes place inside `wordpress/wp-content/themes/tsa-theme/`.

No property-based tests are included because the design document contains no Correctness Properties section — these deliverables involve CSS authoring, WordPress PHP template output, and browser interaction logic, all of which are covered by example-based unit checks and manual smoke tests.

---

## Tasks

- [ ] 1. Create `assets/css/layout.css` — structural styles for all global shell components
  - Create the new file `assets/css/layout.css` with all structural CSS sections in the order defined in the design document
  - Add `:root` additions for `--tsa-easing-enter` and `--tsa-easing-exit` custom properties
  - Implement the skip-link `:focus-visible` reveal rule using only design tokens from `style.css`
  - Implement site header base (mobile-first): sticky positioning using `position: sticky; top: 0; z-index: var(--tsa-z-nav)`, flex layout, height, background, and shadow — no JS scroll class
  - Implement site header desktop overrides at `@media (min-width: 992px)` — show primary nav and CTA, hide toggle button
  - Implement `.tsa-nav__list` desktop nav styles: horizontal list, link spacing, active/current states (`.current-menu-item`, `.current-menu-ancestor`) distinguishable by means other than colour alone
  - Implement `.sub-menu` dropdown panel styles for the Career & Updates parent item: hidden by default (`visibility: hidden; opacity: 0; pointer-events: none`), revealed on `:hover` and `.is-open` class without layout shift; use only design tokens for colours, spacing, and transitions
  - Implement `.tsa-site-header__cta` visibility rules: `display: none` below 992 px, visible on desktop
  - Implement `.tsa-nav-toggle` mobile toggle styles: `display: flex` below 992 px, `display: none` above; minimum 44 × 44 px effective touch target; bar colour meeting WCAG AA contrast against white header
  - Implement `.tsa-nav-toggle__bar` three-bar icon using height, width, background-color, and border-radius from design tokens
  - Implement `.tsa-mobile-drawer` fixed positioning: `transform: translateX(100%)` (off-screen right), `max-width: 320px`, `width: min(85vw, 320px)`, `z-index: var(--tsa-z-drawer)`, transition using `--tsa-transition-slow` and `--tsa-easing-enter`/`--tsa-easing-exit`
  - Implement `.tsa-mobile-drawer.is-open` state: `transform: translateX(0)`
  - Implement `.tsa-mobile-drawer__overlay` fade: `opacity: 0` default, `opacity: 0.5` on `.is-open`, transition using `--tsa-transition-base`; `z-index: var(--tsa-z-overlay)`
  - Implement `body.tsa-drawer-open` iOS scroll lock rule: `overflow: hidden; position: fixed; width: 100%`
  - Implement footer four-column grid: mobile single column base, `@media (min-width: 768px)` multi-column using `grid-template-columns: repeat(auto-fit, minmax(200px, 1fr))`; footer bottom bar; footer headings as small uppercase labels — all using design tokens only
  - Implement breadcrumb styles: compact horizontal ordered list, separator character between items using `::after`, `font-size: var(--tsa-text-sm)`, current-item `aria-current` visual differentiation
  - Implement pagination styles: horizontal row of numbered links/buttons, clear current-page emphasis, minimum spacing and touch targets
  - Add `@media (prefers-reduced-motion: reduce)` block at the end setting all drawer and overlay transition durations to `0.01ms` consistent with `style.css`
  - Verify no hardcoded brand hex values (`#8AD6D1`, `#359FA0`, `#FFF0C5`, `#FF8C52`) appear outside comments
  - _Requirements: 1.2, 3.4, 3.6, 4.1, 4.3, 5.1, 5.2, 5.4, 6.1, 6.5, 7.1–7.6, 8.7–8.8, 9.1, 10.8–10.9, 12.1–12.10, 16.6_

- [ ] 2. Create `assets/css/components.css` — reusable component styles
  - Create the new file `assets/css/components.css` with all component sections in the order defined in the design document
  - Implement `.tsa-btn` base class: sizing, padding (minimum 44 px effective height), font (`var(--tsa-text-sm)` / `var(--tsa-font-weight-semibold)`), border-radius (`var(--tsa-radius-full)`), `cursor: pointer`, `display: inline-flex`, `align-items: center`, `text-decoration: none`
  - Implement `.tsa-btn--primary`: background `var(--tsa-color-teal)`, text colour `var(--tsa-color-black)` (5.5:1 contrast ratio — use `#111111` / `var(--tsa-color-black)`, not white)
  - Implement `.tsa-btn--secondary`: text colour `var(--tsa-color-teal)`, background `var(--tsa-color-white)`, border `2px solid var(--tsa-color-teal)` (border provides non-colour boundary distinction per Req 16.5)
  - Implement `.tsa-btn--accent`: background `var(--tsa-color-coral)`, text colour `var(--tsa-color-black)` (4.9:1 contrast ratio)
  - Implement all five interactive states for every button variant: default (already above), `:hover` (subtle lift `transform: translateY(-2px)` using `--tsa-transition-fast`), `:focus-visible` (2 px outline using `--tsa-color-teal`, `outline-offset: 2px`), `:active` (remove lift), `[disabled]` (reduced opacity, `cursor: not-allowed`, no lift)
  - Implement `.tsa-card` base: `border-radius: var(--tsa-radius-lg)`, `box-shadow: var(--tsa-shadow-sm)`, `background: var(--tsa-color-white)`, `overflow: hidden`
  - Implement `.tsa-badge` status label: `border-radius: var(--tsa-radius-full)` (pill shape), small padding, `font-size: var(--tsa-text-xs)`, `font-weight: var(--tsa-font-weight-semibold)`; label text must accompany any colour coding (colour is not sole conveyor of status)
  - Implement `.tsa-form-group`, `.tsa-form-label`, `.tsa-form-input` base styles: persistent visible `<label>`, neutral-token border, `:focus-visible` border using `--tsa-color-teal`, adequate padding for touch targets
  - Add `@media (prefers-reduced-motion: reduce)` block suppressing the button `transform: translateY` lift; keep `background-color`, `color`, `box-shadow`, and `outline` state changes intact
  - Verify no hardcoded brand hex values appear outside comments; all values use design tokens from `style.css`
  - _Requirements: 4.1, 4.3, 4.5, 13.1–13.11, 16.5–16.6_

- [ ] 3. Modify `functions.php` — enqueue `layout.css` and `components.css`
  - Inside the existing `tsa_enqueue_assets()` function, add `wp_enqueue_style()` call for handle `tsa-theme-layout`, path `TSA_THEME_URL . '/assets/css/layout.css'`, dependency `array( 'tsa-theme-style' )`, version `TSA_THEME_VERSION`
  - Add `wp_enqueue_style()` call for handle `tsa-theme-components`, path `TSA_THEME_URL . '/assets/css/components.css'`, dependency `array( 'tsa-theme-layout' )`, version `TSA_THEME_VERSION`
  - Both calls must be placed inside `tsa_enqueue_assets()` which is already hooked to `wp_enqueue_scripts` (fires only on the public frontend — no `is_admin()` guard needed, but confirm the hook remains `wp_enqueue_scripts` not `admin_enqueue_scripts`)
  - Verify no hardcoded absolute paths; both use `TSA_THEME_URL`
  - Verify both use `TSA_THEME_VERSION` as the version argument
  - _Requirements: 14.1–14.5_

- [ ] 4. Add `TSA_Nav_Walker` class to `inc/template-functions.php`
  - Add the `TSA_Nav_Walker` class extending `Walker_Nav_Menu` to `inc/template-functions.php`
  - Override `start_el()` to detect when the current menu item has children (`in_array('menu-item-has-children', $item->classes)`) and, when true, add `aria-haspopup="true"` and `aria-expanded="false"` to the anchor element's `$atts` array
  - Do not inject extra `<button>` elements server-side; the walker only adds ARIA attributes to existing `<a>` elements; JavaScript manages `aria-expanded` toggles at runtime
  - Add `tsa_get_breadcrumb_items()` helper function returning `array<array{label: string, url: string}>`:
    - Return empty array on `is_front_page()` or `is_404()`
    - First item is always `['label' => __('Home', 'tsa-theme'), 'url' => home_url('/')]`
    - For singular `tsa_course` posts: add Courses archive item using `get_post_type_archive_link('tsa_course')`, then current post title with empty URL
    - For singular `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement` posts: add Career & Updates hub item, then current queried term label (if applicable) with `get_term_link()`, then current post title with empty URL
    - For the `tsa_course` post type archive: add Courses item with empty URL (it is the current page)
    - For taxonomy archive pages related to Career & Updates: add Career & Updates hub, then current term label with empty URL
    - For standard pages (`is_page()`): add current page title with empty URL
    - Use only WordPress conditional tags and core functions; no SEO plugin dependency
    - All string values must be plain strings (not escaped at this stage — escaping happens at the point of output in the template)
  - _Requirements: 3.1, 3.5, 10.1, 10.7–10.8_

- [ ] 5. Add `tsa_breadcrumb()` and `tsa_pagination()` to `inc/template-tags.php`
  - Add `tsa_breadcrumb()` function that calls `get_template_part('template-parts/global/breadcrumb')`
  - Add `tsa_pagination()` function that calls `get_template_part('template-parts/global/pagination')`
  - Both functions follow the existing pattern of `tsa_header()`, `tsa_footer()`, and `tsa_mobile_drawer()` already in this file
  - _Requirements: 10.7, 11.7_

- [ ] 6. Modify `template-parts/global/header.php` — complete the scaffold
  - Add `aria-label` attribute to the logo anchor: `aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — <?php esc_attr_e( 'Home', 'tsa-theme' ); ?>"`
  - Add `aria-hidden="true"` to each of the three `.tsa-nav-toggle__bar` `<span>` elements
  - Pass `'walker' => new TSA_Nav_Walker()` to the `wp_nav_menu()` call in the primary nav so sub-menu parent links receive the correct ARIA attributes
  - Add the "Enquire Now" CTA `<a>` element between the `<nav>` and the `<button>`, linking to `esc_url( home_url( '/contact/' ) )`, with classes `tsa-btn tsa-btn--primary tsa-site-header__cta`, using `esc_html_e( 'Enquire Now', 'tsa-theme' )` as the label
  - Verify the mobile toggle button retains all existing attributes: `aria-expanded="false"`, `aria-controls="tsa-mobile-drawer"`, `aria-label`
  - Verify all dynamic output is escaped: `esc_url()` on URLs, `esc_attr()` and `esc_attr_e()` on attributes, `esc_html_e()` on translatable strings
  - _Requirements: 2.1–2.6, 3.1–3.3, 4.1–4.5, 6.1–6.6, 16.1–16.4_

- [ ] 7. Modify `template-parts/global/mobile-drawer.php` — complete the scaffold
  - Fix the incorrect direction comment: change "slide-in from left" to "slide-in from right" (this is a code comment fix, the CSS does the actual work)
  - Replace the `<span aria-hidden="true">&times;</span>` close icon with the SVG close icon from the design document (two crossing lines, `aria-hidden="true" focusable="false"`, width/height 20, viewBox 0 0 20 20, `stroke="currentColor"`)
  - Add the "Enquire Now" CTA `<a>` element inside `.tsa-mobile-drawer__inner`, after the `<nav>`, linking to `esc_url( home_url( '/contact/' ) )`, with classes `tsa-btn tsa-btn--primary tsa-mobile-drawer__cta`, using `esc_html_e( 'Enquire Now', 'tsa-theme' )` as the label (duplicating the header CTA for mobile reachability)
  - Verify the drawer `<div>` retains: `id="tsa-mobile-drawer"`, `role="dialog"`, `aria-modal="true"`, `aria-label`, `hidden` attribute
  - Verify the overlay `<div>` retains: `class="tsa-mobile-drawer__overlay"`, `aria-hidden="true"`, `hidden` attribute
  - Verify all dynamic output is escaped
  - _Requirements: 4.4, 7.1, 7.7–7.8, 8.1–8.2, 8.9–8.10, 16.4_

- [ ] 8. Modify `assets/js/main.js` — add focus trap, iOS scroll lock, dropdown keyboard, and close-on-nav-link
  - Replace the single-step `openDrawer()` function with the two-step rAF-gated version from the design document: `drawer.removeAttribute('hidden')` → `overlay.removeAttribute('hidden')` → `overlay.classList.add('is-open')` → `requestAnimationFrame(() => drawer.classList.add('is-open'))` → set `aria-expanded` → call `lockBodyScroll()` → focus close button
  - Replace `closeDrawer()` with the design document version: remove `is-open` classes, set `aria-expanded`, call `unlockBodyScroll()`, remove focus trap listener, use `setTimeout` with `duration = prefersReducedMotion ? 0 : 400` (updated from 300 to match `--tsa-transition-slow`), restore `hidden` attributes, return focus to toggle
  - Add `getFocusable(container)` helper and `handleFocusTrap(e)` keyboard handler (Tab / Shift+Tab cycling within the drawer); attach to `document` on `keydown` inside `openDrawer()` and remove inside `closeDrawer()`
  - Replace the existing `document.body.classList.add('tsa-drawer-open')` scroll lock with the iOS-compatible `lockBodyScroll()` / `unlockBodyScroll()` pattern using `scrollY`, `document.body.style.top`, and `window.scrollTo(0, scrollY)` on unlock
  - Add close-on-nav-link: query all `a[href]` inside the drawer and add a `click` event listener calling `closeDrawer()` on each
  - Add `initDropdowns()` for desktop keyboard support: query `.tsa-nav__link--has-dropdown` items; on `keydown`, if `desktopMQ.matches`, handle `Enter`/`Space` to toggle `aria-expanded` and `.is-open` on the sub-menu, and `Escape` to close and return focus; on `focusout`, close sub-menu when focus leaves the parent menu item
  - Add pagination `aria-current` progressive enhancement: `document.querySelectorAll('.tsa-pagination .current').forEach(span => span.setAttribute('aria-current', 'page'))`
  - Preserve the existing `Escape` key handler and overlay click handler; ensure they work with the updated `openDrawer`/`closeDrawer` signatures
  - Verify all new code is wrapped inside the existing IIFE and uses `'use strict'`; no globals introduced
  - _Requirements: 6.4, 7.3–7.6, 8.2–8.9, 11.4, 3.5_

- [ ] 9. Modify `template-parts/global/footer.php` — complete the scaffold to four-group design
  - Restructure the file to match the four-group layout from the design document: Brand group, Explore nav group, Get in touch group, Legal group, and Follow us / social group, all inside `.tsa-site-footer__inner`, plus `.tsa-site-footer__bottom` bar outside
  - Brand group (`.tsa-site-footer__brand`): logo via `tsa_site_logo()`, tagline `esc_html_e('Learn a skill. Become job-ready.', 'tsa-theme')`
  - Explore group (`.tsa-site-footer__nav tsa-site-footer__nav--explore`): `<h2>` heading, `<ul>` with six hardcoded internal links — Home, About, Courses, Career & Updates, Latest Jobs, Institute Announcements — all using `esc_url(home_url('/...'))` and `esc_html_e()` labels
  - Get in touch group (`.tsa-site-footer__contact`): `<h2>` heading and an HTML comment noting verified contact details are pending (no fabricated values, no empty anchor elements)
  - Legal group (`.tsa-site-footer__legal-group`): `<h2>` heading, conditional Privacy Notice link guarded by `if ( get_privacy_policy_url() )` using `esc_url( get_privacy_policy_url() )` and `esc_html_e('Privacy Notice', 'tsa-theme')`
  - Follow us / social group (`.tsa-site-footer__social`): `<h2>` heading and HTML comment referencing pending decision OD-08 — no empty icon links or placeholder URLs
  - Bottom bar (`.tsa-site-footer__bottom`): `<div class="tsa-container">` containing copyright paragraph with `esc_html( gmdate('Y') )` and `esc_html( get_bloginfo('name') )` and `esc_html_e('All rights reserved.', 'tsa-theme')`
  - Remove the broken footer nav `wp_nav_menu()` call that uses the `footer` theme location (the new footer uses hardcoded internal links per the design document); retain logo link
  - Verify all dynamic output uses context-appropriate WordPress escaping functions
  - _Requirements: 9.1–9.8, 15.1–15.5, 17.1–17.3_

- [ ] 10. Create `template-parts/global/breadcrumb.php` — new template part
  - Create the new file; it must start with `<?php if ( is_front_page() || is_404() ) { return; }` to suppress output on those page types
  - Call `tsa_get_breadcrumb_items()` and return early if the result is empty
  - Render `<nav class="tsa-breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'tsa-theme'); ?>">`
  - Inside, render `<ol class="tsa-breadcrumb__list" itemscope itemtype="https://schema.org/BreadcrumbList">`
  - For each item in the array, output a `<li>` with Schema.org `itemprop="itemListElement"` micro-data; for non-last items render an `<a class="tsa-breadcrumb__link" href="<?php echo esc_url($crumb['url']); ?>" itemprop="item"><span itemprop="name"><?php echo esc_html($crumb['label']); ?></span></a>`; for the last (current) item render `<span class="tsa-breadcrumb__current" aria-current="page" itemprop="name"><?php echo esc_html($crumb['label']); ?></span>`; include `<meta itemprop="position" content="...">` with 1-based position
  - After the `<nav>`, build the JSON-LD array using plain PHP (no loop over `wp_json_encode` per item — build the full `$json_ld` array then call `wp_json_encode($json_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)`) and output it inside `<script type="application/ld+json">` guarded by `if ($encoded)`; include the `phpcs:ignore` comment as shown in the design document
  - Omit the `"item"` URL property from the final JSON-LD item (the current page is not a link — this is valid per Schema.org and passes Google Rich Results Test)
  - Verify all dynamic output is escaped: page titles with `esc_html()`, URLs with `esc_url()`, JSON with `wp_json_encode()`
  - _Requirements: 10.1–10.8, 15.1, 15.6_

- [ ] 11. Create `template-parts/global/pagination.php` — new template part
  - Create the new file; it must start with a `global $wp_query` declaration, then `if ( $wp_query->max_num_pages <= 1 ) { return; }` to suppress output on single-page results
  - Call `paginate_links()` with `type => 'array'`, `total => $wp_query->max_num_pages`, `current => max(1, get_query_var('paged'))`, `prev_text` and `next_text` with `<span aria-hidden="true">` visual and `.screen-reader-text` accessible label spans
  - Return early if `$links` is empty
  - Render `<nav class="tsa-pagination" aria-label="<?php esc_attr_e('Pagination', 'tsa-theme'); ?>">`
  - Inside, render `<ol class="tsa-pagination__list">` with one `<li class="tsa-pagination__item">` per link; output each link using `echo wp_kses_post($link)` to allow the anchor and span markup produced by `paginate_links()` while stripping unsafe tags
  - Note in a comment that `aria-current="page"` is applied to the `.current` span by `main.js` progressive enhancement (§F in design) rather than server-side, to avoid WordPress core emitting an invalid attribute on a `<span>`
  - _Requirements: 11.1–11.7, 15.1_

- [ ] 12. Checkpoint — verify all files are in place and static checks pass
  - Confirm all ten new/modified files exist at their expected paths under `wordpress/wp-content/themes/tsa-theme/`
  - Run PHP syntax check on all modified/new PHP files: `php -l` on `functions.php`, `inc/template-functions.php`, `inc/template-tags.php`, `template-parts/global/header.php`, `template-parts/global/mobile-drawer.php`, `template-parts/global/footer.php`, `template-parts/global/breadcrumb.php`, `template-parts/global/pagination.php` — zero syntax errors
  - Grep `assets/css/layout.css` and `assets/css/components.css` for hardcoded brand hex values (`#8AD6D1`, `#359FA0`, `#FFF0C5`, `#FF8C52`) outside of comments — none should appear
  - Grep `assets/js/main.js` for the corrected `400` timeout (not the old `300`) in `closeDrawer()`
  - Grep `template-parts/global/mobile-drawer.php` to confirm the direction comment now says "right" and the SVG close icon is present
  - Confirm `functions.php` now contains both `tsa-theme-layout` and `tsa-theme-components` enqueue calls
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 13. Manual smoke tests against Document 11 test cases TSA-FUN-001 to TSA-FUN-009
  - [ ] 13.1 TSA-FUN-001 — Homepage loads: open `/` in a browser, verify no PHP errors, page renders with header and footer
    - _Requirements: 2.1, 9.1, 14.1–14.4_
  - [ ]* 13.2 TSA-FUN-002 — Primary nav links: click Home, About Us, Courses, Career & Updates, Contact; verify each URL resolves correctly
    - _Requirements: 3.1, 3.3_
  - [ ]* 13.3 TSA-FUN-003 — Logo link: click logo in header; verify navigation to homepage
    - _Requirements: 2.4_
  - [ ]* 13.4 TSA-FUN-004 — Drawer open/close: activate toggle, close with ×, Escape, and overlay click; verify no focus trap remains after close
    - _Requirements: 7.1–7.8, 8.1–8.9_
  - [ ]* 13.5 TSA-FUN-005 — Keyboard-only navigation: Tab-only session through skip link → header logo → primary nav → main content → footer; verify logical order and no focus traps
    - _Requirements: 1.1–1.5, 16.2–16.3_
  - [ ]* 13.6 TSA-FUN-006 — 404 page: visit `/nonexistent-page/`; verify 404 template renders without PHP errors; verify breadcrumb outputs nothing
    - _Requirements: 10.5_
  - [ ]* 13.7 TSA-FUN-007 — Breadcrumb hierarchy: open a course detail page; verify trail shows Home → Courses → Course Name; open a Career & Updates detail; verify correct trail; verify links resolve
    - _Requirements: 10.1–10.4, 10.8_
  - [ ]* 13.8 TSA-FUN-008 — Footer links: click each link in the Explore group; verify each resolves to the correct destination
    - _Requirements: 9.2_
  - [ ]* 13.9 TSA-FUN-009 — Direct URL load: paste a course detail URL in a new browser tab; verify page loads correctly with correct breadcrumb and no PHP errors
    - _Requirements: 10.1, 10.8_

---

## Notes

- Tasks 1 and 2 (the CSS files) must be created before Task 3 (`functions.php`) is verified, because the enqueue depends on the files existing to avoid 404 errors in the browser
- Task 4 (`TSA_Nav_Walker` and `tsa_get_breadcrumb_items()`) must be in place before Task 6 (header) and Task 10 (breadcrumb template), which depend on both
- Task 5 (template-tags additions) must precede Task 10 and Task 11, which are called via the new tag functions
- Task 8 (`main.js`) must be completed after Task 7 (mobile-drawer) so the corrected SVG and CTA are present in the DOM before the JS queries elements
- Tasks marked with `*` are manual checks; they cannot be run by an automated coding agent and require a live WordPress environment with XAMPP running
- The footer Explore group uses hardcoded internal links rather than a WordPress footer menu because the design document specifies exact link labels and targets; this avoids a dependency on a CMS menu being configured before the template renders correctly
- Contact and social data in the footer deliberately contain HTML comments only — this is required by Requirement 17; do not add placeholder values
- The `aria-current="page"` attribute on the pagination current span is applied by `main.js` progressive enhancement (pagination.php §F) rather than server-side, as `paginate_links()` emits a `<span>` for the current page and WordPress core does not add the ARIA attribute; the JS approach avoids a core output filter

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1", "2"] },
    { "id": 1, "tasks": ["3", "4"] },
    { "id": 2, "tasks": ["5"] },
    { "id": 3, "tasks": ["6", "7"] },
    { "id": 4, "tasks": ["8", "9"] },
    { "id": 5, "tasks": ["10", "11"] },
    { "id": 6, "tasks": ["12"] },
    { "id": 7, "tasks": ["13.1"] },
    { "id": 8, "tasks": ["13.2", "13.3", "13.4", "13.5", "13.6", "13.7", "13.8", "13.9"] }
  ]
}
```
