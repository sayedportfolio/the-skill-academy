# Requirements Document

## Introduction

This feature implements the remaining static and generic page templates for The Skill Academy WordPress theme (`tsa-theme`). It covers six PHP template files and one CSS file:

- `page-about.php` — About page at `/about/`
- `page-contact.php` — Contact page at `/contact/`
- `page-privacy-policy.php` — Privacy Policy page at `/privacy-policy/`
- `page.php` — Generic fallback for any WordPress Page not covered by a specific template
- `single.php` — Generic fallback for standard WordPress Posts
- `search.php` — Search results page
- `assets/css/pages/static.css` — Styles scoped to these templates

The global header, footer, breadcrumb, pagination, the enquiry form template part (`template-parts/forms/enquiry-form.php`), and the `404.php` template are already implemented and must be reused without modification. The six approved custom post types (`tsa_course`, `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`) are managed by the `tsa-core` plugin and their own specialist templates; this feature provides the institutional and fallback layer only.

All pending business content (contact details, mission statement, vision, institute overview) is strictly off-limits for invention. Such fields must render HTML comments in development contexts. All output must be escaped at the point of output using context-appropriate WordPress functions.

## Glossary

- **About_Template**: `page-about.php` — the WordPress page template that renders `/about/`.
- **Contact_Template**: `page-contact.php` — the WordPress page template that renders `/contact/`.
- **Privacy_Template**: `page-privacy-policy.php` — the WordPress page template that renders `/privacy-policy/`.
- **Generic_Page_Template**: `page.php` — the WordPress fallback template for all Pages without a specific template.
- **Generic_Post_Template**: `single.php` — the WordPress fallback template for standard blog Posts.
- **Search_Template**: `search.php` — the template that renders WordPress search results.
- **Static_Styles**: `assets/css/pages/static.css` — the CSS file scoped to this feature's templates.
- **Enquiry_Form**: The existing template part at `template-parts/forms/enquiry-form.php` implemented by the `tsa-enquiry-form` spec.
- **TSA_Theme**: The custom WordPress theme at `wordpress/wp-content/themes/tsa-theme/`.
- **TSA_Plugin**: The `tsa-core` plugin at `wordpress/wp-content/plugins/tsa-core/`.
- **Breadcrumb**: The existing template part at `template-parts/global/breadcrumb.php` from the `tsa-theme-global` spec.
- **Content_Placeholder**: An HTML comment in the form `<!-- TODO: [description of pending content] -->` used to mark positions where verified institute content must be inserted before publication; visible only in page source, never rendered as visible text.
- **Page_Container**: The `.tsa-container` wrapper div that constrains content to the approved maximum width.
- **Brand_Palette**: The four approved CSS custom properties: `--tsa-color-aqua` (`#8AD6D1`), `--tsa-color-teal` (`#359FA0`), `--tsa-color-cream` (`#FFF0C5`), `--tsa-color-coral` (`#FF8C52`).

---

## Requirements

### Requirement 1: About Page Template Structure

**User Story:** As a prospective learner visiting `/about/`, I want to read accurate institute information so that I can decide whether The Skill Academy suits my learning goals.

#### Acceptance Criteria

1. THE About_Template SHALL call `get_header()` as its first output action and `get_footer()` as its final output action.
2. THE About_Template SHALL render a `<main>` element with `id="main-content"` as the primary content landmark.
3. THE About_Template SHALL include the Breadcrumb template part, rendering the breadcrumb trail `Home → About`.
4. THE About_Template SHALL render the WordPress page title using `get_the_title()` escaped with `esc_html()` inside an `<h1>` element.
5. THE About_Template SHALL output the WordPress page content using `the_content()` immediately after the `<h1>`, allowing the CMS administrator to supply the full institute narrative through the editor.
6. WHEN the WordPress page has no published content in its body, THE About_Template SHALL render a Content_Placeholder comment `<!-- TODO: Institute overview copy required from authorized representative -->` in the HTML source; this placeholder SHALL NOT be rendered as visible text in the browser.
7. THE About_Template SHALL render a named section for the mission statement; the section SHALL check for a custom field value and, IF the value is empty or absent, SHALL render a Content_Placeholder comment `<!-- TODO: Mission statement required from authorized representative -->` rather than any invented text.
8. THE About_Template SHALL render a named section for the vision statement; the section SHALL check for a custom field value and, IF the value is empty or absent, SHALL render a Content_Placeholder comment `<!-- TODO: Vision statement required from authorized representative -->` rather than any invented text.
9. THE About_Template SHALL render a named section for the learning approach; the section SHALL check for a custom field value and, IF the value is empty or absent, SHALL render a Content_Placeholder comment `<!-- TODO: Learning approach copy required from authorized representative -->` rather than any invented text.
10. THE About_Template SHALL NOT render any invented founding date, faculty biography, award, affiliation, accreditation, infrastructure claim, student count, or outcome statistic.
11. THE About_Template SHALL render a call-to-action section containing at minimum one link to `/courses/` using `home_url('/courses/')` and one link to `/contact/` using `home_url('/contact/')`.
12. ALL URLs in THE About_Template SHALL be generated with WordPress URL functions (`home_url()`, `get_permalink()`) and escaped with `esc_url()`; no domain or absolute path SHALL be hardcoded.
13. THE About_Template file SHALL include a WordPress template comment header declaring `Template Name: About` so that the WordPress admin's Page Attributes screen exposes it as a selectable template.

