# Design Document — TSA Theme Static Pages

## Overview

This document describes the technical design for the six PHP template files and one CSS file that form the institutional and fallback layer of the **TSA Theme** (`wordpress/wp-content/themes/tsa-theme/`). Together they complete the public-facing template set approved in Document 04 — Sitemap v1.3 and specified in Document 07 — UI/UX Specification v1.1.

The scope is exactly:

| Template | Public route |
|---|---|
| `page-about.php` | `/about/` |
| `page-contact.php` | `/contact/` |
| `page-privacy-policy.php` | `/privacy-policy/` |
| `page.php` | Any WordPress Page without a named template |
| `single.php` | Any standard WordPress Post |
| `search.php` | `/` + `?s=…` WordPress search results |
| `assets/css/pages/static.css` | Enqueued conditionally on the above pages |

The global header, footer, breadcrumb (`template-parts/global/breadcrumb.php`), pagination (`template-parts/global/pagination.php`), the existing enquiry form template part (`template-parts/forms/enquiry-form.php`), and `404.php` are **already implemented** and must be reused without modification.

**Non-negotiable constraints inherited from AGENTS.md and the approved documents:**

- WordPress only: PHP templates, WordPress APIs, no headless layer.
- Four approved brand colours as CSS custom property tokens; no raw hex values in `static.css`.
- WCAG 2.2 Level AA: semantic landmarks, keyboard operability, visible focus, contrast, non-colour-only communication.
- Mobile-first CSS aligned with Design System v1.0 breakpoint tokens.
- `prefers-reduced-motion` honoured by every animated rule in `static.css`.
- All dynamic output escaped at the point of output using the context-appropriate WordPress function.
- Zero invented institute facts; all pending business content rendered as HTML comment placeholders, never as visible text.

---

## Architecture

### File Map

**Files to create (seven new files):**

| File path (relative to `wordpress/wp-content/themes/tsa-theme/`) | Type | Purpose |
|---|---|---|
| `page-about.php` | WordPress page template | Renders `/about/`; includes breadcrumb, page content via the loop, three custom-field sections (mission, vision, learning approach), and CTA block |
| `page-contact.php` | WordPress page template | Renders `/contact/`; includes page content, contact-methods section driven by plugin-registered options, and the existing enquiry form template part |
| `page-privacy-policy.php` | WordPress page template | Renders `/privacy-policy/`; wraps `the_content()` in `.tsa-prose`; no structural copy injected |
| `page.php` | WordPress fallback page template | Minimal loop-based fallback for all Pages without a named template |
| `single.php` | WordPress fallback post template | Minimal loop-based fallback for standard `post` type |
| `search.php` | WordPress search results template | Results list with post-type labels, pagination, and a comprehensive empty/no-query state |
| `assets/css/pages/static.css` | CSS | Styles scoped exclusively to the six templates above; enqueued conditionally |

**Files to modify (existing):**

| File | Change |
|---|---|
| `functions.php` | Add conditional enqueue for `static.css` and the `pre_get_posts` callback (or extract both to `inc/`) |
| `inc/template-functions.php` | Add `tsa_get_contact_field()` helper; add `pre_get_posts` search-exclusion callback if kept in theme |

**Files in `tsa-core` plugin to modify:**

| File | Change |
|---|---|
| `tsa-core.php` or dedicated `inc/` file | Register "About Page Content" meta box with three textarea fields; register Contact Details settings page with five fields; add corresponding save handlers with nonce and capability checks |

No new template parts are introduced; all shared output (header, footer, breadcrumb, pagination, enquiry form) uses existing `get_template_part()` calls.

### Stylesheet Dependency Chain

The existing dependency chain for public pages is:

1. `tsa-theme-style` (`style.css`) — design tokens, reset, base element styles, `.tsa-container`.
2. `tsa-theme-layout` (`assets/css/layout.css`) — structural layout (from the `tsa-theme-global` spec).
3. `tsa-theme-components` (`assets/css/components.css`) — reusable components (from the `tsa-theme-global` spec).
4. **`tsa-theme-static`** (`assets/css/pages/static.css`) — styles scoped to the six static templates. Handle: `tsa-theme-static`; dependency: `tsa-theme-components`; versioned with `TSA_THEME_VERSION`.

`static.css` is enqueued **only** on the pages that need it, using WordPress conditional tags (see the Hooks and Functions section). It must not load on course, career-updates, or homepage templates.

### Custom Field and Options Architecture Decision

The requirements specify that the About page mission, vision, and learning-approach values and the Contact page contact details are managed through the WordPress admin, not hardcoded. Three approaches were considered:

