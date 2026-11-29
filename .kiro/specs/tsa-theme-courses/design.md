# Design Document — TSA Theme Courses

## Overview

This document describes the technical design for the five files that make up the public course experience of The Skill Academy website: the course archive template, the course detail template, the course card component, the enquiry CTA component, and the courses stylesheet. All five live inside the custom `tsa-theme` WordPress theme.

The design is authoritative for the choices that affect how the files are structured and how they interact with WordPress. It does not reproduce the requirements verbatim — it resolves implementation decisions that the requirements leave open.

**Key constraints carried forward from the approved project documents:**

- WordPress only; no headless or REST-first rendering for these templates.
- CPT `tsa_course` and all nine meta keys are already registered by `tsa-core`. This design does not re-register them.
- Global components (`tsa_header()`, `tsa_footer()`, breadcrumb, pagination) are provided by the `tsa-theme-global` spec. The breadcrumb template part (`template-parts/global/breadcrumb.php`) and pagination template part (`template-parts/global/pagination.php`) do not yet exist in the repository. They are listed as dependencies below.
- `tsa_get_excerpt()` already exists in `inc/template-functions.php` and accepts a character limit argument.
- All design tokens are defined in `style.css` as CSS custom properties.
- The CSS directory (`assets/css/`) currently contains no files. The dependency stylesheets (`layout.css`, `components.css`) referenced in Requirement 12 are part of the `tsa-theme-global` scope and do not yet exist. The `courses.css` enqueue declaration lists `tsa-theme-components` as a dependency; this handle must be registered before `courses.css` is loaded.

---

## Architecture

The five files follow the established WordPress theme template hierarchy and template-part conventions. No REST API calls, no JavaScript-rendered content, and no additional plugins are introduced.

### File Map

| File | Location within `tsa-theme/` | Purpose |
|---|---|---|
| `archive-tsa_course.php` | `archive-tsa_course.php` | Course catalogue at `/courses/` |
| `single-tsa_course.php` | `single-tsa_course.php` | Course detail at `/courses/{slug}/` |
| `course-card.php` | `template-parts/course/course-card.php` | Reusable course card for loops and previews |
| `course-enquiry-cta.php` | `template-parts/course/course-enquiry-cta.php` | Enquiry CTA block included at the bottom of course detail pages |
| `courses.css` | `assets/css/pages/courses.css` | All CSS for the four course components above |

The two root-level template files (`archive-tsa_course.php` and `single-tsa_course.php`) follow the standard WordPress template-hierarchy naming conventions so WordPress selects them automatically without any `template_include` filter.

### Dependencies That Must Exist Before These Files Are Functional

| Dependency | Expected location | Provided by |
|---|---|---|
| `tsa_header()` | `inc/template-tags.php` | Already present |
| `tsa_footer()` | `inc/template-tags.php` | Already present |
| `tsa_mobile_drawer()` | `inc/template-tags.php` | Already present |
| `tsa_get_excerpt()` | `inc/template-functions.php` | Already present |
| `tsa_page_title()` | `inc/template-functions.php` | Already present |
| Breadcrumb template part | `template-parts/global/breadcrumb.php` | `tsa-theme-global` spec — not yet created |
| Pagination template part | `template-parts/global/pagination.php` | `tsa-theme-global` spec — not yet created |
| `tsa-theme-components` stylesheet handle | `assets/css/components.css` via `functions.php` | `tsa-theme-global` spec — not yet created |
| `tsa_course` CPT with all nine meta keys | `tsa-core` plugin | Already registered |

---

## Components and Interfaces

### archive-tsa_course.php — Course Catalogue

#### What It Renders

The archive template wraps a custom `WP_Query` between the global header and footer. It renders a page title heading, a grid of course cards, an empty state when no courses exist, and the pagination component when results span multiple pages.

The template calls `get_header()` and `get_footer()` (which invoke `header.php` and `footer.php` respectively, which in turn call `tsa_header()`, `tsa_mobile_drawer()`, and `tsa_footer()`). Inside the template body, the page title is output via `tsa_page_title()`, which returns `get_the_archive_title()` for archive views. This produces the WordPress-formatted archive title for `tsa_course`.

#### WP_Query Decisions

| Parameter | Value | Rationale |
|---|---|---|
| `post_type` | `'tsa_course'` | Targets only the course CPT |
| `post_status` | `'publish'` | Explicitly excludes drafts, pending, private, and scheduled posts |
| `posts_per_page` | `get_option('posts_per_page')` | Respects the site-wide "Blog pages show at most" admin setting, keeping it CMS-controllable |
| `paged` | `get_query_var('paged') ?: 1` | Enables correct multi-page behaviour with the global `$paged` variable |
| `no_found_rows` | `false` | Required for pagination to work; found rows must be counted |
| `update_post_meta_cache` | `true` | Warms the meta cache for all queried posts in one query so card rendering does not trigger N+1 `get_post_meta` calls |
| `update_post_term_cache` | `false` | No taxonomy display on cards; skip the extra join |

The template uses a local `WP_Query` object rather than relying on `$wp_query` so it has full control over the query arguments and can explicitly pass `post_status => 'publish'` regardless of the visitor's authentication state.

After the loop, `wp_reset_postdata()` is called to restore the global `$post`.

#### Empty State

When `$courses_query->have_posts()` returns false, the template renders the empty state block instead of the grid. The empty state does not use a template part — it is inline markup in the archive template since it is unique to this template and contains no reusable logic.

