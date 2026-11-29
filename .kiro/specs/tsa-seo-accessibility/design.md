# Design Document — TSA SEO & Accessibility

## Overview

This feature adds two cross-cutting capability layers to The Skill Academy WordPress website. Neither layer touches the page templates delivered by earlier specs; both layer onto the already-completed theme and plugin without modifying any existing file beyond its established extension points.

**Layer 1 — SEO output** lives entirely inside the `tsa-core` plugin under a new `includes/seo/` subdirectory. A single class, `TSA_SEO`, owns all document title output, meta description output, canonical tag output, Open Graph tag output, robots meta tag output, XML sitemap registration, and robots.txt filtering. A Plugin Conflict Guard evaluated at `init` time prevents any `<head>` tag duplication when a supported third-party SEO plugin (Yoast SEO, RankMath, or The SEO Framework) is active.

**Layer 2 — Accessibility utilities** lives partly in the theme (`assets/css/utilities/accessibility.css`, `inc/accessibility.php`) and partly extends the theme's existing `functions.php` and template files via hook registrations. This layer provides focus-visible styles, a skip link reveal pattern, the `.sr-only` utility class, reduced-motion overrides, body-class context additions, and an ARIA landmark attribute helper function.

The design honours the following non-negotiable constraints:

- WordPress only. No third-party SEO plugin is a required dependency.
- WCAG 2.2 Level AA as the accessibility baseline.
- All output is escaped at the point of output using the context-appropriate WordPress function.
- All CSS uses the four approved brand-colour custom properties from `style.css` — no hardcoded hex values.
- `prefers-reduced-motion` honoured by every animated accessibility behaviour.
- No fabricated content — the SEO layer uses only stored meta, WordPress API calls, and site configuration.

---

## Architecture

### Guiding principles

**Single responsibility per class.** `TSA_SEO` is the only class that outputs `<head>` SEO tags or modifies the robots.txt filter response. It does not interact with the content model directly beyond calling WordPress post meta and permalink APIs.

**Guard-first hook registration.** All `wp_head` hooks and the `pre_get_document_title` filter are registered conditionally inside a single guard evaluation run on `init`. If any supported SEO plugin class is detected, the guard skips the `<head>` hooks entirely. Sitemap and robots.txt hooks are always registered regardless of the guard outcome, because those functions are independent of meta-tag duplication risk.

**Append-only robots.txt.** The robots.txt callback receives the existing string from WordPress and appends to it. It never replaces or rewrites the input.

**Accessibility CSS as a utility layer.** `accessibility.css` is loaded after `components.css` in the dependency chain so its reduced-motion overrides win over component-level animation rules without requiring `!important` on most rules. The exception is the global `* { transition-duration: 0.01ms }` override inside the `prefers-reduced-motion` block, which intentionally uses the cascade's specificity rules to suppress all component transitions in one place.

**Body class filter is pure.** The `body_class` callback in `inc/accessibility.php` takes the `$classes` array, conditionally appends values, and returns the modified array. It has no side effects and outputs nothing directly.

### Component diagram

```mermaid
graph TD
    A[tsa-core/tsa-core.php] --> B[includes/seo/class-tsa-seo.php]
    B --> C{Plugin Conflict Guard\n init hook}
    C -- No SEO plugin detected --> D[Register wp_head hooks\npre_get_document_title filter]
    C -- SEO plugin detected --> E[Skip head hooks\nLog guard decision]
    C -- Always --> F[Register wp_sitemaps_post_types hook\nwp_sitemaps_posts_query_args hook\nrobots_txt filter]

    G[tsa-theme/functions.php] --> H[wp_enqueue_style: accessibility.css]
    G --> I[require_once inc/accessibility.php]
    I --> J[body_class filter callback]
    I --> K[tsa_landmark_attrs helper function]

    L[tsa-theme/template-parts/global/header.php] --> M[Skip link markup]
    N[tsa-theme/assets/css/utilities/accessibility.css] --> O[focus-visible rules]
    N --> P[skip link reveal]
    N --> Q[.sr-only class]
    N --> R[prefers-reduced-motion block]
```

### File map

**New files in `tsa-core` plugin:**

