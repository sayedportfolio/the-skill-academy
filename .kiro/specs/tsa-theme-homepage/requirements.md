# Requirements Document

## Introduction

This document defines the requirements for the homepage of The Skill Academy website. The homepage is implemented as `front-page.php` with dedicated template parts under `template-parts/home/` and a page-specific stylesheet at `assets/css/pages/home.css`.

The homepage is the primary entry point for visitors — prospective learners, parents, guardians, and content readers. It introduces the institute, surfaces selected published courses, previews Career & Updates content, displays active institute announcements, and provides clear enquiry and navigation paths.

The homepage builds on the already-implemented global header, footer, mobile drawer, and design tokens. It must not re-implement those components. All content is served from the WordPress CMS using the approved custom post types. No business facts, statistics, testimonials, or placement claims may be invented or hardcoded.

Approved post types used by this feature: `tsa_course`, `tsa_announcement`, `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`.

Files to be created:
- `front-page.php`
- `template-parts/home/hero.php`
- `template-parts/home/institute-intro.php`
- `template-parts/home/courses-overview.php`
- `template-parts/home/skills-value.php`
- `template-parts/home/career-updates-preview.php`
- `template-parts/home/announcements-preview.php`
- `template-parts/home/enquiry-cta.php`
- `assets/css/pages/home.css`

---

## Glossary

- **Homepage_Template**: The `front-page.php` WordPress template file that assembles all homepage sections via `get_template_part()`.
- **Hero_Section**: The first visible section of the homepage, containing the institute value proposition, primary CTA, and secondary CTA.
- **Institute_Intro_Section**: The short factual overview of the institute with a link to the About page.
- **Courses_Overview_Section**: The section showing selected published `tsa_course` posts as cards, with a link to the full catalogue.
- **Skills_Value_Section**: The section presenting approved, non-fabricated reasons why practical skills matter.
- **Career_Updates_Preview_Section**: The section surfacing recent published items from each of the five Career & Updates categories.
- **Announcements_Preview_Section**: The conditional section showing current published `tsa_announcement` posts; omitted entirely when no items exist.
- **Enquiry_CTA_Section**: The section inviting visitors to contact or enquire.
- **CMS_User**: An authorized WordPress user managing website content through the WordPress admin interface.
- **Visitor**: Any unauthenticated user browsing the public homepage.
- **tsa_course**: The WordPress custom post type for course records.
- **tsa_announcement**: The WordPress custom post type for institute announcement records.
- **tsa_job**: The WordPress custom post type for job notification records.
- **tsa_opportunity**: The WordPress custom post type for career opportunity records.
- **tsa_news**: The WordPress custom post type for news and update records.
- **tsa_article**: The WordPress custom post type for article and guidance records.
- **Active_Item**: A published content record that is not expired, closed, withdrawn, or archived.
- **Design_Token**: A CSS custom property defined in `style.css` such as `--tsa-color-teal`, `--tsa-space-*`, or `--tsa-radius-*`.
- **CTA**: Call to action — a button or link prompting a visitor to take a specific next step.

---

## Requirements

### Requirement 1: Homepage Template Assembly

**User Story:** As a visitor, I want to load the homepage and see all approved sections in the correct order, so that I can quickly understand the institute and navigate to what I need.

#### Acceptance Criteria

1. THE Homepage_Template SHALL load `front-page.php` as the WordPress homepage template when the site's reading settings assign a static front page.
2. THE Homepage_Template SHALL call `get_header()`, load each homepage section template part in the approved order, and call `get_footer()`.
3. THE Homepage_Template SHALL render sections in this order: Hero_Section, Institute_Intro_Section, Courses_Overview_Section, Skills_Value_Section, Career_Updates_Preview_Section, Announcements_Preview_Section (conditional), Enquiry_CTA_Section.
4. THE Homepage_Template SHALL enqueue `assets/css/pages/home.css` using `wp_enqueue_style()` with the theme stylesheet as a dependency, versioned with the theme version constant.
5. THE Homepage_Template SHALL output the `wp_head()` hook in `header.php` and the `wp_footer()` hook in `footer.php` as already provided by the global template.
6. WHEN the Announcements_Preview_Section has no published `tsa_announcement` posts to display, THE Homepage_Template SHALL omit that section entirely rather than rendering an empty container.
7. IF an individual homepage section template part file is missing, THEN THE Homepage_Template SHALL fail silently for that section without producing a PHP fatal error visible to the visitor.

---

### Requirement 2: Hero Section

**User Story:** As a visitor, I want to immediately understand what The Skill Academy offers and know how to explore courses or enquire, so that I can decide my next step within seconds of arriving.