The empty state structure:

- An `<h2>` with the text "No courses are currently available", output with `esc_html_e()` and the `'tsa-theme'` text domain.
- A paragraph inviting the visitor to contact the institute, output with `esc_html_e()`.
- A contact link built with `esc_url( home_url('/contact/') )` and descriptive link text "Contact the institute", output with `esc_html_e()`.

No course-card placeholders, sample data, or "coming soon" teasers are rendered. The CSS class for the empty state container is `tsa-courses-empty-state`.

#### Pagination Integration

After the loop (and only when `$courses_query->have_posts()` returned true), the template calls `get_template_part('template-parts/global/pagination')`. The pagination template part is expected to read pagination links from the global query or accept a passed query object via `set_query_var`. The archive template sets `set_query_var('tsa_query', $courses_query)` before calling the pagination part so the part can render the correct page links for the custom query object rather than for the main `$wp_query`.

---

### single-tsa_course.php — Course Detail

#### Render Sequence

The detail template calls `get_header()`, then opens `<main id="main-content" role="main">`, then renders sections in the following order. Each section is conditionally output only when the governing condition is met.

| Order | Section | Meta key / source | Display condition | Escaping |
|---|---|---|---|---|
| 1 | Breadcrumb | — | Always | Via `get_template_part('template-parts/global/breadcrumb')` |
| 2 | Course title | `get_the_title()` | Always | `esc_html( get_the_title() )` inside `<h1>` |
| 3 | Short summary | `get_the_excerpt()` | Always | `esc_html( get_the_excerpt() )` inside `<p>` |
| 4 | Full description | `post_content` | Always | `the_content()` inside `<div class="tsa-course-content">` |
| 5 | Modules | `_tsa_course_modules` | Non-empty meta value | `wp_kses_post()` |
| 6 | Intended audience | `_tsa_course_audience` | Non-empty meta value | `wp_kses_post()` |
| 7 | Eligibility | `_tsa_course_eligibility` | Non-empty meta value | `wp_kses_post()` |
| 8 | Prerequisites | `_tsa_course_prerequisites` | Non-empty meta value | `wp_kses_post()` |
| 9 | Duration | `_tsa_course_duration` | Non-empty meta value | `esc_html()` |
| 10 | Schedule | `_tsa_course_schedule` | Non-empty meta value | `esc_html()` |
| 11 | Delivery mode | `_tsa_course_delivery_mode` | Non-empty meta value | `esc_html()` |
| 12 | Location | `_tsa_course_location` | Non-empty meta value | `esc_html()` |
| 13 | Certificate | `_tsa_course_certificate` | Non-empty meta value | `wp_kses_post()` |
| 14 | Enquiry CTA | — | Always | Via `get_template_part('template-parts/course/course-enquiry-cta')` |
| 15 | Share actions | Canonical `get_permalink()` | Always | PHP builds share URLs; JS handles Copy Link |
| 16 | Related courses | `_tsa_related_courses` | Non-empty meta, at least one published post resolves | Inline `WP_Query` with `post__in` |

The optional meta-field sections (rows 5–13) all follow the same pattern: retrieve the meta value using `get_post_meta( get_the_ID(), '_tsa_course_{field}', true )`, check if it is a non-empty string with a simple string-length check, and render the section only when the check passes. An empty string, `'0'`, or a value that trims to empty all count as absent. No "TBD", "N/A", or placeholder text is ever inserted by the template.

#### Meta Value Retrieval Strategy

All nine meta values are retrieved in a single batch near the top of the template via nine `get_post_meta()` calls. Because `update_post_meta_cache` is true for the archive query and WordPress always warms the meta cache for single posts on singular views, these calls do not produce additional database queries.

#### SEO Head Output

Two hooks are added in `functions.php` (not in the template file itself) under the `tsa_enqueue_assets` function's vicinity:

**Document title:** A callback hooked to `document_title_parts` checks `is_singular('tsa_course')`. When true, it reads `_tsa_seo_title` from post meta, falls back to `get_the_title()` if empty, and replaces the `title` key in the parts array. The value is escaped with `esc_html()` before the filter returns.

**Meta description:** A callback hooked to `wp_head` checks `is_singular('tsa_course')`. When true, it reads `_tsa_seo_description` from post meta, falls back to `get_the_excerpt()` if empty, and outputs a single `<meta name="description" content="…">` tag with the value escaped with `esc_attr()`. To prevent duplication if an SEO plugin is later activated, the hook fires at priority 1 and is guarded by checking that no meta-description tag has already been added to the head output via `has_action` on the standard SEO plugin hooks — or, more practically, by using a theme option or constant that can be toggled off when a full SEO plugin is confirmed.

Both hooks are registered in `functions.php` and are wrapped so they only run when the `tsa_core` plugin is active (confirmed by checking `post_type_exists('tsa_course')`).

#### Share Actions Approach

All four share controls are rendered as an `<ul>` with class `tsa-share-actions` inside a `<section>` with an `aria-label` of "Share this course".

