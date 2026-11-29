# Design Document — TSA Theme: Career & Updates Section

## Overview

This document describes the technical design for the Career & Updates section of the `tsa-theme` custom WordPress theme. The section is a read-only information publishing module; it is not a job marketplace or application platform.

The design builds directly on the existing theme foundation: the global header, footer, mobile drawer, design tokens in `style.css`, and helper functions in `inc/template-functions.php` and `inc/template-tags.php` are already in place. This feature adds 16 new files on top of that foundation — nine PHP template files and three shared PHP template parts, one CSS file, one JavaScript file, one PHP hook/registration file, and one PHP helper file.

The five custom post types (`tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`) and their meta keys are already registered in the `tsa-core` plugin as defined in Document 10. This design relies on those registrations and does not alter them.

**Approved source documents:** BRD v1.0, PRD v1.3, SRS v1.3, Sitemap v1.3, User Flows v1.0, Content Specification v1.0 §5, UI/UX Specification v1.1 §§7.5–7.7, Design System v1.0, Database & API Specification v1.0 §§5.2–5.6, Testing & Acceptance Specification v1.0 §§6.4, 7.

---

## Architecture

The Career & Updates section uses standard WordPress template hierarchy with no custom REST endpoints and no client-side data fetching. All content is rendered server-side through PHP templates.

The architectural layers are:

**Template layer** — nine PHP files in the theme root that WordPress resolves through its template hierarchy: one hub page template (`page-career-updates.php`), five archive templates (`archive-tsa_job.php` and so on), and five single-post templates (`single-tsa_job.php` and so on).

**Template-part layer** — three shared partial files in `template-parts/career-updates/` that are reused across templates: `item-card.php`, `source-attribution.php`, and `share-buttons.php`. They receive all their data through the `$args` parameter introduced in WordPress 5.5; they read nothing from global state directly.

**CSS layer** — one dedicated stylesheet `assets/css/career-updates.css` that imports design tokens from the global `style.css` via CSS custom properties and defines all Career & Updates–specific visual rules.

**JavaScript layer** — one dedicated script `assets/js/career-updates.js` that handles the Copy Link clipboard interaction and the `aria-live` confirmation region in the Share Buttons part. It is enqueued selectively only on Career & Updates pages.

**Helper/hook layer** — `inc/career-updates.php` registers the selective asset enqueue hook, defines the `tsa_get_career_updates_label()` and `tsa_format_cu_date()` helper functions, and sets the constant for posts per page. All Career & Updates–specific PHP logic outside templates lives here, following the pattern established by `inc/template-functions.php`.

The design intentionally keeps the WP_Query logic inside each archive template rather than abstracting it into a function, so each template is independently readable and directly auditable against the requirements.

### Mermaid: Template Hierarchy

```mermaid
flowchart TD
    A[WordPress request] --> B{Route}
    B -->|/career-updates/| C[page-career-updates.php\nHub page]
    B -->|/career-updates/jobs/| D[archive-tsa_job.php]
    B -->|/career-updates/opportunities/| E[archive-tsa_opportunity.php]
    B -->|/career-updates/news/| F[archive-tsa_news.php]
    B -->|/career-updates/articles/| G[archive-tsa_article.php]
    B -->|/career-updates/announcements/| H[archive-tsa_announcement.php]
    B -->|/career-updates/jobs/{slug}/| I[single-tsa_job.php]
    B -->|/career-updates/opportunities/{slug}/| J[single-tsa_opportunity.php]
    B -->|/career-updates/news/{slug}/| K[single-tsa_news.php]
    B -->|/career-updates/articles/{slug}/| L[single-tsa_article.php]
    B -->|/career-updates/announcements/{slug}/| M[single-tsa_announcement.php]

    C & D & E & F & G & H & I & J & K & L & M --> N[template-parts/global/header.php]
    C & D & E & F & G & H & I & J & K & L & M --> O[template-parts/global/footer.php]

    D & E & F & G & H --> P[template-parts/career-updates/item-card.php]
    C --> P

    I & J & K & L & M --> Q[template-parts/career-updates/share-buttons.php]
    I & J & K --> R[template-parts/career-updates/source-attribution.php]
```

---

## Components and Interfaces

### File Map — All 16 New Files

| # | Path (relative to theme root) | Type | Purpose |
|---|---|---|---|
| 1 | `page-career-updates.php` | PHP template | Hub page rendered at `/career-updates/` |
| 2 | `archive-tsa_job.php` | PHP template | Listing page at `/career-updates/jobs/` |
| 3 | `archive-tsa_opportunity.php` | PHP template | Listing page at `/career-updates/opportunities/` |
| 4 | `archive-tsa_news.php` | PHP template | Listing page at `/career-updates/news/` |
| 5 | `archive-tsa_article.php` | PHP template | Listing page at `/career-updates/articles/` |
| 6 | `archive-tsa_announcement.php` | PHP template | Listing page at `/career-updates/announcements/` |
| 7 | `single-tsa_job.php` | PHP template | Detail page at `/career-updates/jobs/{slug}/` |
| 8 | `single-tsa_opportunity.php` | PHP template | Detail page at `/career-updates/opportunities/{slug}/` |
| 9 | `single-tsa_news.php` | PHP template | Detail page at `/career-updates/news/{slug}/` |
| 10 | `single-tsa_article.php` | PHP template | Detail page at `/career-updates/articles/{slug}/` |
| 11 | `single-tsa_announcement.php` | PHP template | Detail page at `/career-updates/announcements/{slug}/` |
| 12 | `template-parts/career-updates/item-card.php` | PHP template part | Shared listing card; used by hub and all five archives |
| 13 | `template-parts/career-updates/source-attribution.php` | PHP template part | Renders external source name and URL |
| 14 | `template-parts/career-updates/share-buttons.php` | PHP template part | Renders WhatsApp, Facebook, LinkedIn, Copy Link actions |
| 15 | `assets/css/career-updates.css` | CSS | All Career & Updates–specific visual styles |
| 16 | `assets/js/career-updates.js` | JavaScript | Copy Link clipboard handler and aria-live region |