---

### Requirement 2: About Page Custom Fields

**User Story:** As a CMS administrator, I want dedicated fields in the WordPress admin for the mission, vision, and learning approach so that I can supply institute-approved content without editing template code.

#### Acceptance Criteria

1. THE TSA_Plugin SHALL register a meta box titled "About Page Content" that appears on the Edit Page screen exclusively when the page slug is `about` or the page template is `page-about.php`.
2. THE TSA_Plugin meta box SHALL provide three textarea fields with the keys `tsa_about_mission`, `tsa_about_vision`, and `tsa_about_approach`.
3. WHEN a CMS user saves the About page, THE TSA_Plugin SHALL sanitize each field value using `sanitize_textarea_field()` before storing it via `update_post_meta()`.
4. THE TSA_Plugin meta box SHALL protect its save action with a nonce verified using `wp_verify_nonce()` with an action string of `tsa_about_meta_save`.
5. THE TSA_Plugin meta box save handler SHALL verify that the current user has the `edit_post` capability for the page being saved before writing any meta value.
6. THE About_Template SHALL retrieve mission, vision, and approach values using `get_post_meta( get_the_ID(), '{key}', true )` where `{key}` is each field's key; retrieved values SHALL be escaped with `esc_html()` or `wp_kses_post()` before output.

---

### Requirement 3: Contact Page Template Structure

**User Story:** As a visitor to `/contact/`, I want to see all verified ways to reach the institute and submit an enquiry so that I can get the help I need.

#### Acceptance Criteria

1. THE Contact_Template SHALL call `get_header()` as its first output action and `get_footer()` as its final output action.
2. THE Contact_Template SHALL render a `<main>` element with `id="main-content"` as the primary content landmark.
3. THE Contact_Template SHALL render the WordPress page title using `get_the_title()` escaped with `esc_html()` inside an `<h1>` element.
4. THE Contact_Template SHALL output the WordPress page introduction using `the_content()` immediately after the `<h1>`.
5. THE Contact_Template SHALL render a contact-methods section that reads each contact value from a WordPress option or custom field; WHEN a contact field is empty, THE Contact_Template SHALL render a Content_Placeholder comment in the HTML source and SHALL omit the corresponding visible element entirely from the rendered page.
6. THE Contact_Template SHALL NOT render any fabricated phone number, email address, WhatsApp link, postal address, map destination, or social URL under any circumstance.
7. THE Contact_Template SHALL include the Enquiry_Form template part using `get_template_part( 'template-parts/forms/enquiry-form', null, array( 'context' => 'general' ) )`, where `null` is the name slug and the third argument is the args array passed to the template part as `$args`.
8. THE Contact_Template SHALL render a visible link to the Privacy Policy page adjacent to the Enquiry_Form section, using `get_privacy_policy_url()` and escaped with `esc_url()`.
9. ALL user-visible contact values output by THE Contact_Template SHALL be escaped with the appropriate WordPress escaping function (`esc_html()`, `esc_url()`, `esc_attr()`) at the point of output.
10. THE Contact_Template file SHALL include a WordPress template comment header declaring `Template Name: Contact` so that the WordPress admin's Page Attributes screen exposes it as a selectable template.

---

### Requirement 4: Contact Page Contact-Method Options