| Control | Element | URL construction (PHP) | Notes |
|---|---|---|---|
| WhatsApp | `<a>` | `'https://wa.me/?text=' . rawurlencode( get_the_title() . ' ' . get_permalink() )` | `esc_url()` on the full href |
| Facebook | `<a>` | `'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() )` | `esc_url()` on the full href |
| LinkedIn | `<a>` | `'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( get_permalink() )` | `esc_url()` on the full href |
| Copy Link | `<button>` | The canonical URL is passed to JavaScript via a `data-url` attribute: `esc_attr( get_permalink() )` | JavaScript reads `dataset.url`, writes to clipboard, updates button text |

All three external links carry `target="_blank" rel="noopener noreferrer"`. Each `<a>` and the `<button>` carry a visible text label. When an icon is used alongside the label, the icon carries `aria-hidden="true"`.

For the Copy Link button, the success confirmation is handled by a small inline script or the existing `main.js`. The button's visible text changes from "Copy link" to "Copied!" for 1 500 ms, then reverts. A sibling `<span class="screen-reader-text" aria-live="polite">` is updated with the same message so screen readers announce the state change without the button text being re-read by ARIA live if `aria-label` is also updated. The design uses the `aria-live` sibling approach rather than modifying `aria-label`, because updating `aria-label` dynamically can be inconsistent across screen readers.

#### Related Courses

The related-courses section is rendered only when `_tsa_related_courses` holds at least one ID that resolves to a published `tsa_course` post. The logic:

1. Retrieve `_tsa_related_courses` as an array: `get_post_meta( get_the_ID(), '_tsa_related_courses', true )`. If the meta value is a comma-separated string (which Document 10 allows as an alternative storage format for the relationship field), `wp_parse_id_list()` normalises it to an array of integers.
2. Remove the current post's ID from the array using `array_diff`.
3. If the array is empty after filtering, skip the section entirely.
4. Otherwise, run a `WP_Query` with `post_type => 'tsa_course'`, `post_status => 'publish'`, `post__in => array_map('absint', $related_ids)`, `posts_per_page => 3`, `orderby => 'post__in'`.
5. If `have_posts()` is false (all stored IDs were drafts or deleted), skip the section entirely.
6. Loop using `get_template_part('template-parts/course/course-card')` with `set_query_var('course_post', $post)` inside the loop. Call `wp_reset_postdata()` after.

---

### course-card.php — Course Card Component

#### Component Structure

The course card is a self-contained block of markup. It is used in two contexts: inside the archive loop (where the global `$post` is already set) and in the related-courses section (where the post is passed explicitly via `get_query_var('course_post')`).

At the top of the template part, the component reads the post object: it checks whether a `course_post` query variable is set; if so it calls `setup_postdata( $post )` on it; otherwise it uses the global `$post`. This ensures the card renders correctly in both contexts without duplicating markup.

The rendered structure, in DOM order:

1. **Card wrapper:** `<article class="tsa-card tsa-course-card">` — the `tsa-card` base class applies shared border-radius, shadow, and background from `components.css`; `tsa-course-card` adds course-specific overrides in `courses.css`.

2. **Image container:** `<div class="tsa-course-card__image">` — always present to maintain a consistent card height. When a featured image exists, renders `get_the_post_thumbnail( $post_id, 'tsa-course-card' )`. When no image exists, renders an inline SVG placeholder with `aria-hidden="true"` and `alt=""` on any fallback `<img>`. The placeholder SVG uses brand tokens in its fill color. The image size `tsa-course-card` is added via `add_image_size()` in `functions.php` at the appropriate aspect ratio (see CSS section for the aspect ratio decision).

3. **Card body:** `<div class="tsa-course-card__body">` — a flex column so the action link can be pushed to the bottom.

4. **Title:** `<h3 class="tsa-course-card__title">` containing an `<a>` element. The `href` is `esc_url( get_permalink( $post_id ) )`. The `aria-label` is constructed as `esc_attr( sprintf( __( 'View %s', 'tsa-theme' ), get_the_title( $post_id ) ) )`. The visible text of the link is `esc_html( get_the_title( $post_id ) )`. Using `aria-label` on the link overrides the accessible name so screen readers announce "View [course title]" rather than just the title text, making each link unambiguous when multiple cards exist on the page.

5. **Excerpt:** `<p class="tsa-course-card__excerpt">` containing `tsa_get_excerpt( 160 )`. Because `tsa_get_excerpt()` already applies `esc_html()` internally, the return value is echoed without additional escaping.

6. **Action:** `<a class="tsa-btn tsa-btn--secondary tsa-course-card__action" href="…">` — the same `esc_url( get_permalink( $post_id ) )` as the title link. The visible label is "View Course", output with `esc_html_e()`. This is a distinct `<a>` element separate from the title link, satisfying the requirement that the card must not be a single undifferentiated link.

The card wrapper `<article>` does not itself carry an `href`. The title link and the action link are both independently focusable. Screen-reader users encounter two separate links, both with unambiguous labels because the title link uses `aria-label="View [title]"` and the action link uses a visible "View Course" label that is sufficiently distinct in the context of an article element.

#### Image Fallback Approach

The image container is always rendered at a consistent height using a CSS aspect-ratio. When a featured image is absent, a simple inline SVG placeholder fills the container. The SVG uses a neutral warm-gray fill with no informative content (`aria-hidden="true"`). No external image file is required for the placeholder, avoiding any asset-not-found HTTP error. No `<img>` element with an empty or missing `src` is ever output.

The registered image size `tsa-course-card` is defined in `functions.php` as a soft crop at the aspect ratio decided in the CSS section.

#### Accessible Name Approach