One additional PHP file is modified (not new): `inc/career-updates.php` is created as the hook and helper file, then `require_once`'d from `functions.php`.

---

### Hub Page (`page-career-updates.php`)

The hub page is a custom page template. The WordPress page at `/career-updates/` must be assigned this template in the CMS. The template does not use the default WordPress loop; it drives five independent mini-queries directly.

**Section render order:**

| Order | Section | Description |
|---|---|---|
| 1 | Header | `tsa_header()` — global header |
| 2 | Breadcrumb | Global breadcrumb part: Home → Career & Updates |
| 3 | Page hero | `<h1>` with the page title, short intro paragraph from `post_content` |
| 4 | Category nav | Five links in an ordered list, one per category, pointing to their archive URLs |
| 5 | Jobs preview | Mini-query for recent active jobs; Item_Card loop or empty state |
| 6 | Opportunities preview | Mini-query for recent active opportunities; Item_Card loop or empty state |
| 7 | News preview | Mini-query for recent news; Item_Card loop or empty state |
| 8 | Articles preview | Mini-query for recent articles; Item_Card loop or empty state |
| 9 | Announcements preview | Mini-query for recent announcements; Item_Card loop or empty state |
| 10 | Footer | `tsa_footer()` — global footer |

**Five mini-queries approach:** Each category section runs its own `WP_Query` instance. Post type, `posts_per_page`, `post_status`, and — for jobs and opportunities only — the status `meta_query` are set within each query. After each section renders, `wp_reset_postdata()` is called immediately to restore the global `$post` before the next query begins. This avoids cross-contamination between sections.

Each section is wrapped in a `<section>` element with a unique `id` attribute matching the category slug, so the category nav links at the top of the page can scroll-link to the right section. Each section ends with a "View all" link pointing to the corresponding archive URL.

The page uses `is_page()` with the slug check in a template comment so it is identifiable as the hub template.

---

### Archive Templates

All five archive templates share the same structural pattern. The differences are the post type, the query configuration, and whether a status `meta_query` is applied.

**Shared WP_Query decisions:**

| Post type | `posts_per_page` | Status `meta_query` applied | Order |
|---|---|---|---|
| `tsa_job` | 10 | Yes — `_tsa_job_status = active` | Date DESC |
| `tsa_opportunity` | 10 | Yes — `_tsa_opportunity_status = active` | Date DESC |
| `tsa_news` | 10 | No | Date DESC |
| `tsa_article` | 10 | No | Date DESC |
| `tsa_announcement` | 10 | No | Date DESC |

The posts-per-page value of 10 is defined as the constant `TSA_CU_POSTS_PER_PAGE` in `inc/career-updates.php` so it can be changed in one place. All five templates reference this constant.

**Archive section render order:**

| Order | Section |
|---|---|
| 1 | Header |
| 2 | Breadcrumb: Home → Career & Updates → [Category Name] |
| 3 | `<h1>` category title and category description paragraph |
| 4 | Card loop using `get_template_part()` with `item-card`, passing each `$post` and content-type identifier through `$args` |
| 5 | Empty state message if query returns no posts |
| 6 | Global Pagination component (`the_posts_pagination()` or the global pagination part) |
| 7 | Footer |

**Pagination:** WordPress core `pre_get_posts` is not used for the archive templates because the templates run their own `WP_Query` instances rather than relying on the main query. Pagination is passed to `get_template_part( 'template-parts/global/pagination', null, [ 'query' => $query ] )` via args so the global pagination part can use the correct query object. The archive URL structure — already registered in `tsa-core` with the approved rewrite rules — means standard WordPress pagination query vars (`paged`) work without additional rewrite rules.

---

### Item Card Template Part (`template-parts/career-updates/item-card.php`)

The card receives a WP_Post object and a content-type identifier string through `$args`. It never calls `get_the_ID()` or accesses global `$post` directly — all data comes from the passed post object. The template calls `setup_postdata()` on the passed post object so WordPress core functions like `get_the_excerpt()` operate on the correct record, and calls `wp_reset_postdata()` before returning.

**Fields rendered and conditional logic:**

| Field | Source | Rendered when |
|---|---|---|
| Category label | `$args['type']` → `tsa_get_career_updates_label()` | Always |
| Title (as `<h3>` link) | `get_the_title( $post )` | Always |
| Excerpt | `get_post_field('post_excerpt', $post->ID)` with fallback to trimmed `post_content` | Always; trimmed to 160 characters with ellipsis if longer |
| Publication date | `get_the_date( 'j F Y', $post )` | Always |
| Deadline | `get_post_meta( $post->ID, '_tsa_*_deadline', true )` | Only when meta returns a non-empty string |
| Overdue indicator | Computed from deadline vs. current server date | Only when deadline is set, status is `active`, and deadline date has passed |
| Source name | `get_post_meta( $post->ID, '_tsa_*_source_name', true )` | Only when meta returns a non-empty string |
| "Read more" link | `get_permalink( $post )` | Always; `aria-label` includes item title |

The overdue indicator logic: the deadline meta value is parsed with `strtotime()`. If the parsed timestamp is less than `time()` and the item's status is `active`, an overdue indicator is rendered. The card does not replace the status badge — it supplements it with a visible text indicator.

The title is rendered as an `<h3>` when the card appears in archive listing pages (where `<h1>` is the category title and `<h2>` is the section heading). When the card appears in the hub preview sections, the page-level hierarchy means hub section headings are `<h2>` and card titles should be `<h3>`. The `$args` array accepts an optional `'heading_level'` key (defaulting to `'h3'`) so the calling template can override this if the DOM structure ever requires it.

**Empty-field rule:** Every optional field is wrapped in a PHP conditional: the entire containing element and its label are only output when the meta call returns a non-empty, non-false, non-null value. No fallback text ("N/A", "Unknown") is ever substituted.

