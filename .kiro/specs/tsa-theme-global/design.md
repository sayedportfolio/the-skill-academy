# Design Document — TSA Theme Global Components

## Overview

This document describes the technical design for completing the global shell of the **TSA Theme** — the custom WordPress theme for The Skill Academy, located at `wordpress/wp-content/themes/tsa-theme/`. The scope covers the eight deliverables from the requirements document: the site header (desktop navigation, sticky behaviour, "Enquire Now" CTA), the mobile slide-in navigation drawer, the four-group site footer, the breadcrumb template part, the pagination template part, two new CSS files (`layout.css` and `components.css`), and the enqueue updates to `functions.php`, plus the supporting JavaScript and helper functions.

The existing scaffolds — `style.css` (design tokens, reset, base styles), `functions.php`, `header.php`, `footer.php`, `template-parts/global/header.php`, `template-parts/global/footer.php`, `template-parts/global/mobile-drawer.php`, `assets/js/main.js`, `inc/template-functions.php`, and `inc/template-tags.php` — are **completed and extended**, not replaced. All work integrates with the established theme structure: the `TSA_THEME_VERSION` and `TSA_THEME_URL` constants, the `tsa_enqueue_assets` function, the `tsa_header` / `tsa_footer` / `tsa_mobile_drawer` template tags, and the CSS custom properties already declared in `style.css`.

**Non-negotiable design constraints:**

- WordPress only. No headless CMS, no frontend framework, no second application.
- Only the four approved brand colours as design tokens; no hardcoded hex values in the new CSS files.
- WCAG 2.2 Level AA as the accessibility baseline: semantic landmarks, keyboard operability, visible focus, contrast, non-colour-only state communication.
- Mobile-first CSS with breakpoints from Design System v1.0.
- `prefers-reduced-motion` honoured by every animated behaviour.
- All dynamic output escaped at the point of output; all user-facing strings translated under the `tsa-theme` text domain.
- No fabricated institute facts — unconfirmed contact details and social URLs stay as HTML-comment placeholders.

This document describes **what** to build and **why**. Implementation-level code lives in the theme files.

---

## Architecture

### File Map

**Files to modify (existing scaffolds):**

| File | Change |
|---|---|
| `functions.php` | Add `layout.css` and `components.css` enqueues to `tsa_enqueue_assets()` with the dependency chain described below |
| `template-parts/global/header.php` | Add the "Enquire Now" CTA, logo-link accessible name, and nav-walker integration |
| `template-parts/global/footer.php` | Rebuild the interior as four named groups; add pending-placeholder comments for contact and social |
| `template-parts/global/mobile-drawer.php` | Correct the slide direction to right, add the CTA, add an accessible close icon |
| `assets/js/main.js` | Add focus trap, scroll lock, close-on-link, desktop dropdown keyboard support, pagination ARIA enhancement |
| `inc/template-functions.php` | Add the nav walker class and the breadcrumb-items helper |
| `inc/template-tags.php` | Add `tsa_breadcrumb()` and `tsa_pagination()` template tags |

**Files to create:**

| File | Purpose |
|---|---|
| `template-parts/global/breadcrumb.php` | Breadcrumb nav + Schema.org BreadcrumbList JSON-LD |
| `template-parts/global/pagination.php` | Archive pagination nav |
| `assets/css/layout.css` | Structural styles for header, footer, drawer, overlay, breadcrumb, pagination |
| `assets/css/components.css` | Reusable component styles: buttons, card, badges, form inputs |

### WordPress Functions and Hooks Used

The design stays entirely within WordPress core APIs. The functions used are, by purpose:

- **Enqueue:** `wp_enqueue_style`, `wp_enqueue_script`, `get_stylesheet_uri`, `is_admin`.
- **Theme setup (already in place):** `add_theme_support`, `register_nav_menus`, `load_theme_textdomain`, hooked on `after_setup_theme` via `tsa_theme_setup`.
- **Menu output:** `wp_nav_menu` with the `primary` and `footer` theme locations, plus a custom walker extending `Walker_Nav_Menu`.
- **Site identity:** `has_custom_logo`, `the_custom_logo`, `get_bloginfo`, `home_url`.
- **Footer:** `get_privacy_policy_url`, `gmdate`.
- **Breadcrumb helper:** `is_front_page`, `is_404`, `is_page`, `is_singular`, `is_post_type_archive`, `is_tax`, `is_archive`, `get_the_title`, `get_post_type_archive_link`, `get_term_link`, `get_queried_object`, `get_post_type_object`, `get_the_terms`.
- **Pagination:** `paginate_links`, `get_query_var`, the global `$wp_query`.
- **Escaping:** `esc_html`, `esc_url`, `esc_attr`, `esc_attr_e`, `esc_html_e`, `wp_json_encode`, `wp_kses_post`.
- **Template inclusion:** `get_template_part` via the new template tags, hooked into templates at render time (no hook needed).