| Approach | Pros | Cons | Decision |
|---|---|---|---|
| ACF (Advanced Custom Fields free) | Easy field registration; good UX | Third-party plugin dependency; must pass plugin governance review; adds a maintenance obligation | Rejected for this feature |
| WordPress core meta box + `add_meta_box` | No new dependency; follows WordPress Coding Standards; nonce and capability checks are explicit and auditable | More code to write than ACF | **Selected** |
| Theme Customizer | Good for theme-level settings | Not appropriate for page-specific content; less obvious editorial workflow | Rejected |

For contact details (phone, WhatsApp URL, email, address, map URL), `add_settings_section` and `add_settings_field` with `register_setting` on a dedicated admin page is used rather than a meta box, because these values are site-wide options, not post-specific meta. The settings page is restricted to users with `manage_options`. The About fields are stored as post meta on the About page because they belong to a specific page record.

---

## Components and Interfaces

### page-about.php

The template declares `Template Name: About` in its header comment so the WordPress admin's Page Attributes panel exposes it as a selectable template. WordPress resolves this file when the editor assigns it to the About page, or the template can be assigned programmatically.

**Section order:**

1. `get_header()`.
2. `<main id="main-content">` opening tag.
3. `.tsa-container` opening wrapper.
4. Breadcrumb — `get_template_part( 'template-parts/global/breadcrumb' )`, which renders `Home → About`.
5. **Page heading** — `<h1>` containing `esc_html( get_the_title() )`, the WordPress editor-supplied page title.
6. **Page introduction** — `the_content()` immediately after the `<h1>`. The CMS administrator supplies the full institute narrative here. When the page body is empty, the template emits `<!-- TODO: Institute overview copy required from authorized representative -->` in the HTML source as the only content of the section; nothing appears as visible text.
7. **Mission section** — `<section class="tsa-about__section tsa-about__section--mission">` with an `<h2>`. Reads `get_post_meta( get_the_ID(), 'tsa_about_mission', true )`, escaped with `esc_html()`. When the meta value is empty or absent, the section wrapper itself is **omitted** entirely from the rendered HTML; only the HTML comment placeholder is emitted in its place. This avoids an empty container that would create visual white space or confuse assistive technology.
8. **Vision section** — same pattern, key `tsa_about_vision`.
9. **Learning approach section** — same pattern, key `tsa_about_approach`.
10. **CTA block** — `<section class="tsa-about__cta">` containing at minimum an anchor to `esc_url( home_url('/courses/') )` and an anchor to `esc_url( home_url('/contact/') )`, both using the `.tsa-btn .tsa-btn--primary` and `.tsa-btn .tsa-btn--secondary` classes respectively.
11. `.tsa-container` closing tag, `</main>`.
12. `get_footer()`.

The template does not use `the_post()` directly because it uses `get_the_title()` and `get_the_ID()` outside a loop. The `while ( have_posts() ) : the_post();` loop wraps the content and heading output so WordPress's post data is primed correctly; the custom-field sections fall outside the loop but rely on the ID established by the loop pass.

### page-contact.php

Declares `Template Name: Contact`. Enquiry form integration uses the already-implemented template part at `template-parts/forms/enquiry-form.php`.

**Section order:**

1. `get_header()`.
2. `<main id="main-content">` opening tag.
3. `.tsa-container`.
4. `<h1>` with `esc_html( get_the_title() )`.
5. `the_content()` as a short introduction paragraph supplied through the editor.
6. **Contact methods section** — `<section class="tsa-contact__methods">` with an `<h2>`. Each contact value is retrieved via `get_option()` using the keys registered by `tsa-core`. When a field value is present it renders as a styled element (see the Contact Methods Rendering table). When a value is absent, the entire corresponding element is omitted and an HTML comment placeholder is emitted in its place; no empty `<a>` or `<address>` element is rendered.
7. **Enquiry form** — `get_template_part( 'template-parts/forms/enquiry-form', null, array( 'context' => 'general' ) )`. The `null` name slug and the args array are passed exactly as specified in Requirement 3.7.
8. **Privacy notice link** — a paragraph rendered adjacent to the enquiry form containing `get_privacy_policy_url()`. The link renders only when `get_privacy_policy_url()` returns a non-empty string; when it returns empty, the paragraph is omitted.
9. `.tsa-container` closing tag, `</main>`.
10. `get_footer()`.

**Contact Methods Rendering:**

