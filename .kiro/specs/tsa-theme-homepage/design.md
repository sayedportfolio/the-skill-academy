# Design Document — TSA Theme Homepage

## Overview

The homepage is the primary public entry point for The Skill Academy website. It is implemented as a WordPress front-page template (`front-page.php`) that assembles eight discrete section template parts, each in its own file under `template-parts/home/`. All content is served from the WordPress CMS using the six approved custom post types. No business facts, statistics, testimonials, or placement claims are invented or hardcoded.

This design builds directly on the already-implemented global header, footer, mobile drawer, and design tokens defined in `style.css`. Those components are consumed here; they are not re-implemented.

The homepage enqueues one additional stylesheet, `assets/css/pages/home.css`, and relies on `assets/js/main.js` (already enqueued globally) for the Intersection Observer entrance animation logic.

### Relationship to requirements

| Requirement | Covered in design section |
|---|---|
| Req 1 — Template Assembly | Architecture, Components: front-page.php |
| Req 2 — Hero Section | Components: hero.php |
| Req 3 — Institute Intro Section | Components: institute-intro.php |
| Req 4 — Courses Overview Section | Components: courses-overview.php |
| Req 5 — Skills Value Section | Components: skills-value.php |
| Req 6 — Career & Updates Preview | Components: career-updates-preview.php |
| Req 7 — Announcements Preview | Components: announcements-preview.php |
| Req 8 — Enquiry CTA Section | Components: enquiry-cta.php |
| Req 9 — Responsive Layout | CSS Architecture |
| Req 10 — Motion & Animation | Animation Approach |
| Req 11 — Accessibility | Components (per section), Data Models: ARIA and heading hierarchy |
| Req 12 — Output Escaping & Security | Data Models: output escaping strategy |
| Req 13 — Content Fallback | Components: fallback behaviour per section |
| Req 14 — Performance | Data Models: WP_Query decisions, Image Handling |

---

## Architecture

### File map

The following new files are created as part of this feature. No WordPress core files are modified.

**New files inside `wordpress/wp-content/themes/tsa-theme/`:**

| File path | Purpose |
|---|---|
| `front-page.php` | Homepage template entry point; assembles all section template parts in order |
| `template-parts/home/hero.php` | Hero section: value proposition, primary and secondary CTAs, optional graphic |
| `template-parts/home/institute-intro.php` | Short factual institute overview with link to About page |
| `template-parts/home/courses-overview.php` | Grid of up to six published course cards with fallback and catalogue link |
| `template-parts/home/skills-value.php` | Approved reasons why practical skills matter |
| `template-parts/home/career-updates-preview.php` | One preview card per Career & Updates post type (five types) |
| `template-parts/home/announcements-preview.php` | Up to three published announcement cards; entire section omitted when none exist |
| `template-parts/home/enquiry-cta.php` | Closing call-to-action directing visitors to the contact page |
| `assets/css/pages/home.css` | Homepage-specific styles; loads only on the front page |

**Modified file:**

| File path | Change |
|---|---|
| `functions.php` | Add a conditional `wp_enqueue_style()` call for `home.css` inside the existing `tsa_enqueue_assets()` function, guarded by `is_front_page()` |

No new PHP functions are added to `inc/template-functions.php` or `inc/template-tags.php`. The homepage template parts use WordPress core APIs directly, together with the existing `tsa_get_excerpt()` helper from `template-functions.php`.

### Template loading chain

WordPress selects `front-page.php` automatically when the site's reading settings assign a static front page and `is_front_page()` returns true. No additional template registration is needed.

The loading sequence inside `front-page.php` is:

1. `get_header()` — loads `header.php`, which outputs the global site header, skip-link, and mobile drawer
2. Opening of a `<main id="main-content">` landmark element that serves as the skip-link target
3. `get_template_part()` for `hero` — always rendered
4. `get_template_part()` for `institute-intro` — always rendered
5. `get_template_part()` for `courses-overview` — always rendered (shows fallback when no courses exist)
6. `get_template_part()` for `skills-value` — always rendered
7. `get_template_part()` for `career-updates-preview` — always rendered (shows empty-state message when all five post types are empty)
8. `get_template_part()` for `announcements-preview` — conditionally rendered; the template part itself performs a query and returns immediately with no output when zero announcements exist, satisfying Req 1.6
9. `get_template_part()` for `enquiry-cta` — always rendered
10. Closing of the `<main>` element
11. `get_footer()` — loads `footer.php`, which outputs the global site footer and `wp_footer()` hook

If any individual template part file is missing, `get_template_part()` skips it silently without producing a PHP fatal error (Req 1.7, Req 13.6).

### functions.php modification

The only change to `functions.php` is inside the existing `tsa_enqueue_assets()` function, after the main stylesheet is enqueued. A second `wp_enqueue_style()` call registers `tsa-home-style` pointing to `assets/css/pages/home.css`, declared with the main stylesheet handle as a dependency so that CSS custom property tokens are already available when `home.css` is parsed. The call is wrapped in an `is_front_page()` conditional so the stylesheet is never loaded on other pages (Req 1.4).