**User Story:** As a site administrator, I want to manage the institute's verified contact details through the WordPress admin so that the Contact page always shows only confirmed information.

#### Acceptance Criteria

1. THE TSA_Plugin SHALL register a settings page or meta box that exposes fields for: phone number, WhatsApp link URL, email address, full postal address (textarea), and a Google Maps or directions URL.
2. WHEN a CMS user saves a contact field, THE TSA_Plugin SHALL sanitize the value using the appropriate WordPress function: `sanitize_text_field()` for phone and address, `sanitize_email()` for email, `esc_url_raw()` for URL fields.
3. THE TSA_Plugin SHALL validate the email field using `is_email()` on save; IF the value is not a valid email format, THE TSA_Plugin SHALL discard the value and display an admin notice rather than storing an invalid address.
4. THE TSA_Plugin SHALL validate URL fields using `esc_url_raw()` on save; malformed values SHALL be discarded and replaced with an empty string.
5. THE TSA_Plugin settings form for contact details SHALL use a WordPress nonce and restrict access to users with `manage_options` capability.
6. THE Contact_Template SHALL retrieve each contact value using `get_option()` with the keys registered by THE TSA_Plugin.
7. WHEN a phone value is present, THE Contact_Template SHALL render it inside an `<a href="tel:{phone}">` element with the value escaped using `esc_attr()` for the attribute and `esc_html()` for the visible text.
8. WHEN a WhatsApp URL is present, THE Contact_Template SHALL render it as an anchor with `esc_url()` applied to the href.
9. WHEN an email address is present, THE Contact_Template SHALL render it inside an `<a href="mailto:{email}">` element with both the attribute and visible text escaped.
10. WHEN a postal address is present, THE Contact_Template SHALL render it inside a `<address>` element with the value escaped using `esc_html()`.
11. WHEN a maps URL is present, THE Contact_Template SHALL render it as an anchor directing visitors to the external map destination, escaped with `esc_url()`.
12. WHEN any contact value is absent, THE Contact_Template SHALL render a Content_Placeholder comment and MUST NOT render an empty `<a>` or `<address>` element.

---

### Requirement 5: Privacy Policy Page Template

**User Story:** As a visitor who wants to understand how my data is used, I want to access a readable Privacy Policy page so that I can make an informed decision about submitting an enquiry.

#### Acceptance Criteria

1. THE Privacy_Template SHALL call `get_header()` as its first output action and `get_footer()` as its final output action.
2. THE Privacy_Template SHALL render a `<main>` element with `id="main-content"` as the primary content landmark.
3. THE Privacy_Template SHALL render the WordPress page title inside an `<h1>` using `get_the_title()` escaped with `esc_html()`.
4. THE Privacy_Template SHALL output the page body using `the_content()` inside a readable-width text container so that the full privacy content supplied through the WordPress editor is displayed.
5. THE Privacy_Template SHALL use WordPress's built-in `get_the_privacy_policy_link()` or the page assigned as the privacy policy via `Settings → Privacy` where applicable.
6. THE Privacy_Template SHALL NOT invent, hardcode, or paraphrase any privacy policy wording; all visible content SHALL come exclusively from `the_content()` as supplied by the authorized CMS user.
7. THE Privacy_Template SHALL apply the `.tsa-prose` typography container (or its equivalent from the established theme conventions) to the content area so that heading hierarchy, paragraph spacing, and list styles are consistent with the rest of the site.
8. THE Privacy_Template SHALL NOT render any section header or structural label (such as "What we collect") that is not already present in the CMS page content; the template wraps content only.
9. THE Privacy_Template file SHALL include a WordPress template comment header declaring `Template Name: Privacy Policy` so that the WordPress admin's Page Attributes screen exposes it as a selectable template; the template SHALL also include the Breadcrumb template part for the trail `Home → Privacy Policy`, consistent with the breadcrumb guidance in Document 07 §6.4.

---

### Requirement 6: Generic Page Fallback Template

**User Story:** As a CMS administrator who creates a new WordPress Page without assigning a specific template, I want it to render correctly within the site layout so that additional pages can be published without code changes.

#### Acceptance Criteria