| Field | Option key | Rendered element when present |
|---|---|---|
| Phone | `tsa_contact_phone` | `<a href="tel:{escaped}">` with `aria-label="Call the institute at {escaped}"` and visible escaped text |
| WhatsApp URL | `tsa_contact_whatsapp_url` | `<a href="{esc_url}">` labelled "WhatsApp" |
| Email address | `tsa_contact_email` | `<a href="mailto:{esc_attr}">` with both attribute and visible text escaped |
| Postal address | `tsa_contact_address` | `<address>` containing `esc_html()` output |
| Maps URL | `tsa_contact_maps_url` | `<a href="{esc_url}" rel="noopener noreferrer">` with descriptive anchor text |

The phone link's `aria-label` is the mechanism that satisfies Requirement 12.4: a screen reader announces the full label string rather than parsing the raw telephone number digit by digit.

### page-privacy-policy.php

Declares `Template Name: Privacy Policy`. The template's role is purely to wrap `the_content()` in the correct layout containers; it neither injects structural headings nor fabricates any policy wording.

**Section order:**

1. `get_header()`.
2. `<main id="main-content">`.
3. `.tsa-container`.
4. Breadcrumb — `get_template_part( 'template-parts/global/breadcrumb' )`, rendering `Home → Privacy Policy`.
5. `<h1>` with `esc_html( get_the_title() )`.
6. `<div class="tsa-prose">` wrapping `the_content()`. The `.tsa-prose` class (defined in `static.css`) applies comfortable reading-column width, paragraph spacing, and heading hierarchy spacing. The class name matches the token used in the global design and Homepage specs for consistent prose treatment.
7. `.tsa-container` closing tag, `</main>`.
8. `get_footer()`.

The `get_the_privacy_policy_link()` function is not called inline — the Privacy Policy page IS the destination; calling the helper here would create a self-referential link. The Privacy Notice link in `page-contact.php` and the footer use `get_privacy_policy_url()` to link to this page.

### page.php — Generic Page Fallback

This template carries no `Template Name` header comment so WordPress selects it automatically for any Page that has no explicitly assigned template. It is minimal by design: the loop, a heading, the content. No invented structural copy is added.

**Structure:**

1. `get_header()`.
2. `<main id="main-content">`.
3. `.tsa-container`.
4. Breadcrumb — `get_template_part( 'template-parts/global/breadcrumb' )`.
5. `while ( have_posts() ) : the_post();` loop.
6. Inside loop: `<h1>` with `esc_html( get_the_title() )`, then `the_content()`.
7. `endwhile`.
8. `.tsa-container` closing tag, `</main>`.
9. `get_footer()`.

The breadcrumb template part handles the homepage edge case internally (early-returns without rendering on the front page), so `page.php` does not need a conditional guard around it.

### single.php — Generic Post Fallback

Applies to standard `post` post-type records only. WordPress's template hierarchy ensures the custom post types (`tsa_course`, `tsa_job`, etc.) resolve to their own specialist templates before reaching `single.php`.

**Structure:**

1. `get_header()`.
2. `<main id="main-content">`.
3. `.tsa-container`.
4. Breadcrumb — `get_template_part( 'template-parts/global/breadcrumb' )`.
5. `while ( have_posts() ) : the_post();` loop.
6. Inside loop: `<h1>` with `esc_html( get_the_title() )`.
7. Inside loop: `<time datetime="<?php echo esc_attr( get_the_date('c') ); ?>">` with `esc_html( get_the_date() )` as its visible text. The `'c'` format produces an ISO 8601 date-time string for the machine-readable `datetime` attribute.
8. Inside loop: `the_content()`.
9. `endwhile`.
10. `.tsa-container` closing tag, `</main>`.
11. `get_footer()`.

No comments section, author bio, or social sharing is rendered in Release 1 (Requirement 7.8). The `single.php` template explicitly omits them; a future phase may introduce `single-post.php` with richer features without modifying this generic fallback.

### search.php

The search template uses the global `$wp_query` object populated by WordPress before the template runs. It does not create a new `WP_Query` instance; doing so would bypass the `pre_get_posts` modification that excludes the five custom post types.

**When results are present:**

1. `get_header()`.
2. `<main id="main-content">`.
3. `.tsa-container`.
4. `<h1>` containing "Search results for: " followed by `esc_html( get_search_query() )`. The search query value is passed through `sanitize_text_field()` before being passed to `get_search_query()` — WordPress sanitizes the raw `$_GET['s']` before storing it in the query, so `get_search_query()` returns an already-sanitized value; the additional `esc_html()` at output is the escaping layer, not a double-sanitization.
5. Results loop: `while ( have_posts() ) : the_post();`
6. Each result renders as `<article class="tsa-search-result">` containing: `<h2>` with the post title linked to `esc_url( get_permalink() )`; a paragraph with `esc_html( get_the_excerpt() )`; a `<span class="tsa-badge">` with the post-type singular name retrieved via `esc_html( get_post_type_object( get_post_type() )->labels->singular_name )`.
7. `endwhile`.
8. Pagination — `get_template_part( 'template-parts/global/pagination' )`.
9. `.tsa-container` closing tag, `</main>`.
10. `get_footer()`.