**Accessible name on "Read more":** The link text is visually "Read more" but the `aria-label` attribute is set to "Read more about [title]" using `esc_attr()` on the interpolated title. This satisfies WCAG 2.4.6 (Headings and Labels) and ensures the link purpose is clear without relying on positional context.

---

### Source Attribution Template Part (`template-parts/career-updates/source-attribution.php`)

Receives `'source_name'` and `'source_url'` as strings through `$args`.

**Three rendering cases:**

Case 1 — both source name and source URL are non-empty: The template renders a `<p>` with an accessible label ("Source:") followed by an `<a>` hyperlink whose visible text is the source name. The link carries `target="_blank"` with `rel="noopener noreferrer"` and an `aria-label` that includes "(opens in a new tab)" appended to the link text, so users of assistive technology are informed about the new context. The URL is passed through `esc_url()` before output.

Case 2 — only source name is non-empty, source URL is empty: The template renders the same `<p>` with the label and the source name, but as plain text — no `<a>` element is emitted. This prevents a broken or empty link.

Case 3 — both are empty (or one is empty and the other absent): The template outputs nothing — no wrapper element, no label, no empty string. The entire partial is silent.

---

### Share Buttons Template Part (`template-parts/career-updates/share-buttons.php`)

**Four actions and their construction:**

| Action | Sharing URL pattern | Opens |
|---|---|---|
| WhatsApp | `https://api.whatsapp.com/send?text={encoded_title}%20{encoded_url}` | New tab/window |
| Facebook | `https://www.facebook.com/sharer/sharer.php?u={encoded_url}` | New tab/window |
| LinkedIn | `https://www.linkedin.com/sharing/share-offsite/?url={encoded_url}` | New tab/window |
| Copy Link | No external URL — clipboard write via JavaScript | — |

The Canonical_URL is obtained server-side via `get_permalink()`. The page title is obtained via `get_the_title()`. Both are passed through `rawurlencode()` before being interpolated into sharing URLs.

The three social share buttons are standard `<a>` elements rendered as buttons visually (but kept as links with `href`) with `target="_blank"` and `rel="noopener noreferrer"`. Each carries an `aria-label` such as "Share on WhatsApp" so icon-only presentation remains accessible.

The Copy Link action is a `<button>` element with `type="button"`. Its `data-copy-url` attribute receives the escaped canonical URL. The JavaScript handler in `career-updates.js` reads this attribute and calls the Clipboard API (`navigator.clipboard.writeText()`). After a successful write, it updates the text content of a sibling `<span role="status" aria-live="polite">` element to "Link copied!" — this live region is always present in the DOM but empty by default, so it only speaks when populated. On failure, it sets the text to "Copy failed — please copy the link manually."

**Reduced-motion handling:** The copy confirmation is a text-only operation; it carries no CSS animation by default. The `prefers-reduced-motion` media query in `career-updates.css` suppresses the brief fade-in transition on the confirmation span without removing the confirmation text itself.

**Keyboard operation:** All four controls are reachable by Tab. Enter and Space activate both links and buttons. Focus indicators follow the global `a:focus-visible` rule defined in `style.css`.

---

## Data Models

### WP_Query Parameters — Archive Templates

Each archive template constructs its `WP_Query` with the following parameter set.

**Parameters common to all five types:**

| Parameter | Value |
|---|---|
| `post_type` | Type-specific key, e.g. `tsa_job` |
| `post_status` | `publish` |
| `posts_per_page` | `TSA_CU_POSTS_PER_PAGE` (10) |
| `paged` | `get_query_var('paged') ?: 1` |
| `orderby` | `date` |
| `order` | `DESC` |
| `no_found_rows` | `false` (pagination needs the total count) |

**Additional `meta_query` for `tsa_job` and `tsa_opportunity`:**

The `meta_query` array contains a single condition that checks the status meta key against the value `active` using the `=` comparator and `CHAR` type. The relation is irrelevant with a single condition. The status exclusion is achieved by restricting to `active` only — this is safer than a `NOT IN` exclusion list, because an item with no status meta set at all will also be excluded, which is the correct conservative behavior. An item that has never had its status explicitly set must not appear in active listings.

The hub page applies identical `meta_query` conditions to its jobs and opportunities mini-queries.

### Status Meta Keys

| Post type | Status meta key | Active value | Inactive values |
|---|---|---|---|
| `tsa_job` | `_tsa_job_status` | `active` | `closed`, `expired`, `withdrawn`, `archived` |
| `tsa_opportunity` | `_tsa_opportunity_status` | `active` | `closed`, `expired`, `withdrawn`, `archived` |

### Meta Keys Read by Detail Templates

**`single-tsa_job.php`:**

| Meta key | Label | Rendered when |
|---|---|---|
| `_tsa_job_status` | (drives Expired_Notice logic) | Used internally, not displayed as raw value |
| `_tsa_job_employer` | Employer | Non-empty |
| `_tsa_job_role` | Role | Non-empty |
| `_tsa_job_location` | Location | Non-empty |
| `_tsa_job_work_mode` | Work arrangement | Non-empty |
| `_tsa_job_eligibility` | Eligibility | Non-empty |
| `_tsa_job_vacancies` | Vacancies | Non-empty (integer or string) |
| `_tsa_job_deadline` | Application deadline | Non-empty |
| `_tsa_job_verified_at` | Last verified | Non-empty |
| `_tsa_job_source_name` | Source | Passed to Source_Attribution |
| `_tsa_job_source_url` | Source URL | Passed to Source_Attribution |
| `_tsa_job_apply_url` | Apply | Non-empty; inactive status suppresses link |

**`single-tsa_opportunity.php`:**