The `aria-label` on the title link is the primary mechanism for making each card's main link unambiguous. The pattern `"View [Course Title]"` provides a consistent, translatable structure. The "View Course" action link does not need an `aria-label` because, in the context of the surrounding `<article>` element (which is announced by screen readers with the article title), the link text "View Course" is sufficiently specific. If the browser or screen reader does not announce the article context, the title link above the action link provides enough surrounding context. This two-link approach is preferable to wrapping the entire card in a single link, which would trap screen-reader users and create an overlong accessible name.

---

### course-enquiry-cta.php — Enquiry CTA Component

#### Structure

The component renders a visually distinct block that invites the visitor to enquire about the current course. It is designed to be called from `single-tsa_course.php` via `get_template_part('template-parts/course/course-enquiry-cta')`.

The block structure:

- Outer wrapper: `<section class="tsa-enquiry-cta" aria-label="…">` — the aria-label is "Enquire about this course", output via `esc_attr_e()`.
- Inner container: `<div class="tsa-container tsa-enquiry-cta__inner">`.
- Heading: `<h2 class="tsa-enquiry-cta__heading">` with the translatable text "Interested in this course?".
- Supporting text: `<p class="tsa-enquiry-cta__text">` with a brief invitation to contact the institute. No employment guarantees or outcome claims are included in this string.
- Primary action: `<a class="tsa-btn tsa-btn--primary tsa-enquiry-cta__btn" href="…">` — a styled link that visually matches the primary button variant (teal background, contrasting label text).

#### How Course Context Is Passed to /contact/

The CTA link URL is constructed at render time from the server-side post context:

```
add_query_arg( 'course', absint( get_the_ID() ), home_url('/contact/') )
```

The full result is escaped with `esc_url()` before output. The `course` parameter value is always `absint( get_the_ID() )` — the integer post ID of the current `tsa_course` post. No user-supplied input contributes to this URL.

A guard check runs before constructing the URL: `get_the_ID()` must return a non-zero integer and `get_post_type()` must equal `'tsa_course'`. When either check fails (for example, when the template part is called outside a course post context), the action link is omitted and a plain contact link to `home_url('/contact/')` without the query parameter is rendered instead. This prevents a malformed or misleading enquiry URL being generated in edge-case render contexts.

#### Button Variant

The action link uses the CSS class `tsa-btn tsa-btn--primary`. The `tsa-btn` and `tsa-btn--primary` classes are defined in `components.css` (a `tsa-theme-global` deliverable). The `tsa-btn--primary` variant uses `--tsa-color-teal` as the background and a confirmed-high-contrast white label. The `courses.css` does not redefine this button variant; it only positions the CTA block and its inner layout.

---

## Data Models

### Post Meta Read by Course Templates

All meta values are read-only within the theme. Registration and write paths are owned by `tsa-core`.

| Meta key | Used in | Value type | Escaping applied |
|---|---|---|---|
| `_tsa_course_audience` | `single-tsa_course.php` | String (may contain basic HTML) | `wp_kses_post()` |
| `_tsa_course_eligibility` | `single-tsa_course.php` | String (may contain basic HTML) | `wp_kses_post()` |
| `_tsa_course_prerequisites` | `single-tsa_course.php` | String (may contain basic HTML) | `wp_kses_post()` |
| `_tsa_course_modules` | `single-tsa_course.php` | String (may contain basic HTML) | `wp_kses_post()` |
| `_tsa_course_duration` | `single-tsa_course.php` | Plain string | `esc_html()` |
| `_tsa_course_schedule` | `single-tsa_course.php` | Plain string | `esc_html()` |
| `_tsa_course_delivery_mode` | `single-tsa_course.php` | Plain string | `esc_html()` |
| `_tsa_course_location` | `single-tsa_course.php` | Plain string | `esc_html()` |
| `_tsa_course_certificate` | `single-tsa_course.php` | String (may contain basic HTML) | `wp_kses_post()` |
| `_tsa_seo_title` | `functions.php` SEO hook | Plain string | `esc_html()` |
| `_tsa_seo_description` | `functions.php` SEO hook | Plain string | `esc_attr()` |
| `_tsa_related_courses` | `single-tsa_course.php` | Serialized array or CSV of post IDs | `wp_parse_id_list()` then `absint()` per ID |

### Image Size Registration

One custom image size is registered in `functions.php`:

| Handle | Width | Height | Crop | Used in |
|---|---|---|---|---|
| `tsa-course-card` | 600 | 338 | Soft crop (true) | Course card featured image (16:9 ratio) |

A 16:9 aspect ratio is chosen because it is the most common ratio for educational and promotional photography and matches the CSS aspect-ratio applied to the image container in `courses.css`. Soft crop means WordPress scales the image to fit within the specified dimensions rather than hard-cropping, preserving subject matter when images vary in proportion.

---

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Archive card count matches query result count

*For any* non-empty set of published `tsa_course` posts returned by the archive `WP_Query`, the number of `.tsa-course-card` elements rendered in the archive page equals the number of posts in the query result.

**Validates: Requirements 1.5**

### Property 2: Empty archive renders no course cards

*For any* state where the archive `WP_Query` returns zero posts, the rendered archive page contains zero `.tsa-course-card` elements and contains exactly one `.tsa-courses-empty-state` element.

**Validates: Requirements 1.6, 2.1, 2.2, 2.3, 2.4, 2.5**

