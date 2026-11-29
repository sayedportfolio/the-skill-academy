# Requirements Document

## Introduction

This feature adds cross-cutting SEO output and accessibility utilities to The Skill Academy WordPress website. All page templates across the six approved custom post types (`tsa_course`, `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`) and institutional pages are already implemented in previous specs. This feature layers the following on top of that existing work:

**SEO output (additions to `tsa-core` plugin under `includes/seo/`):**
- `class-tsa-seo.php` — document title filter, meta description tag, canonical URL tag, Open Graph tags (`og:title`, `og:description`, `og:url`, `og:image`), and robots meta tag.
- XML sitemap integration — register all six custom post types with the WordPress core sitemap provider so they appear in `/wp-sitemap.xml`.
- Robots.txt filtering — append `Disallow` rules for admin, preview, and draft-query routes.
- Conflict guard — every output action checks for the presence of common SEO plugins via `function_exists` or `class_exists` before outputting a tag, so no meta tag is duplicated if a plugin is later activated.

**Accessibility utilities (additions to `tsa-theme`):**
- `assets/css/utilities/accessibility.css` — focus-visible styles for all interactive elements, skip-link reveal animation, screen-reader-only utility class (`.sr-only`), and reduced-motion utility overrides.
- `inc/accessibility.php` — `body_class` filter additions and ARIA landmark helper template-part wrappers.

This feature does not introduce a third-party SEO plugin dependency, analytics, or performance optimizations. It does not duplicate work carried out by an SEO plugin if one is later installed.

## Glossary

- **SEO_Manager**: The class `TSA_SEO` in `wordpress/wp-content/plugins/tsa-core/includes/seo/class-tsa-seo.php` that owns all SEO output hooks.
- **Sitemap_Provider**: The WordPress core `WP_Sitemaps_Posts` integration used to include custom post types in `/wp-sitemap.xml`.
- **Robots_Filter**: The WordPress `robots_txt` filter callback that appends Disallow rules to the dynamically generated `robots.txt` response.
- **OG_Tags**: The five Open Graph `<meta>` elements (`og:type`, `og:title`, `og:description`, `og:url`, `og:image`) output in the `<head>`.
- **Canonical_Tag**: The `<link rel="canonical">` element output in the `<head>`.
- **Robots_Meta**: The `<meta name="robots">` element in the `<head>`, used to send `noindex` or `nofollow` directives to crawlers.
- **SEO_Title_Meta**: The per-post custom meta value stored under `_tsa_seo_title` as defined in Document 10.
- **SEO_Description_Meta**: The per-post custom meta value stored under `_tsa_seo_description` as defined in Document 10.
- **Skip_Link**: An anchor element rendered as the first focusable child of `<body>` that, when activated by keyboard, moves focus to `#main-content`.
- **SR_Only**: A CSS utility class that visually hides an element while keeping it accessible to screen readers.
- **Focus_Visible_Style**: A CSS rule using the `:focus-visible` pseudo-class that provides a visible keyboard focus indicator meeting WCAG 2.2 AA contrast requirements.
- **Reduced_Motion_Override**: A CSS rule inside a `@media (prefers-reduced-motion: reduce)` block that removes or replaces non-essential animation.
- **Body_Class_Filter**: The WordPress `body_class` filter used by `inc/accessibility.php` to append useful context classes to the `<body>` element.
- **TSA_Plugin**: The `tsa-core` plugin at `wordpress/wp-content/plugins/tsa-core/`.
- **TSA_Theme**: The custom WordPress theme at `wordpress/wp-content/themes/tsa-theme/`.
- **Brand_Palette**: The four approved CSS custom properties: `--tsa-color-aqua` (`#8AD6D1`), `--tsa-color-teal` (`#359FA0`), `--tsa-color-cream` (`#FFF0C5`), `--tsa-color-coral` (`#FF8C52`).
- **WP_Sitemaps**: The WordPress core sitemap subsystem introduced in WordPress 5.5, accessible under `/wp-sitemap.xml`.
- **Plugin_Conflict_Guard**: A conditional check (`function_exists`, `class_exists`, or `defined`) performed before each SEO output action to prevent tag duplication when a third-party SEO plugin is active.

---

## Requirements

### Requirement 1: Document Title Output

**User Story:** As a search-engine crawler discovering The Skill Academy website, I want every public page to carry an accurate, unique document title so that search listings correctly represent each page and course.