| Meta key | Label | Rendered when |
|---|---|---|
| `_tsa_opportunity_status` | (drives Expired_Notice logic) | Internal |
| `_tsa_opportunity_provider` | Provider | Non-empty |
| `_tsa_opportunity_location` | Location | Non-empty |
| `_tsa_opportunity_work_mode` | Work arrangement | Non-empty |
| `_tsa_opportunity_eligibility` | Eligibility | Non-empty |
| `_tsa_opportunity_compensation` | Compensation / stipend | Non-empty |
| `_tsa_opportunity_deadline` | Application deadline | Non-empty |
| `_tsa_opportunity_verified_at` | Last verified | Non-empty |
| `_tsa_opportunity_source_name` | Source | Passed to Source_Attribution |
| `_tsa_opportunity_source_url` | Source URL | Passed to Source_Attribution |
| `_tsa_opportunity_action_url` | More information / apply | Non-empty; inactive status suppresses link |

**`single-tsa_news.php`:**

| Meta key | Label | Rendered when |
|---|---|---|
| `_tsa_news_source_name` | Source | Passed to Source_Attribution |
| `_tsa_news_source_url` | Source URL | Passed to Source_Attribution |
| `_tsa_news_original_date` | Originally published | Non-empty |
| `_tsa_news_verified_at` | Last verified | Non-empty |

**`single-tsa_article.php`:**

| Meta key | Label | Rendered when |
|---|---|---|
| `_tsa_article_byline` | By | Non-empty |
| `_tsa_article_sources` | References | Non-empty |

**`single-tsa_announcement.php`:**

| Meta key | Label | Rendered when |
|---|---|---|
| `_tsa_announcement_start_at` | Starts | Non-empty |
| `_tsa_announcement_end_at` | Ends | Non-empty |
| `_tsa_announcement_display_until` | Display until (internal check) | Non-empty; triggers "may no longer be current" notice if date passed |
| `_tsa_announcement_course_id` | Related course | Non-zero integer resolving to published `tsa_course` |
| `_tsa_announcement_contact` | Contact / enquiries | Non-empty |

The `tsa_announcement_type` taxonomy term label is retrieved via `get_the_terms()` for the current post. If the call returns a `WP_Error` or empty array, the taxonomy label section is omitted entirely.

### Detail Page Section Order Tables

**`single-tsa_job.php`:**

| Order | Section | Notes |
|---|---|---|
| 1 | Header | |
| 2 | Breadcrumb | Home → Career & Updates → Latest Jobs → [Title] |
| 3 | Expired_Notice | Rendered before all content when status is not `active` |
| 4 | `<h1>` title + category label "Latest Job" + publication date | |
| 5 | Deadline passed warning | Supplementary; shown when status is `active` but deadline date has passed |
| 6 | Main `post_content` | Via `the_content()` |
| 7 | Meta fields section | Employer, role, location, work mode, eligibility, vacancies, deadline, last verified — each conditional |
| 8 | Apply link | Conditional; suppressed when status is inactive |
| 9 | Source_Attribution | |
| 10 | Share_Buttons | |
| 11 | Footer | |

**`single-tsa_opportunity.php`:**

| Order | Section | Notes |
|---|---|---|
| 1 | Header | |
| 2 | Breadcrumb | Home → Career & Updates → Career Opportunities → [Title] |
| 3 | Expired_Notice | When status is not `active` |
| 4 | `<h1>` title + opportunity type term label + publication date | |
| 5 | Main `post_content` | |
| 6 | Meta fields | Provider, location, work mode, eligibility, compensation, deadline, last verified — each conditional |
| 7 | Action link | Conditional; suppressed when status is inactive |
| 8 | Source_Attribution | |
| 9 | Share_Buttons | |
| 10 | Footer | |

**`single-tsa_news.php`:**

| Order | Section | Notes |
|---|---|---|
| 1 | Header | |
| 2 | Breadcrumb | Home → Career & Updates → News & Updates → [Title] |
| 3 | `<h1>` title + category label "News & Update" + publication date | |
| 4 | Original publication date + last verified date | Each conditional |
| 5 | Topic taxonomy terms | Conditional |
| 6 | Main `post_content` | |
| 7 | Source_Attribution | |
| 8 | Share_Buttons | |
| 9 | Footer | |

**`single-tsa_article.php`:**

| Order | Section | Notes |
|---|---|---|
| 1 | Header | |
| 2 | Breadcrumb | Home → Career & Updates → Articles & Guidance → [Title] |
| 3 | `<h1>` title + category label "Article & Guidance" + publication date | |
| 4 | Modified date | Conditional; shown when modified differs from published |
| 5 | Topic taxonomy terms | Conditional |
| 6 | Byline | Conditional on `_tsa_article_byline` |
| 7 | Main `post_content` | Via `the_content()` with full WP filters |
| 8 | References section | Conditional on `_tsa_article_sources` |
| 9 | Share_Buttons | |
| 10 | Footer | |

**`single-tsa_announcement.php`:**

| Order | Section | Notes |
|---|---|---|
| 1 | Header | |
| 2 | Breadcrumb | Home → Career & Updates → Institute Announcements → [Title] |
| 3 | Official institute notice badge | Text-based; not colour alone |
| 4 | `<h1>` title + announcement type term label + publication date | |
| 5 | May-no-longer-be-current notice | Conditional when `_tsa_announcement_display_until` date has passed |
| 6 | Start/end dates | Each conditional |
| 7 | Main `post_content` | |
| 8 | Related course link | Conditional; validates that referenced post ID resolves to a published `tsa_course` |
| 9 | Contact/enquiry section | Conditional on `_tsa_announcement_contact` |
| 10 | Share_Buttons | |
| 11 | Footer | |

---

### Status Filtering Approach

The status filtering for jobs and opportunities is the most critical data-integrity rule in this feature. The approach is designed so that the template cannot accidentally show inactive items even if `post_status` remains `publish`.