The `tsa-card` image size is registered using `add_image_size()` with a width of 600 px, a height of 400 px, and hard-crop enabled, either in `functions.php` or in the `tsa-core` plugin. This size is used by course cards (Req 14.1).

---

## Components and Interfaces

### front-page.php

**Responsibility:** Enqueue the page-level stylesheet, open the `<main>` skip-link target, load all homepage section template parts in the approved order via `get_template_part()`, close the `<main>` element, and delegate header and footer to `get_header()` and `get_footer()`. The conditional logic for the announcements section is delegated entirely to the template part file itself, keeping `front-page.php` as a simple assembly file.

**Accessibility notes:** The `<main id="main-content">` element is the skip-link target declared in `header.php`. All section landmark elements and their headings are defined within the individual template parts.

---

### hero.php

**Requirement:** Req 2.

**What it renders:** A full-width visually prominent section that is the first content area below the global header. It contains a single `<h1>` page heading, an optional sub-text paragraph, and two CTA buttons arranged in a flex row that wraps on narrow viewports. An optional graphic area occupies the second column on desktop.

**Heading source:** The `<h1>` heading is populated from `get_bloginfo( 'description' )` during development. This is CMS-editable in Settings → General. The placeholder is marked with a `<!-- TODO: replace with approved copy -->` comment. Once the content owner supplies approved copy, the source is updated to a Theme Options field or a confirmed static string. No fabricated value is ever published.

**CTA buttons:** The primary CTA links to the `tsa_course` post type archive using `get_post_type_archive_link()` wrapped in `esc_url()`. The accessible label describes the destination. The secondary CTA links to the contact page using `home_url( '/contact/' )` wrapped in `esc_url()`. Both buttons carry explicit `aria-label` attributes that describe their destination (Req 2.3–2.4, Req 11.3, Req 12.4).

**Graphic area:** The graphic column accepts a future-supplied decorative or informative image asset. Until an asset is provided, a CSS-only branded graphic accent fills the area; no broken `<img>` element is emitted (Req 2.5). When a graphic is added: if it conveys information it must have a non-empty descriptive `alt` attribute (Req 2.6); if it is purely decorative it must use `alt=""` (Req 2.7). The graphic container is marked `aria-hidden="true"` while only a CSS placeholder is present.

**Content rules:** The hero section contains no fabricated student counts, success rates, placement statistics, testimonials, partner logos, or employment promises (Req 2.9–2.10).

**Animation:** The text column and graphic column both carry the `motion-reveal` class. The graphic column carries `data-stagger="1"` for a slight stagger delay after the text column.

**Image loading:** When a hero image is provided it uses `loading="eager"` because it is above the fold (Req 14.4).

---

### institute-intro.php

**Requirement:** Req 3.

**What it renders:** A visually distinct two-column section (text left, decorative graphic right on desktop; single column on mobile) containing an `<h2>` section heading, a short institute overview paragraph, and a text link to the About page.

**Content source:** The overview paragraph is a placeholder marked with `<!-- TODO: approved institute overview text — institute-supplied dependency -->`. It must not invent founding dates, histories, accreditations, award claims, or outcome statistics (Req 3.3). The "Learn more about us" link uses descriptive link text and targets `home_url( '/about/' )` wrapped in `esc_url()` (Req 3.2, Req 12.4).

**Heading:** Uses `<h2>` to maintain logical hierarchy below the hero `<h1>` (Req 3.4, Req 11.2).

**Section spacing:** Top and bottom padding follows the `--tsa-space-*` token scale — `--tsa-space-10` (40 px) on mobile, `--tsa-space-12` (48 px) on tablet, `--tsa-space-16` (64 px) on desktop — applied via media queries in `home.css` (Req 3.5).

**Decorative graphic:** The right-column graphic accent is a CSS-only shape element with `aria-hidden="true"` (Req 11.7).

**Animation:** Both columns carry the `motion-reveal` class; the graphic column adds `data-stagger="1"`.

---

### courses-overview.php

**Requirement:** Req 4.

**What it renders:** A section with an `<h2>` heading, a CSS grid of up to six course cards, and a "View all courses" link to the `tsa_course` archive. When no courses are published, the grid is replaced with a fallback message and a contact CTA button.

**WordPress query:** A single `WP_Query` instance queries published `tsa_course` posts. See the WP_Query decisions table in the Data Models section for all arguments. After the loop, `wp_reset_postdata()` is called unconditionally (Req 4.11).

**Course card contents:** Each card contains the course title, the short summary from `post_excerpt` truncated to 160 characters using the existing `tsa_get_excerpt(160)` helper, and a link to the course's public URL (Req 4.4). `tsa_get_excerpt()` already returns escaped output; no additional escaping is applied to its return value.

**Excerpt absence:** If `tsa_get_excerpt()` returns an empty string, the summary `<p>` element is omitted entirely — no empty paragraph is rendered (Req 4.4, Req 13.2).

**Featured image:** When a course has a featured image, it is rendered via `get_the_post_thumbnail()` using the registered `tsa-card` size (600 × 400 px, hard-cropped) with `loading="lazy"` and an `alt` attribute equal to the course title (Req 4.5, Req 14.1, Req 14.4). When no featured image exists, a CSS-only placeholder `<div>` with a branded gradient background is rendered; no `<img>` element is emitted (Req 4.5, Req 13.3).

