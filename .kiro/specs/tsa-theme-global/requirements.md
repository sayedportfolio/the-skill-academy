# Requirements Document

## Introduction

This document specifies the requirements for completing and extending the global components of the **TSA Theme** — the custom WordPress theme for The Skill Academy website. The scope is the eight deliverables that make up the shared shell of every public page: the site header (desktop navigation, sticky behaviour, "Enquire Now" CTA), the mobile slide-in navigation drawer (animation, focus trap, body-scroll lock), the footer (four navigation groups, dynamic copyright, placeholder contact/social pending owner confirmation), a reusable breadcrumb template part, a reusable pagination template part, two new CSS files (`layout.css` and `components.css`), and the enqueue updates to `functions.php`.

The existing scaffolds — `style.css` (design tokens), `functions.php`, `header.php`, `footer.php`, `template-parts/global/header.php`, `template-parts/global/footer.php`, `template-parts/global/mobile-drawer.php`, `assets/js/main.js`, `inc/template-functions.php`, and `inc/template-tags.php` — must be completed and extended, not replaced.

All work must conform to the approved UI/UX Specification v1.1, Design System v1.0, Sitemap v1.3, and Testing & Acceptance Specification v1.0, and must satisfy the non-negotiable constraints in `AGENTS.md`: four approved brand colours only, WCAG 2.2 AA accessibility, mobile-first CSS, `prefers-reduced-motion` support, semantic HTML5, and WordPress-escaped output throughout.

---

## Glossary