| File | Purpose |
|---|---|
| `includes/seo/class-tsa-seo.php` | All SEO output: document title, meta description, canonical, Open Graph, robots meta, sitemap registration, robots.txt filter |

**New files in `tsa-theme`:**

| File | Purpose |
|---|---|
| `assets/css/utilities/accessibility.css` | Focus-visible styles, skip link reveal, `.sr-only`, reduced-motion overrides |
| `inc/accessibility.php` | `body_class` filter callback and `tsa_landmark_attrs()` helper |

**Modified files in `tsa-core` plugin:**

| File | Change |
|---|---|
| `tsa-core.php` (main plugin file) | Add `require_once` for `includes/seo/class-tsa-seo.php`; instantiate `TSA_SEO` and call its `init()` method |

**Modified files in `tsa-theme`:**

| File | Change |
|---|---|
| `functions.php` | Enqueue `accessibility.css` with dependency on `tsa-theme-components`; add `require_once` for `inc/accessibility.php` |
| `template-parts/global/header.php` | Add skip link as first focusable element inside `<body>` (or as the first element rendered by `header.php` before the `<header>` landmark, whichever comes first in page output) |
| Any template file containing icon-only controls (mobile menu button, drawer close button, share buttons) | Add `.sr-only` span elements carrying the accessible names |

---

## Components and Interfaces

### TSA_SEO class

`TSA_SEO` is a plain PHP class with no base class and no inheritance. It owns a small set of private state properties set at construction time, a public `init()` method that evaluates the Plugin Conflict Guard and registers all hooks, and a set of private callback methods — one per hook.

**Constructor responsibilities.** The constructor stores the site name (from `get_bloginfo('name')`) and the title separator (from `get_document_title_separator()`, called after the `document_title_separator` filter has run) as private properties, so these values are computed once per request rather than re-fetched on each title composition.

**Method responsibilities:**

| Method | Visibility | Responsibility |
|---|---|---|
| `__construct()` | public | Stores site name and title separator as private properties |
| `init()` | public | Evaluates Plugin Conflict Guard; registers `pre_get_document_title` filter and `wp_head` hooks if guard passes; always registers sitemap and robots.txt hooks |
| `is_seo_plugin_active()` | private | Returns true if any of the three supported SEO plugin indicator classes exist; used by `init()` |
| `filter_document_title( $title )` | private | Composes and returns the document title string for the current page |
| `output_meta_description()` | private | Resolves, truncates, escapes, and echoes the `<meta name="description">` tag |
| `output_canonical_tag()` | private | Derives and echoes the `<link rel="canonical">` tag; skips on 404, search, login, and preview |
| `output_og_tags()` | private | Derives and echoes the five OG `<meta>` tags on singular posts and pages; skips on 404, search, login, admin, and preview |
| `output_robots_meta()` | private | Echoes `<meta name="robots">` only when a noindex condition applies |
| `register_sitemaps( $post_types )` | private | Callback for `wp_sitemaps_post_types`; adds all six CPTs to the registry |
| `filter_sitemap_query_args( $args, $post_type )` | private | Callback for `wp_sitemaps_posts_query_args`; appends `meta_query` to exclude closed/expired/withdrawn/archived status values for `tsa_job` and `tsa_opportunity` |
| `filter_robots_txt( $output, $public )` | private | Appends Disallow rules to the robots.txt string; prepends `Disallow: /` for staging/development environments |
| `get_seo_title( $post_id )` | private | Returns `_tsa_seo_title` meta value if non-empty, otherwise `get_the_title( $post_id )` |
| `get_seo_description( $post_id )` | private | Returns `_tsa_seo_description` meta value if non-empty, then excerpt, then empty string |
| `get_canonical_url()` | private | Returns the canonical URL for the current page using `get_permalink()`, `get_post_type_archive_link()`, or equivalent |

**Hook registration table:**