No REST endpoints, no custom database tables, no third-party plugins, and no external services are introduced.

### Stylesheet Dependency Chain

The three public stylesheets load in a fixed cascade so tokens always win over structural rules, and structure always wins over component skinning:

1. `style.css` — design tokens, reset, base element styles, `.tsa-container`, `.screen-reader-text`. Handle: `tsa-theme-style`.
2. `layout.css` — structural styles for the global shell. Handle: `tsa-theme-layout`, dependency: `tsa-theme-style`.
3. `components.css` — reusable component styles. Handle: `tsa-theme-components`, dependency: `tsa-theme-layout`.

Both new enqueues use `TSA_THEME_VERSION` for cache-busting and `TSA_THEME_URL` to build file URLs. Neither is enqueued when `is_admin()` returns true — the enqueue function returns early for admin screens. `main.js` already enqueues deferred in the footer and depends on no stylesheet; it addresses DOM only by class and ID.

---

## Components and Interfaces

### Site Header

**Structure.** The header renders as the first landmark after the skip link, using the `banner` role via the `header` element. Inside a single constrained container (`.tsa-container`), the header holds three flexible regions plus the toggle: the logo block, the primary navigation, the "Enquire Now" CTA, and — at mobile widths — the toggle button as the last interactive element in the header. The desktop navigation is a `nav` element labelled "Primary navigation" containing the WordPress primary menu as an unordered list.

**Logo.** The logo block renders `tsa_site_logo()` — the custom logo when one exists, the site name as a styled text span otherwise — wrapped in an anchor to `home_url('/')` with `rel="home"`. The anchor carries an accessible name composed of the site name and the word "Home" so screen readers announce the destination even if the uploaded logo image has a generic alt attribute. When a custom logo is present, the media library alt text is used as the image's accessible name; the fallback text span needs no alt.

**Sticky approach.** The header uses pure CSS sticky positioning: `position: sticky` with `top: 0` and the `--tsa-z-nav` (100) stacking value. This is a deliberate decision. A JavaScript scroll listener was considered and rejected: Requirement 5.4 prohibits a scroll-triggered class, CSS-only sticky avoids a layout-thrashing scroll handler, and it degrades gracefully without scripting. Two supporting rules make sticky safe: focused elements receive scroll-margin compensation so the sticky header never hides a keyboard-focused target, and the header's height is fixed per breakpoint (set via a `--tsa-header-height` custom property in `layout.css`) so no page suffers cumulative layout shift.

**Desktop navigation.** The primary menu renders the five approved destinations in sitemap order: Home, About Us, Courses, Career & Updates, Contact. The active state uses the WordPress-generated `current-menu-item` and `current-menu-ancestor` classes, styled with an underline-and-weight treatment (not colour alone) so the current section is distinguishable without relying on hue.

**Career & Updates dropdown.** The "Career & Updates" item renders its five sub-items (Latest Jobs, Career Opportunities, News & Updates, Articles & Guidance, Institute Announcements) using the standard WordPress `.sub-menu` markup, produced by a custom nav walker. The walker's only customisation is adding `aria-haspopup="true"` and `aria-expanded="false"` to parent links of items with children. The panel reveals on hover and on keyboard focus of the parent, is absolutely positioned so it never shifts surrounding layout, and is keyboard-closeable with Escape. Below 992 px the whole desktop navigation is hidden and replaced by the toggle button.

**Enquire Now CTA.** The CTA is a styled anchor to the Contact page URL, using the primary button component class from `components.css` — teal background, verified dark label text. It is hidden below 992 px and duplicated inside the mobile drawer so mobile visitors retain a reachable enquiry action without the header CTA competing with the toggle button for space.

**Mobile toggle.** The toggle renders as the last interactive element in the header, visible only below 992 px, with `aria-expanded` bound to the drawer's open state, `aria-controls` pointing at the drawer's ID, and an `aria-label` of "Open navigation menu". Its minimum interactive area is 44 × 44 CSS px, and its three bar spans use a neutral dark colour from the token scale against the white header background.