**No unconfirmed data:** Course fees, duration, eligibility, certificate details, batch status, "Popular"/"Trending" badges, and similar fields are never displayed unless a CMS field explicitly supplies that designation (Req 4.6–4.7).

**Catalogue link:** The "View all courses" link uses `get_post_type_archive_link( 'tsa_course' )` wrapped in `esc_url()` (Req 4.8, Req 12.4).

**Accessible card link:** Each card is made fully clickable via a `position: absolute; inset: 0` overlay link. The link carries a unique `aria-label` such as "View course: [Course Title]" so that keyboard and screen-reader users can distinguish each card (Req 4.10, Req 11.5). A visually hidden `<span>` inside the link provides the accessible name.

**Stagger animation:** Each card `<article>` carries the `motion-reveal` class and a `data-stagger` attribute holding its zero-based index (Req 10.2).

**Role semantics:** The grid container carries `role="list"` and each card carries `role="listitem"` so that the CSS `list-style: none` reset does not hide list semantics from VoiceOver in Safari.

**Empty state:** When zero `tsa_course` posts are published, an approved fallback message invites visitors to contact the institute. A contact CTA button links to `home_url( '/contact/' )`. No empty card skeletons or dummy course titles are rendered (Req 4.3, Req 13.1).

---

### skills-value.php

**Requirement:** Req 5.

**What it renders:** A visually distinct section with a contrasting background surface token, an `<h2>` heading, and a grid of three value proposition items. Each item contains a small decorative icon placeholder, an `<h3>` item heading, and a short body paragraph.

**Content source:** All copy — section heading, item headings, and body paragraphs — is marked `<!-- TODO: approved copy — institute-supplied dependency -->`. No statistics, survey results, employment guarantees, income promises, placement rates, or freelancing income projections are permitted. The word "guaranteed" must not appear in connection with jobs, placements, income, or freelance outcomes (Req 5.2, Req 5.5).

**Background:** The section uses `--tsa-color-cream` or `--tsa-color-aqua` as its surface background token to create visual rhythm within the page (Req 5.6). No unapproved colours are introduced.

**Icons:** Icon containers are CSS/SVG graphic accents marked `aria-hidden="true"` because they are decorative (Req 11.7).

**Heading hierarchy:** Uses `<h2>` for the section heading and `<h3>` for each item heading (Req 5.4, Req 11.2).

**Animation:** Each item card carries `motion-reveal` and a `data-stagger` attribute for stagger entrance.

---

### career-updates-preview.php

**Requirement:** Req 6.

**What it renders:** A section with an `<h2>` heading, a grid of up to five preview cards (one per Career & Updates post type), an all-empty-state message when all five types have no active items, and a "Explore Career & Updates" link to `/career-updates/`.

**Query architecture:** Five separate `WP_Query` instances are used, one per post type. This satisfies Req 6.10 (no combined query that could cause type mixing). `wp_reset_postdata()` is called after each individual loop (Req 6.9). See the WP_Query decisions table for arguments.

**Active item filtering:** For `tsa_job`, items whose `_tsa_job_status` meta value is `closed`, `expired`, `withdrawn`, or `archived` are excluded via a `meta_query` with `NOT IN` comparison. For `tsa_opportunity`, the same logic applies using `_tsa_opportunity_status`. For `tsa_news`, `tsa_article`, and `tsa_announcement`, `post_status = publish` is the sole control — no status meta key is defined for these types (Req 6.6).

**Missing-category omission:** A `$has_any_items` boolean is initialised to false before the first query and toggled to true whenever a query returns at least one post. If a particular post type returns zero posts, its card slot is simply not output — no empty placeholder is rendered for that category (Req 6.3).

**All-empty state:** If `$has_any_items` remains false after all five queries, an approved empty-state message is rendered beneath the grid. No fabricated sample content is shown (Req 6.4, Req 13.4).

**Card contents:** Each card contains the category label as plain text (not communicated by colour alone), the item title, the publication date formatted via `get_the_date()` in a human-readable format and wrapped in a `<time>` element with a machine-readable `datetime` attribute, and a "Read more" link with an `aria-label` referencing the item title (Req 6.5, Req 11.6).

**Category labels per post type:**

| Post type | Plain-text label |
|---|---|
| `tsa_job` | Latest Jobs |
| `tsa_opportunity` | Career Opportunities |
| `tsa_news` | News & Updates |
| `tsa_article` | Articles & Guidance |
| `tsa_announcement` | Institute Announcements |

**Stagger animation:** Each rendered card carries `motion-reveal` and a `data-stagger` attribute based on its position among the rendered cards (Req 10.2).

**Hub link:** The "Explore Career & Updates" link uses `home_url( '/career-updates/' )` wrapped in `esc_url()` (Req 6.7, Req 12.4).

---

### announcements-preview.php

**Requirement:** Req 7.

**What it renders:** When published `tsa_announcement` posts exist, a visually distinct section with an `<h2>` heading, a grid of up to three announcement cards, and a "View all announcements" link to `/career-updates/announcements/`. When no published announcements exist, the template part emits nothing at all — not even a wrapper element.