#### Acceptance Criteria

1. THE Hero_Section SHALL render a full-width visually prominent area as the first content below the global header.
2. THE Hero_Section SHALL contain a heading using an `<h1>` element with an approved value proposition; the heading text SHALL be supplied from an approved CMS-editable source or an approved placeholder clearly marked as `<!-- TODO: replace with approved copy -->` during development.
3. THE Hero_Section SHALL contain a primary CTA button linking to `/courses/` with accessible label text that describes the destination.
4. THE Hero_Section SHALL contain a secondary CTA button linking to `/contact/` with accessible label text that describes the destination.
5. THE Hero_Section SHALL accept an optional decorative or illustrative graphic asset; WHEN no graphic asset is provided, THE Hero_Section SHALL render gracefully without broken layout or empty image elements.
6. WHEN a hero graphic is present and conveys information, THE Hero_Section SHALL include a non-empty `alt` attribute on the image element describing the content.
7. WHEN a hero graphic is purely decorative, THE Hero_Section SHALL use an empty `alt=""` attribute so assistive technology ignores the image.
8. THE Hero_Section SHALL apply visual styling using only approved Design_Tokens and the four approved brand colours (`#8AD6D1`, `#359FA0`, `#FFF0C5`, `#FF8C52`).
9. THE Hero_Section SHALL NOT display fabricated student counts, success rates, placement statistics, testimonials, or partner logos.
10. THE Hero_Section SHALL NOT imply guaranteed employment, placement, income, or outcomes.

---

### Requirement 3: Institute Introduction Section

**User Story:** As a visitor, I want to read a short factual overview of the institute and navigate to learn more, so that I can build trust before exploring courses.

#### Acceptance Criteria

1. THE Institute_Intro_Section SHALL render a visually distinct section containing a short textual overview of the institute.
2. THE Institute_Intro_Section SHALL include a link to `/about/` using descriptive link text.
3. THE Institute_Intro_Section SHALL use a CMS-supplied or approved placeholder text; it SHALL NOT invent founding dates, histories, accreditations, award claims, or outcome statistics.
4. THE Institute_Intro_Section SHALL use an `<h2>` element for the section heading, maintaining a logical heading hierarchy relative to the `<h1>` in the Hero_Section.
5. THE Institute_Intro_Section SHALL apply section spacing using the `--tsa-space-*` Design_Tokens: a minimum of `--tsa-space-16` (64 px) top and bottom padding on desktop, `--tsa-space-12` (48 px) on tablet, and `--tsa-space-10` (40 px) on mobile.

---

### Requirement 4: Courses Overview Section

**User Story:** As a prospective learner, I want to see a preview of available courses on the homepage and be able to navigate to a course or browse the full catalogue, so that I can quickly discover what is taught.

#### Acceptance Criteria

1. THE Courses_Overview_Section SHALL query published `tsa_course` posts using `WP_Query` with `post_status` set to `publish`.
2. THE Courses_Overview_Section SHALL display a maximum of six course cards; WHEN fewer than six courses are published, THE Courses_Overview_Section SHALL display all available published courses without empty card placeholders.
3. WHEN no `tsa_course` posts are published, THE Courses_Overview_Section SHALL display an approved fallback message inviting visitors to contact the institute, and SHALL NOT render fake or placeholder course cards.
4. THE Courses_Overview_Section SHALL render each course as a card containing: the course title, the short summary from `post_excerpt` (truncated to 160 characters maximum if needed), and a link to the course's public URL.
5. WHEN a course has a featured image, THE Courses_Overview_Section SHALL render it using `get_the_post_thumbnail()` with an appropriate size; WHEN no featured image exists, THE Courses_Overview_Section SHALL render a neutral visual placeholder (CSS-based graphic accent, not a fake photograph).
6. THE Courses_Overview_Section SHALL NOT display course fees, duration, eligibility, certificate information, batch status, or any unconfirmed course detail.
7. THE Courses_Overview_Section SHALL NOT display "Popular", "Best", "Trending", or similar badges unless a CMS field explicitly supplies that designation.
8. THE Courses_Overview_Section SHALL include a link to `/courses/` for visitors to browse the full catalogue.
9. THE Courses_Overview_Section SHALL use an `<h2>` element for the section heading.
10. WHEN a course card contains a link that covers the entire card area, THE Courses_Overview_Section SHALL ensure keyboard and screen-reader users can still identify the link's destination from its accessible name.
11. THE Courses_Overview_Section SHALL reset its `WP_Query` using `wp_reset_postdata()` after the query loop.