#### Acceptance Criteria

1. THE SEO_Manager SHALL hook into the WordPress `pre_get_document_title` filter and return a composed title string for every public page request.
2. WHEN the current request is a singular post of type `tsa_course`, `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, or `tsa_announcement`, THE SEO_Manager SHALL use the value of `_tsa_seo_title` as the base title if that meta value is non-empty; otherwise it SHALL fall back to `get_the_title()` for that post.
3. WHEN the current request is a WordPress Page (institutional page), THE SEO_Manager SHALL use `_tsa_seo_title` as the base title if non-empty; otherwise it SHALL fall back to `get_the_title()`.
4. WHEN the current request is a post-type archive or custom archive page registered by the TSA_Plugin, THE SEO_Manager SHALL return a descriptive archive title composed from the registered post-type label and the site name, separated by the separator defined in the `document_title_separator` filter.
5. THE SEO_Manager SHALL append the site name (from `get_bloginfo('name')`) to every composed title, separated by the value returned by `get_document_title_separator()`.
6. THE SEO_Manager SHALL NOT output an empty `<title>` element; if no title source yields a non-empty string, it SHALL fall back to the site name alone.
7. WHEN a Plugin_Conflict_Guard check detects that an active SEO plugin has already claimed `pre_get_document_title` with a higher or equal priority, THE SEO_Manager SHALL remove its own filter to avoid duplication, using `function_exists` or `class_exists` checks for Yoast SEO (`YoastSEO` class) and RankMath (`RankMath\Frontend\Head` class) before the hook is added.
8. THE SEO_Manager SHALL escape the returned title string with `esc_html()` applied before the string is used as an HTML attribute or rendered into the `<title>` element.

---

### Requirement 2: Meta Description Tag

**User Story:** As a search-engine crawler, I want a concise, relevant meta description on every public page so that search result snippets accurately describe the page content.

#### Acceptance Criteria

1. WHEN a Plugin_Conflict_Guard check confirms no active SEO plugin is outputting a `<meta name="description">` tag, THE SEO_Manager SHALL hook into `wp_head` to output exactly one `<meta name="description">` element per page request.
2. WHEN the current request is a singular post or page, THE SEO_Manager SHALL use the value of `_tsa_seo_description` as the content attribute if that meta value is non-empty.
3. WHEN `_tsa_seo_description` is empty for a singular post or page, THE SEO_Manager SHALL fall back to the post excerpt obtained via `get_the_excerpt()`, stripped of HTML with `wp_strip_all_tags()`.
4. WHEN neither `_tsa_seo_description` nor an excerpt is available, THE SEO_Manager SHALL omit the `<meta name="description">` tag rather than output an empty or fabricated description.
5. THE SEO_Manager SHALL truncate the description attribute value to a maximum of 160 characters using `mb_substr()`, preserving multibyte characters correctly for Bengali and English content.
6. THE SEO_Manager SHALL escape the description attribute value with `esc_attr()` before inserting it into the `content` attribute.
7. THE SEO_Manager SHALL NOT output more than one `<meta name="description">` element in a single page response.

---

### Requirement 3: Canonical URL Tag

**User Story:** As a search-engine crawler, I want a canonical URL in the `<head>` of every public page so that duplicate or paginated content is correctly attributed and indexed URLs remain stable.

#### Acceptance Criteria

1. WHEN a Plugin_Conflict_Guard check confirms no active SEO plugin is outputting a canonical tag, THE SEO_Manager SHALL hook into `wp_head` to output exactly one `<link rel="canonical">` element per public page request.
2. WHEN the current request is a singular post of any approved custom post type, THE SEO_Manager SHALL derive the canonical URL from `get_permalink()` for that post.
3. WHEN the current request is a WordPress Page, THE SEO_Manager SHALL derive the canonical URL from `get_permalink()` for that page.
4. WHEN the current request is an archive or category listing, THE SEO_Manager SHALL derive the canonical URL from `get_post_type_archive_link()` or the equivalent term archive link.
5. THE SEO_Manager SHALL escape the canonical URL with `esc_url()` before inserting it into the `href` attribute.
6. THE SEO_Manager SHALL NOT output a canonical tag on 404, search, or login pages.
7. WHEN WordPress is running in a preview context (`is_preview()` returns true), THE SEO_Manager SHALL NOT output a canonical tag.

---

### Requirement 4: Open Graph Meta Tags

**User Story:** As a visitor sharing a course or career update page on WhatsApp, Facebook, or LinkedIn, I want the shared link to display an accurate title, description, and representative image so that the preview is informative and encourages engagement.

#### Acceptance Criteria

1. WHEN a Plugin_Conflict_Guard check confirms no active SEO plugin is outputting Open Graph tags, THE SEO_Manager SHALL hook into `wp_head` to output the following OG_Tags on every public singular post or page: `og:type`, `og:title`, `og:description`, `og:url`, and `og:image`.
2. THE SEO_Manager SHALL set `og:type` to `article` for singular posts of all six custom post types, and to `website` for WordPress Pages, archives, and the front page.
3. THE SEO_Manager SHALL derive `og:title` from the same source resolution as the document title: `_tsa_seo_title` if non-empty, otherwise `get_the_title()`.
4. THE SEO_Manager SHALL derive `og:description` from the same source resolution as the meta description: `_tsa_seo_description` if non-empty, then excerpt, then omit the tag.
5. THE SEO_Manager SHALL derive `og:url` from the same canonical URL as Requirement 3.
6. WHEN a post has a featured image, THE SEO_Manager SHALL derive `og:image` from the URL of that attachment at a suitable large size using `get_the_post_thumbnail_url( $post_id, 'large' )`.
7. WHEN a post has no featured image, THE SEO_Manager SHALL omit the `og:image` tag rather than output a placeholder or fabricated image URL.
8. THE SEO_Manager SHALL escape all OG tag attribute values: `og:title` and `og:description` with `esc_attr()`, and `og:url` and `og:image` with `esc_url()`.
9. THE SEO_Manager SHALL NOT output OG_Tags on 404, search result, login, or WordPress admin pages.

---

### Requirement 5: Robots Meta Tag

**User Story:** As a site administrator, I want non-public pages (drafts, previews, password-protected posts) to send a `noindex` directive so that unfinished or private content never appears in search results.

#### Acceptance Criteria

1. WHEN the current request is for a post with `post_status` other than `publish`, THE SEO_Manager SHALL output `<meta name="robots" content="noindex, nofollow">` via `wp_head`.
2. WHEN the current request is a WordPress preview page (`is_preview()` returns true), THE SEO_Manager SHALL output `<meta name="robots" content="noindex, nofollow">`.
3. WHEN the current request is a password-protected post and the visitor has not provided the password, THE SEO_Manager SHALL output `<meta name="robots" content="noindex">`.
4. WHEN WordPress is configured with the "Discourage search engines" setting (`get_option('blog_public')` returns `'0'`), THE SEO_Manager SHALL output `<meta name="robots" content="noindex, nofollow">` on all public pages.
5. WHEN none of the above conditions apply and a Plugin_Conflict_Guard check confirms no active SEO plugin is outputting a robots meta tag, THE SEO_Manager SHALL NOT output a robots meta tag on normally indexable pages (allowing crawlers to index them by default).
6. THE SEO_Manager SHALL NOT output more than one `<meta name="robots">` element per page response.
7. THE SEO_Manager SHALL escape the `content` attribute value with `esc_attr()`.

---

### Requirement 6: XML Sitemap Registration

**User Story:** As a site administrator submitting the sitemap to search tools, I want all six custom post types to appear in `/wp-sitemap.xml` so that crawlers can discover every published course, job, news item, article, and announcement.

#### Acceptance Criteria

1. THE TSA_Plugin SHALL hook into `wp_sitemaps_post_types` to ensure all six custom post types (`tsa_course`, `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`) are included in the WP_Sitemaps post-type registry.
2. WHEN WordPress core sitemaps are enabled (the `wp_sitemaps_enabled` filter has not been disabled), THE TSA_Plugin SHALL confirm each custom post type is included in `/wp-sitemap.xml` by verifying its `show_in_sitemap` argument is set to `true` during post-type registration.
3. THE TSA_Plugin SHALL hook into `wp_sitemaps_posts_query_args` to filter sitemap queries for custom post types so that only posts with `post_status = 'publish'` are included.
4. THE TSA_Plugin SHALL NOT add draft, pending, private, or trashed posts to any sitemap index or sitemap URL set.
5. WHEN a job or opportunity post carries a status value of `closed`, `expired`, `withdrawn`, or `archived` in its `_tsa_job_status` or `_tsa_opportunity_status` meta field, THE TSA_Plugin SHALL exclude that post from the sitemap by filtering it out in the `wp_sitemaps_posts_query_args` callback via a `meta_query` argument.
6. IF WordPress core sitemaps are deactivated by another plugin or configuration, THE TSA_Plugin SHALL NOT introduce a parallel sitemap implementation; it SHALL rely exclusively on the WP_Sitemaps subsystem.

---

### Requirement 7: Robots.txt Filtering

**User Story:** As a site administrator, I want the dynamically generated `robots.txt` to disallow admin, staging, and query-string-based preview routes so that crawlers do not index private or incomplete pages.

#### Acceptance Criteria

1. THE SEO_Manager SHALL hook into the WordPress `robots_txt` filter to append additional `Disallow` directives to the response returned by WordPress's built-in robots.txt handler.
2. THE SEO_Manager SHALL append `Disallow: /wp-admin/` to the `User-agent: *` block of the robots.txt output.
3. THE SEO_Manager SHALL append `Disallow: /wp-login.php` to the `User-agent: *` block.
4. THE SEO_Manager SHALL append `Disallow: /?preview=` to the `User-agent: *` block to block preview query strings.
5. THE SEO_Manager SHALL append `Disallow: /?p=` to the `User-agent: *` block to block draft-access query strings.
6. THE SEO_Manager SHALL NOT overwrite or replace the existing robots.txt content generated by WordPress; it SHALL only append to the string passed to the filter callback.
7. WHEN the `WP_ENVIRONMENT_TYPE` constant is defined and set to `staging` or `development`, THE SEO_Manager SHALL prepend a `Disallow: /` directive under a `User-agent: *` block at the beginning of the robots.txt output to prevent all crawling of non-production environments.
8. ALL string values appended by THE SEO_Manager to the robots.txt output SHALL contain only ASCII characters and SHALL be validated against the expected `Disallow:` prefix pattern before concatenation.

---

### Requirement 8: Plugin Conflict Guard

**User Story:** As a site administrator who may later install an SEO plugin, I want the TSA-owned SEO output to yield gracefully to a supported SEO plugin so that no duplicate meta tags appear in the `<head>`.

#### Acceptance Criteria

1. THE SEO_Manager SHALL evaluate Plugin_Conflict_Guard conditions during the `init` hook, before any `wp_head` or `pre_get_document_title` hooks are registered.
2. THE SEO_Manager SHALL detect Yoast SEO by checking `class_exists('WPSEO_Frontend')` and, if the class exists, SHALL skip registering the document title filter, meta description hook, canonical tag hook, Open Graph hook, and robots meta hook.
3. THE SEO_Manager SHALL detect RankMath by checking `class_exists('RankMath')` and, if the class exists, SHALL apply the same skip logic as criterion 2.
4. THE SEO_Manager SHALL detect The SEO Framework by checking `class_exists('The_SEO_Framework\Load')` and, if the class exists, SHALL apply the same skip logic as criterion 2.
5. WHEN a Plugin_Conflict_Guard condition skips SEO output, THE SEO_Manager SHALL still register the XML sitemap post-type inclusion hooks, because WordPress core sitemap registration is independent of plugin-owned `<head>` output.
6. WHEN a Plugin_Conflict_Guard condition skips SEO output, THE SEO_Manager SHALL still register the robots.txt filter, because appending admin Disallow rules is a security concern independent of meta-tag duplication.
7. THE SEO_Manager SHALL NOT use `remove_action` on hooks belonging to third-party SEO plugins; it SHALL only conditionally skip adding its own hooks.

---

### Requirement 9: Focus-Visible Styles

**User Story:** As a keyboard user navigating The Skill Academy website, I want every interactive element to show a clear focus indicator when I move to it with the Tab key so that I always know which element is active.

#### Acceptance Criteria

1. THE TSA_Theme SHALL provide a CSS file at `assets/css/utilities/accessibility.css` that is enqueued on every public page via `wp_enqueue_style`.
2. THE accessibility.css file SHALL define a `:focus-visible` rule for all interactive elements — `a`, `button`, `input`, `select`, `textarea`, and `[tabindex]` — that renders a focus outline with a minimum offset of 2 px and a colour derived from `--tsa-color-teal` (`#359FA0`), verified to meet WCAG 2.2 AA contrast requirements against white and the approved cream and aqua backgrounds.
3. THE accessibility.css file SHALL suppress the default browser outline using `:focus:not(:focus-visible)` only, preserving the native outline for environments that do not support `:focus-visible`.
4. WHEN a user navigates to any anchor, button, or form control using the keyboard, THE TSA_Theme SHALL ensure the focus indicator is visible and not obscured by a sticky header, overlay, or animation element.
5. THE accessibility.css file SHALL NOT set `outline: none` or `outline: 0` without a corresponding `:focus-visible` replacement that provides equivalent visual prominence.