| Hook | Type | Method | Priority | Guard condition |
|---|---|---|---|---|
| `pre_get_document_title` | filter | `filter_document_title` | 10 | Skipped if SEO plugin detected |
| `wp_head` (meta description) | action | `output_meta_description` | 2 | Skipped if SEO plugin detected |
| `wp_head` (canonical) | action | `output_canonical_tag` | 3 | Skipped if SEO plugin detected |
| `wp_head` (OG tags) | action | `output_og_tags` | 4 | Skipped if SEO plugin detected |
| `wp_head` (robots meta) | action | `output_robots_meta` | 5 | Skipped if SEO plugin detected |
| `wp_sitemaps_post_types` | filter | `register_sitemaps` | 10 | Always registered |
| `wp_sitemaps_posts_query_args` | filter | `filter_sitemap_query_args` | 10 | Always registered |
| `robots_txt` | filter | `filter_robots_txt` | 10 | Always registered |

**Plugin Conflict Guard approach.** During the `init` hook at priority 20 (after most plugins have loaded), `init()` calls `is_seo_plugin_active()`, which checks for three class names: `WPSEO_Frontend` (Yoast SEO), `RankMath` (RankMath), and `The_SEO_Framework\Load` (The SEO Framework). If any returns true from `class_exists()`, the method returns true without registering any `wp_head` actions or the `pre_get_document_title` filter. The sitemap and robots.txt hooks are added in all branches because:

- XML sitemap registration is a CPT configuration concern, not a `<head>` tag. Supported SEO plugins do not replace the WordPress core sitemap subsystem.
- Appending `Disallow: /wp-admin/` and `Disallow: /wp-login.php` to robots.txt is a security hardening measure independent of SEO meta tag ownership.

The guard never calls `remove_action` on hooks belonging to third-party plugins. It only decides whether to add its own hooks.

---

### Title filter approach

The `filter_document_title` callback runs on the WordPress `pre_get_document_title` filter at priority 10. WordPress passes the current title string (which may already be partially composed by core) as the argument; the callback ignores the passed value and constructs the title from scratch using the following chain:

1. If `is_singular()` for any of the six CPTs or for a WordPress Page: call `get_seo_title( get_the_ID() )`, which returns `_tsa_seo_title` meta if non-empty, then `get_the_title()`.
2. If `is_post_type_archive()` for a registered TSA CPT: use the CPT's `label` from `get_post_type_object()`.
3. For any other condition (front page, unrecognised context): use `get_bloginfo('name')` as the base title without appending the separator and site name again (the base is the full title).

For cases 1 and 2, the method appends a space, the separator stored at construction time, and a space, then `get_bloginfo('name')`. The separator is retrieved via `get_document_title_separator()` which applies the `document_title_separator` filter — the conventional WordPress approach. If the entire composed string is empty after trimming, the method falls back to `get_bloginfo('name')` alone. The final string is passed through `esc_html()` before it is returned from the filter.

Priority 10 is used deliberately: WordPress core registers its own `pre_get_document_title` callback at priority 10 too, but because the filter is used in `wp_get_document_title()` and WordPress checks `pre_get_document_title` before composing the default, our callback at the same priority runs and returns a non-empty string, causing WordPress to skip its own assembly. If a known SEO plugin is active, the guard prevents this filter from being registered at all, so there is no priority conflict.

---

### Meta description approach

The `output_meta_description` callback hooks into `wp_head` at priority 2. It performs the following checks before outputting anything:

1. Confirm the page is not a 404, search, login, or admin screen. If any of these is true, return without output.
2. Resolve the description value: call `get_seo_description( get_the_ID() )`, which returns `_tsa_seo_description` if non-empty, then `wp_strip_all_tags( get_the_excerpt() )` if non-empty, then an empty string.
3. If the resolved value is an empty string, return without output — no empty `<meta name="description">` is emitted.
4. Truncate the value to 160 characters using `mb_substr( $value, 0, 160 )`. Because Bengali and other multibyte scripts are supported, `mb_substr` is required over `substr`.
5. Escape the truncated value with `esc_attr()`.
6. Echo the complete `<meta name="description" content="...">` tag.

The guard against outputting more than one tag per page is implicit: the callback is registered at a single priority and WordPress calls it once per page load.

---

### Open Graph approach

The `output_og_tags` callback hooks into `wp_head` at priority 4. It outputs OG tags only on singular posts and pages, plus the front page. It skips on 404, search, login, admin, and preview pages.