**Early-return gate:** The template part runs its `WP_Query` immediately on load. If the query returns zero posts, the file calls `wp_reset_postdata()` and returns early via PHP's `return` statement. This exits the included file before any HTML is output, so `front-page.php` sees no markup for this section (Req 7.2, Req 1.6).

**WordPress query:** Queries up to three published `tsa_announcement` posts ordered by date descending. `wp_reset_postdata()` is called after the loop (Req 7.7). See the WP_Query decisions table.

**Card contents:** Each card contains the announcement title, a short summary from `post_excerpt` via `tsa_get_excerpt(160)` (omitted when empty — same guard as course cards), the publication date in human-readable format in a `<time>` element, and a "Read announcement" link with an `aria-label` referencing the title (Req 7.3).

**Visual distinction:** The section uses an approved Design Token surface colour (the opposite token to the Career & Updates section — if that section uses `--tsa-color-cream`, this section uses `--tsa-color-aqua`, or vice versa) to visually distinguish institute announcements from external career content (Req 7.4).

**No fabricated content:** No batch dates, intake numbers, or admission status values are added unless present as CMS-supplied post content (Req 7.8).

**All-announcements link:** Uses `home_url( '/career-updates/announcements/' )` wrapped in `esc_url()` (Req 7.5, Req 12.4).

**Stagger animation:** Each rendered card carries `motion-reveal` and a `data-stagger` attribute.

---

### enquiry-cta.php

**Requirement:** Req 8.

**What it renders:** A visually prominent closing section with a contrasting background, an `<h2>` heading inviting visitors to get in touch, an optional supporting sentence, and a large primary CTA button linking to the contact page.

**Content source:** The section heading and supporting text are marked `<!-- TODO: approved copy -->` pending content owner approval. No specific response-time commitment is included unless explicitly approved (Req 8.4).

**CTA button:** Links to `home_url( '/contact/' )` wrapped in `esc_url()`. Carries an `aria-label` of "Contact us or send an enquiry". Uses the `tsa-btn--lg` modifier class to meet the 44 × 44 CSS pixel minimum touch target requirement (Req 8.3, Req 11.9). The button applies `--tsa-color-teal` as default; `--tsa-color-coral` can be applied via modifier class if the visual design determines the contrast pairing passes WCAG AA checks (Req 8.6).

**Heading hierarchy:** `<h2>` element (Req 8.5, Req 11.2).

**Animation:** The inner content wrapper carries `motion-reveal`.

---

## Data Models

### WP_Query decisions

All queries are explicitly bounded, have pagination counting disabled, and limit cache updates to only the data actually used by the template part. See rationale column for Req 14 traceability.

| Template part | `post_type` | `posts_per_page` | `no_found_rows` | `update_post_meta_cache` | `update_post_term_cache` | `meta_query` |
|---|---|---|---|---|---|---|
| courses-overview.php | `tsa_course` | 6 | true | true | false | None — `post_status = publish` only |
| career-updates-preview.php — jobs | `tsa_job` | 1 | true | true | false | `_tsa_job_status NOT IN (closed, expired, withdrawn, archived)` |
| career-updates-preview.php — opportunities | `tsa_opportunity` | 1 | true | true | false | `_tsa_opportunity_status NOT IN (closed, expired, withdrawn, archived)` |
| career-updates-preview.php — news | `tsa_news` | 1 | true | false | false | None |
| career-updates-preview.php — articles | `tsa_article` | 1 | true | false | false | None |
| career-updates-preview.php — announcements | `tsa_announcement` | 1 | true | false | false | None |
| announcements-preview.php | `tsa_announcement` | 3 | true | false | false | None |

Rationale notes:

- `no_found_rows = true` skips the SQL `COUNT(*)` subquery used for pagination; not needed since no pagination occurs on the homepage (Req 14.3).
- `update_post_meta_cache = true` is set for queries that need post meta — courses (featured image metadata) and jobs/opportunities (status meta). It is false for query types that display no meta (Req 14.2).
- `update_post_term_cache = false` is set on all homepage queries because no taxonomy terms are displayed in any preview card.
- `posts_per_page` is explicitly set on every query so no query is ever unbounded (Req 14.3).
- `ignore_sticky_posts = true` on all queries prevents sticky posts from disrupting the ordered results.
- All queries use `orderby = date, order = DESC` so the most recent content surfaces first.
- Total homepage queries on a fully populated install: seven. No section performs more than one query.

### Output escaping strategy

All escaping is applied at the point of output, not at retrieval. The escaping function is chosen based on the output context, as required by Req 12.1.

| Output context | Escaping function |
|---|---|
| Plain text inside HTML elements | `esc_html()` |
| HTML attribute values | `esc_attr()` |
| URL values in `href` or `src` attributes | `esc_url()` |
| Trusted rich-text CMS content | `wp_kses_post()` |
| Post excerpt via `tsa_get_excerpt()` | Returns pre-escaped string; no additional escaping applied |
| Post title via `the_title()` | Auto-escaped by WordPress for display context |
| Post date via `get_the_date()` | Returns safe string; wrapped in `esc_html()` as a precaution |