---

### Requirement 5: Skills and Learning Value Section

**User Story:** As a visitor, I want to understand why practical and digital skills matter, so that I can appreciate the value of training at The Skill Academy without being misled by exaggerated claims.

#### Acceptance Criteria

1. THE Skills_Value_Section SHALL render a visually distinct section presenting approved reasons why practical skills are valuable.
2. THE Skills_Value_Section SHALL NOT fabricate statistics, survey results, employment guarantees, income promises, placement rates, freelancing income projections, or business-success claims.
3. THE Skills_Value_Section SHALL use content that has been explicitly approved; during development, any copy placeholder SHALL be clearly marked as `<!-- TODO: replace with approved copy -->`.
4. THE Skills_Value_Section SHALL use an `<h2>` element for the section heading.
5. THE Skills_Value_Section SHALL NOT use the word "guaranteed" in connection with jobs, placements, income, or freelance opportunities.
6. THE Skills_Value_Section SHALL apply section background using an approved Design_Token surface colour (`--tsa-color-aqua` or `--tsa-color-cream`) to create visual rhythm without introducing unapproved colours.

---

### Requirement 6: Career and Updates Preview Section

**User Story:** As a visitor, I want to see a preview of recent career-related content across all categories, so that I can discover useful opportunities or information and navigate to them.

#### Acceptance Criteria

1. THE Career_Updates_Preview_Section SHALL query recent published Active_Items from the five approved Career & Updates post types: `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`.
2. THE Career_Updates_Preview_Section SHALL display a maximum of one card per post type (five cards total), ordered by `post_date` descending within each type.
3. WHEN a category has no current Active_Items, THE Career_Updates_Preview_Section SHALL omit that category's card rather than rendering a broken or empty card.
4. WHEN all five categories have no Active_Items, THE Career_Updates_Preview_Section SHALL render an approved empty-state message and SHALL NOT fabricate sample content.
5. THE Career_Updates_Preview_Section SHALL render each preview card containing: the category label (using plain text, not colour alone), the item title, the publication date using `get_the_date()` with a clearly human-readable format, and a link to the item's public URL.
6. THE Career_Updates_Preview_Section SHALL NOT display items whose `_tsa_job_status` or `_tsa_opportunity_status` meta value is `closed`, `expired`, `withdrawn`, or `archived` as Active_Items.
7. THE Career_Updates_Preview_Section SHALL include a link to `/career-updates/` for visitors to explore the full hub.
8. THE Career_Updates_Preview_Section SHALL use an `<h2>` element for the section heading.
9. THE Career_Updates_Preview_Section SHALL call `wp_reset_postdata()` after each inner query loop for each post type.
10. WHEN items from multiple post types are queried, THE Career_Updates_Preview_Section SHALL use separate `WP_Query` instances per post type rather than a single combined query that might return incorrect type mixing.

---

### Requirement 7: Institute Announcements Preview Section

**User Story:** As a visitor, I want to see current official institute notices on the homepage, so that I can stay informed about admissions, new batches, and events without having to search for them.

#### Acceptance Criteria

1. THE Announcements_Preview_Section SHALL query published `tsa_announcement` posts with `post_status` set to `publish`, ordered by `post_date` descending, limited to a maximum of three items.
2. WHEN the query returns zero published `tsa_announcement` posts, THE Announcements_Preview_Section SHALL not be rendered at all; no empty container or section heading SHALL appear.
3. THE Announcements_Preview_Section SHALL render each announcement as a card containing: the announcement title, a short summary from `post_excerpt`, the publication date using `get_the_date()`, and a link to the announcement's public URL.
4. THE Announcements_Preview_Section SHALL apply a visual treatment that distinguishes institute announcements from external Career & Updates content, using an approved Design_Token surface colour.
5. THE Announcements_Preview_Section SHALL include a link to `/career-updates/announcements/` for visitors to see all announcements.
6. THE Announcements_Preview_Section SHALL use an `<h2>` element for the section heading when it is rendered.
7. THE Announcements_Preview_Section SHALL call `wp_reset_postdata()` after the query loop.
8. THE Announcements_Preview_Section SHALL NOT display fabricated batch dates, intake numbers, or admission status unless those facts are present as CMS-supplied post content.

---

### Requirement 8: Enquiry CTA Section

**User Story:** As a visitor who is ready to get in touch, I want a clear and accessible invitation to enquire or contact the institute at the end of the homepage, so that I can take the next step without having to search for a contact method.

#### Acceptance Criteria