---

### Requirement 10: Skip Link

**User Story:** As a keyboard or screen-reader user, I want a skip navigation link at the top of every page so that I can bypass the repeated header and reach the main content directly without tabbing through every navigation item.

#### Acceptance Criteria

1. THE TSA_Theme SHALL render a skip link as the first focusable element inside `<body>` on every public page, with `href="#main-content"`.
2. THE accessibility.css file SHALL implement a CSS reveal pattern for the skip link: the link SHALL be visually hidden by default using an off-screen transform (`translate(-100%, 0)` or equivalent), and SHALL become fully visible and in-flow when it receives focus, using a CSS transition that respects `prefers-reduced-motion`.
3. WHEN the skip link is activated, the browser focus SHALL move to the element with `id="main-content"`, which is the `<main>` landmark already present in all page templates.
4. THE skip link SHALL have accessible link text that describes its action, using a string such as "Skip to main content" or the approved equivalent in the active interface language.
5. THE skip link, when visible, SHALL meet WCAG 2.2 AA contrast requirements against its background, using the Brand_Palette colours.
6. WHEN `prefers-reduced-motion: reduce` is active, THE accessibility.css file SHALL replace the transform-based reveal animation with an immediate visibility change, so the skip link appears without motion.

---

### Requirement 11: Screen-Reader-Only Utility