1. THE Generic_Page_Template SHALL call `get_header()` as its first output action and `get_footer()` as its final output action.
2. THE Generic_Page_Template SHALL render a `<main>` element with `id="main-content"` as the primary content landmark.
3. THE Generic_Page_Template SHALL include the Breadcrumb template part for pages that are not the homepage.
4. THE Generic_Page_Template SHALL loop using `while ( have_posts() ) : the_post();` to handle standard WordPress page loop behaviour.
5. WITHIN the loop, THE Generic_Page_Template SHALL render the page title inside an `<h1>` using `get_the_title()` escaped with `esc_html()`.
6. WITHIN the loop, THE Generic_Page_Template SHALL output the page body using `the_content()`.
7. THE Generic_Page_Template SHALL NOT render any invented content, navigation items, or structural sections beyond what comes from WordPress's loop functions.
8. THE Generic_Page_Template SHALL be a valid WordPress template file, meaning it SHALL contain the template comment header `Template Name:` only if a named template is desired; as a generic fallback it SHALL use no `Template Name` tag so WordPress selects it automatically.

---

### Requirement 7: Generic Single Post Fallback Template

**User Story:** As a CMS administrator who publishes a standard WordPress Post, I want it to render correctly within the site layout so that blog or general posts have a usable display without a custom template.

#### Acceptance Criteria

1. THE Generic_Post_Template SHALL call `get_header()` as its first output action and `get_footer()` as its final output action.
2. THE Generic_Post_Template SHALL render a `<main>` element with `id="main-content"` as the primary content landmark.
3. THE Generic_Post_Template SHALL include the Breadcrumb template part.
4. THE Generic_Post_Template SHALL loop using `while ( have_posts() ) : the_post();`.
5. WITHIN the loop, THE Generic_Post_Template SHALL render the post title inside an `<h1>` using `get_the_title()` escaped with `esc_html()`.
6. WITHIN the loop, THE Generic_Post_Template SHALL render the post publication date using `get_the_date()` inside a `<time>` element with a `datetime` attribute set to `get_the_date('c')`, both escaped with `esc_attr()` and `esc_html()` respectively.
7. WITHIN the loop, THE Generic_Post_Template SHALL output the post body using `the_content()`.
8. THE Generic_Post_Template SHALL NOT render any comments section, author bio, or social sharing for standard Posts in Release 1; these may be added in a future phase.
9. THE Generic_Post_Template SHALL NOT render posts of the custom post types `tsa_course`, `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, or `tsa_announcement`; WordPress's template hierarchy ensures those types use their own specialist templates, and this requirement confirms no fallback logic bridges them.

---

### Requirement 8: Search Results Template — Layout and Results Display

**User Story:** As a visitor who uses WordPress's built-in search, I want to see relevant page and content results with enough context to identify what I am looking for.

#### Acceptance Criteria

1. THE Search_Template SHALL call `get_header()` as its first output action and `get_footer()` as its final output action.
2. THE Search_Template SHALL render a `<main>` element with `id="main-content"` as the primary content landmark.
3. THE Search_Template SHALL render an `<h1>` heading that includes the sanitized search term using `get_search_query()`.
4. THE Search_Template SHALL loop using `while ( have_posts() ) : the_post();` to render each result.
5. WITHIN the results loop, THE Search_Template SHALL render each result as a card containing: the post title linked to its permalink, a short excerpt using `get_the_excerpt()` escaped with `esc_html()`, the canonical permalink escaped with `esc_url()`, and a post-type label derived from the post's registered post-type labels.
6. The post-type label SHALL be retrieved using `get_post_type_object( get_post_type() )->labels->singular_name` and escaped with `esc_html()` before output.
7. THE Search_Template SHALL NOT display results for posts with a status other than `publish`; WordPress's default search query excludes drafts and private posts, and THE Search_Template SHALL not override this behaviour.
8. THE Search_Template SHALL NOT display results for the custom post types `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, or `tsa_announcement` in the default search results, as those types have dedicated category listing pages; this exclusion SHALL be implemented using `pre_get_posts` in THE TSA_Plugin or THE TSA_Theme's `functions.php`, not by filtering results inside the template.
9. WHEN the search query returns more results than the site's `posts_per_page` setting, THE Search_Template SHALL include the Pagination template part from the already-implemented global components.

---

### Requirement 9: Search Results Template — Empty and Error States

**User Story:** As a visitor who searches for a term with no results, I want a helpful message and suggested next steps so that I am not left at a dead end.

#### Acceptance Criteria