1. THE Enquiry_CTA_Section SHALL render a visually distinct section positioned after the Career_Updates_Preview_Section and Announcements_Preview_Section (when present) and before the global footer.
2. THE Enquiry_CTA_Section SHALL contain a heading that invites visitors to enquire or contact the institute.
3. THE Enquiry_CTA_Section SHALL include a primary CTA button or link leading to `/contact/` with accessible label text describing the destination.
4. THE Enquiry_CTA_Section SHALL NOT promise a specific response time unless such a commitment has been explicitly approved.
5. THE Enquiry_CTA_Section SHALL use an `<h2>` element for the section heading.
6. THE Enquiry_CTA_Section SHALL apply the coral accent colour (`--tsa-color-coral`) or teal (`--tsa-color-teal`) for the CTA button, using contrast-verified pairings only.

---

### Requirement 9: Responsive Layout

**User Story:** As a visitor on any device, I want the homepage to be comfortable and readable, so that I can access all content without horizontal scrolling, overlapping elements, or unreadable text.

#### Acceptance Criteria

1. THE Homepage_Template SHALL apply a mobile-first CSS approach; base styles SHALL target the smallest supported viewports and SHALL use media queries to progressively enhance for wider viewports.
2. THE Courses_Overview_Section SHALL display course cards in a single-column layout on viewports narrower than the `breakpoint-md` (768 px) Design_Token, a two-column layout from 768 px, and a three-column layout from `breakpoint-lg` (992 px).
3. THE Career_Updates_Preview_Section SHALL display preview cards in a single-column layout on mobile, a two-column layout from 768 px, and an adaptive multi-column layout from 992 px.
4. THE Homepage_Template SHALL NOT produce any unintended horizontal overflow at viewport widths from 320 px through 1600 px.
5. THE Homepage_Template SHALL use the `.tsa-container` CSS class (defined in `style.css`) to constrain content width to `--tsa-container-max` (1200 px) with consistent inline padding.
6. WHEN the viewport is narrower than the desktop navigation breakpoint, THE Homepage_Template SHALL rely on the already-implemented mobile drawer for navigation without duplicating navigation controls.
7. WHEN text content is resized to 200% using browser text zoom, THE Homepage_Template SHALL not clip, hide, or overlap essential content.

---

### Requirement 10: Motion and Animation

**User Story:** As a visitor, I want homepage sections to feel modern and responsive, and as a user with motion sensitivity, I want animations to be suppressed so the page remains comfortable to use.

#### Acceptance Criteria

1. THE Homepage_Template SHALL apply subtle fade-and-slide-up entrance animations to homepage section containers as they enter the viewport, using the `motion-reveal` token range (300–500 ms) defined in Document 08.
2. THE Homepage_Template SHALL apply a small stagger delay between sibling cards within the Courses_Overview_Section and Career_Updates_Preview_Section, with a maximum total stagger of 400 ms across a card group.
3. THE Homepage_Template SHALL implement entrance animations using CSS `transform` and `opacity` properties only, to avoid layout shifts.
4. WHEN `prefers-reduced-motion: reduce` is active, THE Homepage_Template SHALL disable all non-essential entrance and stagger animations; cards and sections SHALL appear immediately without motion.
5. THE Homepage_Template SHALL NOT animate or delay the display of any essential text content, navigation links, or CTA buttons in a way that makes them invisible before the animation completes.
6. THE Homepage_Template SHALL ensure CTA buttons provide hover and focus-visible state feedback using CSS transitions within the `motion-fast` token range (120–160 ms).

---

### Requirement 11: Accessibility

**User Story:** As a visitor using a keyboard or screen reader, I want to navigate and read all homepage content without barriers, so that the homepage is fully usable regardless of how I access the web.

#### Acceptance Criteria