No `echo` statement is used to output unescaped post content, metadata, or user-generated data (Req 12.2). Post meta is retrieved with the third parameter of `get_post_meta()` set to `true` (single value), and the returned value is escaped before output (Req 12.3).

### ARIA and heading hierarchy

The homepage uses one `<h1>` and one heading level per section, with card-level headings at `<h3>`. Every `<section>` element carries an `aria-labelledby` attribute pointing to its section heading, establishing named landmark regions for assistive technologies (Req 11.1–11.2).

```
<h1>  Hero section — single instance per page
  <h2>  Institute Intro section heading
  <h2>  Courses Overview section heading
    <h3>  Individual course card titles
  <h2>  Skills Value section heading
    <h3>  Individual skills value item headings
  <h2>  Career & Updates Preview section heading
    <h3>  Individual career card titles
  <h2>  Announcements Preview section heading (conditional — rendered only when section is)
    <h3>  Individual announcement card titles
  <h2>  Enquiry CTA section heading
```

---

## Image Handling

### Registered image size

A `tsa-card` image size is registered (600 px wide × 400 px tall, hard-cropped) for use by course cards. Using a registered intermediate size prevents loading full-resolution originals for small card thumbnails (Req 14.1). This size is registered via `add_image_size()` in `functions.php` or the `tsa-core` plugin.

### Loading strategy

| Image location | `loading` attribute value | Rationale |
|---|---|---|
| Hero image (above the fold) | `eager` | Should not be lazy-loaded; delays LCP if deferred |
| Course card thumbnails (below the fold) | `lazy` | Deferred until scroll proximity; reduces initial page weight (Req 14.4) |
| Announcement and career card images (if added in future) | `lazy` | Below the fold |

### Fallback placeholder

When a `tsa_course` post has no featured image, a `<div>` with a CSS branded gradient background (using `--tsa-color-aqua` and `--tsa-color-cream`) is rendered instead. No broken `<img>` element with an empty `src` is emitted (Req 4.5, Req 13.3).

### Decorative backgrounds

Background graphics, section accent shapes, and skills-value icons are applied via CSS `background-image`, `::before`/`::after` pseudo-elements, or inline SVG with `aria-hidden="true"`. They are never `<img>` elements without `alt=""`. This keeps decorative visuals invisible to assistive technology (Req 11.7) and avoids additional HTTP requests where SVG data URIs or CSS gradients suffice (Req 14.5).

---

## CSS Architecture

### File: assets/css/pages/home.css

This file is loaded only on the front page via the conditional enqueue in `functions.php`. It declares no new CSS custom properties; it exclusively consumes the Design Tokens already defined in `style.css`.

**Design tokens consumed (all from `style.css` `:root`):**

- Colours: `--tsa-color-aqua`, `--tsa-color-teal`, `--tsa-color-cream`, `--tsa-color-coral`, `--tsa-color-white`, `--tsa-color-gray-800`, `--tsa-color-gray-600`, `--tsa-color-gray-200`
- Spacing: `--tsa-space-2` through `--tsa-space-20`
- Typography: `--tsa-text-sm`, `--tsa-text-base`, `--tsa-text-lg`, `--tsa-text-2xl`, `--tsa-text-3xl`, `--tsa-text-4xl`, `--tsa-font-weight-semibold`, `--tsa-font-weight-bold`
- Borders: `--tsa-radius-md`, `--tsa-radius-lg`
- Shadows: `--tsa-shadow-sm`, `--tsa-shadow-md`
- Transitions: `--tsa-transition-fast`, `--tsa-transition-base`, `--tsa-transition-slow`
- Layout: `--tsa-container-max`, `--tsa-container-padding`

No hardcoded colour values appear in `home.css`. Every colour reference goes through a Design Token.

**Sections of home.css, described in prose:**

**Global section spacing.** A `.tsa-section` base class applies padding-block to all homepage sections using the `--tsa-space-*` token scale. The base (mobile) value uses `--tsa-space-10` (40 px). A media query at `768 px` increases it to `--tsa-space-12` (48 px). A second media query at `992 px` increases it to `--tsa-space-16` (64 px). This mobile-first cascade satisfies Req 3.5 and Req 9.1.

**Hero section.** The `.tsa-hero` block uses `--tsa-color-teal` as its background and `--tsa-color-white` as its text colour. Its inner grid is single-column on mobile and switches to two equal columns at the `992 px` breakpoint. The heading uses `--tsa-text-4xl` and `--tsa-font-weight-bold`. The CTA row uses flexbox with `flex-wrap: wrap` and a gap token so the two buttons stack vertically on narrow viewports. The graphic column, when no real image is supplied, renders a branded CSS gradient accent using `--tsa-color-aqua` and `--tsa-color-cream` with `--tsa-radius-lg`. The hero uses `--tsa-space-20` padding-block for more generous breathing room.

**Institute intro section.** The `.tsa-institute-intro__inner` uses a single-column grid on mobile that becomes a two-column grid (3fr text / 2fr graphic) at the `992 px` breakpoint with vertically centred alignment.

**Courses grid.** The `.tsa-courses-grid` uses CSS Grid. On mobile (below `768 px`) it is single-column. From `768 px` it becomes two columns. From `992 px` it becomes three columns. This satisfies Req 9.2.