**When no results are found (or no query):**

The `else` branch of `if ( have_posts() )` renders the empty-state section. Two sub-cases exist within the branch:

- When `get_search_query()` returns an empty string, the heading reads "Enter a search term to find what you are looking for" and `get_search_form()` is rendered without a "results for ''" message.
- When `get_search_query()` returns a non-empty string, the heading reads "No results found for: " followed by `esc_html( get_search_query() )`, a suggestion paragraph, links to `/courses/` and `/contact/`, and `get_search_form()` for query refinement.

No fabricated course names, job titles, or article titles appear in either empty-state variant.

**Post-type exclusion:** The `pre_get_posts` callback (Requirement 10) is registered in `functions.php` or `inc/template-functions.php`. It fires when `$query->is_search() && $query->is_main_query() && ! is_admin()` are all true, then sets the `post_type` argument to `array( 'post', 'page', 'tsa_course' )`, explicitly including the three permitted types and thereby excluding the five custom types that have dedicated listing pages. This keeps the search results focused and prevents duplication with the Career & Updates category listings.

---

## Data Models

No custom database tables are introduced. All data flows through WordPress core APIs.

| Data | Source | Access method |
|---|---|---|
| About page title and body | WordPress `post` record (Page type) | `get_the_title()`, `the_content()` via loop |
| Mission, vision, approach | Post meta on the About page | `get_post_meta( get_the_ID(), 'tsa_about_{field}', true )` |
| Contact phone | WordPress option | `get_option( 'tsa_contact_phone' )` |
| Contact WhatsApp URL | WordPress option | `get_option( 'tsa_contact_whatsapp_url' )` |
| Contact email | WordPress option | `get_option( 'tsa_contact_email' )` |
| Contact postal address | WordPress option | `get_option( 'tsa_contact_address' )` |
| Contact maps URL | WordPress option | `get_option( 'tsa_contact_maps_url' )` |
| Privacy policy URL | WordPress built-in setting | `get_privacy_policy_url()` |
| Search query string | WordPress query var | `get_search_query()` |
| Search results | WordPress main query | Global `$wp_query` / `have_posts()` / `the_post()` |
| Post-type label | Post type object | `get_post_type_object( get_post_type() )->labels->singular_name` |
| Generic page/post title and body | WordPress main query | `get_the_title()`, `the_content()` via loop |
| Post publication date | Post record | `get_the_date()`, `get_the_date('c')` |

**About Page Meta Box (registered in `tsa-core`):**

| Meta key | Input type | Sanitization | Storage |
|---|---|---|---|
| `tsa_about_mission` | `<textarea>` | `sanitize_textarea_field()` | `update_post_meta()` |
| `tsa_about_vision` | `<textarea>` | `sanitize_textarea_field()` | `update_post_meta()` |
| `tsa_about_approach` | `<textarea>` | `sanitize_textarea_field()` | `update_post_meta()` |

The meta box renders only when `get_post_type() === 'page' && ( get_page_template_slug() === 'page-about.php' || $post->post_name === 'about' )`. The save handler verifies the nonce (action string `tsa_about_meta_save`) and checks `current_user_can( 'edit_post', $post_id )` before writing.

**Contact Details Settings (registered in `tsa-core`):**

| Option key | Input type | Sanitization | Validation |
|---|---|---|---|
| `tsa_contact_phone` | `<input type="text">` | `sanitize_text_field()` | None beyond sanitization |
| `tsa_contact_whatsapp_url` | `<input type="url">` | `esc_url_raw()`; discarded if result differs from input | None beyond URL cleaning |
| `tsa_contact_email` | `<input type="email">` | `sanitize_email()` | `is_email()` — invalid value discarded; admin notice shown |
| `tsa_contact_address` | `<textarea>` | `sanitize_textarea_field()` | None beyond sanitization |
| `tsa_contact_maps_url` | `<input type="url">` | `esc_url_raw()`; discarded if result differs from input | None beyond URL cleaning |

The settings page uses `add_options_page()` and is restricted to `manage_options`. The form uses a WordPress nonce via `settings_fields()`.

---

## WordPress Hooks and Functions