### Property 3: Course card title link href equals get_permalink()

*For any* `tsa_course` post, the `href` attribute of the title link inside the rendered course card equals `esc_url( get_permalink( $post->ID ) )`.

**Validates: Requirements 3.5, 3.8**

### Property 4: Course card title link aria-label contains the course title

*For any* `tsa_course` post with any title string (including strings containing special characters), the `aria-label` attribute of the card title link contains the escaped course title text.

**Validates: Requirements 3.6**

### Property 5: tsa_get_excerpt never exceeds the character limit

*For any* string passed as the excerpt source, the string returned by `tsa_get_excerpt( 160 )` has a character length of at most 160 characters (measured by `mb_strlen`).

**Validates: Requirements 3.7**

### Property 6: Conditional meta sections appear if and only if the meta value is non-empty

*For any* `tsa_course` post and *for any* of the nine optional meta keys, the corresponding HTML section is present in the rendered `single-tsa_course.php` output if and only if `get_post_meta( $post_id, $meta_key, true )` returns a non-empty string after trimming.

**Validates: Requirements 6.5, 6.6, 6.7, 6.8, 6.9, 6.10, 6.11, 6.12, 6.13, 6.14**

### Property 7: Course detail section DOM order matches the specified render sequence

*For any* `tsa_course` post with all meta fields populated, the DOM order of the rendered content sections on `single-tsa_course.php` follows the sequence: title/summary → description → modules → audience → eligibility → prerequisites → duration → schedule → delivery mode → location → certificate → enquiry CTA → share actions → related courses.

**Validates: Requirements 6.1**

### Property 8: Enquiry CTA URL always encodes the current post's integer ID

*For any* `tsa_course` post whose `get_the_ID()` returns a positive non-zero integer, the `href` attribute of the enquiry CTA button equals `esc_url( add_query_arg( 'course', absint( get_the_ID() ), home_url('/contact/') ) )`.

**Validates: Requirements 8.3, 18.1, 18.2**

### Property 9: Archive and related-courses queries never surface non-published posts

*For any* set of `tsa_course` posts that includes at least one draft, pending, private, or scheduled post alongside published posts, neither the archive listing nor the related-courses section on the detail page includes a card for the non-published post.

**Validates: Requirements 1.4, 10.2, 17.1, 17.4**

### Property 10: Related courses section never includes the current course

*For any* `tsa_course` detail page where the `_tsa_related_courses` meta value contains the current post's own ID, the rendered related-courses section does not include a card for the current post.

**Validates: Requirements 10.5**

### Property 11: Dynamic output never contains unescaped HTML special characters

*For any* `tsa_course` post whose title, excerpt, or plain-string meta fields contain the characters `<`, `>`, `"`, `&`, or `'`, the rendered HTML output for those fields contains only their HTML entity equivalents (`&lt;`, `&gt;`, `&quot;`, `&amp;`, `&#039;`) and never the raw character.

**Validates: Requirements 16.1, 16.2, 16.3, 16.4, 16.8**

### Property 12: courses.css is enqueued on course pages and not on other pages

*For any* WordPress page request, the `tsa-theme-courses` stylesheet handle is present in the enqueued styles if and only if `is_post_type_archive('tsa_course')` or `is_singular('tsa_course')` evaluates to true for that request.

**Validates: Requirements 12.3**

---

## Error Handling

### Template-Level Error Cases

| Scenario | Handling approach |
|---|---|
| `get_the_ID()` returns 0 or false inside `course-enquiry-cta.php` | Omit the `?course=` parameter; link goes to `/contact/` without a course context |
| `get_post_type()` inside CTA is not `tsa_course` | Same as above — omit the query parameter |
| `_tsa_related_courses` contains IDs with no published matches | Section is omitted entirely; no heading or empty container is rendered |
| `_tsa_related_courses` contains the current post's own ID | Filtered out by `array_diff` before the query |
| Featured image not set on a course post | SVG placeholder rendered; no broken `<img>` element |
| `tsa-course-card` image size not generated yet | WordPress falls back to the full image; CSS aspect-ratio constrains the layout |
| Non-existent course slug requested | WordPress 404 handling; `single-tsa_course.php` is not invoked for 404s |
| Draft course URL accessed while logged out | WordPress core returns 404 or redirect; the template adds no bypass logic |
| Clipboard API unavailable in Copy Link button JS | JavaScript fallback: `document.execCommand('copy')` on a temporary textarea; if both fail, the button shows an error state ("Unable to copy — please copy the URL manually") |

### CSS Defensive Rules

The `courses.css` applies `overflow: hidden` to the image container, `word-break: break-word` to course titles and excerpt text, and `min-width: 0` on flex children to prevent content from escaping grid cells at any viewport width.

---

## Testing Strategy

This feature uses a dual testing approach: example-based unit/integration checks for specific scenarios, and property-based tests for the universally quantified properties identified in the Correctness Properties section.

### Property-Based Testing Applicability

This feature is primarily server-rendered PHP with one JavaScript behavior (Copy Link). The PHP template logic — query argument construction, conditional section rendering, meta-value conditional display, URL construction, excerpt truncation — is well-suited to property-based testing because:

- Functions like `tsa_get_excerpt()` are pure functions with clear input/output behavior.
- The conditional render logic (meta value present/absent → section shown/hidden) is universally quantified over arbitrary meta values.
- The URL construction for the enquiry CTA and share links has a definite invariant across all valid post IDs and title strings.

