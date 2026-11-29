# Requirements Document

## Introduction

This document specifies the requirements for the **TSA Theme Courses** feature — the public-facing course pages of The Skill Academy website. The scope covers five deliverables:

1. `archive-tsa_course.php` — the course catalogue at `/courses/`
2. `single-tsa_course.php` — the course detail page at `/courses/{slug}/`
3. `template-parts/course/course-card.php` — a reusable course card component
4. `template-parts/course/course-enquiry-cta.php` — the course-specific enquiry call to action
5. `assets/css/pages/courses.css` — all CSS for course pages and components

The CPT `tsa_course` is already registered by the `tsa-core` plugin at `/courses/{slug}/`, with `has_archive` pointing to `/courses/`. The nine course meta keys (`_tsa_course_audience`, `_tsa_course_eligibility`, `_tsa_course_prerequisites`, `_tsa_course_modules`, `_tsa_course_duration`, `_tsa_course_schedule`, `_tsa_course_delivery_mode`, `_tsa_course_location`, `_tsa_course_certificate`) are already registered by `TSA_Meta`. Global components (header, footer, breadcrumb, pagination) are provided by the `tsa-theme-global` spec and are referenced here but not re-specified.

All work must conform to the approved UI/UX Specification v1.1, Design System v1.0, Sitemap v1.3, Content Specification v1.0, and Testing & Acceptance Specification v1.0, and must satisfy the non-negotiable constraints in `AGENTS.md`: four approved brand colours only, WCAG 2.2 AA accessibility, mobile-first CSS, `prefers-reduced-motion` support, semantic HTML5, WordPress-escaped output throughout, and no fabricated course content.

Acceptance test references: TSA-FUN-017 through TSA-FUN-025 from Document 11.

---

## Glossary