**Tags output and their sources:**

| Tag | Source |
|---|---|
| `og:type` | `article` for all six CPTs; `website` for WP Pages, archives, and front page |
| `og:title` | Same fallback chain as the document title: `_tsa_seo_title` → `get_the_title()` |
| `og:description` | Same fallback chain as meta description: `_tsa_seo_description` → stripped excerpt → omit tag |
| `og:url` | Same canonical URL derivation as the canonical tag |
| `og:image` | `get_the_post_thumbnail_url( $post_id, 'large' )` if the post has a featured image; tag omitted otherwise |

No placeholder or fabricated image URL is ever output for `og:image`. Omitting the tag is preferable to sharing a generic or incorrect image.

Attribute escaping: `og:title` and `og:description` content attributes are escaped with `esc_attr()`; `og:url` and `og:image` content attributes are escaped with `esc_url()`.

---

### Robots meta approach

The `output_robots_meta` callback hooks into `wp_head` at priority 5. Rather than outputting a tag on every page, it evaluates conditions and outputs only when a noindex directive is warranted.

**Conditions that trigger noindex output:**

| Condition | Directive output | WordPress function used |
|---|---|---|
| Post `post_status` is not `publish` | `noindex, nofollow` | `get_post_status()` |
| `is_preview()` returns true | `noindex, nofollow` | `is_preview()` |
| Post is password-protected and password not provided | `noindex` | `post_password_required()` |
| `get_option('blog_public')` returns `'0'` | `noindex, nofollow` | `get_option()` |

When none of these conditions applies, the callback returns without output, leaving normally indexable pages with no robots meta tag (browsers and crawlers treat absence as `index, follow`).

The `content` attribute value is composed as a plain string constant (`'noindex, nofollow'` or `'noindex'`) and escaped with `esc_attr()` before insertion. No more than one `<meta name="robots">` element can be output per page load because the callback is registered once.

---

### XML sitemap approach

**Integration with WordPress core sitemaps.** WordPress 5.5 introduced `WP_Sitemaps`, which automatically builds `/wp-sitemap.xml` and sub-sitemaps for registered post types. The key requirement for a custom post type to appear is that the CPT be registered with `'show_in_sitemap' => true` and `'public' => true`. The earlier `tsa-core` spec already registers all six CPTs with `'public' => true`; this feature adds an explicit `wp_sitemaps_post_types` filter to guarantee their inclusion even if the CPT registration does not set `show_in_sitemap` explicitly.

**Post-type registry hook.** The `register_sitemaps` callback receives the `$post_types` array from the `wp_sitemaps_post_types` filter and ensures all six CPT keys are present. If a CPT is already in the array, it is left unchanged.

**Status exclusion.** The `filter_sitemap_query_args` callback hooks into `wp_sitemaps_posts_query_args` at priority 10. For `tsa_job` and `tsa_opportunity` post types specifically, it appends a `meta_query` argument that excludes posts whose `_tsa_job_status` or `_tsa_opportunity_status` meta value is `closed`, `expired`, `withdrawn`, or `archived`. This is an additive operation: the callback merges into any existing `meta_query` using the `AND` relation, so it does not conflict with other query arg modifications. For the remaining four CPTs, only the default `post_status = 'publish'` constraint (enforced by the WP_Sitemaps subsystem itself) applies.

**No parallel sitemap.** If the core sitemaps subsystem is disabled via the `wp_sitemaps_enabled` filter, this feature introduces no alternative. The plugin does not create a custom sitemap endpoint.

---

### Robots.txt approach

WordPress dynamically generates `robots.txt` via the `robots_txt` filter. The `filter_robots_txt` callback receives two arguments: the existing robots.txt string and the `$public` flag (`get_option('blog_public')`).

**Append-only behaviour.** The callback never replaces the input string. It appends Disallow directives to the end of the existing content. The specific lines appended to the `User-agent: *` block are:

```
Disallow: /wp-admin/
Disallow: /wp-login.php
Disallow: /?preview=
Disallow: /?p=
```

Each appended string is a plain ASCII literal matching the `Disallow:` prefix pattern, satisfying Requirement 7.8.