1. THE Homepage_Template SHALL use semantic HTML5 sectioning elements (`<section>`, `<article>`, `<aside>`, or `<main>`) appropriately so that assistive technologies can identify page regions.
2. THE Homepage_Template SHALL use a single `<h1>` element for the hero heading and SHALL use `<h2>` elements for each subsequent section heading, maintaining a logical heading hierarchy.
3. THE Hero_Section SHALL ensure both CTA buttons have accessible names that describe their destination or action, meeting WCAG 2.2 Success Criterion 2.4.6 (Headings and Labels).
4. ALL interactive elements in the Homepage_Template (links, buttons) SHALL have a visible `:focus-visible` state using the outline style defined in `style.css`.
5. THE Courses_Overview_Section SHALL ensure each course card provides a keyboard-accessible link that screen-reader users can distinguish from other cards by its accessible name.
6. THE Career_Updates_Preview_Section SHALL communicate each item's category using a visible text label; it SHALL NOT rely on colour alone to differentiate categories.
7. ALL decorative background graphics and shapes used in `home.css` SHALL be applied as CSS backgrounds or as `<img>` elements with `alt=""` so they are ignored by assistive technology.
8. THE Homepage_Template SHALL ensure all text rendered on coloured backgrounds meets the WCAG 2.2 Level AA minimum contrast ratio of 4.5:1 for normal text and 3:1 for large text.
9. THE Enquiry_CTA_Section CTA button SHALL have a touch target size of at least 44 × 44 CSS pixels.
10. WHEN a section has no meaningful items to show, THE Homepage_Template SHALL ensure any empty-state message is included in the DOM and readable by screen readers, not hidden exclusively via CSS visibility or display-none on a visually presented container.

---

### Requirement 12: Output Escaping and Security

**User Story:** As a site owner, I want all homepage output to be safely escaped, so that no user-supplied or database-sourced content can introduce cross-site scripting vulnerabilities.

#### Acceptance Criteria

1. THE Homepage_Template SHALL escape all dynamic string output using the appropriate WordPress escaping function at the point of output: `esc_html()` for plain text, `esc_url()` for URLs, `esc_attr()` for HTML attributes, and `wp_kses_post()` for trusted rich-text content.
2. THE Homepage_Template SHALL NOT use `echo` to output unescaped post content, metadata, or user-generated data.
3. THE Homepage_Template SHALL retrieve post metadata using `get_post_meta()` with the third parameter set to `true` and SHALL escape the returned value before output.
4. WHEN constructing URLs for CTA buttons and catalogue links, THE Homepage_Template SHALL generate them using `get_post_type_archive_link()`, `get_permalink()`, or `esc_url( home_url( '/path/' ) )` rather than hardcoded bare strings.
5. THE Homepage_Template SHALL NOT expose internal WordPress debug output, PHP errors, or database error messages to the browser in production; it SHALL rely on the WordPress `WP_DEBUG` configuration to suppress or display errors, never hardcoding error suppression.

---

### Requirement 13: Content Fallback and Graceful Degradation

**User Story:** As a site owner publishing a fresh WordPress install, I want the homepage to remain visually coherent and structurally sound even before any courses or updates are added, so that the site never shows broken cards or fabricated data.

#### Acceptance Criteria

1. WHEN the `tsa_course` post type has no published posts, THE Courses_Overview_Section SHALL display a fallback message that invites visitors to contact the institute, and SHALL NOT render empty card skeletons or dummy course titles.
2. WHEN a `tsa_course` post has no `post_excerpt`, THE Courses_Overview_Section SHALL omit the summary area rather than displaying an empty paragraph element.
3. WHEN a `tsa_course` post has no featured image, THE Courses_Overview_Section SHALL render a CSS-only visual placeholder using approved Design_Token colours, with no broken `<img>` elements.
4. WHEN the Career_Updates_Preview_Section returns no Active_Items across all five post types, THE Career_Updates_Preview_Section SHALL display an approved empty-state message and SHALL NOT render empty card containers.
5. WHEN any optional homepage section field (such as an institute intro paragraph or a skills-value item) is absent, THE Homepage_Template SHALL omit that field's HTML element entirely rather than rendering an empty label, empty heading, or empty paragraph.
6. IF a `get_template_part()` call references a file that does not yet exist, THEN THE Homepage_Template SHALL continue rendering the remaining sections without a fatal error.

---

### Requirement 14: Performance

**User Story:** As a visitor on a mobile connection, I want the homepage to load quickly so I can find information about courses without excessive waiting.

#### Acceptance Criteria

1. THE Courses_Overview_Section SHALL request featured images using a registered WordPress image size appropriate to card dimensions rather than loading full-resolution originals.
2. THE Career_Updates_Preview_Section SHALL query only the fields needed for the preview cards by setting `no_found_rows => true` and limiting `update_post_meta_cache` and `update_post_term_cache` to values appropriate for the displayed data.
3. THE Homepage_Template SHALL NOT perform redundant or unbounded `WP_Query` calls; each homepage section SHALL use at most one query with `posts_per_page` limited to the maximum cards to be displayed.
4. ALL images in `home.css` or section template parts that are below the initial viewport SHALL use the `loading="lazy"` attribute on `<img>` elements.
5. THE `home.css` stylesheet SHALL apply background graphics and decorative shapes using CSS properties (gradients, pseudo-elements, SVG data URIs) rather than external image file requests where practical.