| Hook / function | Location | Purpose |
|---|---|---|
| `wp_enqueue_style( 'tsa-theme-static', … )` | `tsa_enqueue_assets()` in `functions.php` | Enqueue `static.css` only on matching page types |
| `is_page_template('page-about.php')` | Inside `tsa_enqueue_assets()` | Conditional for About page |
| `is_page_template('page-contact.php')` | Inside `tsa_enqueue_assets()` | Conditional for Contact page |
| `is_page_template('page-privacy-policy.php')` | Inside `tsa_enqueue_assets()` | Conditional for Privacy Policy page |
| `is_page()` and `! is_page_template(…)` | Inside `tsa_enqueue_assets()` | Conditional for `page.php` fallback (all other Pages) |
| `is_singular('post')` | Inside `tsa_enqueue_assets()` | Conditional for `single.php` fallback |
| `is_search()` | Inside `tsa_enqueue_assets()` | Conditional for `search.php` |
| `pre_get_posts` action | `tsa_exclude_cpts_from_search()` in `functions.php` or `inc/template-functions.php` | Modifies search query post types when `is_search() && is_main_query() && ! is_admin()` |
| `add_meta_box()` | `tsa_core_register_about_meta_box()` hooked on `add_meta_boxes` in `tsa-core` | Registers "About Page Content" meta box on Page edit screen |
| `save_post` | `tsa_core_save_about_meta()` in `tsa-core` | Saves mission, vision, approach meta with nonce and capability check |
| `add_options_page()` | `tsa_core_register_contact_settings_page()` hooked on `admin_menu` in `tsa-core` | Registers Contact Details admin page |
| `register_setting()` / `add_settings_section()` / `add_settings_field()` | `tsa_core_register_contact_settings()` hooked on `admin_init` in `tsa-core` | Registers the five contact option fields |
| `get_template_part()` | Inside each template | Includes breadcrumb, pagination, enquiry form template parts |
| `get_the_title()` | Inside each template | Retrieves page/post title |
| `the_content()` | Inside each template | Outputs editor content |
| `get_post_meta()` | `page-about.php` | Retrieves About page custom field values |
| `get_option()` | `page-contact.php` | Retrieves contact detail option values |
| `get_search_query()` | `search.php` | Retrieves sanitized search query string |
| `have_posts()` / `the_post()` | All loop-based templates | Standard WordPress post loop |
| `get_permalink()` | `search.php` | Retrieves canonical result URL |
| `get_the_excerpt()` | `search.php` | Retrieves result excerpt |
| `get_post_type_object()` | `search.php` | Retrieves post type label object |
| `get_the_date('c')` | `single.php` | ISO 8601 date string for `datetime` attribute |
| `get_the_date()` | `single.php` | Human-readable date for visible text |
| `get_privacy_policy_url()` | `page-contact.php` | Retrieves registered privacy policy URL |
| `get_search_form()` | `search.php` empty state | Renders WordPress search form |
| `home_url()` | All templates | Generates root-relative URLs |
| `esc_html()` | All templates | Escapes text node output |
| `esc_attr()` | All templates | Escapes HTML attribute values |
| `esc_url()` | All templates | Escapes href and src values |
| `wp_kses_post()` | Custom field output where HTML is permitted | Escapes trusted HTML fields |

---

## static.css — Section Descriptions

The file is authored mobile-first. All colour values are referenced via the CSS custom properties from `style.css` (e.g., `var(--tsa-color-teal)`, `var(--tsa-color-aqua)`). No raw hex values, RGB values, or HSL values appear directly in `static.css`.

### 1 — About Page Sections

Provides layout and spacing for the five structural sections of `page-about.php`.

**Institute overview area** (`.tsa-about__intro`): full-width text column using `.tsa-prose` typography rules, comfortable reading-column width of approximately 70 ch, paragraph spacing.

**Mission / Vision / Learning Approach sections** (`.tsa-about__section`): each section uses a soft background panel — mission and vision in `var(--tsa-color-aqua)` at reduced opacity, approach in `var(--tsa-color-cream)` — separated by `var(--tsa-space-12)` vertical spacing on desktop. Mobile stacks sections in a single column with `var(--tsa-space-10)` between. Section headings use `type-h2` sizing. At the `breakpoint-lg` (992 px) breakpoint, the mission and vision sections can sit side by side in a two-column auto layout.

**CTA block** (`.tsa-about__cta`): horizontally centered row of two buttons, with `var(--tsa-space-6)` between them. On mobile, buttons stack vertically and stretch to full container width. The CTA section carries a subtle warm cream background panel to separate it visually from the preceding content.

### 2 — Contact Page Sections

**Contact methods** (`.tsa-contact__methods`): a definition-list-style layout using a two-column grid on desktop (label column: approximately 140 px; value column: remaining space) collapsing to a single-column stacked list on mobile. Each method row (`.tsa-contact__method`) uses `var(--tsa-space-4)` vertical spacing and a bottom border using the neutral border token.