- **Theme**: The custom WordPress theme located at `wordpress/wp-content/themes/tsa-theme/`.
- **Design_Token**: A CSS custom property defined in `style.css` (e.g. `--tsa-color-teal`).
- **Header**: The site-wide `<header role="banner">` rendered by `template-parts/global/header.php` and called via `tsa_header()`.
- **Footer**: The site-wide `<footer role="contentinfo">` rendered by `template-parts/global/footer.php` and called via `tsa_footer()`.
- **Drawer**: The mobile navigation `<div role="dialog">` in `template-parts/global/mobile-drawer.php`.
- **Overlay**: The `.tsa-mobile-drawer__overlay` backdrop element rendered alongside the Drawer.
- **Toggle_Button**: The `.tsa-nav-toggle` hamburger button in the Header that opens the Drawer.
- **Breadcrumb**: The `<nav aria-label="Breadcrumb">` trail rendered by `template-parts/global/breadcrumb.php`.
- **Pagination**: The page-navigation controls rendered by `template-parts/global/pagination.php`.
- **Layout_CSS**: The file `assets/css/layout.css`, which holds structural styles for the Header, Footer, Drawer, Breadcrumb, and Pagination.
- **Components_CSS**: The file `assets/css/components.css`, which holds reusable component styles for buttons, cards, badges, and form inputs.
- **Skip_Link**: The `<a class="screen-reader-text" href="#main-content">` element already present in `header.php`.
- **Reduced_Motion**: The `prefers-reduced-motion: reduce` media query condition.
- **Career_Updates_Menu**: The five-item Career & Updates sub-navigation: Latest Jobs, Career Opportunities, News & Updates, Articles & Guidance, Institute Announcements.
- **WCAG_AA**: WCAG 2.2 Level AA, the approved accessibility baseline.
- **BreadcrumbList**: The Schema.org structured data type for breadcrumb trails.
- **WordPress_Escaping**: Output escaped with context-appropriate WordPress functions (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`, etc.).

---

## Requirements

### Requirement 1: Skip-to-Content Link

**User Story:** As a keyboard or screen-reader user, I want to skip the header navigation and jump directly to the main content, so that I can reach page content without tabbing through every navigation item on every page.

#### Acceptance Criteria

1. THE Theme SHALL render a focusable skip link as the first interactive element in the DOM on every public page, using the text "Skip to main content" (already in `header.php`) targeting `#main-content`.
2. WHEN the skip link receives keyboard focus, THE Theme SHALL make it visually visible with sufficient contrast against its background, meeting WCAG_AA requirements.
3. WHEN a user activates the skip link, THE Theme SHALL move focus to the element with `id="main-content"` on the same page.
4. THE Theme SHALL suppress the skip link visually when it is not focused, using the existing `.screen-reader-text` class defined in `style.css`.
5. WHERE a page template does not include an element with `id="main-content"`, THE Theme SHALL still render the skip link without causing a JavaScript error or broken navigation.

---

### Requirement 2: Site Header — Structure and Logo

**User Story:** As a visitor, I want to see The Skill Academy's brand identity and navigate the site from a consistent header on every page, so that I always know where I am and can reach any main section.

#### Acceptance Criteria

1. THE Header SHALL render as the first landmark after the skip link on every public page, using `<header role="banner">`.
2. THE Header SHALL display the site logo using `tsa_site_logo()`, which outputs the custom logo uploaded via WordPress customizer or falls back to the site name as a text span.
3. WHEN a custom logo image is used, THE Theme SHALL ensure it carries a non-empty accessible name (alt text) that identifies the institute.
4. THE Header logo SHALL be wrapped in an anchor linking to the site homepage via `home_url('/')`, with `rel="home"`.
5. THE Header SHALL use only Design_Token values from `style.css` for colours, spacing, typography, shadows, and transitions; no inline styles or hardcoded colour values are permitted.
6. THE Header SHALL render consistently across all public page templates within the Theme.

---

### Requirement 3: Desktop Primary Navigation

**User Story:** As a desktop visitor, I want to see the primary navigation links in the header and understand which section I am currently viewing, so that I can move between pages quickly.

#### Acceptance Criteria

1. THE Header SHALL render the primary navigation menu registered under the `primary` theme location using `wp_nav_menu()`, inside a `<nav aria-label="Primary navigation">` element.
2. THE Theme SHALL apply a visually distinct active state (using the WordPress `.current-menu-item` or `.current-menu-ancestor` CSS classes) to the navigation item that corresponds to the current page or section, distinguishable by means other than colour alone.
3. THE Header navigation SHALL list the five primary destinations in the approved order: Home, About Us, Courses, Career & Updates, Contact.
4. WHEN a menu item labelled "Career & Updates" is present, THE Theme SHALL render its five sub-items (Latest Jobs, Career Opportunities, News & Updates, Articles & Guidance, Institute Announcements) as a visually accessible dropdown panel on desktop viewports, using the `.sub-menu` class output by WordPress.
5. WHEN a keyboard user focuses a "Career & Updates" menu item that has a sub-menu, THE Theme SHALL make the sub-menu accessible via keyboard without requiring a pointer hover.
6. THE desktop navigation SHALL be hidden or replaced by the Toggle_Button at mobile viewport widths (below the breakpoint defined in Layout_CSS, aligned to `--tsa-breakpoint-lg` / 992 px per Design System v1.0).
7. THE Theme SHALL NOT add LMS, student login, dashboard, or payment links to the navigation in Release 1.

---

### Requirement 4: Header "Enquire Now" CTA

**User Story:** As a visitor ready to contact the institute, I want a prominent enquiry call-to-action in the header, so that I can start an enquiry without hunting for the contact page.

#### Acceptance Criteria

1. THE Header SHALL render an "Enquire Now" action element that is visually distinct from the plain navigation links, styled as a primary button using the teal Design_Token (`--tsa-color-teal`) background.
2. THE Header CTA SHALL link to the Contact page (`/contact/`) via a WordPress-escaped URL.
3. THE Header CTA SHALL meet WCAG_AA contrast requirements for its label text against its background at all interactive states (default, hover, focus-visible).
4. WHEN the viewport is at or below the mobile breakpoint, THE Header CTA SHALL either remain accessible within the mobile Drawer or be repositioned so it does not compete with the Toggle_Button for screen space.
5. THE Header CTA button SHALL provide a visible focus-visible outline using `--tsa-color-teal` consistent with the global focus style defined in `style.css`.

---

### Requirement 5: Sticky Header Behaviour

**User Story:** As a visitor scrolling a long page, I want the header to remain visible at the top of the viewport, so that I can navigate to another section without scrolling back to the top.

#### Acceptance Criteria

1. THE Header SHALL be positioned `sticky` at the top of the viewport (`top: 0`) so it remains visible as the page is scrolled.
2. THE Theme SHALL apply a `z-index` value using `--tsa-z-nav` (100) so the sticky Header appears above standard page content.
3. WHEN the page is scrolled, THE Theme SHALL NOT cause the sticky Header to overlap or obscure keyboard-focused elements below it without providing adequate scroll-margin compensation.
4. THE Header SHALL NOT use a scroll-triggered JavaScript class for the sticky effect; CSS `position: sticky` is sufficient and must be used instead.
5. THE sticky Header height SHALL remain consistent across all public page templates to prevent cumulative layout shift (CLS) on page load.

---

### Requirement 6: Mobile Navigation Toggle Button

**User Story:** As a mobile visitor, I want a clearly visible menu button in the header, so that I can open the navigation without it taking up my full screen by default.

#### Acceptance Criteria

1. THE Header SHALL render the Toggle_Button (`.tsa-nav-toggle`) as the last interactive element in the Header, visible only at mobile viewports (below the desktop navigation breakpoint).
2. THE Toggle_Button SHALL carry `aria-expanded="false"` by default and `aria-controls="tsa-mobile-drawer"` to associate it with the Drawer element.
3. THE Toggle_Button SHALL have an accessible label of "Open navigation menu" (already defined in the scaffold `aria-label` attribute).
4. WHEN the Toggle_Button is activated, THE Theme's JavaScript SHALL update `aria-expanded` to `"true"` and open the Drawer.
5. THE Toggle_Button SHALL meet WCAG_AA touch target size guidance (minimum 44 × 44 CSS px effective interactive area).
6. THE Toggle_Button visual indicator (the three bar spans `.tsa-nav-toggle__bar`) SHALL use a colour from the approved palette that meets WCAG_AA contrast against the Header background.

---

### Requirement 7: Mobile Navigation Drawer — Animation and Layout

**User Story:** As a mobile visitor, I want the navigation to slide in smoothly from the right so I know exactly what has appeared and can navigate to any section of the site.

#### Acceptance Criteria

1. THE Drawer SHALL be positioned fixed to the right edge of the viewport and slide in from the right when opened, using a CSS `transform: translateX(100%)` to `translateX(0)` transition.
2. THE Drawer width SHALL be a maximum of 320 px on small viewports and SHALL NOT exceed 85 vw on any viewport.
3. WHEN the Drawer is opened, THE Theme SHALL add `is-open` to the Drawer element (already in `main.js` scaffold) and the Layout_CSS SHALL transition the Drawer from its off-screen position to its visible position.
4. WHEN the Drawer is closed, THE Layout_CSS SHALL transition the Drawer back to its off-screen position before `hidden` is restored via the existing `setTimeout` in `main.js`.
5. THE transition duration SHALL use `--tsa-transition-slow` (400 ms) for the standard open/close motion, reduced to 0 ms when Reduced_Motion is active.
6. WHERE Reduced_Motion is active, THE Theme SHALL skip the translate animation and show or hide the Drawer immediately while preserving all functional behaviour (open state, focus management, Overlay).
7. THE Drawer SHALL display all primary navigation destinations and the five Career_Updates_Menu items in the order specified in Sitemap v1.3.
8. THE Drawer SHALL include a visible close button (`.tsa-mobile-drawer__close`) with accessible label "Close navigation menu" (already in scaffold).

---

### Requirement 8: Mobile Navigation Drawer — Accessibility and Interaction

**User Story:** As a keyboard or screen-reader user on mobile, I want the navigation drawer to be fully operable without a pointer so that I can navigate the site regardless of my input method.

#### Acceptance Criteria

1. THE Drawer SHALL carry `role="dialog"`, `aria-modal="true"`, and `aria-label="Navigation menu"` (already in scaffold) so assistive technology identifies it as a modal overlay.
2. WHEN the Drawer opens, THE Theme's JavaScript SHALL move focus to the close button (`.tsa-mobile-drawer__close`) as the first interactive element, as implemented in the `main.js` scaffold.
3. WHILE the Drawer is open, THE Theme's JavaScript SHALL trap keyboard focus within the Drawer so Tab and Shift+Tab cycle only through focusable elements inside the Drawer.
4. WHEN the Escape key is pressed while the Drawer is open, THE Theme's JavaScript SHALL close the Drawer (already in `main.js` scaffold).
5. WHEN the Overlay is clicked or tapped, THE Theme's JavaScript SHALL close the Drawer (already in `main.js` scaffold).
6. WHEN the Drawer closes, THE Theme's JavaScript SHALL return focus to the Toggle_Button (already in `main.js` scaffold).
7. WHILE the Drawer is open, THE Theme SHALL apply `overflow: hidden` to `<body>` to prevent background page scrolling.
8. THE Overlay SHALL fade in when the Drawer opens and fade out when the Drawer closes, using `opacity` transitions respecting Reduced_Motion.
9. THE Overlay SHALL carry `aria-hidden="true"` (already in scaffold) and SHALL NOT be reachable by keyboard.
10. ALL interactive elements inside the Drawer SHALL meet WCAG_AA touch target size guidance (minimum 44 × 44 CSS px effective area).

---

### Requirement 9: Site Footer — Structure and Navigation Groups

**User Story:** As a visitor who has reached the bottom of a page, I want to find quick links, contact information, and legal information in a consistent footer so that I can navigate further or find official institute details.

#### Acceptance Criteria

1. THE Footer SHALL render as a `<footer role="contentinfo">` landmark containing four groups: Explore, Get in touch, Legal, and Follow / Social.
2. THE Footer "Explore" group SHALL contain links to: Home, About, Courses, Career & Updates, Latest Jobs, and Institute Announcements, using WordPress-escaped internal URLs.
3. THE Footer "Legal" group SHALL contain a link to the Privacy Policy page using `get_privacy_policy_url()` and SHALL display the label "Privacy Notice".
4. THE Footer "Get in touch" group SHALL render placeholders (HTML comments or conditionally empty markup) for verified phone, WhatsApp/messaging, email, and address details; no fabricated contact values SHALL appear in this group.
5. THE Footer "Follow / Social" group SHALL render social profile links only when official URLs are confirmed and supplied via approved CMS options or theme settings; until confirmed, THE Footer SHALL render an HTML comment noting the pending decision (OD-08) and SHALL NOT display empty icon links or placeholder URLs.
6. THE Footer SHALL display the site logo or site name using `tsa_site_logo()` and an approved tagline string defined as a translatable string in the Theme.
7. THE Footer SHALL display a copyright line containing the dynamic year via `gmdate('Y')` and the site name via `get_bloginfo('name')`, both escaped with `esc_html()`.
8. THE Footer SHALL use only Design_Token values for all visual properties; no hardcoded colour values are permitted.

---

### Requirement 10: Breadcrumb Template Part

**User Story:** As a visitor on a nested page such as a course detail or Career & Updates article, I want to see a breadcrumb trail so that I know where I am in the site hierarchy and can navigate up quickly.

#### Acceptance Criteria

1. THE Theme SHALL provide a new file `template-parts/global/breadcrumb.php` that renders a `<nav aria-label="Breadcrumb">` containing an ordered list of ancestor links followed by the current page title as the final item.
2. THE Breadcrumb SHALL output structured data using Schema.org BreadcrumbList JSON-LD markup embedded in a `<script type="application/ld+json">` tag within the template part.
3. THE Breadcrumb trail SHALL always begin with a link to the homepage labelled "Home", escaped with `esc_html()` and `esc_url()`.
4. THE current page item in the Breadcrumb SHALL carry `aria-current="page"` and SHALL NOT be a hyperlink.
5. WHEN called from the homepage template, THE Breadcrumb template part SHALL output nothing (no nav element, no structured data).
6. THE Breadcrumb PHP output SHALL escape all dynamic values — page titles with `esc_html()`, URLs with `esc_url()`, JSON-LD property values with `wp_json_encode()` or equivalent safe encoding — before rendering.
7. THE Breadcrumb SHOULD be callable from any page template via `get_template_part('template-parts/global/breadcrumb')`.
8. THE Breadcrumb SHALL reflect the approved sitemap hierarchy (Document 04): for a course detail page the trail is Home → Courses → Course Name; for a Career & Updates detail page it is Home → Career & Updates → Category → Item Title.

---

### Requirement 11: Pagination Template Part

**User Story:** As a visitor browsing a course listing or Career & Updates category with more items than fit on one page, I want numbered page links so that I can move to previous or next pages without losing my place.

#### Acceptance Criteria

1. THE Theme SHALL provide a new file `template-parts/global/pagination.php` that renders a `<nav aria-label="Pagination">` containing page links produced by WordPress's `paginate_links()` function.
2. WHEN the current query has only one page of results, THE Pagination template part SHALL output nothing (no nav element rendered).
3. THE Pagination SHALL include links for the previous page, the next page, and numbered intermediate pages as returned by `paginate_links()`.
4. THE current page indicator within the Pagination SHALL carry `aria-current="page"` and SHALL be visually distinguished from other page links.
5. THE Pagination SHALL use an `<ol>` or equivalent semantic list structure so that assistive technology can announce the number of page items.
6. ALL Pagination link URLs SHALL be escaped with `esc_url()` before output.
7. THE Pagination SHALL be callable from any archive or loop template via `get_template_part('template-parts/global/pagination')`.

---

### Requirement 12: Layout CSS File

**User Story:** As a developer implementing page templates, I want a dedicated layout stylesheet that styles the global shell components using only approved design tokens, so that the header, footer, navigation, drawer, breadcrumb, and pagination are visually consistent and responsive across all pages.

#### Acceptance Criteria

1. THE Theme SHALL provide a new file `assets/css/layout.css` containing all structural CSS for the Header, Footer, Drawer, Overlay, Breadcrumb, and Pagination components.
2. THE Layout_CSS SHALL use only CSS custom properties from `style.css` (Design_Tokens) for every colour, spacing, font-size, font-weight, border-radius, shadow, z-index, and transition value; no hardcoded raw values for brand colours are permitted.
3. THE Layout_CSS SHALL be authored mobile-first: base styles apply to mobile viewports and media queries progressively enhance for tablet and desktop breakpoints aligned to the Design System v1.0 breakpoint tokens.
4. THE Layout_CSS SHALL include the desktop dropdown sub-menu styles for the Career_Updates_Menu: the sub-menu is hidden by default and revealed on hover and keyboard focus of the parent item without causing layout shifts for surrounding content.
5. THE Layout_CSS SHALL include the Drawer slide-in/slide-out animation using `transform: translateX` and `transition` properties tied to `--tsa-transition-slow`.
6. THE Layout_CSS SHALL include the Overlay fade-in/fade-out using `opacity` transitions.
7. THE Layout_CSS SHALL include a `@media (prefers-reduced-motion: reduce)` block that sets all drawer and overlay transition durations to `0.01ms` (consistent with the Reduced_Motion rule already in `style.css`).
8. THE Layout_CSS SHALL include breadcrumb visual styles: a compact horizontal list with a separator character between items, using `--tsa-text-sm` for font size.
9. THE Layout_CSS SHALL include pagination visual styles: a row of numbered buttons or links with clear current-page emphasis and adequate spacing between items.
10. THE Layout_CSS SHALL NOT duplicate reset rules or design tokens already defined in `style.css`.

---

### Requirement 13: Components CSS File

**User Story:** As a developer building page templates, I want a reusable component stylesheet that defines buttons, cards, badges, and form inputs in all interactive states, so that every component looks and behaves consistently across the site.

#### Acceptance Criteria

1. THE Theme SHALL provide a new file `assets/css/components.css` containing reusable component styles for buttons (primary, secondary, accent variants), card base, badge/status labels, and form input base.
2. THE Components_CSS PRIMARY button variant SHALL use `--tsa-color-teal` as the background colour and a text colour verified to meet WCAG_AA contrast (minimum 4.5:1 for normal text) against that background.
3. THE Components_CSS ACCENT button variant SHALL use `--tsa-color-coral` as the background colour and a text colour verified to meet WCAG_AA contrast against that background.
4. THE Components_CSS SHALL define interactive states for every button variant: default, `:hover`, `:focus-visible`, `:active`, and `[disabled]`; each state SHALL be visually distinguishable.
5. THE `:focus-visible` state for all buttons and interactive components SHALL render a visible outline using `--tsa-color-teal` consistent with the global focus style in `style.css`.
6. THE Components_CSS SHALL define a `.tsa-card` base class providing border-radius (`--tsa-radius-lg`), shadow (`--tsa-shadow-sm`), and background (white or `--tsa-color-white`).
7. THE Components_CSS SHALL define badge/status label styles using `--tsa-radius-pill` for shape and SHALL NOT use colour as the sole means of conveying status.
8. THE Components_CSS SHALL define form input base styles with a persistent visible `<label>`, a border using a neutral Design_Token, and a `:focus-visible` border using `--tsa-color-teal`.
9. THE Components_CSS SHALL use only Design_Token values from `style.css`; no hardcoded raw brand colour values are permitted.
10. THE Components_CSS button styles SHALL NOT apply animations or transitions that change the button's layout dimensions or move its bounding box; only `background-color`, `color`, `box-shadow`, and `transform: translateY` (for a subtle lift effect within 2–3 px) are permitted as transition properties.
11. WHERE Reduced_Motion is active, THE Components_CSS SHALL suppress the button lift transform and any other non-essential motion, while keeping state changes (colour, border, outline) intact.

---

### Requirement 14: functions.php — Stylesheet Enqueuing

**User Story:** As a developer, I want `functions.php` to load `layout.css` and `components.css` automatically in the correct order so that every public page receives all required styles without manual template edits.

#### Acceptance Criteria

1. THE Theme's `tsa_enqueue_assets()` function SHALL enqueue `assets/css/layout.css` using `wp_enqueue_style()` with the handle `tsa-theme-layout`, declaring `tsa-theme-style` as a dependency so it loads after `style.css`.
2. THE Theme's `tsa_enqueue_assets()` function SHALL enqueue `assets/css/components.css` using `wp_enqueue_style()` with the handle `tsa-theme-components`, declaring `tsa-theme-layout` as a dependency so it loads after `layout.css`.
3. BOTH enqueued stylesheets SHALL use the `TSA_THEME_VERSION` constant as the version argument to support cache-busting during development and deployment.
4. BOTH enqueued stylesheets SHALL use `TSA_THEME_URL` to construct the file URL, not a hardcoded absolute path.
5. THE Theme SHALL NOT enqueue `layout.css` or `components.css` on the WordPress admin screens (`is_admin()` returns `true`); these stylesheets are for the public frontend only.

---

### Requirement 15: Output Escaping and WordPress Coding Standards

**User Story:** As a security reviewer, I want all dynamic values output by the Theme's global components to be properly escaped, so that untrusted content cannot introduce cross-site scripting vulnerabilities.

#### Acceptance Criteria

1. THE Theme SHALL escape all dynamic string output at the point of output: post titles and page titles with `esc_html()`, URLs with `esc_url()`, HTML attribute values with `esc_attr()`, and translatable strings with `esc_html_e()` or `esc_html__()`.
2. THE Theme SHALL use `wp_json_encode()` or `wp_kses_post()` as appropriate when outputting JSON-LD structured data or any HTML that may contain markup.
3. THE Theme SHALL NOT output raw PHP variables or WordPress function results directly into HTML attributes or JavaScript contexts without escaping.
4. THE Theme SHALL use `__()`, `_e()`, `esc_html_e()`, or `esc_attr_e()` for all user-facing strings, with the text domain `'tsa-theme'`, to support future translation.
5. IF THE Theme uses `wp_nav_menu()`, THE Theme SHALL pass only trusted, explicitly defined arguments to the function and SHALL NOT echo raw menu HTML outside of WordPress-managed output.

---

### Requirement 16: Accessibility — Global Component Baseline

**User Story:** As a user with a disability, I want every global component to meet the WCAG 2.2 AA baseline so that I can navigate, understand, and operate the site regardless of my assistive technology or input method.

#### Acceptance Criteria

1. THE Theme's global components SHALL use semantic HTML5 landmarks: `<header role="banner">`, `<nav>` with `aria-label`, `<main id="main-content">` (provided by page templates), `<footer role="contentinfo">`.
2. THE Theme SHALL provide a logical tab order: Skip_Link → Header logo → primary navigation → Toggle_Button (mobile) → main content → footer.
3. THE Theme SHALL ensure no interactive element within the Header, Drawer, Breadcrumb, or Pagination is reachable only by mouse; all interactive elements SHALL be keyboard-operable.
4. THE Theme SHALL ensure all icon-only controls (Toggle_Button, Drawer close button) have an accessible name via `aria-label`.
5. THE Theme SHALL NOT communicate navigation state, active page, or Drawer open/closed state using colour alone; text, `aria-expanded`, `aria-current`, or similar ARIA attributes SHALL also be used.
6. THE Theme's CSS SHALL ensure keyboard focus is always visible and the focus indicator meets WCAG 2.2 AA Focus Appearance guidance: a minimum 2 px outline using `--tsa-color-teal` with sufficient contrast.
7. WHEN Reduced_Motion is active, THE Theme SHALL preserve all functional state changes (open/close, focus, active page) while removing or minimising non-essential motion.
8. THE Theme's Footer social and navigation links SHALL have descriptive accessible names; icon-only links SHALL carry `aria-label` or visually-hidden text describing the destination.

---

### Requirement 17: Content Accuracy and Pending Data

**User Story:** As a site owner, I want the global components to display only verified, approved information so that no fabricated contact details, social media URLs, or institute claims are ever published.

#### Acceptance Criteria

1. THE Footer "Get in touch" section SHALL NOT render any phone number, email address, WhatsApp link, or physical address value that has not been confirmed by the authorized content owner; unconfirmed values SHALL be represented only as an HTML comment or omitted entirely.
2. THE Footer "Follow / Social" section SHALL NOT render any social profile URL that has not been officially confirmed; a pending HTML comment referencing open decision OD-08 (social URLs) SHALL be present in the template source until values are supplied.
3. THE Header and Footer tagline strings SHALL be translatable placeholder values that do not assert unconfirmed facts about the institute (e.g. "Learn a skill. Become job-ready." is acceptable as an approved aspirational phrase; a specific enrolment count or placement statistic is not).
4. THE Theme SHALL NOT hard-code any course names, fees, durations, eligibility criteria, or outcomes into the global components; this content belongs in the CMS.