**User Story:** As a screen-reader user, I want icon-only controls (menu button, close button, share buttons) to carry accessible text that is hidden from sighted users so that I know what each control does.

#### Acceptance Criteria

1. THE accessibility.css file SHALL define a `.sr-only` utility class that visually hides its element while keeping it in the accessibility tree, using the established clip-rect technique: `position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0`.
2. THE TSA_Theme SHALL use the `.sr-only` class on all icon-only interactive controls, including the mobile menu open button, the drawer close button, and share action buttons, to supply their accessible names as visually hidden `<span>` elements.
3. THE `.sr-only` class SHALL NOT be applied to elements that must be focusable; for focusable skip links, the Skip_Link reveal pattern from Requirement 10 SHALL be used instead.

---

### Requirement 12: Reduced-Motion Utilities

**User Story:** As a user who has configured their operating system to reduce motion, I want all non-essential animations on the site to be suppressed so that I am not affected by motion that could cause discomfort.

#### Acceptance Criteria

1. THE accessibility.css file SHALL include a `@media (prefers-reduced-motion: reduce)` block that sets `animation-duration`, `animation-iteration-count`, `transition-duration`, and `transition-delay` to `0.01ms` for `*` and `*::before`, `*::after` within that block, disabling effectively all CSS animations and transitions site-wide when reduced motion is requested.
2. WHEN the reduced-motion media query is active, THE TSA_Theme SHALL ensure the mobile navigation drawer transitions to its open and closed states immediately, without the slide animation.
3. WHEN the reduced-motion media query is active, THE TSA_Theme SHALL ensure button hover and active state changes remain visually distinct through colour or border changes rather than positional transforms, so interactive feedback is preserved without motion.
4. THE accessibility.css rules applied under `prefers-reduced-motion: reduce` SHALL NOT remove loading spinners or form submission feedback states, because these communicate essential status information.
5. THE `@media (prefers-reduced-motion: reduce)` block in accessibility.css SHALL NOT duplicate individual component animation rules; it SHALL act as a site-wide override layer, allowing component-specific CSS to remain unchanged.