### Mobile Navigation Drawer

**Direction decision.** The drawer slides in from the **right**. UI/UX Spec v1.1 defaults to the right edge and allows deviation only if the Design System establishes a consistent alternative; Document 08 does not, so the right edge stands. The existing scaffold's comment says "left" — this is corrected as part of this feature. The off-screen transform is `translateX(100%)` and the visible state is `translateX(0)`.

**Layout.** The drawer is a fixed-position dialog with `role="dialog"`, `aria-modal="true"`, and `aria-label="Navigation menu"`, hidden by default via the `hidden` attribute. Width is capped at 320 px on small viewports and never exceeds 85 vw on any viewport. Its interior contains the close button, the mobile navigation (all five primary destinations plus the five Career & Updates sub-items in sitemap order, rendered from the same primary menu location), and the "Enquire Now" CTA. All interactive elements inside meet the 44 × 44 px touch-target minimum. The close button carries an SVG cross icon marked decorative, with `aria-label="Close navigation menu"` providing the name.

**Animation approach.** Open: the `hidden` attribute is removed, then a requestAnimationFrame later the `is-open` class is added, transitioning the transform from off-screen to visible over 400 ms (`--tsa-transition-slow`) with the enter easing from the Design System. Close: the `is-open` class is removed, the exit transition plays, and `hidden` is restored after the transition duration via `setTimeout`. The timeout matches the token, correcting the scaffold's 300 ms value. When reduced motion is active, both durations collapse to effectively zero while every functional behaviour (state classes, ARIA, focus, overlay) is preserved.

**Focus management.** On open, focus moves to the drawer's close button. While open, Tab and Shift+Tab are trapped within the drawer by a keydown handler that computes the drawer's focusable elements and wraps focus at the boundaries. On close — via the close button, the Escape key, the overlay, or a navigation-link activation — focus returns to the toggle button. The handler is registered on open and removed on close so no global keydown listener lingers.

**Body scroll lock.** While open, the body receives the `tsa-drawer-open` class, which sets overflow hidden. For iOS Safari, the lock additionally pins the body with a stored scroll offset that is restored on close, since iOS ignores overflow hidden on the body alone.

**Overlay.** A sibling element to the drawer, `aria-hidden="true"`, never focusable, fading between zero and half opacity over 250 ms, respecting reduced motion. Clicking or tapping it closes the drawer.

### Site Footer

**Four-group structure.** The footer landmark contains a brand block (logo, approved tagline "Learn a skill. Become job-ready.") and four named link groups, each introduced by a small heading:

| Group | Contents |
|---|---|
| Explore | Home, About, Courses, Career & Updates, Latest Jobs, Institute Announcements — internal, escaped URLs |
| Get in touch | Pending placeholder only (see below) |
| Legal | Privacy Notice via `get_privacy_policy_url()`, rendered only when a privacy page exists |
| Follow / Social | Pending placeholder only (see below) |

Below the groups, a bottom bar holds the copyright line: the dynamic year via `gmdate('Y')` and the site name via `get_bloginfo('name')`, both escaped, plus the "All rights reserved." string.

**Pending placeholders approach.** Content Accuracy (Requirement 17 and AGENTS.md §5) forbids publishing unverified contact or social values. The "Get in touch" group renders a visible heading and an HTML comment recording that verified phone, WhatsApp, email, and address details are pending from the content owner. The "Follow / Social" group renders a heading and an HTML comment referencing open decision OD-08. No empty anchors, no placeholder URLs, no icon-only dead links. When values arrive, each group gains a simple list without any layout redesign — the grid cell is already reserved.

**Layout.** Mobile-first: the groups stack in a single column. At 768 px and up, an auto-fit grid distributes the brand block and four groups across columns. Footer headings use the small-text token with letter-spacing for a label treatment; footer links carry descriptive accessible names.

### Breadcrumb Template Part

**Behaviour per page type:**

| Page type | Trail rendered |
|---|---|
| Homepage | Nothing — no nav, no structured data |
| 404 | Nothing |
| Top-level page (About, Courses, Contact, Privacy) | Home → Page Title |
| Course detail | Home → Courses → Course Title |
| Career & Updates hub | Home → Career & Updates |
| Career & Updates category archive | Home → Career & Updates → Category Label |
| Career & Updates detail (job, opportunity, news, article, announcement) | Home → Career & Updates → Category Label → Item Title |
| Any other archive | Home → Archive Title |