**Staging/development detection.** WordPress 5.5 introduced the `WP_ENVIRONMENT_TYPE` constant. When this constant is defined and set to either `staging` or `development`, the callback prepends a `User-agent: *\nDisallow: /\n` block at the very beginning of the robots.txt output — before the input content — so all crawlers are blocked on non-production environments. This prepend approach ensures the full-block rule appears first and takes precedence over the per-path rules that follow.

---

### accessibility.css — section descriptions

The file is structured as five clearly commented sections:

**Section 1 — Focus-visible styles.** A single `:focus-visible` rule set targeting `a`, `button`, `input`, `select`, `textarea`, and `[tabindex]` elements. The outline colour is `var(--tsa-color-teal)` with a 2 px solid outline and 2 px offset, ensuring the ring sits outside the element boundary rather than overlapping its border. A companion `:focus:not(:focus-visible)` rule suppresses the browser default for pointer-activated focus (e.g., clicking a button) in environments that support `:focus-visible`, while leaving the native outline intact in environments that do not. The class never sets `outline: none` without a `:focus-visible` replacement.

**Section 2 — Skip link reveal.** The skip link, identified by its class (`.tsa-skip-link`), is positioned off-screen by default using `transform: translateX(-100%)` with `position: fixed` and a high `z-index`. On `:focus`, the transform changes to `translateX(0)`, bringing the link into the visible viewport with a CSS transition using the `--tsa-transition-standard` duration token. The skip link uses a teal background against a white or dark label text, ensuring it meets WCAG 2.2 AA contrast when visible. The transition respects `prefers-reduced-motion` via the override in Section 5.

**Section 3 — Screen-reader-only utility.** The `.sr-only` class applies the established clip-rect technique: `position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0`. This keeps the element in the accessibility tree and in normal document flow from an AT perspective while removing it from visual layout. No focusable element should carry this class — the skip link uses the transform-based reveal instead.

**Section 4 — Reduced-motion overrides.** A `@media (prefers-reduced-motion: reduce)` block containing a universal selector rule that sets `animation-duration`, `animation-iteration-count`, `transition-duration`, and `transition-delay` to `0.01ms` for `*`, `*::before`, and `*::after`. Setting to `0.01ms` rather than `0` ensures JavaScript `transitionend` and `animationend` events still fire, which the mobile drawer JavaScript relies on to remove the `hidden` attribute and return focus after close. This block acts as a site-wide suppression layer; individual component CSS does not need its own reduced-motion handling. Loading spinners and form submission feedback are excluded from suppression by ensuring they communicate state through colour or text changes rather than animation alone.

**Section 5 — Utility overrides for interactive states under reduced motion.** A second `@media (prefers-reduced-motion: reduce)` block covering button hover and active states: these retain colour/border differentiation (using the established brand tokens) so interactive feedback is not entirely removed — it simply does not involve position or opacity transitions.

---

### inc/accessibility.php — function descriptions

**Loading.** The file is included from `functions.php` using `require_once` after the existing `inc/template-functions.php` and `inc/template-tags.php` includes, so it has access to all previously defined theme constants and helpers.

**`body_class` filter callback.** An anonymous or named function registered on the `body_class` filter at priority 10. It receives the `$classes` array, evaluates WordPress conditional functions for each of the nine context classes listed in Requirement 13, appends applicable classes, and returns the modified array. The conditions are mutually exclusive where appropriate (`tsa-has-featured-image` and `tsa-no-featured-image` cover the two states of a singular post and are never both appended for the same request). The callback does not echo, does not query the database directly, and does not duplicate any class already emitted by WordPress core for the same condition.

**`tsa_landmark_attrs( $role, $label = '' )` function.** A globally available function that accepts a role string and an optional label string, and returns a ready-to-echo HTML attribute string. The logic is:

- If `$role` is an empty string, return an empty string immediately.
- Build the return string starting with `role="` . `esc_attr( $role )` . `"`.
- If `$label` is a non-empty string after trimming, append a space and `aria-label="` . `esc_attr( $label )` . `"`.
- Return the composed string.