**Form wrapper** (`.tsa-contact__form-wrapper`): a `var(--tsa-space-12)` top margin separates the form from the contact methods. The privacy link paragraph below the form uses small-text sizing and muted text colour.

### 3 — Prose Container (.tsa-prose)

Used by `page-privacy-policy.php`, `page.php`, and anywhere running text is supplied by the editor.

- Maximum content width: `min(70ch, 100%)`.
- Paragraph spacing: `1em` bottom margin between paragraphs.
- Heading spacing: `1.5em` top margin and `0.5em` bottom margin for `h2`, `h3`, `h4` within the container.
- List indentation: `1.5em` left padding for `ul` and `ol` elements.
- Link colour: `var(--tsa-color-teal)` with underline; hover darkens the colour slightly.
- These rules apply only inside `.tsa-prose` to avoid leaking into cards or navigation.

### 4 — Search Results

**Result list** (`.tsa-search-results`): a vertical list of result cards, `var(--tsa-space-6)` gap between items. No grid layout — search results are inherently sequential.

**Result card** (`.tsa-search-result`): uses the existing `.tsa-card` base class plus a horizontal inner layout. The post-type badge (`.tsa-badge`) sits flush to the right on desktop and directly below the title on mobile. Title links use `var(--tsa-color-teal)` and an underline-on-hover treatment. The excerpt uses `var(--tsa-color-text-muted)` and `type-small` sizing.

**Empty state** (`.tsa-search-empty`): centered column, `var(--tsa-space-20)` vertical padding. Heading in `type-h2` sizing. Navigation suggestions (`.tsa-search-empty__links`) displayed as a flex row of `.tsa-btn` elements on desktop, stacked on mobile. The search form from `get_search_form()` sits below the navigation suggestions.

### 5 — Reduced Motion

A `@media (prefers-reduced-motion: reduce)` block at the end of the file suppresses the `var(--tsa-transition-base)` section-entrance animations defined for the About page panels, replacing them with an immediate visible state. All other functional states (button focus rings, contrast changes) are preserved.

### 6 — Breakpoint Structure

| Section | Base (mobile) | `@media (min-width: 768px)` | `@media (min-width: 992px)` |
|---|---|---|---|
| About sections | Single column, stacked | — | Mission/vision side by side |
| About CTA buttons | Full-width stacked | — | Inline centered row |
| Contact methods | Single column | Two-column grid | Two-column grid |
| Prose | Full width | Capped at 70ch | Capped at 70ch |
| Search results | Single column, full width | — | Unchanged |

---

## BEM Class Reference

### About Page

| Class | Element |
|---|---|
| `tsa-about` | Outer page section wrapper |
| `tsa-about__intro` | Institute overview section |
| `tsa-about__section` | Reusable mission/vision/approach section |
| `tsa-about__section--mission` | Mission modifier |
| `tsa-about__section--vision` | Vision modifier |
| `tsa-about__section--approach` | Learning approach modifier |
| `tsa-about__section-heading` | Section `<h2>` |
| `tsa-about__section-body` | Section content text |
| `tsa-about__cta` | Call-to-action section wrapper |
| `tsa-about__cta-actions` | Flex row of CTA buttons |

### Contact Page

| Class | Element |
|---|---|
| `tsa-contact` | Outer page section wrapper |
| `tsa-contact__methods` | Contact methods section wrapper |
| `tsa-contact__methods-heading` | Section `<h2>` |
| `tsa-contact__method` | Individual method row |
| `tsa-contact__method-label` | Label cell (e.g., "Phone") |
| `tsa-contact__method-value` | Value cell (the rendered link/address) |
| `tsa-contact__form-wrapper` | Enquiry form wrapper |
| `tsa-contact__privacy-link` | Privacy notice paragraph |

### Privacy, Generic Page, Generic Post

These templates rely on shared classes from `components.css` and the new `.tsa-prose` class. No page-specific BEM blocks are needed beyond the outer `<main>` and `.tsa-container`.

### Search Page

| Class | Element |
|---|---|
| `tsa-search` | Outer page section wrapper |
| `tsa-search__header` | `<h1>` and results-count area |
| `tsa-search-results` | Results `<ul>` or container |
| `tsa-search-result` | Individual result `<article>` |
| `tsa-search-result__title` | Post title link `<h2>` |
| `tsa-search-result__excerpt` | Excerpt paragraph |
| `tsa-search-result__meta` | Badge and metadata row |
| `tsa-search-empty` | Empty-state section |
| `tsa-search-empty__heading` | No-results `<h2>` |
| `tsa-search-empty__message` | Explanation paragraph |
| `tsa-search-empty__links` | Navigation suggestions row |
| `tsa-search-empty__form` | Refined search form wrapper |