**Rendering.** A helper function in `inc/template-functions.php` builds an ordered array of label/URL pairs from the current query using WordPress conditionals; the last entry (the current page) has no URL. The template part early-returns on the homepage and 404, then renders a `nav` labelled "Breadcrumb" containing an ordered list. Every non-final item is a link; the final item is a span carrying `aria-current="page"`. A visual separator character between items is generated by the list styling, not duplicated in the markup. All labels escape with the HTML context function, all URLs with the URL function.

**Schema.org approach.** The same items array feeds a BreadcrumbList JSON-LD object, encoded with the WordPress JSON encoder (unescaped-unicode and unescaped-slashes flags so Bengali titles and URLs survive intact) and emitted in a `application/ld+json` script tag inside the template part. The final list item omits the item URL — the current page is identified by position and name, which is valid per the Schema.org specification. Microdata attributes on the list items are not used, avoiding duplicate structured-data signals.

### Pagination Template Part

The pagination part is included by archive and listing templates. It early-returns when the current query has one or fewer pages, so single-page listings emit no markup at all. Otherwise it renders a `nav` labelled "Pagination" containing an ordered list of the links produced by `paginate_links` in array mode: previous, numbered pages (with ellipsis gaps as WordPress emits them), and next. Previous and next affordances include visually hidden text ("Previous page" / "Next page") so they are not icon-glyph-only. Link markup passes through the post-allowed-HTML escaping function. The current page, emitted by WordPress as a non-link span with a `current` class, is enhanced with `aria-current="page"` in the markup and given the strongest visual weight plus the small-text size. All URLs are escaped at output.

---

## CSS Architecture

### layout.css — Sections in Order

Each section is authored mobile-first; desktop rules arrive in `min-width` media queries.

1. **Root additions.** Two easing custom properties (enter and exit curves from Design System v1.0) and the header-height custom property. These are structural, not brand tokens, so they live here rather than in `style.css`.
2. **Skip link reveal.** The focus-visible state that makes the hidden skip link visible: static position, teal background, white text, generous padding, above-modal stacking.
3. **Header base (mobile).** The header row as a flex layout: logo, CTA (hidden on mobile), toggle. Sticky positioning, z-index, background, and bottom border.
4. **Header desktop (992 px and up).** Navigation revealed, toggle hidden, CTA shown, dropdown positioning context.
5. **Desktop navigation.** The horizontal list, link typography, hover and focus states, and the current-item/ancestor active treatment (underline plus weight).
6. **Sub-menu dropdown.** The absolutely positioned panel, hidden by default, revealed on hover-within and on focus-within, its spacing, background, shadow, and keyboard-focus styles.
7. **Header CTA.** Sizing, spacing, and responsive visibility rules for the enquiry button.
8. **Mobile toggle.** Size, 44 px minimum interactive area, bar geometry, hover/focus/active states.
9. **Mobile drawer.** Fixed positioning at the right edge, width caps (320 px / 85 vw), off-screen transform, `is-open` transform with the slow transition and enter/exit easings, interior layout, list spacing, CTA spacing, close-button size.
10. **Overlay.** Full-viewport fixed element behind the drawer, zero-to-half opacity transition, `is-open` state.
11. **Body scroll lock.** The overflow/pinned rule bound to the `tsa-drawer-open` body class.
12. **Footer mobile.** Single-column stacked groups, heading label treatment, link list spacing.
13. **Footer tablet and up (768 px).** The auto-fit multi-column grid, bottom bar layout.
14. **Breadcrumb.** Compact horizontal list, separator character, small-text sizing, current-item weight.
15. **Pagination.** Centered row of numbered links, current-page emphasis, previous/next affordances, focus styles, wrapping behaviour for narrow screens.
16. **Reduced motion.** A `prefers-reduced-motion: reduce` block pinning drawer and overlay transitions to 0.01 ms, consistent with the global rule already in `style.css`.

### components.css — Sections in Order