1. WHEN `have_posts()` returns false, THE Search_Template SHALL render an empty-state section in place of the results list.
2. THE empty-state section SHALL include a visible heading indicating no results were found, the sanitized search query displayed back to the visitor using `get_search_query()` escaped with `esc_html()`, a suggestion to try a different term, a link to `/courses/` using `home_url('/courses/')` escaped with `esc_url()`, and a link to `/contact/` using `home_url('/contact/')` escaped with `esc_url()`.
3. THE empty-state section SHALL NOT fabricate sample results, placeholder course names, or any invented content.
4. WHEN `get_search_query()` returns an empty string (a visitor reaches the search page without a query), THE Search_Template SHALL render the empty-state section with a prompt to enter a search term rather than displaying a confusing "0 results for ''" message.
5. THE Search_Template SHALL render a search input form in the empty-state section using `get_search_form()` so the visitor can refine their query without navigating away.

---

### Requirement 10: Search Results — Custom Post Type Exclusion

**User Story:** As a site administrator, I want the global WordPress search to exclude the custom post types that have their own dedicated listing pages so that search results are not duplicated or confusing.

#### Acceptance Criteria

1. THE TSA_Theme `functions.php` or THE TSA_Plugin SHALL hook into `pre_get_posts` to exclude `tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, and `tsa_announcement` from the main search query on the search results page.
2. THE `pre_get_posts` callback SHALL apply only WHEN `$query->is_search()` is true AND `$query->is_main_query()` is true AND `is_admin()` is false, to avoid interfering with admin queries.
3. THE `pre_get_posts` callback SHALL explicitly include the post types `post` and `page` and `tsa_course` in the modified query's `post_type` argument so that course pages remain discoverable through search.
4. THE `pre_get_posts` callback SHALL NOT modify queries in the WordPress admin area.
5. WHEN the `pre_get_posts` modification is applied, drafts and private posts SHALL remain excluded from search results, as confirmed by the standard WordPress search behaviour.

---

### Requirement 11: Static CSS — Brand Consistency

**User Story:** As a visitor viewing any of the static pages, I want a consistent visual experience that matches the rest of the site so that the pages feel part of one coherent brand.

#### Acceptance Criteria

1. THE Static_Styles file SHALL use only the four Brand_Palette CSS custom properties and the neutral scale tokens already defined in the theme's `style.css`; no additional colours SHALL be introduced.
2. THE Static_Styles SHALL define layout styles for the About page sections (institute overview, mission, vision, learning approach, CTA block) using the approved spacing tokens (`--tsa-space-*`).
3. THE Static_Styles SHALL define layout styles for the Contact page contact-methods section and the form wrapper.
4. THE Static_Styles SHALL define a `.tsa-prose` content container that applies comfortable reading-column widths (maximum approximately 70 ch), paragraph spacing, heading hierarchy spacing, and list indentation, to be used by Privacy_Template and Generic_Page_Template.
5. THE Static_Styles SHALL define styles for the Search_Template results list, result cards, and empty-state section.
6. THE Static_Styles SHALL be mobile-first: base styles SHALL target the smallest supported viewport (320 px) and SHALL use `@media (min-width: …)` breakpoints aligned with the approved breakpoint tokens from Document 08 (`breakpoint-md`: 768 px, `breakpoint-lg`: 992 px).
7. THE Static_Styles SHALL provide button, link, and focus-ring styles for the CTA block on the About page and the empty-state section on the Search page that are consistent with the existing `.tsa-btn` conventions established in the theme.
8. WHEN `prefers-reduced-motion: reduce` is active, THE Static_Styles SHALL suppress or replace any entrance animations defined in the About page section reveal rules with an immediate visible state.
9. THE Static_Styles file SHALL be enqueued by THE TSA_Theme `functions.php` using `wp_enqueue_style` only on the pages that use these templates, keyed to the pages via `is_page_template()`, `is_search()`, or `is_singular('post')` conditional checks.

---

### Requirement 12: Accessibility — All Static Templates

**User Story:** As a visitor using a keyboard or screen reader, I want all static and fallback pages to be fully navigable and readable without relying on a mouse or visual cues alone.

#### Acceptance Criteria

1. EVERY static template (About, Contact, Privacy, Generic Page, Generic Post, Search) SHALL use a single `<h1>` as the page's primary heading and SHALL NOT use an `<h1>` for any other heading on the same rendered page.
2. EVERY static template SHALL place all page-specific content inside the `<main id="main-content">` landmark, consistent with the existing `tsa-404` pattern.
3. EVERY anchor element in THE static templates that serves as navigation or a call to action SHALL have descriptive visible text; no anchor SHALL contain only an icon with no accessible label.
4. WHEN THE Contact_Template renders a phone link, it SHALL include a visually hidden `<span>` or `aria-label` that includes the full readable label (for example "Call the institute at …") to prevent screen readers from reading a numeric string ambiguously.
5. THE Search_Template result cards SHALL use `<article>` elements with an accessible name derived from the post title, so that screen readers can announce each result as a discrete item.
6. ALL templates SHALL respect the site's existing skip-to-content link provided by the global header; no template-specific element SHALL receive focus before the skip link.
7. WHEN THE About_Template, Contact_Template, or Search_Template renders a section with a heading, the heading level following `<h1>` SHALL be `<h2>` and nested sub-headings SHALL be `<h3>` or lower, with no levels skipped.
8. THE Static_Styles SHALL ensure that text colour on all section backgrounds passes WCAG 2.2 AA contrast ratio requirements (minimum 4.5:1 for normal text, 3:1 for large text); colour combinations using Brand_Palette values SHALL be verified against these ratios before the feature is marked complete.
9. ALL form elements in THE Contact_Template (provided by Enquiry_Form) are inherited from the existing `tsa-enquiry-form` spec; this requirement confirms that THE Contact_Template SHALL pass the form's template arguments correctly so the Enquiry_Form's accessibility features remain intact.

---

### Requirement 13: Output Escaping and Security

**User Story:** As the institute, I want every piece of content output by the static templates to be safely escaped so that no cross-site scripting vulnerability is introduced.

#### Acceptance Criteria

1. EVERY variable, option value, post-meta value, or dynamic string output by any static template SHALL be escaped at the point of output using the context-appropriate WordPress function: `esc_html()` for text nodes, `esc_attr()` for HTML attributes, `esc_url()` for href and src attributes, and `wp_kses_post()` for trusted HTML content fields.
2. THE static templates SHALL NOT use `echo` on any raw PHP variable, `get_option()` return value, or `get_post_meta()` return value without escaping.
3. THE static templates SHALL call `sanitize_text_field()` on `get_search_query()` before including the value in any structural string; `esc_html()` SHALL also be applied before final echo.
4. THE static templates SHALL NOT use `extract()`, `eval()`, or `create_function()`.
5. THE Contact_Template SHALL NOT output any server-generated email address or phone number in a plain-text format that trivially exposes it to email-harvesting scrapers; it SHALL use HTML entity encoding or the WordPress email obfuscation pattern where the option value contains an email address.
6. THE TSA_Plugin meta box and settings page save handlers SHALL all verify nonces and check user capabilities before writing any data, as stated in Requirements 2 and 4 above.
7. THE `pre_get_posts` callback (Requirement 10) SHALL NOT expose any private post data to unauthenticated visitors.

---

### Requirement 14: Content Accuracy and No Invented Facts

**User Story:** As the institute, I want to ensure no unverified business information appears on the static pages so that visitors receive only confirmed, accurate content.

#### Acceptance Criteria

1. THE About_Template SHALL NOT render any invented text for the institute name, mission, vision, learning approach, founding year, number of students, success rates, awards, accreditations, affiliated bodies, faculty names, or facility descriptions.
2. THE Contact_Template SHALL NOT render any invented or assumed phone number, email address, WhatsApp contact, postal address, map link, or social media URL.
3. THE Privacy_Template SHALL NOT render any privacy policy wording that is not supplied through `the_content()` by an authorized CMS user.
4. THE Search_Template empty state SHALL NOT display any fictional course names, job titles, or article titles as example results.
5. ALL Content_Placeholder comments in the About and Contact templates SHALL use the exact format `<!-- TODO: [specific description of what is pending] -->` and SHALL be present only in page source; they SHALL NOT appear as visible text in any browser under any circumstance.
6. THE Generic_Page_Template and Generic_Post_Template SHALL NOT inject any structural copy or section headings that are not part of `the_content()` as supplied by the CMS.
7. WHEN no custom field value exists for a mission, vision, or approach section and the About page has not been assigned that content through the CMS, THE About_Template SHALL omit the visible section wrapper element entirely rather than rendering an empty container or any placeholder visible text.