**Course card.** The `.tsa-course-card` uses `position: relative` to contain the absolute overlay link. It applies a `box-shadow` and a subtle upward `transform: translateY(-2px)` on hover and `:focus-within` using `--tsa-transition-base`. The `outline` for focus uses `--tsa-color-teal` to satisfy Req 11.4. The overlay link (`.tsa-course-card__link`) is `position: absolute; inset: 0` with `z-index: 1`. The image placeholder uses `aspect-ratio: 3 / 2` and the same branded gradient as the hero graphic.

**Skills value section.** The `.tsa-skills-value` block applies `--tsa-color-cream` as the background surface token to create visual rhythm. Its grid is single-column on mobile and three equal columns from `768 px`. Each item is a flex column with an icon placeholder, `<h3>` heading, and body paragraph.

**Career preview grid.** The `.tsa-career-preview__grid` is single-column on mobile, two columns from `768 px`, three columns from `992 px`, and five columns from `1200 px` to accommodate five side-by-side cards on wide viewports. Each card uses a left border accent in its category's accent token to provide supplementary visual differentiation — the plain-text category label always communicates the category for Req 11.6, the border accent is additive only.

**Announcements grid.** The `.tsa-announcements-preview` block uses `--tsa-color-aqua` (or `--tsa-color-cream` if the skills section uses aqua, to maintain alternation) as its background surface token to visually distinguish it from the Career & Updates section above (Req 7.4). The grid is single-column on mobile and three columns from `768 px`.

**Enquiry CTA section.** The `.tsa-enquiry-cta` block uses `--tsa-color-teal` as its background and centres its content. The `.tsa-enquiry-cta__inner` is constrained to `640 px` maximum width with `margin-inline: auto`. The `.tsa-btn--lg` modifier applies `min-height: 48px` and generous `padding-inline` to meet the 44 × 44 CSS pixel touch target requirement (Req 11.9).

**No horizontal overflow.** A rule on `.tsa-home > *` applies `max-width: 100%; overflow-x: hidden` as a safety measure against accidental overflow at any viewport from 320 px to 1600 px (Req 9.4).

**Text zoom resilience.** All layout uses `rem`-based spacing tokens. No heights are fixed in `px` for text containers. Flexbox and grid wrapping allows content to reflow without clipping at 200% browser text zoom (Req 9.7).

**Button focus and hover transitions.** The `.tsa-btn` base class applies `transition` for `background-color`, `box-shadow`, and `transform` using `--tsa-transition-fast` (120–160 ms). Hover produces a subtle `translateY(-1px)` lift and increased shadow. Active state resets the transform. Focus-visible applies a `2px solid --tsa-color-teal` outline with an offset (Req 10.6, Req 11.4). Focus outlines are independent of hover transforms.

---

## Animation Approach

### Technology

Entrance animations are implemented using the **Intersection Observer API** inside `assets/js/main.js` (already enqueued globally). No new script file is created for this feature.

### How it works

The JS module observes all elements that carry the `motion-reveal` CSS class. When an observed element enters the viewport (threshold: 10% visible, with a 40 px bottom margin offset to trigger slightly before the element fully appears), the module adds the `is-visible` class to it. CSS handles the actual animation entirely — the JS only toggles a class. The element is then unobserved so the animation fires once only.

For elements with a `data-stagger` attribute, the module reads the integer value and sets it as a CSS custom property `--stagger-index` on the element inline, before adding `is-visible`. CSS multiplies this index by a fixed delay per card to produce the stagger effect without any JS timing logic.

If `prefers-reduced-motion: reduce` is active, the module detects this via `window.matchMedia` before setting up the observer, adds `is-visible` immediately to all `motion-reveal` elements, and returns without creating the observer (Req 10.4).

### CSS animation rules in home.css

Entrance animation styles are wrapped in a `@media (prefers-reduced-motion: no-preference)` block so they only apply when the user has not requested reduced motion (Req 10.4). Inside this block:

- `.motion-reveal` starts at `opacity: 0` and `transform: translateY(20px)` with a transition using `--tsa-transition-slow` (approximately 400 ms — within the `motion-reveal` token range of 300–500 ms per Document 08) for both properties (Req 10.1, Req 10.3).
- `.motion-reveal.is-visible` transitions to `opacity: 1` and `transform: translateY(0)`.
- `.motion-reveal[data-stagger]` reads `--stagger-index` to calculate `transition-delay: calc(var(--stagger-index, 0) * 70ms)`. Seven cards at 70 ms each produces a maximum stagger of 490 ms, but the homepage card groups are capped at six (courses) and five (career updates), giving maximums of 350 ms and 280 ms respectively — both within the 400 ms stagger cap (Req 10.2).

A `@media (prefers-reduced-motion: reduce)` block sets `.motion-reveal` to `opacity: 1; transform: none; transition: none`, making all elements immediately fully visible with no motion (Req 10.4).

### Essential content visibility

CTA buttons, section headings, navigation links, and all text content do not carry the `motion-reveal` class. Only section wrapper containers and individual card `<article>` elements receive entrance animation. This ensures no essential content is ever invisible before an animation completes (Req 10.5).

### Motion token alignment