The CSS grid layout, visual hover states, and browser-API behaviors (Clipboard API) are not suitable for property-based testing. Those are covered by manual responsive and browser compatibility testing.

**Chosen library:** WP_Mock + PHPUnit for unit-level property simulation; Pest PHP for expressive test structure. Property generation uses a simple data-provider approach (Pest datasets) rather than a full PBT library, because the input space (WordPress post objects, meta values, ID integers) does not benefit from the shrinking strategies of Hypothesis-style libraries. The dataset approach achieves the "for any input" goal by generating a wide range of representative values including boundary cases and adversarial strings.

### Unit and Integration Tests

| Test area | Method | Maps to |
|---|---|---|
| `tsa_get_excerpt()` character limit | PHPUnit unit test with dataset of short, exact, long, and multibyte strings | Property 5 |
| Enquiry CTA URL construction | PHPUnit unit with WP_Mock; dataset of valid post IDs, ID 0, non-tsa_course types | Property 8 |
| Conditional meta section rendering | Integration test using a test WordPress install with seeded meta; check rendered HTML | Property 6 |
| Archive card count | Integration test with 0, 1, 5, and `posts_per_page + 1` courses; assert card count | Properties 1 and 2 |
| Draft post exclusion | Integration test: seed one draft and one published course; assert only published card appears | Property 9 |
| Related courses self-exclusion | Integration test: include current post ID in `_tsa_related_courses`; assert it is absent | Property 10 |
| Output escaping (XSS) | Integration test: course title containing `<script>alert(1)</script>`; assert rendered title contains `&lt;script&gt;` | Property 11 |
| Enqueue condition | Integration test using `do_action('wp_enqueue_scripts')` on mocked is_singular / is_post_type_archive states | Property 12 |
| Section DOM order | Integration test with all meta fields populated; assert section order via DOM traversal | Property 7 |
| Card title link href | Integration test; seed course with known permalink; assert card anchor href | Property 3 |
| Card aria-label | Integration test; seed course with title containing special chars; assert aria-label | Property 4 |

### Manual and Acceptance Tests

The following TSA-FUN tests from Document 11 map to this feature:

| TSA ID | Test | Manual check |
|---|---|---|
| TSA-FUN-017 | Open course listing | Published courses appear as cards at `/courses/` |
| TSA-FUN-018 | Open a course detail page | Correct course information and CTA displayed |
| TSA-FUN-019 | Course with optional fields empty | Page remains usable; no empty section headings or placeholders |
| TSA-FUN-020 | Draft course URL while logged out | WordPress 404; no draft content visible |
| TSA-FUN-021 | Update a course in CMS | Public page reflects the update |
| TSA-FUN-022 | Unpublish a course | Course removed from listing; detail URL returns 404 or appropriate status |
| TSA-FUN-023 | Course listing with multiple records | Pagination renders correctly; cards, ordering, and layout work |
| TSA-FUN-024 | Submit enquiry from course page | Contact form receives `?course={ID}` parameter |
| TSA-FUN-025 | Course taxonomy/filter controls | Not applicable in Release 1; filters are out of scope |

Additional manual checks specific to this feature:

| Check | Viewports / tools |
|---|---|
| Grid layout: 1 column → 2 columns → 3 columns | 320 px, 768 px, 992 px |
| No horizontal overflow | 320 px, 375 px, 768 px; Chrome DevTools overflow inspector |
| Course title link `--tsa-color-teal` colour and hover contrast | Chrome DevTools contrast checker |
| Keyboard navigation through card grid | Tab key; assert each card's title link and action link receive focus in order |
| Screen-reader card announcement | NVDA/Windows (Chrome) spot check; assert "View [title]" is announced for title link |
| Share actions: correct URLs in href | Inspect href values; assert rawurlencode of permalink is present |
| Copy Link button: clipboard write and label change | Browser with Clipboard API; test fallback in a sandboxed iframe |
| `prefers-reduced-motion`: card hover transition removed | Chrome DevTools emulation; assert transition-duration is 0 |
| CTA button contrast (teal background + white text) | Colour contrast analyser; must meet WCAG AA 4.5:1 for normal text |
| SEO title and meta description in `<head>` | Inspect page source for `<title>` and `<meta name="description">` |
| Breadcrumb trail: Home → Courses → [Title] | Inspect rendered breadcrumb |

---

## BEM Class Names

BEM convention used throughout: Block is `tsa-{component}`, elements use `__`, modifiers use `--`.

### archive-tsa_course.php

| Class | Type | Description |
|---|---|---|
| `tsa-courses-archive` | Block | Wraps the entire archive page main content |
| `tsa-courses-archive__header` | Element | Contains the page title h1 |
| `tsa-courses-archive__grid` | Element | The CSS Grid wrapper for all course cards (also carries `tsa-courses-grid` per Requirement 4.1) |
| `tsa-courses-empty-state` | Block | Fallback content when no courses are published |
| `tsa-courses-empty-state__heading` | Element | The h2 within the empty state |
| `tsa-courses-empty-state__text` | Element | The explanatory paragraph |
| `tsa-courses-empty-state__link` | Element | The contact link |

### course-card.php