The `meta_query` on the `WP_Query` for `tsa_job` specifies a single condition: the meta key `_tsa_job_status` must exist and equal the string `active`. The comparison uses `=` (exact match) with a `CHAR` type. This means WordPress generates SQL of the form `EXISTS (SELECT ... FROM {prefix}postmeta WHERE meta_key = '_tsa_job_status' AND meta_value = 'active')`. Items whose status is `closed`, `expired`, `withdrawn`, or `archived` produce a row in `wp_postmeta` for `_tsa_job_status` but with a different value, so they are excluded. Items that have no `_tsa_job_status` meta row at all — for example, posts created before the meta key was established — also fail the `EXISTS` check and are excluded. This conservative default means incomplete records never surface as active listings.

The same logic applies to `tsa_opportunity` using `_tsa_opportunity_status`.

Both the archive templates and the hub page mini-queries apply this identical condition. The hub page does not have a shortcut path that bypasses the meta check.

For the detail templates, the status check is performed after fetching the single post via the main WordPress query. The template reads `get_post_meta( get_the_ID(), '_tsa_job_status', true )` and compares the value with `active` using a strict PHP string comparison. If the status is anything other than `active` — including an empty string — the Expired_Notice is rendered.

The apply/action URL link is additionally suppressed on inactive items: the conditional that wraps the link checks the status variable before outputting the `<a>` element. A visitor who arrives at an expired job detail page via an old bookmark will see the Expired_Notice prominently, see all the informational meta fields (employer, role, etc.) for reference, but will not see any active call-to-action link.

---

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Status exclusion in listing queries

*For any* `tsa_job` or `tsa_opportunity` post whose status meta value is not exactly the string `active` (whether the value is `closed`, `expired`, `withdrawn`, `archived`, or absent), that post must not appear in any archive listing query result or hub page preview query result.

**Validates: Requirements 1.5, 2.5, 2.6, 11.1, 11.2**

### Property 2: Excerpt length invariant

*For any* post content or excerpt string of arbitrary length, the displayed excerpt rendered by the Item_Card must contain no more than 160 visible characters of text, and if the original string was longer than 160 characters the rendered output must end with an ellipsis character.

**Validates: Requirements 3.3**

### Property 3: Empty meta fields produce no output

*For any* template rendered with an arbitrary subset of optional meta keys absent, null, empty string, or zero, the HTML output for each such field must contain no label element, no container element, and no placeholder text for that field.

**Validates: Requirements 3.10, 16.1**

### Property 4: Expired notice text names the status

*For any* inactive status value (`closed`, `expired`, `withdrawn`, or `archived`), the Expired_Notice rendered on the corresponding single-post template must contain a text string that explicitly names the status condition and must not rely on colour alone to communicate it.

**Validates: Requirements 6.4, 7.4, 11.5, 11.6**

### Property 5: Output escaping correctness

*For any* string value stored in a meta field, post title, or excerpt that contains HTML special characters (angle brackets, ampersands, quotation marks), the rendered HTML output must have those characters safely escaped so that no injected script or markup can execute in the browser.

**Validates: Requirements 12.1**

### Property 6: Share URL encoding round-trip

*For any* page title and canonical URL string, URL-encoding those values via `rawurlencode()` and then URL-decoding the resulting sharing URL parameters must yield strings equivalent to the original title and URL.

**Validates: Requirements 12.3**

---

## Error Handling

**Query returns no posts:** Every template checks `$query->have_posts()` before attempting the card loop. When no posts are found, the template renders the empty-state message in a `<p class="tsa-cu-empty-state">` element. The message is plain text, provides context about the absence of content, and includes a navigation link back to the hub. No broken card containers are output.

**Missing optional meta:** Every `get_post_meta()` call is assigned to a local variable and checked with a loose truthy check before any output. Integer fields (such as `_tsa_job_vacancies`) are additionally checked with `intval()` and must be greater than zero. If `get_post_meta()` returns an empty string, `false`, or `null`, the field is silently skipped.

**Invalid related-course reference:** On `single-tsa_announcement.php`, after reading `_tsa_announcement_course_id`, the template calls `get_post( $course_id )` and verifies that the returned object is a `WP_Post`, that `$post->post_type === 'tsa_course'`, and that `$post->post_status === 'publish'`. If any check fails, the related course section is omitted entirely rather than rendering a broken link.

**Invalid external URLs:** All URL meta values are passed through `esc_url()` before output. URLs that `esc_url()` considers unsafe (empty string result) will produce no visible link because the conditional wrapping the link checks the escaped value rather than the raw value.

**Clipboard API unavailable:** The Copy Link JavaScript handler wraps `navigator.clipboard.writeText()` in a try/catch. On failure (or when the Clipboard API is not available), the catch block sets the aria-live region text to the failure message and logs a non-sensitive diagnostic to the browser console. The user is never left with a silent failure.

**Taxonomy term lookup failure:** Calls to `get_the_terms()` can return `false` or a `WP_Error`. Both conditions are checked; only a non-empty array result triggers term label output.

**Announcement display-until date in the past:** The template compares the stored date string against the current server date via `strtotime()`. If `strtotime()` returns `false` (malformed date string), the comparison is skipped and no notice is rendered. The template never crashes on an unparseable date.

---

## Testing Strategy