| Token range | CSS variable used | Homepage usage |
|---|---|---|
| `motion-fast` (120–160 ms) | `--tsa-transition-fast` | Button hover, focus-visible transitions |
| `motion-standard` (180–240 ms) | `--tsa-transition-base` | Card hover lift, general link transitions |
| `motion-reveal` (300–500 ms) | `--tsa-transition-slow` | Section and card entrance fade-and-slide |
| Stagger | 70 ms per sibling | Cards within courses grid and career preview |

---

## Error Handling

### Missing template part file

`get_template_part()` does not throw a PHP fatal error when the target file is missing — it silently skips to the next line. The design relies on this native WordPress behaviour. No custom error suppression is added. `WP_DEBUG` configuration controls whether a PHP notice appears (Req 1.7, Req 12.5, Req 13.6).

### Empty query results — section-by-section behaviour

| Section | Behaviour when query returns zero results |
|---|---|
| Courses overview | Renders an approved fallback message inviting visitors to contact the institute; a contact CTA button is shown; no empty card skeletons are rendered |
| Career & Updates preview | Cards for individual missing post types are silently omitted; the section itself always renders; if all five types are empty an approved empty-state message is shown |
| Announcements preview | Template part returns immediately with no output; no section wrapper, heading, or container appears in the DOM |
| Institute intro | No query; static section always renders |
| Skills value | No query; static section always renders |
| Hero | No query; static section always renders |
| Enquiry CTA | No query; static section always renders |

### Optional field absence

Every conditional field in the template parts is guarded by a PHP conditional before its element is emitted. Specifically: `tsa_get_excerpt()` returning an empty string means the summary `<p>` is not output; a course with no featured image never produces a broken `<img>` element; an absence of optional intro or skills-value copy means the corresponding element is not rendered. No empty labels, empty headings, or empty paragraphs are ever produced (Req 13.5).

---

## Pending Content Decisions

The following items are content dependencies that must be resolved before the homepage can be published for public access. Each is marked with a `<!-- TODO -->` comment in the relevant template part.

| Item | Location | Requirement | Status |
|---|---|---|---|
| Hero `<h1>` value proposition copy | `hero.php` | Req 2.2 | Pending — institute-supplied |
| Hero sub-text paragraph | `hero.php` | Req 2.2 | Pending — institute-supplied |
| Hero graphic asset | `hero.php` | Req 2.5 | Pending — design asset dependency |
| Institute overview paragraph | `institute-intro.php` | Req 3.1, Req 3.3 | Pending — institute-supplied |
| Institute intro section heading | `institute-intro.php` | Req 3.1 | Pending — approved copy |
| Skills value section heading | `skills-value.php` | Req 5.1 | Pending — approved copy |
| Skills value item headings (×3) | `skills-value.php` | Req 5.1 | Pending — institute-supplied |
| Skills value item body paragraphs (×3) | `skills-value.php` | Req 5.1 | Pending — institute-supplied |
| Enquiry CTA section heading | `enquiry-cta.php` | Req 8.2 | Pending — approved copy |
| Enquiry CTA supporting text | `enquiry-cta.php` | Req 8.2 | Pending — approved copy |

None of these pending items may be substituted with fabricated or invented content before launch.

---

## Testing Strategy

Property-based testing is not applicable to this feature. The homepage consists of WordPress PHP template rendering, `WP_Query` database lookups, HTML output, CSS layout, and JavaScript DOM animation — none of which are pure functions with large input spaces suitable for universal property quantification. The correct approach is example-based unit tests for PHP helper logic, integration tests for query and rendering behaviour, and manual checks for layout, animation, and accessibility.

### Unit and integration tests (PHPUnit with WP test framework)

| Test | Requirement | Type |
|---|---|---|
| `tsa_get_excerpt(160)` correctly truncates strings longer than 160 characters | Req 4.4 | Unit |
| `tsa_get_excerpt(160)` returns escaped output | Req 12.1 | Unit |
| `front-page.php` loads without fatal error on a WordPress install with zero CPT posts | Req 1.7, Req 13 | Integration |
| Courses `WP_Query` with zero `tsa_course` posts returns `have_posts() === false` | Req 4.3 | Integration |
| `announcements-preview.php` with zero `tsa_announcement` posts produces no HTML output | Req 7.2 | Integration |
| Jobs `WP_Query` excludes posts where `_tsa_job_status` = `closed` | Req 6.6 | Integration |
| Jobs `WP_Query` excludes posts where `_tsa_job_status` = `expired` | Req 6.6 | Integration |
| Opportunities `WP_Query` excludes posts where `_tsa_opportunity_status` = `withdrawn` | Req 6.6 | Integration |
| `wp_reset_postdata()` is called after every `WP_Query` loop | Req 4.11, Req 6.9, Req 7.7 | Code review |
| Course card with no `post_excerpt` renders no `<p class="tsa-course-card__summary">` | Req 13.2 | Integration |
| Course card with no featured image renders a placeholder `<div>` and no `<img>` element | Req 13.3 | Integration |

### Manual functional tests (aligned with Document 11)