| Class | Type | Description |
|---|---|---|
| `tsa-card` | Base block (from `components.css`) | Shared border-radius, shadow, background |
| `tsa-course-card` | Extending block (in `courses.css`) | Course-specific card overrides |
| `tsa-course-card__image` | Element | Image or placeholder container; fixed aspect-ratio box |
| `tsa-course-card__image--placeholder` | Modifier | Applied when no featured image exists |
| `tsa-course-card__body` | Element | Flex column containing title, excerpt, action |
| `tsa-course-card__title` | Element | h3 element |
| `tsa-course-card__title-link` | Element | The anchor inside the h3 |
| `tsa-course-card__excerpt` | Element | Excerpt paragraph |
| `tsa-course-card__action` | Element | "View Course" link (also carries `tsa-btn tsa-btn--secondary`) |

### single-tsa_course.php

| Class | Type | Description |
|---|---|---|
| `tsa-course-detail` | Block | Wraps the entire detail page main content |
| `tsa-course-detail__hero` | Element | Contains h1 and excerpt |
| `tsa-course-detail__title` | Element | The h1 element |
| `tsa-course-detail__summary` | Element | Excerpt paragraph below h1 |
| `tsa-course-content` | Block | Wraps `the_content()` output |
| `tsa-course-meta` | Block | Wraps all conditional meta sections |
| `tsa-course-meta__section` | Element | Each individual conditional section |
| `tsa-course-meta__label` | Element | Section heading (h2) |
| `tsa-course-meta__value` | Element | Section content |
| `tsa-related-courses` | Block | Related courses section |
| `tsa-related-courses__heading` | Element | "Related courses" h2 |
| `tsa-related-courses__grid` | Element | Grid wrapper for related course cards |
| `tsa-share-actions` | Block | Share actions section |
| `tsa-share-actions__list` | Element | ul containing share controls |
| `tsa-share-actions__item` | Element | Individual li for each control |
| `tsa-share-actions__link` | Element | External share anchor elements |
| `tsa-share-actions__copy-btn` | Element | Copy Link button |
| `tsa-share-actions__feedback` | Element | aria-live span for Copy Link confirmation |

### course-enquiry-cta.php

| Class | Type | Description |
|---|---|---|
| `tsa-enquiry-cta` | Block | Outer section wrapper |
| `tsa-enquiry-cta__inner` | Element | Inner container (also carries `tsa-container`) |
| `tsa-enquiry-cta__heading` | Element | h2 heading |
| `tsa-enquiry-cta__text` | Element | Supporting paragraph |
| `tsa-enquiry-cta__btn` | Element | Action link (also carries `tsa-btn tsa-btn--primary`) |

---

## courses.css — Stylesheet Design

### File Sections

The stylesheet is organized into the following sections in source order:

**1. File header comment** — handle, dependency, feature name, version.

**2. Course archive layout** — styles for `.tsa-courses-archive` and `.tsa-courses-archive__header`. Section padding uses `--tsa-space-12` on desktop, `--tsa-space-8` on mobile.

**3. Course grid** — styles for `.tsa-courses-grid`. Mobile-first:
- Base (all widths): `display: grid; grid-template-columns: 1fr; gap: var(--tsa-space-6);`
- `@media (min-width: 768px)`: `grid-template-columns: repeat(2, 1fr); gap: var(--tsa-space-8);`
- `@media (min-width: 992px)`: `grid-template-columns: repeat(3, 1fr);`

The breakpoints 768 px and 992 px correspond to `--tsa-breakpoint-md` and `--tsa-breakpoint-lg` as defined in Design System Section 6.2 (tokens `breakpoint-md` and `breakpoint-lg`). Because CSS custom properties cannot be used inside media query conditions in standard CSS, the pixel values are written as literals in the media query but commented to identify their token source.

**4. Empty state** — styles for `.tsa-courses-empty-state`. Centered text, `--tsa-space-12` vertical padding, uses `--tsa-color-cream` as background.

**5. Course card — base** — styles for `.tsa-course-card`. Extends `.tsa-card` with:
- `display: flex; flex-direction: column` on the article.
- Image container: `aspect-ratio: 16 / 9; overflow: hidden; background: var(--tsa-color-gray-200);`
- Body: `flex: 1; display: flex; flex-direction: column; padding: var(--tsa-space-6);`
- Action: `margin-top: auto;` to push it to the card bottom regardless of excerpt length.

**6. Course card — interactive states** — hover on `.tsa-course-card`:
- `box-shadow: var(--tsa-shadow-md);`
- `transform: translateY(-2px);`
- `transition: box-shadow var(--tsa-transition-base), transform var(--tsa-transition-base);`

Title link: `color: var(--tsa-color-teal);` with hover shifting to a darkened teal produced by `color-mix(in srgb, var(--tsa-color-teal) 80%, black 20%)` (or a fixed value derived from the token during implementation; exact value must pass 4.5:1 contrast against white). The hover state also adds `text-decoration: none` so colour change is not the sole indicator — it is paired with the removal of underline (the inverse transition).

**7. Course card — reduced motion** — `@media (prefers-reduced-motion: reduce)`: removes the `transform` and sets `transition-duration: 0.01ms` on `.tsa-course-card`.

**8. Course detail layout** — `.tsa-course-detail`. On desktop, the main prose column is constrained to `max-width: 72ch` centered within the content area. Sections spaced with `margin-block-start: var(--tsa-space-10)` between adjacent `.tsa-course-meta__section` elements.