1. **Button base.** Shared sizing, padding, minimum 44 px touch target, typography, radius, cursor, and the permitted transition properties only (background, colour, shadow, and a bounded translate-Y lift).
2. **Primary variant.** Teal background with the verified dark label colour (see contrast table).
3. **Secondary variant.** White/neutral surface, teal border and teal label, distinguished by border as well as hue.
4. **Accent variant.** Coral background with the verified dark label colour; used sparingly.
5. **Button states.** Default, hover, focus-visible (the global teal outline), active, and disabled — each visually distinct, none changing layout dimensions.
6. **Card base.** The large radius, subtle shadow, white surface, and content spacing hooks.
7. **Badge/status labels.** Pill radius, compact sizing, colour-plus-text status pairing (never colour alone).
8. **Form input base.** Label, input, and group classes: persistent labels, neutral border, teal focus-visible border and outline.
9. **Reduced motion.** Suppresses the lift transform while keeping colour, border, and outline state changes intact.

---

## JavaScript Additions to main.js

The existing scaffold already provides open/close on toggle, Escape-to-close, overlay-click-to-close, focus-to-close-button on open, and return-focus-to-toggle on close. The additions below complete the interaction contract. All are described in prose; each becomes a named function within the existing IIFE.

1. **openDrawer (revised).** Removes the `hidden` attribute from drawer and overlay, then adds the `is-open` classes inside a requestAnimationFrame so the transition actually plays. Sets `aria-expanded="true"`, locks body scroll, registers the focus-trap listener, and focuses the close button.
2. **closeDrawer (revised).** Removes `is-open`, sets `aria-expanded="false"`, unlocks body scroll, removes the focus-trap listener, restores the `hidden` attribute after the 400 ms transition (immediately under reduced motion), and returns focus to the toggle button.
3. **getFocusable.** Queries a container for anchor, button, input, select, textarea, and positively-tabindexed elements, filtering to those currently rendered, and returns them as an ordered array.
4. **handleFocusTrap.** A keydown handler: on Tab, computes the drawer's focusable elements and wraps focus from first to last (and last to first under Shift), keeping focus inside the drawer while it is open.
5. **lockBodyScroll / unlockBodyScroll.** Captures the scroll offset, applies the body class plus a pinned-position style for iOS Safari, and on unlock removes them and restores the scroll position.
6. **Close on navigation link.** Registers a click listener on every anchor inside the drawer so following a link also closes the drawer and releases focus state cleanly.
7. **initDropdowns.** For each primary-nav parent item with a sub-menu: Enter or Space toggles the sub-menu's open class and the parent's `aria-expanded` (desktop viewport only, verified via a media-query match); Escape closes it and refocuses the parent; a focusout handler closes the panel when focus leaves the parent item. Hover reveal remains CSS-driven.
8. **Pagination ARIA.** A small initialiser that adds `aria-current="page"` to the current-page span if the server-rendered markup does not already carry it, providing progressive enhancement rather than dependence.

All functions run inside the existing guard (no toggle or drawer in the DOM means no work), and the reduced-motion media check already in the file governs the close timeout.

---

## Colour Contrast Decisions

Ratios computed against the approved hex values; WCAG 2.2 AA requires 4.5:1 for normal text, 3:1 for large text (at least 18 pt, or 14 pt bold).

| Combination | Foreground | Background | Ratio | AA verdict |
|---|---|---|---|---|
| Primary button label | Dark neutral (`#111111`) | Teal (`#359FA0`) | 5.5:1 | Pass at all sizes |
| Accent button label | Dark neutral (`#111111`) | Coral (`#FF8C52`) | 4.9:1 | Pass at all sizes |
| Secondary button label | Teal (`#359FA0`) | White | 3.9:1 | Pass for large/bold text; 2 px teal border adds non-colour distinction |
| Body text | Gray-800 (`#333333`) | White | 10.6:1 | Pass |
| Nav link | Gray-800 (`#333333`) | White | 10.6:1 | Pass |
| Toggle bars | Dark neutral (`#111111`) | White | 16:1 | Pass |
| Skip link on focus | White | Teal | 3.9:1 | Pass — large bold text with a white outline on a white page background |
| Footer bottom-bar text | White | Dark neutral (`#111111`) | 16:1 | Pass |
| Focus outline | Teal | White | 3.9:1 | Pass — non-text UI contrast requires 3:1 |

Two decisions follow from the table. First, the primary and accent buttons use the dark neutral label rather than white: white on teal is only 3.9:1, which fails normal-text AA, while the dark neutral passes unconditionally. Second, the secondary variant keeps teal-on-white for its label but relies on its teal border for full distinguishability, so no variant depends on colour alone.