The function is intended to be echoed directly inside an opening HTML tag: `<section <?php echo tsa_landmark_attrs('region', 'Career & Updates'); ?>>`. All attribute values are escaped inside the function so call sites do not need additional escaping. The function is defined at file scope so it is available to all template files loaded after `functions.php` executes.

---

## Data Models

This feature introduces no new custom post types, taxonomies, or custom database tables. It reads two existing meta keys defined in Document 10 and the `tsa-core` CMS spec:

| Meta key | Post types | Usage |
|---|---|---|
| `_tsa_seo_title` | All six CPTs, WP Pages | Base title for document title, og:title; falls back to `get_the_title()` |
| `_tsa_seo_description` | All six CPTs, WP Pages | Base description for meta description, og:description; falls back to excerpt |
| `_tsa_job_status` | `tsa_job` | Sitemap exclusion filter for closed/expired/withdrawn/archived values |
| `_tsa_opportunity_status` | `tsa_opportunity` | Sitemap exclusion filter for closed/expired/withdrawn/archived values |

No new meta keys are registered by this feature. The SEO meta keys were defined in Document 10 and registered by the `tsa-core` CMS spec.

The WordPress options table is read (not written) for two settings:
- `get_option('blog_public')` — robots meta noindex condition.
- `get_bloginfo('name')` — site name appended to every document title.

---

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

This feature involves pure functions with well-defined input/output behavior: title composition, description truncation and fallback resolution, OG tag derivation, body class appending, landmark attribute construction, and robots.txt string manipulation. Property-based testing applies to these pure functions. Infrastructure-level checks (sitemap URL registration, robots.txt file content in a live environment) are covered by integration and smoke tests in the Testing Strategy.

### Property 1: Document title always contains site name as suffix

*For any* page context (singular CPT, WP Page, archive) and any combination of `_tsa_seo_title` meta value and post title, the string returned by `filter_document_title` ends with `{separator} {site_name}`, where `site_name` is the value returned by `get_bloginfo('name')`.

**Validates: Requirements 1.1, 1.5**

---

### Property 2: Title fallback chain

*For any* singular post or page, when `_tsa_seo_title` is a non-empty string the composed title begins with that value; when `_tsa_seo_title` is empty or absent, the composed title begins with the value of `get_the_title()`.

**Validates: Requirements 1.2, 1.3**

---

### Property 3: Document title is never empty

*For any* page context, even when both `_tsa_seo_title` and the post title are empty strings, the value returned by `filter_document_title` is a non-empty string (at minimum the site name alone).

**Validates: Requirements 1.6**

---

### Property 4: Title escaping preserves meaning

*For any* title base string containing HTML special characters (`<`, `>`, `&`, `"`, `'`), the value returned by `filter_document_title` does not contain the unescaped character — it contains only the HTML entity equivalent or the original character where it is safe.

**Validates: Requirements 1.8**

---

### Property 5: Description fallback chain

*For any* singular post, when `_tsa_seo_description` is non-empty it is used as the description value; when it is empty and an excerpt is available the excerpt is used; when both are absent no description value is returned.

**Validates: Requirements 2.2, 2.3, 2.4**

---

### Property 6: Description length is bounded

*For any* description string of arbitrary byte length, including Bengali and mixed-script content, the value passed to the `content` attribute of the meta description tag has a character count of at most 160, measured using `mb_strlen`.

**Validates: Requirements 2.5**

---

### Property 7: OG type assignment is consistent with post type

*For any* singular post of one of the six approved CPTs, `og:type` is `article`; for any WP Page, front page, or archive page, `og:type` is `website`.

**Validates: Requirements 4.2**

---

### Property 8: og:image is omitted when no featured image exists

*For any* singular post that does not have a featured image, the OG tag output does not contain an `og:image` meta element. No placeholder, fallback, or fabricated URL is ever substituted.

**Validates: Requirements 4.7**

---

### Property 9: Robots.txt output is a strict extension of its input

*For any* input robots.txt string passed to `filter_robots_txt`, every line present in the input string also appears in the output string — the callback only appends, never deletes or rewrites existing content.

**Validates: Requirements 7.6**

---

### Property 10: Staging environment blocks all crawling