| Test ID | Test scenario | Expected result |
|---|---|---|
| TSA-FUN-011 | Load homepage with all CPTs populated | All eight sections render in approved order: Hero, Intro, Courses, Skills, Career & Updates, Announcements, Enquiry CTA |
| TSA-FUN-011 | Load homepage with zero courses published | Courses section shows fallback message and contact CTA; no empty card placeholders visible |
| TSA-FUN-011 | Load homepage with zero announcements published | Announcements section completely absent from DOM; no empty container or heading |
| TSA-FUN-011 | Load homepage with all five Career & Updates CPTs empty | Career & Updates section shows approved empty-state message; no broken cards |
| TSA-FUN-012 | Click "Explore Courses" CTA in hero | Navigates to `/courses/` archive page |
| TSA-FUN-012 | Click "Enquire Now" / secondary CTA in hero | Navigates to `/contact/` page |
| TSA-FUN-012 | Click a course card link | Navigates to the correct course detail page |
| TSA-FUN-012 | Click "View all courses" catalogue link | Navigates to `/courses/` archive page |
| TSA-FUN-012 | Click "Explore Career & Updates" link | Navigates to `/career-updates/` hub |
| TSA-FUN-012 | Click "Contact Us" in enquiry CTA | Navigates to `/contact/` page |
| TSA-FUN-016 | Course has no excerpt | No empty `<p>` element rendered in card body |
| TSA-FUN-016 | Course has no featured image | Branded CSS placeholder renders; no broken `<img>` |
| TSA-FUN-016 | Optional section fields absent | No empty `<label>`, `<h3>`, or `<p>` elements rendered |

### Responsive layout tests (Req 9)

Test at: 320 px, 375 px, 768 px, 992 px, 1280 px, 1600 px.

| Check | Expected result |
|---|---|
| Courses grid below 768 px | Single-column layout |
| Courses grid 768–991 px | Two-column layout |
| Courses grid at or above 992 px | Three-column layout |
| Career & Updates grid below 768 px | Single-column layout |
| Career & Updates grid 768–991 px | Two-column layout |
| Career & Updates grid at or above 992 px | Multi-column adaptive layout |
| Horizontal scrollbar at any tested viewport | No overflow; no scrollbar |
| Browser text zoom at 200% | No content clipping, hiding, or overlap |
| Hero on mobile | Single-column; CTA buttons stack vertically |

### Accessibility tests (Req 11)

| Check | WCAG 2.2 criterion | Method |
|---|---|---|
| Single `<h1>` on homepage | 1.3.1 | Inspect DOM |
| `<h2>` for every section heading | 1.3.1 | Inspect DOM |
| `<h3>` for all card titles within sections | 1.3.1 | Inspect DOM |
| All `<section>` elements have `aria-labelledby` | 1.3.6 | Inspect DOM |
| Course card links have unique accessible names | 2.4.6 | Screen reader test |
| Career category labels are plain text, not colour-only | 1.4.1 | Visual + DOM check |
| Decorative images and backgrounds use `aria-hidden="true"` or `alt=""` | 1.1.1 | Inspect DOM |
| All text on coloured backgrounds meets 4.5:1 contrast (normal) or 3:1 (large) | 1.4.3 | Colour contrast analyser |
| CTA button touch target at or above 44 × 44 CSS px | 2.5.5 | DevTools measure |
| `:focus-visible` visible on all links and buttons | 2.4.7 | Keyboard navigation |
| `prefers-reduced-motion: reduce` suppresses all entrance animations | 2.3.3 | OS/browser reduced-motion setting |
| Announcement empty-state message in DOM and readable by screen reader | 1.3.1 | Screen reader + DOM inspection |
| Skip-link reaches `#main-content` | 2.4.1 | Keyboard test |

### Animation tests (Req 10)

| Check | Expected result |
|---|---|
| Sections enter viewport with `prefers-reduced-motion: no-preference` | Fade-and-slide entrance, approximately 400 ms duration |
| Cards stagger within courses grid | Each card delayed by 70 ms × index; total stagger does not exceed 400 ms |
| Cards stagger within career preview | Same 70 ms × index stagger; five cards = 280 ms maximum |
| `prefers-reduced-motion: reduce` active | No entrance animations; all elements immediately fully visible |
| Button hover on pointer device | Subtle upward lift; no layout shift |
| Button `:focus-visible` state | Visible teal outline; independent of hover transform |
| CTA buttons and headings not invisible before animation | CTAs and headings never carry `motion-reveal` class; always immediately visible |

### Security tests (Req 12)

| Check | Expected result |
|---|---|
| All `echo` outputs in template parts inspected for escaping | Zero unescaped outputs; every output uses `esc_html()`, `esc_attr()`, `esc_url()`, or `wp_kses_post()` |
| XSS attempt: publish course with `<script>alert(1)</script>` as title | HTML-escaped; script does not execute; raw tag visible in source as entities |
| URL construction for all CTAs and catalogue links | Uses `esc_url( get_post_type_archive_link() )` or `esc_url( home_url() )`; no bare hardcoded strings |
| `WP_DEBUG = false` in production configuration | No PHP errors or database error messages visible in browser source or rendered page |

---

*This design document covers all fourteen requirements in `requirements.md`. All content placeholders marked with TODO comments in the template parts are intentional development-stage markers and must be replaced with owner-approved copy before the homepage is published for public access.*