---

### Requirement 13: Body Class Filter

**User Story:** As a front-end developer building CSS rules for specific page contexts, I want the `<body>` element to carry meaningful context classes so that I can write targeted CSS without adding inline logic to templates.

#### Acceptance Criteria

1. THE TSA_Theme SHALL include a PHP file at `inc/accessibility.php` that is loaded from `functions.php` using `require_once`.
2. THE `inc/accessibility.php` file SHALL hook a callback to the WordPress `body_class` filter to append the following context classes when applicable:
   - `tsa-is-singular-course` when `is_singular('tsa_course')` is true.
   - `tsa-is-singular-job` when `is_singular('tsa_job')` is true.
   - `tsa-is-singular-opportunity` when `is_singular('tsa_opportunity')` is true.
   - `tsa-is-singular-news` when `is_singular('tsa_news')` is true.
   - `tsa-is-singular-article` when `is_singular('tsa_article')` is true.
   - `tsa-is-singular-announcement` when `is_singular('tsa_announcement')` is true.
   - `tsa-is-archive-career-updates` when the current page is any post-type archive for `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, or `tsa_announcement`.
   - `tsa-has-featured-image` when the current singular post has a featured image.
   - `tsa-no-featured-image` when the current singular post does not have a featured image.
3. THE `inc/accessibility.php` body_class callback SHALL return the modified `$classes` array and SHALL NOT echo any output directly.
4. THE `inc/accessibility.php` file SHALL NOT duplicate any class already added by WordPress core body_class output for the same condition.

---

### Requirement 14: ARIA Landmark Helpers

**User Story:** As a screen-reader user navigating by landmark regions, I want all major page sections to carry correct ARIA roles and labels so that I can jump directly to the section I need.

#### Acceptance Criteria

1. THE `inc/accessibility.php` file SHALL define a PHP function `tsa_landmark_attrs( $role, $label = '' )` that returns an escaped HTML attribute string containing `role="{role}"` and, if `$label` is non-empty, `aria-label="{label}"`.
2. WHEN `$label` is non-empty, the returned string SHALL include `aria-label` with the value escaped using `esc_attr()`.
3. WHEN `$role` is an empty string, THE `tsa_landmark_attrs` function SHALL return an empty string without outputting any HTML attributes.
4. THE TSA_Theme template files SHALL use `tsa_landmark_attrs()` to add landmark attributes to the Career & Updates hub section (`role="region"` with an `aria-label` such as "Career & Updates"), the course listing section, and the homepage feature sections, ensuring these regions are navigable by landmark.
5. THE `tsa_landmark_attrs` function SHALL be available to all template files included after `inc/accessibility.php` is loaded in `functions.php`.

---

### Requirement 15: SEO Output Integration Tests (Verifiable Checks)

**User Story:** As a developer verifying the implementation, I want a defined set of verifiable acceptance checks so that I can confirm SEO and accessibility outputs are correct before QA testing begins.

#### Acceptance Criteria

1. WHEN a published `tsa_course` post with a non-empty `_tsa_seo_title` is requested, THE SEO_Manager SHALL produce a `<title>` element whose content matches `{seo_title} {separator} {site_name}`.
2. WHEN a published `tsa_course` post with no `_tsa_seo_title` is requested, THE SEO_Manager SHALL produce a `<title>` element whose content matches `{post_title} {separator} {site_name}`.
3. WHEN a published `tsa_course` post with a featured image is requested, THE SEO_Manager SHALL include an `og:image` meta tag whose `content` value is a valid absolute URL resolving to that image.
4. WHEN a draft `tsa_course` post is requested while logged in as an authorized preview user, THE SEO_Manager SHALL include `<meta name="robots" content="noindex, nofollow">` in the `<head>`.
5. WHEN a request is made to `/wp-sitemap.xml`, THE Sitemap_Provider SHALL include URL entries for published `tsa_course`, `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, and `tsa_announcement` posts.
6. WHEN a request is made to `/robots.txt`, THE Robots_Filter output SHALL contain `Disallow: /wp-admin/` and `Disallow: /wp-login.php`.
7. WHEN a keyboard user reaches the skip link and activates it, THE TSA_Theme SHALL move focus to `#main-content` without a full page reload.
8. WHEN a user navigates by keyboard to any anchor or button element, THE TSA_Theme SHALL render a visible focus indicator that is not obscured by any overlapping element.
9. WHEN `prefers-reduced-motion: reduce` is active in the browser, THE TSA_Theme SHALL render the mobile navigation drawer open and close state without CSS slide transitions.
10. FOR ALL public singular posts and pages, THE SEO_Manager SHALL produce no more than one `<link rel="canonical">` element and no more than one `<meta name="description">` element in the `<head>`.