*For any* valid robots.txt input string, when `WP_ENVIRONMENT_TYPE` is `staging` or `development`, the output string begins with a `User-agent: *` / `Disallow: /` block that blocks all crawlers.

**Validates: Requirements 7.7**

---

### Property 11: Body class callback adds exactly the right context class per post type

*For any* singular post of one of the six CPTs, the `body_class` callback appends exactly one `tsa-is-singular-{type}` class matching that CPT to the `$classes` array, and appends no `tsa-is-singular-*` class for the other five types.

**Validates: Requirements 13.2**

---

### Property 12: Featured-image body classes are mutually exclusive

*For any* singular post, the `$classes` array returned by the body_class callback contains either `tsa-has-featured-image` or `tsa-no-featured-image` but never both.

**Validates: Requirements 13.2**

---

### Property 13: tsa_landmark_attrs returns empty string for empty role

*For any* call to `tsa_landmark_attrs` where `$role` is an empty string, the return value is an empty string — no attribute markup is generated.

**Validates: Requirements 14.3**

---

### Property 14: tsa_landmark_attrs includes both role and aria-label when label is provided

*For any* non-empty `$role` string and non-empty `$label` string, the return value of `tsa_landmark_attrs` contains a `role` attribute with the given role value and an `aria-label` attribute with the escaped label value.

**Validates: Requirements 14.1, 14.2**

---

### Property 15: Sitemap query excludes closed-status jobs and opportunities

*For any* `wp_sitemaps_posts_query_args` input for `tsa_job` or `tsa_opportunity`, the query args returned by `filter_sitemap_query_args` include a `meta_query` condition that excludes posts with `_tsa_job_status` or `_tsa_opportunity_status` values of `closed`, `expired`, `withdrawn`, or `archived`.

**Validates: Requirements 6.3, 6.5**

---

## Error Handling

**SEO output failures.** Each `wp_head` callback guards against missing data by checking for empty strings before outputting a tag. A missing `_tsa_seo_title` falls back gracefully to `get_the_title()`; a missing description falls back to the excerpt, then to no tag at all. No notice, warning, or fatal error is thrown for missing meta values — absent data simply triggers the fallback branch. `get_permalink()` and `get_post_type_archive_link()` return false on failure; the canonical and OG callbacks check for a falsy URL and skip output rather than emitting a blank `href`.

**Plugin Conflict Guard failures.** If `class_exists()` raises a fatal error (which it cannot in standard PHP), the guard would default to registering TSA hooks. In practice, `class_exists()` is safe and returns false for undefined classes. No try/catch is needed.

**Robots.txt callback.** If `WP_ENVIRONMENT_TYPE` is defined but set to an unexpected value, the callback falls into the production branch and appends only the standard Disallow rules. The callback never returns a falsy value — it always returns the (possibly modified) string.

**accessibility.css enqueue failure.** WordPress silently skips `wp_enqueue_style` calls for non-existent files and logs a PHP warning. The `tsa_enqueue_assets` function in `functions.php` uses `get_template_directory_uri()` and the `TSA_THEME_VERSION` constant to build the URL, which are always available within the theme context. If the CSS file is missing from the deployment, users lose accessibility styling but the site does not error.

**`tsa_landmark_attrs` misuse.** If a template file calls `tsa_landmark_attrs` before `inc/accessibility.php` is loaded, PHP emits a fatal "undefined function" error. The `require_once` in `functions.php` loads the file unconditionally on every theme request, so this condition cannot occur in normal theme execution.

---

## Testing Strategy

### Dual approach

This feature uses a dual testing approach: property-based tests for pure functions with large or arbitrary input spaces, and example-based unit/integration tests for infrastructure wiring, page-context conditions, and CSS presence checks.