**9. Course detail typography** — `.tsa-course-detail__title`: `font-size: var(--tsa-text-3xl); font-weight: var(--tsa-font-weight-bold)` at mobile; `@media (min-width: 992px): font-size: var(--tsa-text-4xl)`.

**10. Enquiry CTA** — `.tsa-enquiry-cta`: `background: var(--tsa-color-cream); border-radius: var(--tsa-radius-lg); padding: var(--tsa-space-10) var(--tsa-space-6)`. On tablet and above, inner layout switches to a flex row to place heading/text on the left and button on the right.

**11. Share actions** — `.tsa-share-actions__list`: `display: flex; flex-wrap: wrap; gap: var(--tsa-space-3)`. Each control has a `min-height: 44px; min-width: 44px; padding: var(--tsa-space-3) var(--tsa-space-4)` to meet the 44 × 44 CSS px touch target requirement.

**12. Text overflow protection** — `word-break: break-word; overflow-wrap: break-word` applied to `.tsa-course-card__title`, `.tsa-course-card__excerpt`, `.tsa-course-detail__title`, `.tsa-course-content`.

**13. Related courses section** — `.tsa-related-courses__grid` mirrors the archive grid but with a fixed maximum of three columns (`grid-template-columns: repeat(auto-fill, minmax(260px, 1fr))`).

### Enqueue Strategy

The enqueue declaration is added to `tsa_enqueue_assets()` in `functions.php`:

```
// Conditional: course pages only
if ( is_post_type_archive('tsa_course') || is_singular('tsa_course') ) {
    wp_enqueue_style(
        'tsa-theme-courses',
        TSA_THEME_URL . '/assets/css/pages/courses.css',
        array( 'tsa-theme-components' ),
        TSA_THEME_VERSION
    );
}
```

The `tsa-theme-components` dependency handle must be registered (but not necessarily enqueued on every page) by the global assets function before this conditional enqueue. The courses stylesheet is therefore loaded only on the two course template types, keeping non-course page load unaffected.

---

## WordPress Hooks and Functions

### Hooks Added by This Feature

| Hook | Type | Priority | Callback | Location | Purpose |
|---|---|---|---|---|---|
| `wp_enqueue_scripts` | Action | 10 | `tsa_enqueue_assets` (modified) | `functions.php` | Conditionally enqueue `courses.css` and register `tsa-course-card` image size |
| `document_title_parts` | Filter | 10 | `tsa_course_document_title` | `functions.php` | Prepend SEO title for `tsa_course` singular views |
| `wp_head` | Action | 1 | `tsa_course_meta_description` | `functions.php` | Output `<meta name="description">` for `tsa_course` singular views |
| `after_setup_theme` | Action | 10 | `tsa_theme_setup` (modified) | `functions.php` | Register `tsa-course-card` image size via `add_image_size()` |

### WordPress Functions Used

| Function | Used in | Purpose |
|---|---|---|
| `WP_Query` | `archive-tsa_course.php`, `single-tsa_course.php` | Custom course queries |
| `wp_reset_postdata()` | After every custom loop | Restore global `$post` |
| `get_template_part()` | Both templates | Include course card, CTA, breadcrumb, pagination |
| `set_query_var()` / `get_query_var()` | Archive + card, detail + related-cards | Pass context between templates |
| `get_post_meta()` | `single-tsa_course.php` | Retrieve all nine course meta fields plus SEO fields |
| `get_the_title()` | Card, detail, SEO hook | Course title |
| `get_the_excerpt()` | Detail, SEO hook | Course summary |
| `the_content()` | `single-tsa_course.php` | Full description with WP content filters |
| `get_permalink()` | Card, detail, share actions | Canonical course URL |
| `get_the_post_thumbnail()` | Card | Featured image |
| `has_post_thumbnail()` | Card | Conditional image rendering |
| `get_the_ID()` | CTA, detail | Current post ID |
| `get_post_type()` | CTA guard | Confirm post type before constructing URL |
| `add_query_arg()` | CTA | Append `?course=` parameter |
| `home_url()` | CTA, empty state | Construct internal URLs |
| `wp_parse_id_list()` | Detail (related courses) | Normalize related-course IDs |
| `array_diff()` | Detail (related courses) | Exclude current post from related list |
| `esc_html()` | Throughout | Escape plain-text output |
| `esc_url()` | Throughout | Escape URLs |
| `esc_attr()` | Throughout | Escape attribute values |
| `wp_kses_post()` | Detail meta sections | Allow safe HTML in meta-field output |
| `rawurlencode()` | Share actions | Encode URL components for share links |
| `absint()` | CTA, related query | Sanitize integer post IDs |
| `esc_html_e()` / `esc_html__()` | Hardcoded strings | Translatable escaped string output |
| `esc_attr_e()` | CTA aria-label | Translatable escaped attribute output |
| `get_query_var('paged')` | Archive | Current page number for pagination |
| `is_post_type_archive()` | Enqueue guard | Detect course archive page |
| `is_singular()` | Enqueue guard, SEO hooks | Detect course detail page |
| `add_image_size()` | `functions.php` | Register `tsa-course-card` image size |
| `setup_postdata()` | Card (passed post context) | Set global post for `get_the_title()`, `get_permalink()`, etc. |
| `wp_add_inline_script()` | (Optional) `functions.php` | Pass canonical URL to Copy Link JS without inline PHP in script context |