---

## Error Handling

**Missing About page custom field values.** When `get_post_meta()` returns an empty string or false, the section wrapper is omitted entirely from the rendered HTML. An HTML comment `<!-- TODO: … -->` is emitted so the developer or content administrator can locate it in page source. No empty `<section>`, no `<h2>` without content, no visible whitespace appears.

**Missing contact detail options.** When `get_option()` returns an empty value for any contact field, the corresponding rendered element (link, address element) is omitted and replaced with an HTML comment. The surrounding section heading still renders so the section is discoverable when partial data is available.

**Empty privacy policy URL.** The privacy link in `page-contact.php` is wrapped in a conditional: it renders only when `get_privacy_policy_url()` returns a non-empty string. If no privacy page has been assigned in WordPress `Settings → Privacy`, the link is silently omitted rather than creating a dead link.

**Empty page content.** For `page.php` and `single.php`, when `the_content()` produces empty output (no body in the editor), the template renders only the `<h1>` and the empty content area. No additional prose or placeholder message is injected; the page is sparse but structurally valid.

**Search with no results but a non-empty query.** The `else` branch of `if ( have_posts() )` always renders a complete, navigable empty state rather than a blank page. The search form in the empty state allows the visitor to refine without navigating away.

**Search with no query string.** When `get_search_query()` returns an empty string, the template renders a prompt to enter a search term rather than "No results for ''" which would be confusing. The `h1` text changes to avoid the empty-string interpolation.

**Post type object returns null.** If `get_post_type_object()` returns null for an unexpected post type in search results, the badge gracefully omits the label rather than triggering a PHP notice. A null-safe accessor or `isset()` check guards this.

**Failed nonce or capability check in meta save.** If the nonce verification fails or the user lacks `edit_post` capability, the save handler returns early without writing meta, following the standard WordPress security pattern. No error message is displayed in the UI; the data is simply not updated.

**Failed settings save for contact details.** WordPress's settings API handles error display through `add_settings_error()`. Invalid email or malformed URL values trigger an admin notice; valid fields in the same save continue to be written normally (field-by-field validation, not all-or-nothing).

---

## Testing Strategy

This feature is WordPress UI rendering and PHP template logic. The meaningful test variation is a finite set of page types, field presence/absence states, escaping scenarios, and viewport widths. Property-based testing is **not applicable** — the variance in output does not reward 100+ randomised iterations. Coverage comes from example-based unit and integration tests, automated static checks, and manual accessibility verification per Document 11.

### Functional Coverage Mapping

The test cases below map to the Document 11 test IDs most relevant to this feature.

| Doc 11 ID | Scenario | Template(s) involved |
|---|---|---|
| TSA-FUN-011 | Homepage sections | Not in this feature's scope |
| TSA-FUN-012 | Homepage CTAs | Not in this feature's scope |
| TSA-FUN-013 | About page — approved information displayed | `page-about.php` |
| TSA-FUN-014 | Contact page — confirmed contact info and enquiry | `page-contact.php` |
| TSA-FUN-015 | Social profile links (confirmed only) | `page-contact.php` footer-link verification |
| TSA-FUN-016 | Missing optional content — no broken UI | All six templates, field-absent states |

### Example-Based Unit and Integration Tests

**page-about.php:**

- Renders `<main id="main-content">` and a single `<h1>` with the page title.
- Breadcrumb contains two items: "Home" (link) and the page title (current, no link).
- When all three custom field values are present, their corresponding sections render with the correct `<h2>` headings and escaped text.
- When all three custom field values are absent, no section wrapper appears in the rendered HTML; HTML comment placeholders appear in page source.
- When only one custom field value is present, only that section renders; the other two are absent with their comments.
- CTA block contains two anchors: one to `/courses/` and one to `/contact/`, using `esc_url( home_url(…) )`.
- A title string containing `<script>alert(1)</script>` appears in the `<h1>` as `&lt;script&gt;alert(1)&lt;/script&gt;`, not as executable HTML.
- An empty page body produces the HTML comment `<!-- TODO: Institute overview copy required from authorized representative -->` in source; no visible paragraph.

**tsa-core About meta box:**

- Meta box appears on the edit screen for the About page and not for other pages (verify by calling the display condition with other page slugs/templates).
- Saving the form with valid text stores the sanitized value in post meta.
- Saving the form with an XSS payload (`<script>…</script>`) stores the sanitized (stripped) string, not the raw payload.
- Saving without a valid nonce does not write meta.
- Saving as a user without `edit_post` capability does not write meta.