The PHP property-based testing library is **[Eris](https://github.com/giorgiosironi/eris)**, which is compatible with PHPUnit and runs under the same test suite as the rest of the `tsa-core` and `tsa-theme` PHP tests. Each property test runs a minimum of 100 iterations.

### Property-based tests

All property tests live in `tests/seo/` under the plugin test directory for SEO properties, and `tests/theme/accessibility/` for accessibility PHP properties. Each test references its design property in a comment tag using the format:

**Feature: tsa-seo-accessibility, Property {N}: {property title}**

| Test class | Property tested | Iterations |
|---|---|---|
| `Test_Title_Composition` | Property 1 (site name suffix), Property 2 (fallback chain), Property 3 (never empty) | 100 each |
| `Test_Title_Escaping` | Property 4 (HTML escaping) | 100 |
| `Test_Description_Fallback` | Property 5 (fallback chain) | 100 |
| `Test_Description_Truncation` | Property 6 (160-char bound, multibyte) | 100 |
| `Test_OG_Tags` | Property 7 (og:type by post type), Property 8 (og:image omission) | 100 each |
| `Test_Robots_Txt` | Property 9 (append-only), Property 10 (staging block) | 100 each |
| `Test_Body_Class` | Property 11 (one class per CPT), Property 12 (featured-image exclusivity) | 100 each |
| `Test_Landmark_Attrs` | Property 13 (empty role), Property 14 (role + aria-label) | 100 each |
| `Test_Sitemap_Query_Args` | Property 15 (status exclusion) | 100 |

**Input generators for property tests:**

- Arbitrary title/description strings: Eris `string()` generator including multibyte Unicode ranges covering Bengali characters and HTML special characters.
- Post type selection: Eris `elements()` generator over the six CPT keys.
- Featured-image presence: Eris `bool()` generator.
- Status values: Eris `elements()` over `['closed', 'expired', 'withdrawn', 'archived', 'publish', 'draft', 'pending']`.
- Robots.txt input string: Eris `string()` over printable ASCII lines.
- Role/label strings: Eris `string()` including empty string for edge cases.

### Example-based unit tests

| Test | Type | What is verified |
|---|---|---|
| Plugin guard with Yoast SEO class mocked | Unit | `wp_head` hooks absent; sitemap and robots.txt hooks present |
| Plugin guard with RankMath class mocked | Unit | Same as above |
| Plugin guard with The SEO Framework class mocked | Unit | Same as above |
| Canonical omitted on 404 | Unit | No `<link rel="canonical">` in head output |
| Canonical omitted on search | Unit | No `<link rel="canonical">` in head output |
| Canonical omitted on preview | Unit | No `<link rel="canonical">` in head output |
| OG tags omitted on 404 | Unit | No `og:*` meta tags in head output |
| Robots meta on draft post | Unit | `<meta name="robots" content="noindex, nofollow">` present |
| Robots meta on preview | Unit | `<meta name="robots" content="noindex, nofollow">` present |
| Robots meta on password-protected post | Unit | `<meta name="robots" content="noindex">` present |
| Robots meta when blog_public = 0 | Unit | `<meta name="robots" content="noindex, nofollow">` present |
| No robots meta on normal published post | Unit | No `<meta name="robots">` in head |

### Integration / smoke tests

These are verified manually or via WordPress CLI/HTTP requests against a local or staging environment:

| Check | Method |
|---|---|
| `/wp-sitemap.xml` lists all six CPT post-type sitemaps | HTTP GET, inspect XML |
| Published `tsa_course` post appears in its sitemap | HTTP GET, inspect URLs |
| Closed `tsa_job` post does not appear in its sitemap | HTTP GET, verify absent |
| `/robots.txt` contains `Disallow: /wp-admin/` and `Disallow: /wp-login.php` | HTTP GET |
| `accessibility.css` enqueued on public pages | View source / DevTools |
| Skip link is first focusable element in `<body>` | Keyboard navigation, Tab key |
| Skip link activates and moves focus to `#main-content` | Keyboard test |
| Focus outline visible on Tab through all interactive elements | Keyboard navigation |
| Mobile drawer transitions without animation under `prefers-reduced-motion` | DevTools emulation |
| Requirement 15 integration checks 1–10 | Manual walkthrough |

### CSS and manual accessibility checks

CSS correctness (focus outline colour contrast, skip link contrast, `.sr-only` clip values) is verified during QA against WCAG 2.2 AA criteria using a browser colour contrast checker. Keyboard navigation and screen-reader landmark tests are manual checks. Automated tools (e.g., Axe DevTools) are used as a supplementary scan, not as the primary evidence of conformance — per AGENTS.md §6.