- **Theme**: The custom WordPress theme at `wordpress/wp-content/themes/tsa-theme/`.
- **Course_CPT**: The `tsa_course` custom post type registered by `tsa-core`.
- **Course_Archive**: The `/courses/` listing page rendered by `archive-tsa_course.php`.
- **Course_Detail**: An individual course page at `/courses/{slug}/` rendered by `single-tsa_course.php`.
- **Course_Card**: The reusable component rendered by `template-parts/course/course-card.php`, used inside the Course_Archive and in previews on other pages.
- **Enquiry_CTA**: The call-to-action block rendered by `template-parts/course/course-enquiry-cta.php`, used at the bottom of Course_Detail.
- **Optional_Field**: A course meta field that is omitted from the rendered page when its stored value is empty or not set.
- **Course_Meta**: The nine registered post-meta keys: `_tsa_course_audience`, `_tsa_course_eligibility`, `_tsa_course_prerequisites`, `_tsa_course_modules`, `_tsa_course_duration`, `_tsa_course_schedule`, `_tsa_course_delivery_mode`, `_tsa_course_location`, `_tsa_course_certificate`.
- **SEO_Title**: The value of `_tsa_seo_title` post meta; falls back to `get_the_title()` when not set.
- **SEO_Description**: The value of `_tsa_seo_description` post meta; falls back to `get_the_excerpt()` when not set.
- **Share_Actions**: The four share controls on Course_Detail: WhatsApp, Facebook, LinkedIn, and Copy Link.
- **Empty_State**: The fallback content shown on Course_Archive when no courses are published.
- **Design_Token**: A CSS custom property defined in `style.css` (e.g. `--tsa-color-teal`).
- **WCAG_AA**: WCAG 2.2 Level AA, the approved accessibility baseline.
- **Reduced_Motion**: The `prefers-reduced-motion: reduce` operating-system/browser media query condition.
- **WordPress_Escaping**: Output escaped with context-appropriate WordPress functions (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`, etc.).
- **Courses_CSS**: The file `assets/css/pages/courses.css`, containing all styles for Course_Archive, Course_Detail, Course_Card, and Enquiry_CTA.

---

## Requirements

### Requirement 1: Course Archive — Page Structure

**User Story:** As a visitor, I want to browse a consistent course catalogue at `/courses/` so that I can discover all available courses and navigate to the one that interests me.

#### Acceptance Criteria

1. THE Theme SHALL provide `archive-tsa_course.php` that renders when WordPress resolves a request to `/courses/`.
2. THE Course_Archive SHALL include the global header (via `tsa_header()`), a `<main id="main-content">` landmark, and the global footer (via `tsa_footer()`).
3. THE Course_Archive SHALL render a visible page title of "Courses" using an `<h1>` element, produced via `tsa_page_title()` or an equivalent archive-title mechanism.
4. THE Course_Archive SHALL query only published `tsa_course` posts using a `WP_Query` configured with `post_status => 'publish'` and `posts_per_page` set to the value from `get_option('posts_per_page')` or a confirmed per-page limit.
5. WHEN the course query returns at least one published course, THE Course_Archive SHALL render one Course_Card per result using `get_template_part('template-parts/course/course-card')`.
6. WHEN the course query returns zero published courses, THE Course_Archive SHALL render the Empty_State in place of the course grid (see Requirement 2).
7. THE Course_Archive SHALL include the global Pagination component (`get_template_part('template-parts/global/pagination')`) after the course grid when more results exist than fit on a single page.
8. WHEN viewing a page number beyond the total page count for the course query, THE Course_Archive SHALL redirect to or display the last valid page, consistent with WordPress's default archive behaviour.

---

### Requirement 2: Course Archive — Empty State

**User Story:** As a visitor arriving at `/courses/` when no courses are published, I want a clear and helpful message so that I am not presented with a blank or broken page.

#### Acceptance Criteria

1. WHEN the Course_Archive query returns zero results, THE Theme SHALL render an Empty_State containing a heading, an explanatory sentence, and a link to the Contact page (`/contact/`).
2. THE Empty_State heading SHALL use an `<h2>` and SHALL contain text equivalent to "No courses are currently available" (or an equivalent approved phrase), escaped with `esc_html_e()`.
3. THE Empty_State explanatory text SHALL invite the visitor to contact the institute for information and SHALL NOT invent course names, fees, or availability dates.
4. THE Empty_State contact link SHALL use `esc_url( home_url('/contact/') )` as its `href` and SHALL carry descriptive link text such as "Contact the institute".
5. THE Empty_State SHALL NOT display sample, fabricated, or placeholder course cards.

---

### Requirement 3: Course Card Component

**User Story:** As a visitor browsing the course catalogue or any page featuring a course preview, I want each course card to show the essential information clearly so that I can quickly identify the course and decide whether to view its details.

#### Acceptance Criteria

1. THE Theme SHALL provide `template-parts/course/course-card.php` that renders a self-contained course card for the global `$post` object in the loop, or for a post object passed via `set_query_var('course_post', $post)`.
2. THE Course_Card SHALL render the following fields in this order: featured image (conditional), course title as a linked heading, short summary (excerpt).
3. WHEN a featured image exists for the course, THE Course_Card SHALL render it using `get_the_post_thumbnail()` with an appropriate registered image size, inside a container that prevents the card layout from breaking when no image is present.
4. WHEN no featured image exists, THE Course_Card SHALL render a neutral graphic placeholder that does not use an unlicensed image and does not leave an empty image element in the DOM.
5. THE course title link in THE Course_Card SHALL navigate to the Course_Detail page using `get_permalink()`, escaped with `esc_url()`.
6. THE course title link SHALL carry an `aria-label` or surrounding context that makes the link destination unambiguous for screen-reader users when multiple cards are on the same page (for example, "View [Course Title]").
7. THE Course_Card SHALL display the course excerpt using `tsa_get_excerpt()` (already in `template-functions.php`), limited to 160 characters.
8. THE Course_Card SHALL render a "View Course" action that links to the Course_Detail page using `get_permalink()`, escaped with `esc_url()`.
9. THE Course_Card SHALL NOT display course fees, duration, eligibility criteria, certificates, batch status, "Popular", "Best", "Trending", or any other unconfirmed information.
10. IF THE Course_Card is used as the sole interactive area of a list item, THE Theme SHALL ensure the entire card is not a single undifferentiated link that traps keyboard or screen-reader users; a distinct `<a>` element for the action SHALL be present.
11. ALL dynamic values in THE Course_Card SHALL be escaped with appropriate WordPress functions at the point of output.

---

### Requirement 4: Course Archive — Responsive Grid Layout

**User Story:** As a visitor on any device, I want the course cards to be arranged in a readable, well-spaced grid that adapts to my screen width so that I can scan the catalogue comfortably.

#### Acceptance Criteria

1. THE Course_Archive SHALL render course cards inside a grid container element with the class `tsa-courses-grid`.
2. THE Courses_CSS SHALL style `tsa-courses-grid` using a mobile-first approach: a single-column layout at mobile widths, a two-column layout from `--tsa-breakpoint-md` (768 px), and a three-column layout from `--tsa-breakpoint-lg` (992 px).
3. THE Courses_CSS grid SHALL use CSS `gap` with a value derived from Design_Token spacing (e.g. `--tsa-space-6` or `--tsa-space-8`) for consistent gutters.
4. THE Course_Card SHALL maintain a consistent visual height within a row; the card SHALL use a flexbox or grid inner layout so the action link is always aligned at the bottom of the card regardless of content length.
5. THE Course_Card image container SHALL use a fixed aspect ratio (e.g. 16:9 or 3:2) so cards without images and cards with images align correctly in the grid.
6. THE Course_Archive page SHALL NOT produce horizontal overflow at any viewport width from 320 px upward.

---

### Requirement 5: Course Detail — Page Structure and Metadata

**User Story:** As a visitor viewing a specific course, I want the page to load with the correct title, meta description, and structure so that I can read about the course and that the page is discoverable by search engines.

#### Acceptance Criteria

1. THE Theme SHALL provide `single-tsa_course.php` that renders when WordPress resolves a request to `/courses/{slug}/` for a published `tsa_course` post.
2. THE Course_Detail SHALL include the global header (`tsa_header()`), the global breadcrumb (`get_template_part('template-parts/global/breadcrumb')`), a `<main id="main-content">` landmark, and the global footer (`tsa_footer()`).
3. WHEN the visitor requests a `tsa_course` URL whose post status is not `publish`, THE Theme SHALL rely on WordPress's default access control to prevent public access; THE Theme SHALL NOT add logic that exposes draft or private courses.
4. THE Theme SHALL output `<title>` tag content equal to SEO_Title for the current course, using the `wp_title` / `document_title_parts` filter or the `title-tag` theme support already declared in `functions.php`.
5. THE Theme SHALL output a `<meta name="description">` tag in `<head>` with the value of SEO_Description, escaped with `esc_attr()`.
6. THE breadcrumb trail for Course_Detail SHALL reflect: Home → Courses → [Course Title], consistent with the breadcrumb rules already specified in the `tsa-theme-global` requirements.
7. THE Course_Detail `<main>` region SHALL carry a `role="main"` attribute (or use the semantic `<main>` element so the implicit role is preserved).

---

### Requirement 6: Course Detail — Content Section Order

**User Story:** As a visitor reading a course detail page, I want to see the course information presented in a consistent, logical order so that I can quickly find what I need and move on to making an enquiry.

#### Acceptance Criteria

1. THE Course_Detail SHALL render content sections in the following order: (1) course title and short summary, (2) full description, (3) modules, (4) intended audience, (5) eligibility, (6) prerequisites, (7) duration, (8) schedule, (9) delivery mode, (10) location, (11) certificate, (12) Enquiry_CTA, (13) Share_Actions, (14) related courses.
2. THE course title SHALL be rendered as an `<h1>` element, escaped with `esc_html( get_the_title() )`.
3. THE short summary (excerpt) SHALL be rendered as a paragraph below the `<h1>`, using `get_the_excerpt()` escaped with `esc_html()`.
4. THE full description SHALL be rendered using `the_content()` (which applies WordPress content filters including `wpautop` and `esc_html` through the filter chain) inside a `<div class="tsa-course-content">`.
5. WHEN `_tsa_course_modules` has a non-empty value, THE Theme SHALL render a "What you will learn" section (or approved equivalent heading) containing the modules value, passed through `wp_kses_post()`.
6. WHEN `_tsa_course_audience` has a non-empty value, THE Theme SHALL render an "Intended audience" section containing the audience value, passed through `wp_kses_post()`.
7. WHEN `_tsa_course_eligibility` has a non-empty value, THE Theme SHALL render an "Eligibility" section containing the eligibility value, passed through `wp_kses_post()`.
8. WHEN `_tsa_course_prerequisites` has a non-empty value, THE Theme SHALL render a "Prerequisites" section containing the prerequisites value, passed through `wp_kses_post()`.
9. WHEN `_tsa_course_duration` has a non-empty value, THE Theme SHALL render a "Duration" section containing the duration value, escaped with `esc_html()`.
10. WHEN `_tsa_course_schedule` has a non-empty value, THE Theme SHALL render a "Schedule" section containing the schedule value, escaped with `esc_html()`.
11. WHEN `_tsa_course_delivery_mode` has a non-empty value, THE Theme SHALL render a "Delivery mode" section containing the delivery mode value, escaped with `esc_html()`.
12. WHEN `_tsa_course_location` has a non-empty value, THE Theme SHALL render a "Location" section containing the location value, escaped with `esc_html()`.
13. WHEN `_tsa_course_certificate` has a non-empty value, THE Theme SHALL render a "Certificate" section containing the certificate value, passed through `wp_kses_post()`.
14. WHEN any Optional_Field meta value is empty or not set, THE Theme SHALL omit that section entirely — no empty heading, no "TBD" placeholder, and no blank space attributed to the missing field SHALL appear on the public page.

---

### Requirement 7: Course Detail — Content Accuracy Constraints

**User Story:** As the site owner, I want the course detail page to present only verified information so that no fabricated facts, guarantee claims, or unverified certification descriptions are ever published to visitors.

#### Acceptance Criteria

1. THE Course_Detail SHALL NOT render a fees section; course fees are excluded from Release 1 per the approved PRD and must not be shown regardless of meta value.
2. THE Course_Detail SHALL NOT render any phrase that guarantees employment, placement, income, or specific career outcomes; the template must not contain hardcoded strings implying guaranteed results.
3. THE Certificate section, when displayed, SHALL NOT contain hardcoded template text that describes the certificate as government-recognised, accredited, or issued by a third party; such claims may only appear if they exist in the stored `_tsa_course_certificate` meta value as confirmed by the content owner.
4. THE Course_Detail SHALL NOT render any unsupported badge, label, or graphic (such as "Top Rated", "Popular", or "Limited Seats") that implies a claim not stored in the CMS.
5. THE Theme SHALL retrieve and output all course information from CMS-stored fields; no course names, durations, syllabuses, eligibility requirements, or certificates shall be hardcoded into template PHP files.

---

### Requirement 8: Course Enquiry CTA Component

**User Story:** As a visitor who has read a course detail page, I want a clear call to action that lets me enquire about that specific course so that the institute knows which course I am interested in without me needing to retype it.

#### Acceptance Criteria

1. THE Theme SHALL provide `template-parts/course/course-enquiry-cta.php` that renders an enquiry invitation block for the current course.
2. THE Enquiry_CTA SHALL include a heading (e.g. "Interested in this course?"), a brief supporting sentence, and a primary action link.
3. THE Enquiry_CTA primary action link SHALL navigate to `/contact/` with the current course post ID appended as a query parameter: `?course={post_id}`, constructed using `add_query_arg( 'course', get_the_ID(), home_url('/contact/') )` and escaped with `esc_url()`.
4. THE Enquiry_CTA heading and supporting text SHALL use translatable strings via `esc_html_e()` or `esc_html__()` with the `'tsa-theme'` text domain; no fabricated claims about the course outcome, placement, or salary SHALL appear in these strings.
5. THE Enquiry_CTA primary action link SHALL be styled as a primary button using `--tsa-color-teal` as defined in the Courses_CSS, meeting WCAG_AA contrast for its label text against that background.
6. THE Enquiry_CTA SHALL be callable from any template via `get_template_part('template-parts/course/course-enquiry-cta')`.
7. THE Enquiry_CTA SHALL be visually distinct from the Share_Actions section and SHALL appear above the Share_Actions section in the page source order.

---

### Requirement 9: Course Detail — Share Actions

**User Story:** As a visitor who wants to share a course with someone else, I want WhatsApp, Facebook, LinkedIn, and Copy Link actions on the course detail page so that I can share the course through my preferred channel.

#### Acceptance Criteria

1. THE Course_Detail SHALL render four Share_Actions in this order: WhatsApp, Facebook, LinkedIn, Copy Link.
2. THE WhatsApp share link SHALL use the `https://wa.me/?text=` URI scheme with the page URL and course title URL-encoded using `rawurlencode()`, and the `href` attribute SHALL be escaped with `esc_url()`.
3. THE Facebook share link SHALL use the `https://www.facebook.com/sharer/sharer.php?u=` URI scheme with the canonical course page URL URL-encoded, and the `href` attribute SHALL be escaped with `esc_url()`.
4. THE LinkedIn share link SHALL use the `https://www.linkedin.com/sharing/share-offsite/?url=` URI scheme with the canonical course page URL URL-encoded, and the `href` attribute SHALL be escaped with `esc_url()`.
5. THE canonical URL used in all Share_Action links SHALL be derived from `get_permalink()` for the current post, not from `$_SERVER['REQUEST_URI']` or any user-supplied value.
6. THE Copy Link action SHALL be a `<button>` element (not an anchor) that, on activation, copies the current canonical URL to the clipboard using the browser Clipboard API, with a JavaScript fallback for environments that do not support it.
7. WHEN the Copy Link action succeeds, THE Theme SHALL update the button's visible label to a confirmation string (e.g. "Copied!") for a minimum of 1500 ms and then restore the original label; this feedback SHALL NOT rely on colour alone.
8. ALL Share_Action links that open an external site SHALL carry `target="_blank"` and `rel="noopener noreferrer"`.
9. ALL Share_Action controls SHALL have an accessible name via visible label text or `aria-label`; icon-only variants SHALL carry a visually-hidden text label that assistive technology can announce.
10. THE Copy Link button SHALL announce its success state accessibly using `aria-live="polite"` on a container element or by updating `aria-label` on the button.

---

### Requirement 10: Course Detail — Related Courses

**User Story:** As a visitor who has read a course detail page, I want to see relevant related courses so that I can explore other options without returning to the full catalogue.

#### Acceptance Criteria

1. WHEN `_tsa_related_courses` post meta contains one or more valid course post IDs (registered by `tsa-core` as an optional meta key per Document 10 Section 5.1), THE Course_Detail SHALL render a "Related courses" section displaying one Course_Card per referenced course.
2. THE related-course query SHALL use `WP_Query` or `get_posts()` with `post__in` limited to the stored IDs, `post_type => 'tsa_course'`, and `post_status => 'publish'`; only published courses SHALL be shown.
3. WHEN `_tsa_related_courses` is empty, not set, or none of the referenced post IDs resolve to a published course, THE Theme SHALL omit the related-courses section entirely with no visible heading or empty container.
4. THE related-courses section SHALL display a maximum of three Course_Cards in a horizontal or responsive layout consistent with the main catalogue grid.
5. THE related-courses section SHALL NOT display the current course as one of its own related courses; if the current post ID appears in the stored array THE Theme SHALL filter it out before querying.

---

### Requirement 11: Course Detail — SEO Head Output

**User Story:** As the site owner, I want each course detail page to output accurate page title and meta description tags so that search engines can index the course correctly.

#### Acceptance Criteria

1. THE Theme SHALL hook into the `document_title_parts` WordPress filter to prepend or replace the page title part with SEO_Title for `tsa_course` singular views; the filter callback SHALL escape the value with `esc_html()`.
2. THE Theme SHALL output a `<meta name="description">` tag for `tsa_course` singular pages using `wp_head` action; the content attribute SHALL contain SEO_Description, escaped with `esc_attr()`.
3. WHEN `_tsa_seo_title` is empty or not set for a course, THE Theme SHALL fall back to `get_the_title()` for the document title part.
4. WHEN `_tsa_seo_description` is empty or not set, THE Theme SHALL fall back to `get_the_excerpt()` for the meta description content.
5. THE Theme SHALL NOT output the SEO meta description tag on pages where WordPress's `title-tag` theme support would already supply it through an SEO plugin; the head hook SHALL be guarded so it does not duplicate meta description tags if a later SEO plugin integration is added.

---

### Requirement 12: Courses CSS — File and Enqueuing

**User Story:** As a developer, I want a dedicated stylesheet for course pages that uses only approved design tokens so that all course components are visually consistent, responsive, and accessible without polluting shared stylesheets.

#### Acceptance Criteria

1. THE Theme SHALL provide `assets/css/pages/courses.css` containing all CSS for the Course_Archive, Course_Detail, Course_Card, and Enquiry_CTA.
2. THE Courses_CSS SHALL be enqueued via `wp_enqueue_style()` in `tsa_enqueue_assets()` with the handle `tsa-theme-courses`, declaring `tsa-theme-components` as a dependency, using `TSA_THEME_VERSION` as the version argument and `TSA_THEME_URL` to construct the path.
3. THE Courses_CSS SHALL be loaded only on `tsa_course` archive and singular templates, using `is_post_type_archive('tsa_course') || is_singular('tsa_course')` as the condition in `tsa_enqueue_assets()`.
4. THE Courses_CSS SHALL use only CSS custom properties from `style.css` (Design_Tokens) for every colour, spacing, font-size, font-weight, border-radius, shadow, z-index, and transition value; no hardcoded raw brand colour values are permitted.
5. THE Courses_CSS SHALL be authored mobile-first: base styles apply at the smallest viewport and media queries progressively enhance for tablet and desktop, using the Design System breakpoint tokens.
6. THE Courses_CSS SHALL include a `@media (prefers-reduced-motion: reduce)` block that removes or replaces all card hover transitions and entrance animations with immediate state changes.
7. THE Courses_CSS SHALL NOT define styles for the global header, footer, breadcrumb, or pagination components; those belong in `layout.css`.

---

### Requirement 13: Courses CSS — Course Card Visual Design

**User Story:** As a visitor, I want course cards to look polished, well-structured, and consistent with the brand so that browsing the catalogue feels professional and trustworthy.

#### Acceptance Criteria

1. THE Course_Card SHALL use the `.tsa-card` base class (defined in `components.css`) for border-radius, shadow, and background.
2. THE Courses_CSS SHALL add course-card-specific styles under the class `.tsa-course-card`, extending `.tsa-card` without overriding its border-radius or shadow tokens.
3. THE course title link in THE Course_Card SHALL use `--tsa-color-teal` for its text colour; on hover, THE link SHALL change to a colour derived from the teal token (e.g. a darkened teal) without relying on colour alone to signal interactivity.
4. THE "View Course" action link SHALL be styled as a secondary or primary button variant consistent with `components.css`; it SHALL have hover, focus-visible, and active states.
5. THE Course_Card SHALL provide a subtle hover state on the card container itself (e.g. a slightly elevated `box-shadow` using `--tsa-shadow-md`) to communicate that the card is interactive; this hover effect SHALL be suppressed when Reduced_Motion is active.
6. ALL text in THE Course_Card SHALL meet WCAG_AA contrast requirements against its background at all interactive states.

---

### Requirement 14: Courses CSS — Course Detail Visual Design

**User Story:** As a visitor reading a course detail page, I want the page to have a readable layout with clear section separation so that I can scan and absorb the course information without visual confusion.

#### Acceptance Criteria

1. THE Course_Detail content area SHALL use a maximum reading width applied to the main prose column (target ~72–80 ch) on desktop viewports to maintain comfortable line lengths.
2. EACH conditional course-metadata section (modules, audience, eligibility, etc.) SHALL be visually separated from adjacent sections using spacing tokens (`--tsa-space-8` or greater between sections) rather than decorative dividers alone.
3. THE course title (`<h1>`) SHALL use `--tsa-text-4xl` on desktop and `--tsa-text-3xl` on mobile, with `--tsa-font-weight-bold`, consistent with the Design System type scale.
4. THE Enquiry_CTA block SHALL use `--tsa-color-cream` as its background surface to visually distinguish it from the adjacent content sections.
5. THE Share_Actions section SHALL present its four controls in a horizontal flex row on all viewports, wrapping to a new row on small screens; controls SHALL have a minimum touch target of 44 × 44 CSS px.
6. THE Courses_CSS SHALL ensure no content overflows the viewport horizontally at any width from 320 px upward, including when the full course description contains long words or pre-formatted text.

---

### Requirement 15: Accessibility — Course Pages Baseline

**User Story:** As a user with a disability, I want the course catalogue and detail pages to meet the WCAG 2.2 AA baseline so that I can browse, read, and act on course information regardless of my assistive technology or input method.

#### Acceptance Criteria

1. THE Course_Archive and Course_Detail SHALL use a logical heading hierarchy: a single `<h1>` per page, `<h2>` for major content sections on Course_Detail, `<h3>` for subsections or card titles within a grid.
2. THE Course_Card title link SHALL be reachable and activatable by keyboard alone.
3. THE "View Course" action in THE Course_Card SHALL have a focus-visible outline using `--tsa-color-teal` consistent with the global focus style in `style.css`.
4. THE Enquiry_CTA primary button SHALL have a focus-visible outline and SHALL be reachable and activatable by keyboard.
5. THE Share_Action controls SHALL all be keyboard-operable; the Copy Link button SHALL be a focusable `<button>` element.
6. ALL images rendered on Course_Archive and Course_Detail SHALL have an `alt` attribute; informative images SHALL carry descriptive alt text; purely decorative images or graphic placeholders SHALL carry an empty `alt=""`.
7. WHEN THE Course_Detail renders optional sections, each section heading SHALL accurately describe the following content and SHALL be used consistently across all course pages.
8. THE Course_Detail SHALL NOT use colour as the sole means of indicating a section boundary or content category.
9. THE course featured image on Course_Detail SHALL be rendered at an appropriate size for the viewport; the `<img>` element SHALL carry `width` and `height` attributes (or CSS aspect-ratio) to prevent cumulative layout shift.
10. THE Courses_CSS SHALL include appropriate `line-height` and `font-size` values so that text resized to 200% by browser zoom does not cause content to overflow its container or become unreadable.

---

### Requirement 16: Output Escaping and WordPress Coding Standards

**User Story:** As a security reviewer, I want all dynamic values output by the course templates to be properly escaped so that untrusted CMS content cannot introduce cross-site scripting vulnerabilities into the public pages.

#### Acceptance Criteria

1. THE course templates SHALL escape all dynamic post-title and meta-field string output using `esc_html()` at the point of output.
2. THE course templates SHALL escape all URL values (permalinks, share URLs, enquiry CTA URL) using `esc_url()` at the point of output.
3. THE course templates SHALL escape all HTML attribute values (alt text, aria-label, data attributes) using `esc_attr()`.
4. THE course templates SHALL pass meta-field values that may contain approved HTML markup (modules, audience, eligibility, prerequisites, certificate) through `wp_kses_post()` before output.
5. THE course templates SHALL use `the_content()` for `post_content` output; this function already applies the WordPress content filter chain including sanitization.
6. THE Share_Action PHP that constructs JavaScript-inline data (e.g. a data attribute containing the page URL) SHALL escape the value using `esc_attr()` or pass it via a `wp_localize_script()` / `wp_add_inline_script()` mechanism rather than echoing raw PHP variables into JavaScript contexts.
7. ALL user-facing strings hardcoded in course templates SHALL use `esc_html_e()` or `esc_html__()` with the `'tsa-theme'` text domain to support future translation.
8. THE course templates SHALL NOT use `echo` on any unsanitized variable, `get_post_meta()` result, or `get_the_*` function return value without passing it through an appropriate escaping function first.

---

### Requirement 17: Draft and Unpublished Course Protection

**User Story:** As the site owner, I want draft and unpublished courses to remain inaccessible to visitors so that unverified course information is never accidentally exposed.

#### Acceptance Criteria

1. THE Course_Archive query SHALL pass `post_status => 'publish'` explicitly to `WP_Query` so that draft, pending, private, and scheduled posts are excluded from the public listing regardless of the visitor's authentication state.
2. WHEN a logged-out visitor requests the URL of a draft or private `tsa_course` post, THE Theme SHALL rely on WordPress's standard access-control response (404 or redirect); THE Theme SHALL NOT add any logic that circumvents this or displays draft content to unauthenticated users.
3. THE Course_Detail template SHALL NOT output any conditional block that reveals whether a non-public post exists at a given slug, to avoid leaking draft course names through error messages or redirects.
4. THE related-courses query on Course_Detail SHALL pass `post_status => 'publish'` to ensure that a published course does not inadvertently expose a related draft course.

---

### Requirement 18: Enquiry Context Integrity

**User Story:** As the institute, I want course enquiries submitted from a course page to carry the correct course identifier so that staff can respond with the right course information.

#### Acceptance Criteria

1. THE Enquiry_CTA link SHALL construct its URL using `add_query_arg( 'course', absint( get_the_ID() ), home_url('/contact/') )` and escape the full URL with `esc_url()`.
2. THE `course` query parameter value SHALL be the integer post ID of the current `tsa_course` post, produced by `get_the_ID()` cast through `absint()` before being passed to `add_query_arg()`.
3. THE course query parameter SHALL NOT be derived from `$_GET`, `$_POST`, or any other user-supplied input within the template; it SHALL always originate from the server-side post context.
4. WHEN the Enquiry_CTA is rendered outside the main course loop (e.g. via a preview widget), THE template part SHALL verify that `get_the_ID()` returns a non-zero `tsa_course` post ID before constructing the URL; if the check fails, THE template part SHALL omit the course query parameter.