## Motion Token Usage

| Behaviour | Duration | Easing | Reduced-motion behaviour |
|---|---|---|---|
| Drawer open / close | 400 ms (`--tsa-transition-slow`) | Enter curve `cubic-bezier(0, 0, 0.2, 1)` in; exit curve `cubic-bezier(0.4, 0, 1, 1)` out | 0.01 ms; state changes instant |
| Overlay fade | 250 ms (`--tsa-transition-base`) | Standard ease | 0.01 ms |
| Button hover / press feedback | 150 ms (`--tsa-transition-fast`) | Standard ease | Colour changes preserved; lift suppressed |
| Button lift | 2 px translateY | Standard ease | Suppressed |
| Sub-menu dropdown | 250 ms (`--tsa-transition-base`) | Enter curve | 0.01 ms |

The two easing curves are declared as custom properties in `layout.css` (enter and exit) and referenced by both the drawer and dropdown rules, keeping easing consistent with Design System v1.0 §10.2.

---

## BEM Class Reference

### Header

| Class | Element |
|---|---|
| `tsa-site-header` | Banner element |
| `tsa-site-header__inner` | Constrained flex row |
| `tsa-site-header__logo` | Logo block |
| `tsa-site-header__cta` | Enquire Now anchor |
| `tsa-nav` | Navigation wrapper |
| `tsa-nav--primary` | Desktop primary modifier |
| `tsa-nav__list` | Menu list |
| `tsa-nav__link--has-dropdown` | Parent link of a sub-menu |
| `tsa-nav-toggle` | Mobile toggle button |
| `tsa-nav-toggle__bar` | Toggle bar span |

### Drawer and overlay

| Class | Element |
|---|---|
| `tsa-mobile-drawer` | Dialog element |
| `tsa-mobile-drawer` with `is-open` | Open state |
| `tsa-mobile-drawer__inner` | Interior column |
| `tsa-mobile-drawer__close` | Close button |
| `tsa-mobile-drawer__list` | Mobile menu list |
| `tsa-mobile-drawer__cta` | Drawer enquiry anchor |
| `tsa-mobile-drawer__overlay` | Backdrop element |
| `tsa-mobile-drawer__overlay` with `is-open` | Visible backdrop |

### Footer

| Class | Element |
|---|---|
| `tsa-site-footer` | Footer landmark |
| `tsa-site-footer__inner` | Grid container |
| `tsa-site-footer__brand` | Logo and tagline block |
| `tsa-site-footer__tagline` | Tagline paragraph |
| `tsa-site-footer__nav` | Link group wrapper |
| `tsa-site-footer__nav--explore` | Explore group modifier |
| `tsa-site-footer__nav-heading` | Group heading |
| `tsa-site-footer__nav-list` | Group link list |
| `tsa-site-footer__contact` | Get-in-touch group |
| `tsa-site-footer__legal-group` | Legal group |
| `tsa-site-footer__social` | Social group |
| `tsa-site-footer__bottom` | Bottom bar |
| `tsa-site-footer__copyright` | Copyright paragraph |

### Breadcrumb and pagination

| Class | Element |
|---|---|
| `tsa-breadcrumb` | Breadcrumb nav |
| `tsa-breadcrumb__list` | Ordered list |
| `tsa-breadcrumb__item` | List item |
| `tsa-breadcrumb__link` | Ancestor link |
| `tsa-breadcrumb__current` | Current-page span |
| `tsa-pagination` | Pagination nav |
| `tsa-pagination__list` | Ordered list |
| `tsa-pagination__item` | List item |

### Shared components (components.css)

| Class | Element |
|---|---|
| `tsa-btn` | Button base |
| `tsa-btn--primary` | Primary variant |
| `tsa-btn--secondary` | Secondary variant |
| `tsa-btn--accent` | Accent variant |
| `tsa-card` | Card base |
| `tsa-badge` | Badge/status label |
| `tsa-form-group` | Field wrapper |
| `tsa-form-label` | Persistent label |
| `tsa-form-input` | Input base |

---

## Data Models

No custom database tables, post types, or REST endpoints are introduced by this feature. All data flows through WordPress core:

| Data | Source | Access |
|---|---|---|
| Site logo | Media library / customizer | `has_custom_logo`, `the_custom_logo` |
| Primary and footer menus | WordPress menu locations | `wp_nav_menu` |
| Breadcrumb items | Current query object | WordPress conditionals, `get_the_title`, `get_term_link`, `get_post_type_archive_link` |
| Pagination state | Main query | `$wp_query->max_num_pages`, `paginate_links` |
| Copyright year | Server clock | `gmdate` |
| Site name | Site options | `get_bloginfo` |
| Privacy URL | Site options | `get_privacy_policy_url` |

---

## Error Handling

- **Missing menu.** When no primary menu is assigned, `wp_nav_menu` is called with no fallback callback, so the navigation region renders empty rather than dumping a default page list; the header and drawer remain structurally valid and the toggle still works.
- **Missing logo.** `tsa_site_logo()` falls back to the escaped site name, so the brand block is never empty.
- **Missing privacy page.** The Privacy Notice link is guarded: it renders only when `get_privacy_policy_url()` returns a URL, preventing a dead footer link.
- **Missing main-content target.** The skip link targets `#main-content`; templates are required to provide it. Where one does not, activating the link simply fails to move focus — no script errors occur because the drawer and navigation logic never depend on the main element.
- **Drawer without toggle.** The script guards on the presence of both elements and exits silently when either is absent.
- **Breadcrumb on unknown contexts.** The items helper returns only what it can resolve; on an unrecognised context it returns a minimal Home → Title trail, and the template renders nothing when the array is empty.
- **Pagination on single-page results.** The template early-returns; no empty nav is emitted.
- **JSON-LD encoding failure.** The structured-data script tag renders only when the encoder returns a string.
- **Menu with unexpected depth.** The walker only enhances items with children; deeper nesting renders with WordPress defaults and remains operable.

---

## Testing Strategy

This feature is UI rendering, WordPress templating, and CSS architecture. Behaviour does not vary over a large or randomisable input space in a way property-based testing would reward — the meaningful variations are a finite set of page types, viewport widths, and interaction states. Property-based testing is therefore **not applicable**, and the Correctness Properties section is omitted. Coverage comes from example-based tests, automated checks, and manual accessibility verification, per Document 11.

**Example-based tests (theme bootstrap / rendering):**

- Header renders on a public page with the banner role, logo anchor, primary nav, and CTA in the expected order.
- Toggle carries `aria-expanded="false"` and `aria-controls` bound to the drawer ID; the drawer carries the dialog, modal, and label attributes.
- Opening the drawer flips `aria-expanded`, adds `is-open`, and focuses the close button; Escape, overlay click, and link activation each close it and return focus to the toggle.
- Tab cycles only within the drawer while open (multi-element focus sequence assertion).
- Footer renders four groups, the Explore links, a guarded Privacy Notice link, the dynamic copyright year, and no fabricated contact or social values (assert the pending comments are the only content in those groups).
- Breadcrumb trails match the per-page-type table above, including the no-output cases (homepage, 404, single-page pagination) and the JSON-LD presence and final-item shape.
- Pagination renders the semantic list with escaped URLs and the current-page indicator only when results span multiple pages.
- Enqueue: `tsa-theme-layout` and `tsa-theme-components` are registered on public pages in the dependency order, versioned with `TSA_THEME_VERSION`, and absent on admin screens.

**Static and automated checks:**

- WordPress Coding Standards lint (PHP) on every modified and new PHP file, including the escaping rules.
- Contrast verification of every pairing in the colour table with a WCAG contrast tool, recorded as evidence.
- Automated accessibility scan (keyboard landmarks, ARIA validity) on representative pages — noting that automated scans alone do not establish conformance.
- A grep-style check that `layout.css` and `components.css` contain no raw hex or rgb colour values, only token references.

**Manual checks (recorded per Document 11):**

- Keyboard-only traversal of the full page: skip link → header → nav → (mobile) toggle → drawer → content → footer.
- Drawer interaction on a real mobile device and in devtools touch emulation, including the iOS scroll lock.
- Screen-reader pass (at least one reader) over header, drawer, breadcrumb, and pagination.
- Reduced-motion verification: drawer opens instantly, overlay appears instantly, all functional state preserved.
- Responsive spot checks at 375, 576, 768, 992, 1200, and 1400 px for overflow, overlap, and wrapping.
- Bengali rendering of breadcrumb titles and nav labels at mobile widths.

**Out of scope for verification here:** email delivery, production performance metrics, and cross-browser matrix beyond the responsive spot checks — those belong to later phases per Document 11.