**page-contact.php:**

- When all five contact option values are present, all five corresponding elements render with correctly escaped attribute and text values.
- When the phone option is empty, no `<a href="tel:…">` element appears; the HTML comment placeholder appears in source.
- The enquiry form is included via `get_template_part` with `context = 'general'` in the args array.
- The privacy notice link renders when `get_privacy_policy_url()` returns a URL; the link uses `esc_url()`.
- The privacy notice link is absent when `get_privacy_policy_url()` returns an empty string.
- An email address option value containing `"><img src=x>` is escaped in both the `href` attribute and visible text.

**tsa-core Contact settings:**

- Saving a valid email stores it; saving an invalid email discards it and shows an admin notice.
- Saving a valid HTTPS URL stores it; saving a string without a scheme discards it.
- The settings page is inaccessible to users without `manage_options`.

**page-privacy-policy.php:**

- Renders `<main id="main-content">`, a single `<h1>`, and `.tsa-prose` wrapping `the_content()`.
- The breadcrumb renders "Home → Privacy Policy".
- No hardcoded policy wording appears in the template file.

**page.php:**

- Renders `<main id="main-content">` and a single `<h1>` per page.
- `the_content()` output appears after the `<h1>` within the loop.
- No `Template Name:` comment is present in the file header.

**single.php:**

- Renders `<main id="main-content">` and a single `<h1>` per post.
- The `<time>` element has a `datetime` attribute equal to the ISO 8601 representation of the post's publication date.
- The post type `tsa_course` does not render via `single.php` — it uses `single-tsa_course.php` by WordPress template hierarchy; this is confirmed by asserting `single.php` is never loaded for CPT slugs.

**search.php:**

- When results are present, each result renders as `<article class="tsa-search-result">` with a linked `<h2>`, an excerpt, and a post-type badge.
- The post-type badge text matches the `singular_name` label of the post type for `post`, `page`, and `tsa_course`.
- When `have_posts()` returns false and a search query is present, the empty-state section renders with the query echoed back using `esc_html()`, the two navigation links, and the search form.
- When no query is present (empty string), the empty-state renders with the "enter a term" prompt and the search form; no "results for ''" message appears.
- An XSS payload in the search query appears escaped in the `<h1>` and empty-state heading.
- `get_search_form()` output is present in the empty state.

**pre_get_posts callback:**

- When `is_search()` and `is_main_query()` and `! is_admin()` are all true, the callback sets `post_type` to `array( 'post', 'page', 'tsa_course' )`.
- When `is_admin()` is true, the callback returns early without modifying the query.
- When `is_main_query()` is false (a secondary query on a page with search results), the callback does not modify the query.

### Automated Static Checks

- WordPress Coding Standards (PHPCS with the WordPress ruleset) on all six PHP template files, `tsa-core` meta box code, and the modified `functions.php` and `inc/template-functions.php`. The escaping sniff (`WordPress.Security.EscapeOutput`) must pass with zero violations.
- A grep or PHPCS check confirming that no PHP file in this feature uses `echo` on a raw variable, `get_option()` return, or `get_post_meta()` return without an escaping wrapper.
- A grep check that `static.css` contains no raw hex values (`#[0-9a-fA-F]{3,6}`), only `var(--tsa-…)` references.
- Contrast verification of the two new background panel colours (aqua and cream) against the body text token using a WCAG contrast calculator; ratios recorded as evidence.

### Manual Checks (Recorded per Document 11)

- Keyboard-only traversal of each page: skip link → header → main content → footer; no focus trap outside the mobile drawer.
- Screen-reader pass (at least one reader) on the About page (verify section headings announce correctly when fields are populated), Contact page (verify phone aria-label is announced), and Search page (verify article landmark per result).
- Reduced-motion verification on the About page: section entrance animations do not play; sections are immediately visible.
- Responsive spot checks at 375, 576, 768, 992, and 1280 px for the About, Contact, and Search pages: no horizontal overflow, no overlapping text, CTA buttons reflow correctly, contact methods grid collapses to single column.
- Empty-state spot check: load the search URL with no query (`?s=`) and with a query that yields no results; verify the correct variant of the empty state renders in each case.
- Content accuracy check: load each static page and verify no fabricated phone number, email, address, mission text, or policy wording appears in the visible page output.

**Out of scope for this feature's verification:** email delivery testing, production performance measurement, full browser-compatibility matrix, and accessibility conformance of the enquiry form itself (covered by the `tsa-enquiry-form` spec).