This section describes how the requirements map to testing activities. The existing codebase uses PHP; property-based testing for PHP is available through libraries such as [Eris](https://github.com/giorgiosironi/eris). The tests will be organized under `tests/career-updates/`.

### Dual Testing Approach

**Unit / example-based tests** verify specific examples, edge cases, error conditions, and integration points. These are WP_UnitTestCase subclasses using the WordPress test suite.

**Property-based tests** verify universal properties across generated inputs. Eris will be the PBT library. Each property test is tagged with the design property it validates.

### Unit Test Coverage Areas

| Area | Test approach | Requirement IDs |
|---|---|---|
| Hub renders five category links with correct hrefs | Load hub template with test page; assert five `<a>` elements with approved URLs | 1.1, 1.2 |
| Hub mini-query excludes inactive jobs | Insert active and inactive jobs; assert only active ones appear in hub output | 1.5 |
| Hub empty state per category | Zero qualifying posts for each type; assert empty-state message present and no card containers | 1.4 |
| Archive template: breadcrumb trail | Load each archive; assert breadcrumb contains correct trail | 2.2 |
| Archive template: pagination links | Insert >10 posts; assert pagination renders | 2.3 |
| Archive empty state | Zero qualifying posts; assert empty-state message and hub link | 2.4 |
| Item card: title is a link | Assert title renders inside `<a>` with correct href | 3.2 |
| Item card: "Read more" aria-label includes title | Assert aria-label attribute contains item title | 3.9 |
| Item card: overdue indicator logic | Insert active job with past deadline; assert overdue indicator visible | 3.7 |
| Source attribution case 1: both values present | Assert source renders as link with rel="noopener noreferrer" | 4.2, 4.6 |
| Source attribution case 2: name only | Assert source renders as plain text, no `<a>` | 4.3 |
| Source attribution case 3: both empty | Assert zero output | 4.4 |
| Share buttons: four actions present | Assert four button/link elements with correct aria-labels | 5.1, 5.8 |
| Share buttons: correct social URLs | Assert WhatsApp/Facebook/LinkedIn hrefs contain encoded URL and title | 5.2, 5.3, 5.4, 5.5 |
| Copy Link: confirmation message renders | Simulate click; assert aria-live region populated | 5.6 |
| Copy Link: failure message renders | Simulate clipboard failure; assert failure message in aria-live region | 5.7 |
| Job detail: Expired_Notice when status inactive | Insert closed job; load detail template; assert Expired_Notice is first visible element | 6.4, 11.5 |
| Job detail: apply link suppressed when inactive | Insert expired job with apply URL; assert no `<a>` for apply | 11.8 |
| Job detail: breadcrumb trail | Assert four-segment breadcrumb | 6.1 |
| Opportunity detail: related course link validation | Insert announcement with invalid course ID; assert link omitted | 15.4 |
| Announcement: official notice badge uses text not colour only | Assert badge element contains visible text string | 10.3 |
| Announcement: display_until past — may-no-longer-be-current notice | Insert past date; assert notice renders | 10.7 |
| Announcement: related course link when valid post | Insert valid published tsa_course; assert link renders | 10.8 |
| News: original date and website date use distinct labels | Insert original date meta; assert two differently-labelled dates | 8.3 |
| Output: esc_url applied to all URL meta output | Insert URL with unsafe characters; assert esc_url applied | 12.1, 15.5 |
| Accessibility: Expired_Notice uses role="alert" | Assert `role="alert"` on notice element | 13.5 |
| Accessibility: Share Buttons copy region uses aria-live="polite" | Assert aria-live region present in DOM | 13.8 |
| Accessibility: one `<h1>` per page | Load each template; assert exactly one `<h1>` | 13.1 |

### Property-Based Test Coverage

Each property-based test runs a minimum of 100 iterations. Tests are tagged with their design property number.

| Test name | Generator description | Property validated | Library |
|---|---|---|---|
| `testStatusExclusionProperty` | Generate arbitrary job/opportunity posts with randomly sampled status values from the full value set; run the archive WP_Query; assert posts with non-active status absent from results | Property 1 | Eris |
| `testExcerptLengthInvariant` | Generate arbitrary UTF-8 strings of random length (1 to 1000 characters); pass to the excerpt-trim function; assert output length ≤ 160 and ends with ellipsis when input exceeds 160 | Property 2 | Eris |
| `testEmptyMetaProducesNoOutput` | Generate arbitrary subsets of optional meta keys set to empty/null; render item card; assert no empty containers or orphaned labels in output | Property 3 | Eris |
| `testExpiredNoticeNamesStatus` | Generate arbitrary inactive status values from the allowed set; render job single template with that status; assert notice text contains the status name explicitly | Property 4 | Eris |
| `testOutputEscapingXSS` | Generate arbitrary strings containing HTML special characters and script injection patterns; pass as meta values; render templates; assert no injected content executes | Property 5 | Eris |
| `testShareUrlEncodingRoundTrip` | Generate arbitrary page title and URL strings including special characters, Unicode, spaces, and slashes; encode with rawurlencode; decode the sharing URL parameter; assert equivalence to original | Property 6 | Eris |

### Integration and Regression Tests

These tests cover behavior that depends on the WordPress environment and cannot be verified with PBT:

| Area | Method |
|---|---|
| Responsive layout at breakpoints | Manual viewport testing at 320 px, 375 px, 768 px, 992 px, 1200 px per TSA-TEST-011 §7.2 |
| `prefers-reduced-motion` suppresses animations | Browser dev tools forced media query; assert no transition on entrance elements |
| Keyboard navigation through Share Buttons | Manual Tab/Enter traversal; verify all four controls reachable and operable |
| Screen-reader announcement of copy confirmation | Test with NVDA/VoiceOver; verify aria-live region is announced |
| Career & Updates listing and detail pages render correctly end-to-end | TSA-FUN-026 through TSA-FUN-038 as manual functional tests per Testing & Acceptance Specification |

**TSA-FUN-026 to TSA-FUN-038 alignment:**

| Test ID | Focus | Templates exercised |
|---|---|---|
| TSA-FUN-026 | Each category listing loads with correct content type | All five archive templates |
| TSA-FUN-027 | Detail page renders title, body, metadata, media, source details | All five single templates |
| TSA-FUN-028 | Draft item not publicly exposed | All single templates; WP `post_status` check |
| TSA-FUN-029 | CMS publish → item appears in listing | Archive templates + WP admin |
| TSA-FUN-030 | CMS update → updated content on public page | Single templates + WP admin |
| TSA-FUN-031 | Unpublish/archive → item no longer in active listing | Archive template + status meta |
| TSA-FUN-032 | External job: source attribution, verification date, deadline displayed | `single-tsa_job.php` + Source_Attribution |
| TSA-FUN-033 | Expired job: not presented as active opportunity | `archive-tsa_job.php` + `single-tsa_job.php` + Expired_Notice |
| TSA-FUN-034 | External source link opens correct destination | Source_Attribution link href verification |
| TSA-FUN-035 | Share actions use correct page URL and title | Share_Buttons all four actions |
| TSA-FUN-036 | Copy Link copies canonical/public URL | Share_Buttons copy action + clipboard |
| TSA-FUN-037 | Long content and images remain readable, no layout break | All single templates; responsive test |
| TSA-FUN-038 | No published items → useful empty state, no broken layout | Archive templates + hub sections |

---

## WordPress Hooks and Functions

### New Functions in `inc/career-updates.php`

| Function / constant | Purpose |
|---|---|
| `TSA_CU_POSTS_PER_PAGE` | Constant (10); controls `posts_per_page` for all archive and hub queries |
| `tsa_get_career_updates_label( string $type )` | Maps post type key (e.g. `tsa_job`) to human-readable display label (e.g. "Latest Job") |
| `tsa_format_cu_date( string $meta_value, string $format )` | Parses a stored date meta value with `strtotime()` and returns a formatted string via `date_i18n()`; returns empty string on failure |
| `tsa_cu_is_inactive_status( string $status_key, int $post_id )` | Returns `true` when the named status meta for a post ID has a value other than `active`; returns `true` on empty string (conservative default) |
| `tsa_enqueue_career_updates_assets()` | Hooked to `wp_enqueue_scripts`; enqueues `career-updates.css` and `career-updates.js` only when `is_singular(['tsa_job','tsa_opportunity','tsa_news','tsa_article','tsa_announcement'])` or `is_post_type_archive(['tsa_job','tsa_opportunity','tsa_news','tsa_article','tsa_announcement'])` or the page slug is `career-updates` |

### Hooks Table

| Hook | Action / Filter | Callback | Priority | Purpose |
|---|---|---|---|---|
| `wp_enqueue_scripts` | Action | `tsa_enqueue_career_updates_assets` | 20 | Enqueue Career & Updates CSS and JS conditionally |

No `pre_get_posts` hook is used for this feature; all queries are explicit `WP_Query` instances inside templates. No REST API endpoints are added. No custom post type or taxonomy registration hooks are added here (those remain in `tsa-core`).

---

## BEM Class Reference

BEM convention: `tsa-[block]__[element]--[modifier]`. All Career & Updates classes are prefixed `tsa-cu-`.

### Hub Page Block

| BEM class | Element |
|---|---|
| `tsa-cu-hub` | Hub page wrapper |
| `tsa-cu-hub__intro` | Intro paragraph |
| `tsa-cu-hub__category-nav` | Category navigation `<nav>` |
| `tsa-cu-hub__category-list` | Category `<ul>` |
| `tsa-cu-hub__category-item` | Individual category `<li>` |
| `tsa-cu-hub__section` | Per-category preview section |
| `tsa-cu-hub__section-header` | Section heading and "view all" link row |
| `tsa-cu-hub__section-title` | `<h2>` section title |
| `tsa-cu-hub__view-all` | "View all" link |
| `tsa-cu-hub__card-grid` | Card container within a section |
| `tsa-cu-hub__empty` | Empty-state message within a section |

### Archive Template Block

| BEM class | Element |
|---|---|
| `tsa-cu-archive` | Archive page wrapper |
| `tsa-cu-archive__header` | Category title and description area |
| `tsa-cu-archive__title` | `<h1>` category title |
| `tsa-cu-archive__description` | Category description paragraph |
| `tsa-cu-archive__list` | Card container |
| `tsa-cu-archive__empty` | Empty-state message |
| `tsa-cu-archive__pagination` | Pagination wrapper |

### Item Card Block

| BEM class | Modifier | Element |
|---|---|---|
| `tsa-cu-card` | | Card root |
| `tsa-cu-card__type-label` | | Category type badge |
| `tsa-cu-card__title` | | Heading link wrapper |
| `tsa-cu-card__title-link` | | `<a>` title link |
| `tsa-cu-card__excerpt` | | Excerpt paragraph |
| `tsa-cu-card__meta` | | Metadata row |
| `tsa-cu-card__date` | | Publication date |
| `tsa-cu-card__deadline` | | Deadline label+value |
| `tsa-cu-card__deadline` | `--overdue` | When deadline passed |
| `tsa-cu-card__source` | | Source name label |
| `tsa-cu-card__read-more` | | "Read more" link |

### Source Attribution Block

| BEM class | Element |
|---|---|
| `tsa-cu-source` | Root paragraph |
| `tsa-cu-source__label` | "Source:" label span |
| `tsa-cu-source__link` | External source `<a>` |
| `tsa-cu-source__name` | Plain-text source name (case 2) |

### Share Buttons Block

| BEM class | Element |
|---|---|
| `tsa-cu-share` | Share section wrapper |
| `tsa-cu-share__label` | "Share:" heading or label |
| `tsa-cu-share__list` | Button list `<ul>` |
| `tsa-cu-share__item` | Individual `<li>` |
| `tsa-cu-share__btn` | Shared button/link class |
| `tsa-cu-share__btn--whatsapp` | WhatsApp variant |
| `tsa-cu-share__btn--facebook` | Facebook variant |
| `tsa-cu-share__btn--linkedin` | LinkedIn variant |
| `tsa-cu-share__btn--copy` | Copy Link button |
| `tsa-cu-share__confirmation` | aria-live confirmation span |

### Single-Post Detail Block

| BEM class | Element |
|---|---|
| `tsa-cu-single` | Detail page `<article>` wrapper |
| `tsa-cu-single__header` | Title, label, date cluster |
| `tsa-cu-single__type-label` | Category type label |
| `tsa-cu-single__title` | `<h1>` title |
| `tsa-cu-single__published` | Publication date |
| `tsa-cu-single__meta-grid` | Structured metadata grid |
| `tsa-cu-single__meta-item` | Individual meta row |
| `tsa-cu-single__meta-label` | Label cell |
| `tsa-cu-single__meta-value` | Value cell |
| `tsa-cu-single__content` | Main `post_content` area |
| `tsa-cu-single__apply` | Apply/action CTA section |
| `tsa-cu-single__apply-link` | Apply/action link |
| `tsa-cu-single__references` | References section (articles) |

### Expired Notice Block

| BEM class | Element |
|---|---|
| `tsa-cu-expired-notice` | Root `<div role="alert">` |
| `tsa-cu-expired-notice__icon` | Optional icon (decorative) |
| `tsa-cu-expired-notice__text` | Notice text paragraph |
| `tsa-cu-expired-notice--closed` | Modifier for `closed` status |
| `tsa-cu-expired-notice--expired` | Modifier for `expired` status |
| `tsa-cu-expired-notice--withdrawn` | Modifier for `withdrawn` status |
| `tsa-cu-expired-notice--archived` | Modifier for `archived` status |

### Official Announcement Notice Block

| BEM class | Element |
|---|---|
| `tsa-cu-official-notice` | Root notice element |
| `tsa-cu-official-notice__text` | Text content |

---

## `career-updates.css` Structure

The stylesheet lives at `assets/css/career-updates.css` and is enqueued after `tsa-theme-style` (the main `style.css`), giving it higher specificity without needing `!important`. It contains no inline hex colour values for brand UI elements — all colour values reference the CSS custom properties defined in `style.css` (e.g. `var(--tsa-color-teal)`).

**Section 1 — Imports and documentation header:** Declares the file purpose, the requirement that no raw hex values appear for brand colours, and a reference to the custom property token set.

**Section 2 — Hub page layout:** Grid and flex rules for `tsa-cu-hub__card-grid` using CSS Grid with `auto-fill` and a minimum card width derived from spacing tokens. Category nav list styles and "view all" link spacing. Empty-state text alignment and colour using `var(--tsa-color-gray-600)`.

**Section 3 — Archive listing layout:** Column grid for the card list, breadcrumb spacing, empty-state styling consistent with the hub.

**Section 4 — Item card:** Card shell (`border-radius: var(--tsa-radius-lg)`, `box-shadow: var(--tsa-shadow-sm)`, background white, border using `var(--tsa-color-gray-200)`). Type label badge: small pill, background `var(--tsa-color-aqua)` for most types; announcement badge uses `var(--tsa-color-cream)` with a teal border to visually distinguish official institute content. Deadline text in `var(--tsa-color-gray-600)`; overdue modifier (`tsa-cu-card__deadline--overdue`) uses `var(--tsa-color-coral)` and a warning prefix icon via CSS content. Card hover: subtle `box-shadow` increase and a `transform: translateY(-2px)` using `transition: var(--tsa-transition-base)`.

**Section 5 — Source attribution:** Small type (`var(--tsa-text-sm)`), muted colour (`var(--tsa-color-gray-600)`), link underline style consistent with global link rules.

**Section 6 — Share buttons:** Horizontal flex layout wrapping at narrow widths. Button style: pill shape (`var(--tsa-radius-pill)`), teal background for social links, neutral background for Copy Link. Icon spacing. Confirmation span: initially hidden with zero height and opacity 0; on populated state (via JS class toggle), fades in with `transition: opacity var(--tsa-transition-fast)`.

**Section 7 — Single-post detail:** Reading column max-width approximately 70 ch, centered within the container. Meta grid: two-column layout (label / value) using `display: grid; grid-template-columns: max-content 1fr`. Expired notice: warning background using `var(--tsa-color-cream)` with a coral left border (`border-left: 4px solid var(--tsa-color-coral)`), teal text, `role="alert"` element. Official announcement notice: aqua background with teal border, distinguishable from the expired notice.

**Section 8 — Responsive rules:** At `breakpoint-md` (768 px) and below, card grids collapse to single column. Meta grid on single-post pages collapses to single column (label above value). Share buttons wrap to two rows if necessary. Card and section paddings reduce to narrower spacing tokens.

**Section 9 — `prefers-reduced-motion` overrides:** Disables `transform` and `transition` on card hover. Disables the opacity fade on the copy confirmation span — the span still becomes visible (opacity is set directly, not via transition). Disables any stagger entrance animations that may be added to card lists.

---

## Design Decisions and Rationale

**Restricting to `active` rather than excluding a list of inactive values:** Including only `active` in the meta_query means future status values added to the data model (e.g. `pending`) will automatically be excluded from public listings without a code change. Excluding by a list of known inactive values requires the exclusion list to be kept in sync with the data model.

**`$args` interface for template parts:** Keeping template parts stateless (no global `$post` reads) makes unit-testing each part feasible. The calling template is responsible for providing correct data; the part is responsible for correct conditional rendering and escaping. This separation aligns with the single responsibility principle.

**`setup_postdata()` inside item-card.php:** Some global WordPress functions like `get_the_excerpt()` rely on the global `$post`. The card calls `setup_postdata( $post )` to point global functions at the passed post object, then calls `wp_reset_postdata()` before returning. This is the standard WordPress pattern for custom loops.

**Selective CSS/JS enqueue:** Enqueueing `career-updates.css` and `career-updates.js` only on Career & Updates pages keeps non-Career & Updates pages lean. The five archive and five single post type conditions plus the hub page slug condition cover all entry points.

**No `pre_get_posts` for archive templates:** Because `pre_get_posts` modifies the main query and can cause unexpected side effects on other page types, explicit `WP_Query` instances inside each template are preferred. Each template's intent is immediately visible from its own query parameters without tracing a hook.

**Announcement official notice uses text, not colour only:** The requirement explicitly prohibits colour-alone communication. The official notice badge uses a text string ("Official Institute Announcement") inside a visually styled element, ensuring users on monochrome displays or using screen readers receive the same information.

**Copy Link failure handling:** The Clipboard API requires a secure context (HTTPS). On HTTP (local development) or when the browser denies permission, `navigator.clipboard.writeText()` rejects. The catch block produces a human-readable failure message in the aria-live region rather than a silent failure, satisfying Requirement 5.7.
