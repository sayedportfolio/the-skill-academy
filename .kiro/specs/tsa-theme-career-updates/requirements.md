# Requirements Document

## Introduction

This feature implements the complete Career & Updates section of The Skill Academy public website theme (`tsa-theme`). It covers the hub page at `/career-updates/`, five archive listing pages, five single detail pages, three shared template parts (item card, source attribution, share buttons), and the accompanying CSS file.

The Career & Updates section is an information and publishing module — not a job marketplace or application platform. It allows visitors to discover external job notifications, career opportunities, news and updates, educational articles, and official institute announcements, all managed through the unified WordPress CMS.

The five content types are already registered as WordPress custom post types (`tsa_job`, `tsa_opportunity`, `tsa_news`, `tsa_article`, `tsa_announcement`) with their meta keys and taxonomies. The global header, footer, breadcrumb, and pagination template parts are also already built. This feature builds the Career & Updates–specific templates on top of that foundation.

**Approved source documents:** BRD v1.0, PRD v1.3, SRS v1.3, Sitemap v1.3, User Flows v1.0, Content Specification v1.0 §5, UI/UX Specification v1.1 §§7.5–7.7, Design System v1.0, Database & API Specification v1.0 §§5.2–5.6, Testing & Acceptance Specification v1.0 §§6.4, 7.

---

## Glossary

- **Career_Updates_Hub**: The page template rendered at `/career-updates/` (`page-career-updates.php`).
- **Archive_Template**: A WordPress archive template that renders the listing page for one content type (e.g. `archive-tsa_job.php`).
- **Single_Template**: A WordPress single-post template that renders the full detail page for one content item.
- **Item_Card**: The shared template part (`template-parts/career-updates/item-card.php`) used to render a content item in listing contexts.
- **Source_Attribution**: The shared template part (`template-parts/career-updates/source-attribution.php`) that renders an external source name and URL.
- **Share_Buttons**: The shared template part (`template-parts/career-updates/share-buttons.php`) that renders WhatsApp, Facebook, LinkedIn, and Copy Link actions.
- **Active_Status**: A job or opportunity whose `_tsa_job_status` or `_tsa_opportunity_status` meta value is `active`.
- **Inactive_Status**: A job or opportunity whose status meta value is `closed`, `expired`, `withdrawn`, or `archived`.
- **Expired_Notice**: A clearly visible, unmistakable on-page notice informing the visitor that a job or opportunity is no longer active.
- **WP_Query**: The WordPress query class used to retrieve posts.
- **Canonical_URL**: The public permalink of the current detail page as returned by `get_permalink()`.
- **Approved_Palette**: The four approved brand colours — teal `#359FA0`, light aqua `#8AD6D1`, warm cream `#FFF0C5`, coral orange `#FF8C52`.
- **Template_Part_Args**: The `$args` array passed to `get_template_part()` in WordPress 5.5+, used to pass variables into template parts.
- **Breadcrumb**: The hierarchical navigation trail rendered by the global breadcrumb template part.
- **Pagination**: The page navigation component rendered by the global pagination template part.

---

## Requirements

---

### Requirement 1: Career & Updates Hub Page

**User Story:** As a visitor, I want to reach a central Career & Updates page that shows me all five content categories and recent published items, so that I can quickly understand what is available and navigate to what I need.

#### Acceptance Criteria

1. WHEN a visitor opens `/career-updates/`, THE Career_Updates_Hub SHALL render a page title, a short section introduction, and a navigable list of the five approved categories in this order: Latest Jobs, Career Opportunities, News & Updates, Articles & Guidance, Institute Announcements.
2. THE Career_Updates_Hub SHALL display each category as a named, labelled link that navigates to the corresponding archive listing page at its approved URL.
3. WHEN published items exist for a category, THE Career_Updates_Hub SHALL display a preview of recent published items for that category, using the Item_Card template part for each item.
4. WHEN no published items exist for a category, THE Career_Updates_Hub SHALL display a helpful empty-state message for that category section and SHALL NOT render broken or empty card containers.
5. THE Career_Updates_Hub SHALL exclude from all preview sections any job or opportunity whose status meta value is `closed`, `expired`, `withdrawn`, or `archived`.
6. THE Career_Updates_Hub SHALL include a clearly labelled link to view all items in each category, pointing to the corresponding archive listing URL.
7. THE Career_Updates_Hub SHALL render the global Breadcrumb with the trail: Home → Career & Updates.
8. THE Career_Updates_Hub SHALL render the global header and footer components.
9. THE Career_Updates_Hub SHALL apply the approved responsive layout from the Design System, using the Approved_Palette, and SHALL NOT introduce any colour outside the approved set for brand UI elements.
10. WHEN a visitor zooms text to 200% of default, THE Career_Updates_Hub SHALL remain usable with no content obscured, no controls overlapping, and no horizontal scroll.

---

### Requirement 2: Archive Listing Pages

**User Story:** As a visitor, I want to browse a full list of published items in a specific category, so that I can scan and select the content most relevant to me.

#### Acceptance Criteria

1. WHEN a visitor opens an archive URL (`/career-updates/jobs/`, `/career-updates/opportunities/`, `/career-updates/news/`, `/career-updates/articles/`, or `/career-updates/announcements/`), THE Archive_Template SHALL render the category title, a short category description, and a list of published items using the Item_Card template part.
2. THE Archive_Template SHALL render the global Breadcrumb with the trail: Home → Career & Updates → [Category Name].
3. WHEN the total number of published qualifying items exceeds the configured posts-per-page value, THE Archive_Template SHALL render the global Pagination component and SHALL correctly link to subsequent pages of results.
4. WHEN no qualifying published items exist, THE Archive_Template SHALL render a helpful empty-state message that explains no items are currently available and offers a link back to the Career & Updates hub.
5. THE Archive_Template for `tsa_job` SHALL query only items whose `_tsa_job_status` meta value is `active` and SHALL exclude all items with `_tsa_job_status` values of `closed`, `expired`, `withdrawn`, or `archived`.
6. THE Archive_Template for `tsa_opportunity` SHALL query only items whose `_tsa_opportunity_status` meta value is `active` and SHALL exclude all items with `_tsa_opportunity_status` values of `closed`, `expired`, `withdrawn`, or `archived`.
7. THE Archive_Template for `tsa_news`, `tsa_article`, and `tsa_announcement` SHALL query all published items without filtering by a status meta field, as these content types do not carry an Inactive_Status concept.
8. THE Archive_Template SHALL order items by publication date, newest first, unless a different order is explicitly approved.
9. THE Archive_Template SHALL render the global header and footer components.
10. THE Archive_Template SHALL apply the approved Design System responsive layout and Approved_Palette.

---

### Requirement 3: Item Card Template Part

**User Story:** As a visitor scanning a listing or hub page, I want each content item to show its key details in a consistent card format, so that I can quickly assess relevance without opening every item.

#### Acceptance Criteria

1. THE Item_Card SHALL accept a WP post object and a content-type identifier through Template_Part_Args and SHALL render those fields without accessing global state directly.
2. THE Item_Card SHALL always render the item title as a link to its Single_Template detail page.
3. THE Item_Card SHALL render the post excerpt or a trimmed version of the post content when no excerpt is set, up to a maximum of 160 characters, followed by an ellipsis where the text is truncated.
4. THE Item_Card SHALL render the WordPress publication date in a human-readable labelled format, e.g. "Published: 1 January 2025".
5. WHEN `_tsa_job_deadline` or `_tsa_opportunity_deadline` meta contains a non-empty value, THE Item_Card SHALL render the deadline in a clearly labelled format, e.g. "Deadline: 31 January 2025".
6. WHEN `_tsa_job_source_name` or `_tsa_opportunity_source_name` meta contains a non-empty value, THE Item_Card SHALL render the source name as a visible label.
7. WHEN `_tsa_job_status` has a value of `active` and a deadline date is provided and that deadline date is earlier than the current server date, THE Item_Card SHALL render an overdue indicator and SHALL NOT present the item as an open active opportunity.
8. THE Item_Card SHALL render a visually distinguishable category label (e.g. "Latest Jobs", "Institute Announcement") so that content type is identifiable without relying on colour alone.
9. THE Item_Card SHALL render a clearly labelled "Read more" or equivalent link to the detail page as a distinct link separate from the title link, with an accessible name that includes the item title (e.g. "Read more about [Title]").
10. WHEN no optional meta value exists for a field (deadline, source name, etc.), THE Item_Card SHALL omit that field's label and container entirely and SHALL NOT render empty markup or placeholder text.
11. THE Item_Card SHALL be usable as a keyboard focus target with a visible focus indicator on interactive elements.

---

### Requirement 4: Source Attribution Template Part

**User Story:** As a visitor reading an external job, opportunity, or news item, I want to see clearly who the source is and be able to visit the original source, so that I can verify information and apply directly.

#### Acceptance Criteria

1. THE Source_Attribution SHALL accept a source name string and a source URL string through Template_Part_Args.
2. WHEN both source name and source URL are non-empty, THE Source_Attribution SHALL render the source name as a labelled hyperlink opening the source URL.
3. WHEN only the source name is non-empty and source URL is empty, THE Source_Attribution SHALL render the source name as plain text with a label, without rendering a broken or empty link.
4. WHEN both source name and source URL are empty, THE Source_Attribution SHALL render nothing and SHALL NOT output any wrapper element, label, or empty markup.
5. THE Source_Attribution SHALL communicate through its accessible name or surrounding label that the link navigates to an external source, with appropriate visual or textual indication.
6. WHEN the source URL link is rendered, THE Source_Attribution SHALL include `rel="noopener noreferrer"` and SHALL open the link in a new browsing context.

---

### Requirement 5: Share Buttons Template Part

**User Story:** As a visitor reading a course or Career & Updates detail page, I want easily accessible sharing actions for WhatsApp, Facebook, LinkedIn, and a copy-link option, so that I can share the page through my preferred channel.

#### Acceptance Criteria

1. THE Share_Buttons SHALL render four sharing actions: WhatsApp, Facebook, LinkedIn, and Copy Link.
2. THE Share_Buttons SHALL construct each social sharing URL using the Canonical_URL of the current page, obtained server-side via `get_permalink()`, and the page title obtained via `get_the_title()`.
3. WHEN the WhatsApp action is activated, THE Share_Buttons SHALL open `https://api.whatsapp.com/send?text=[encoded title] [encoded url]` in a new context.
4. WHEN the Facebook action is activated, THE Share_Buttons SHALL open `https://www.facebook.com/sharer/sharer.php?u=[encoded url]` in a new context.
5. WHEN the LinkedIn action is activated, THE Share_Buttons SHALL open `https://www.linkedin.com/sharing/share-offsite/?url=[encoded url]` in a new context.
6. WHEN the Copy Link action is activated, THE Share_Buttons SHALL copy the Canonical_URL to the visitor's clipboard and SHALL display a visible confirmation message (e.g. "Link copied!") within 300 ms of activation.
7. WHEN the Copy Link action fails (e.g. clipboard API unavailable), THE Share_Buttons SHALL display a visible failure message indicating the copy did not succeed.
8. THE Share_Buttons SHALL provide a visible, accessible text label or `aria-label` for each button that describes its purpose (e.g. "Share on WhatsApp", "Copy page link"), so that the action is identifiable without relying on icons alone.
9. THE Share_Buttons SHALL be operable using keyboard Tab and Enter/Space keys, with a visible focus indicator on each button.
10. THE Share_Buttons SHALL respect `prefers-reduced-motion` by not performing any animated transition for the copy confirmation if the user has requested reduced motion, while still displaying the confirmation text.

---

### Requirement 6: Job Detail Page

**User Story:** As a job seeker, I want to see all verified details of a job notification on its detail page, understand clearly whether it is still active, and be able to visit the original source or application link, so that I can decide whether to apply.

#### Acceptance Criteria

1. WHEN a visitor opens a job detail page at `/career-updates/jobs/{slug}/`, THE Single_Template for `tsa_job` SHALL render the global Breadcrumb with the trail: Home → Career & Updates → Latest Jobs → [Job Title].
2. THE Single_Template for `tsa_job` SHALL render the job title, the category label "Latest Job", and the WordPress publication date.
3. WHEN `_tsa_job_status` is `active`, THE Single_Template for `tsa_job` SHALL render the job title and all available verified fields without an Expired_Notice.
4. WHEN `_tsa_job_status` is `closed`, `expired`, `withdrawn`, or `archived`, THE Single_Template for `tsa_job` SHALL render an unmistakable Expired_Notice before the main content, clearly stating the item is no longer active, and SHALL NOT present the item as a current open opportunity.
5. THE Single_Template for `tsa_job` SHALL render each of the following fields only when the corresponding meta value is non-empty: employer (`_tsa_job_employer`), role (`_tsa_job_role`), location (`_tsa_job_location`), work arrangement (`_tsa_job_work_mode`), eligibility (`_tsa_job_eligibility`), vacancy count (`_tsa_job_vacancies`), application deadline (`_tsa_job_deadline`), last verified date (`_tsa_job_verified_at`), source name (`_tsa_job_source_name`), and source URL (`_tsa_job_source_url`).
6. WHEN `_tsa_job_apply_url` contains a non-empty value, THE Single_Template for `tsa_job` SHALL render a clearly labelled external application link that opens in a new context with `rel="noopener noreferrer"`.
7. THE Single_Template for `tsa_job` SHALL render the Source_Attribution template part for source name and source URL fields.
8. THE Single_Template for `tsa_job` SHALL render the Share_Buttons template part.
9. THE Single_Template for `tsa_job` SHALL render the global header and footer.
10. THE Single_Template for `tsa_job` SHALL NOT render any field label or container for a meta value that is empty or not set.
11. THE Single_Template for `tsa_job` SHALL NOT imply that The Skill Academy is the employer, recruiter, or guarantor of employment unless that relationship is explicitly confirmed in the post content supplied by an authorized CMS user.

---

### Requirement 7: Career Opportunity Detail Page

**User Story:** As a visitor exploring career opportunities, I want to view full verified details of an opportunity, understand whether it is still open, and be able to visit the source, so that I can act on it.

#### Acceptance Criteria

1. WHEN a visitor opens an opportunity detail page at `/career-updates/opportunities/{slug}/`, THE Single_Template for `tsa_opportunity` SHALL render the global Breadcrumb with the trail: Home → Career & Updates → Career Opportunities → [Opportunity Title].
2. THE Single_Template for `tsa_opportunity` SHALL render the opportunity title, the assigned `tsa_opportunity_type` taxonomy term label (if set), and the WordPress publication date.
3. WHEN `_tsa_opportunity_status` is `active`, THE Single_Template for `tsa_opportunity` SHALL render the opportunity title and all available verified fields without an Expired_Notice.
4. WHEN `_tsa_opportunity_status` is `closed`, `expired`, `withdrawn`, or `archived`, THE Single_Template for `tsa_opportunity` SHALL render an unmistakable Expired_Notice before the main content, clearly stating the item is no longer active.
5. THE Single_Template for `tsa_opportunity` SHALL render each of the following fields only when the corresponding meta value is non-empty: provider (`_tsa_opportunity_provider`), location (`_tsa_opportunity_location`), work arrangement (`_tsa_opportunity_work_mode`), eligibility (`_tsa_opportunity_eligibility`), compensation/stipend (`_tsa_opportunity_compensation`), application deadline (`_tsa_opportunity_deadline`), last verified date (`_tsa_opportunity_verified_at`), source name (`_tsa_opportunity_source_name`), and source URL (`_tsa_opportunity_source_url`).
6. WHEN `_tsa_opportunity_action_url` contains a non-empty value, THE Single_Template for `tsa_opportunity` SHALL render a clearly labelled external action link that opens in a new context with `rel="noopener noreferrer"`.
7. THE Single_Template for `tsa_opportunity` SHALL render the Source_Attribution template part for source name and source URL.
8. THE Single_Template for `tsa_opportunity` SHALL render the Share_Buttons template part.
9. THE Single_Template for `tsa_opportunity` SHALL render the global header and footer.
10. THE Single_Template for `tsa_opportunity` SHALL NOT render any field label or container for a meta value that is empty or not set.

---

### Requirement 8: News & Update Detail Page

**User Story:** As a visitor reading a news item, I want to see its content, clearly understand its source and publication context, and be able to visit the original source, so that I can trust and verify what I read.

#### Acceptance Criteria

1. WHEN a visitor opens a news detail page at `/career-updates/news/{slug}/`, THE Single_Template for `tsa_news` SHALL render the global Breadcrumb with the trail: Home → Career & Updates → News & Updates → [Item Title].
2. THE Single_Template for `tsa_news` SHALL render the item title, the category label "News & Update", and the WordPress publication date as the website publication date.
3. WHEN `_tsa_news_original_date` contains a non-empty value, THE Single_Template for `tsa_news` SHALL render it with a distinct label (e.g. "Originally published:") that clearly distinguishes it from the website publication date.
4. WHEN `_tsa_news_verified_at` contains a non-empty value, THE Single_Template for `tsa_news` SHALL render it with a distinct label (e.g. "Last verified:").
5. THE Single_Template for `tsa_news` SHALL render the assigned `tsa_news_topic` taxonomy term label(s) when set.
6. THE Single_Template for `tsa_news` SHALL render the Source_Attribution template part for `_tsa_news_source_name` and `_tsa_news_source_url`.
7. THE Single_Template for `tsa_news` SHALL render the main post content body.
8. THE Single_Template for `tsa_news` SHALL render the Share_Buttons template part.
9. THE Single_Template for `tsa_news` SHALL render the global header and footer.
10. THE Single_Template for `tsa_news` SHALL NOT render any field label or container for a meta value that is empty or not set.

---

### Requirement 9: Article & Guidance Detail Page

**User Story:** As a visitor reading an article or guidance piece, I want a readable, well-structured page that correctly attributes its author and references, so that I can trust the information and explore further.

#### Acceptance Criteria

1. WHEN a visitor opens an article detail page at `/career-updates/articles/{slug}/`, THE Single_Template for `tsa_article` SHALL render the global Breadcrumb with the trail: Home → Career & Updates → Articles & Guidance → [Article Title].
2. THE Single_Template for `tsa_article` SHALL render the article title, the category label "Article & Guidance", and the WordPress publication date.
3. WHEN the WordPress modified date differs from the publication date, THE Single_Template for `tsa_article` SHALL render the modified date with a clearly distinct label (e.g. "Updated:").
4. THE Single_Template for `tsa_article` SHALL render the assigned `tsa_article_topic` taxonomy term label(s) when set.
5. WHEN `_tsa_article_byline` contains a non-empty value, THE Single_Template for `tsa_article` SHALL render it with a label (e.g. "By:"), acknowledging the byline policy is pending a confirmed display decision per Data Specification open decision DATA-OD-17.
6. THE Single_Template for `tsa_article` SHALL render the main post content body using `the_content()` with full WordPress content filters applied.
7. WHEN `_tsa_article_sources` contains a non-empty value, THE Single_Template for `tsa_article` SHALL render it in a clearly labelled references section below the main content.
8. THE Single_Template for `tsa_article` SHALL render the Share_Buttons template part.
9. THE Single_Template for `tsa_article` SHALL render the global header and footer.
10. THE Single_Template for `tsa_article` SHALL NOT render any field label or container for a meta value that is empty or not set.

---

### Requirement 10: Institute Announcement Detail Page

**User Story:** As a visitor reading an institute announcement, I want to clearly understand it is an official notice from The Skill Academy, see its relevant dates and instructions, and distinguish it from external jobs or news, so that I can act on the official information.

#### Acceptance Criteria

1. WHEN a visitor opens an announcement detail page at `/career-updates/announcements/{slug}/`, THE Single_Template for `tsa_announcement` SHALL render the global Breadcrumb with the trail: Home → Career & Updates → Institute Announcements → [Announcement Title].
2. THE Single_Template for `tsa_announcement` SHALL render the announcement title, the category label "Institute Announcement", and the WordPress publication date.
3. THE Single_Template for `tsa_announcement` SHALL render a visually distinguishable notice that clearly identifies the content as an official institute announcement, using text — not colour alone — so the distinction is accessible to assistive technology.
4. THE Single_Template for `tsa_announcement` SHALL render the assigned `tsa_announcement_type` taxonomy term label(s) when set.
5. WHEN `_tsa_announcement_start_at` contains a non-empty value, THE Single_Template for `tsa_announcement` SHALL render it with a clearly labelled date/time field (e.g. "Starts:").
6. WHEN `_tsa_announcement_end_at` contains a non-empty value, THE Single_Template for `tsa_announcement` SHALL render it with a clearly labelled date/time field (e.g. "Ends:").
7. WHEN `_tsa_announcement_display_until` contains a non-empty value and that date is earlier than the current server date, THE Single_Template for `tsa_announcement` SHALL render a notice indicating the announcement may no longer be current.
8. WHEN `_tsa_announcement_course_id` contains a non-zero integer that resolves to a published `tsa_course` record, THE Single_Template for `tsa_announcement` SHALL render a labelled link to that course's detail page.
9. WHEN `_tsa_announcement_contact` contains a non-empty value, THE Single_Template for `tsa_announcement` SHALL render it in a clearly labelled contact/enquiry section.
10. THE Single_Template for `tsa_announcement` SHALL render the main post content body.
11. THE Single_Template for `tsa_announcement` SHALL render the Share_Buttons template part.
12. THE Single_Template for `tsa_announcement` SHALL render the global header and footer.
13. THE Single_Template for `tsa_announcement` SHALL NOT render any field label or container for a meta value that is empty, zero, or not set.

---

### Requirement 11: Status Integrity for Jobs and Opportunities

**User Story:** As a visitor, I want the website to never mislead me about whether a job or opportunity is still open, so that I do not waste time pursuing closed positions.

#### Acceptance Criteria

1. THE Archive_Template for `tsa_job` SHALL execute its WP_Query with a `meta_query` condition that restricts results to posts where `_tsa_job_status` equals `active`, and SHALL NOT rely on WordPress post status alone as evidence of active availability.
2. THE Archive_Template for `tsa_opportunity` SHALL execute its WP_Query with a `meta_query` condition that restricts results to posts where `_tsa_opportunity_status` equals `active`, and SHALL NOT rely on WordPress post status alone.
3. WHEN the Career_Updates_Hub fetches recent jobs, THE Career_Updates_Hub SHALL apply the same `meta_query` condition as requirement 11.1.
4. WHEN the Career_Updates_Hub fetches recent opportunities, THE Career_Updates_Hub SHALL apply the same `meta_query` condition as requirement 11.2.
5. WHEN a visitor opens the Single_Template of a job or opportunity whose status is `closed`, `expired`, `withdrawn`, or `archived`, THE Single_Template SHALL render the Expired_Notice as the first visible content element within the main content area, before any item details.
6. THE Expired_Notice SHALL contain a text statement that explicitly names the status (e.g. "This opportunity is closed" or "This job listing has expired"), and SHALL NOT rely on colour alone to communicate the closed state.
7. IF a job's `_tsa_job_deadline` date has passed relative to the current server date and `_tsa_job_status` is `active`, THE Single_Template for `tsa_job` SHALL render a visible warning that the deadline has passed, supplementing — but not replacing — the status-based Expired_Notice mechanism.
8. THE Single_Template for `tsa_job` and `tsa_opportunity` SHALL NOT render an application or action URL as an active link when the item's status is `closed`, `expired`, `withdrawn`, or `archived`.

---

### Requirement 12: Output Escaping and Security

**User Story:** As a site administrator, I want all Career & Updates templates to follow WordPress security practices, so that content output never creates cross-site scripting vulnerabilities.

#### Acceptance Criteria

1. THE Career_Updates_Hub, Archive_Template, and all Single_Template files SHALL escape all dynamic output at the point of output using context-appropriate WordPress escaping functions: `esc_html()` for plain text, `esc_url()` for URLs, `esc_attr()` for HTML attributes, and `wp_kses_post()` for rich content.
2. THE Item_Card, Source_Attribution, and Share_Buttons template parts SHALL apply the same context-appropriate escaping to every variable received through Template_Part_Args.
3. THE Share_Buttons template part SHALL URL-encode the Canonical_URL and page title using `rawurlencode()` before interpolating them into social sharing URLs.
4. THE Single_Template files SHALL pass post content through `the_content()` or `wp_kses_post()` and SHALL NOT output raw unescaped post content.
5. THE Archive_Template and Career_Updates_Hub WP_Query calls SHALL use only sanitized, whitelisted values in `meta_query` comparisons and SHALL NOT accept raw request parameters as meta query values.

---

### Requirement 13: Accessibility

**User Story:** As a visitor using a keyboard or screen reader, I want to navigate and read all Career & Updates pages without barriers, so that the section is usable regardless of how I access the web.

#### Acceptance Criteria

1. THE Career_Updates_Hub, Archive_Template, and Single_Template pages SHALL use a logical heading hierarchy: one `<h1>` for the page title, `<h2>` for major sections, and `<h3>` or lower for subsections and card titles within listings.
2. THE Single_Template pages SHALL use the HTML `<main>` landmark for the primary content area, and the global Breadcrumb and Share_Buttons SHALL be placed outside the `<article>` or primary content block where appropriate to avoid landmark confusion.
3. THE Item_Card SHALL render item titles inside heading elements appropriate to their position in the page hierarchy, ensuring that listing pages remain navigable by heading for screen-reader users.
4. THE Share_Buttons SHALL provide an accessible name via `aria-label` or visually associated label for each button that is sufficient without the accompanying icon.
5. THE Expired_Notice SHALL use a semantic `<div role="alert">` or equivalent landmark/role so that it is announced by screen readers when the page loads.
6. WHEN an image is present on a Single_Template page and that image is informative, THE Single_Template SHALL ensure the image carries a non-empty `alt` attribute. WHEN the image is decorative, THE Single_Template SHALL use `alt=""`.
7. THE Archive_Template and Career_Updates_Hub pages SHALL provide a keyboard-reachable skip link or equivalent mechanism to bypass repeated navigation and reach the main content area directly, consistent with the global theme pattern already established.
8. THE Share_Buttons copy confirmation message SHALL be rendered in a live region (`aria-live="polite"`) so that screen readers announce the copy result without requiring focus change.
9. ALL interactive elements in every Career & Updates template SHALL have a visible focus indicator that meets WCAG 2.2 AA contrast requirements.

---

### Requirement 14: Responsive Layout and Design System Compliance

**User Story:** As a visitor on a mobile device, I want the Career & Updates pages to be fully usable at narrow viewport widths, so that I can read content and use sharing actions comfortably on my phone.

#### Acceptance Criteria

1. THE Career_Updates_Hub, Archive_Template, and Single_Template SHALL apply the Design System responsive breakpoints (`breakpoint-sm` 576 px, `breakpoint-md` 768 px, `breakpoint-lg` 992 px, `breakpoint-xl` 1200 px) and use the approved spacing tokens.
2. WHEN the viewport width is below `breakpoint-md`, THE Archive_Template listing and Career_Updates_Hub category previews SHALL collapse to a single-column layout with no horizontal overflow.
3. THE Item_Card SHALL maintain a readable layout at viewport widths from 320 px upward, with no text truncation, no overlapping elements, and no unintended horizontal scroll.
4. THE Share_Buttons SHALL render all four actions in a row or wrapped layout at all supported viewport widths without any button being clipped, hidden, or obscured.
5. THE career-updates.css file SHALL define all Career & Updates–specific visual styles, SHALL import or reference approved CSS custom property tokens from the global theme stylesheet, and SHALL NOT define any hex colour value directly for brand UI elements — using CSS custom properties instead.
6. THE career-updates.css file SHALL apply `prefers-reduced-motion: reduce` media query rules that disable or substantially reduce non-essential entrance and transition animations for all Career & Updates components.
7. THE Single_Template detail pages SHALL apply a readable content column with a maximum line length of approximately 70 characters on desktop viewports, consistent with the Design System body text guidance.

---

### Requirement 15: Empty States and Graceful Degradation

**User Story:** As a visitor arriving at a category listing or hub section with no current content, I want a helpful message rather than a broken or blank page, so that I understand the situation and know where to go next.

#### Acceptance Criteria

1. WHEN a WP_Query on an Archive_Template returns zero posts, THE Archive_Template SHALL render a human-readable empty-state message such as "No items are currently available in this category" and SHALL provide a navigation link back to the Career & Updates hub.
2. WHEN the Career_Updates_Hub section for a specific category contains no qualifying published posts, THE Career_Updates_Hub SHALL render an empty-state message in that category's section and SHALL still render the category navigation link to its archive listing.
3. THE empty-state message SHALL NOT render placeholder cards, sample content, fabricated job titles, or any invented information.
4. WHEN the `_tsa_announcement_course_id` meta on an announcement resolves to a post ID that is not a published `tsa_course` record (deleted, draft, or wrong post type), THE Single_Template for `tsa_announcement` SHALL omit the related course link entirely rather than rendering a broken link.
5. WHEN any external URL meta field (source URL, apply URL, action URL) contains a non-empty value, THE Single_Template SHALL output it through `esc_url()` before rendering as a link, ensuring malformed URLs are safely handled and do not produce broken markup.

---

### Requirement 16: Content Fabrication Prevention

**User Story:** As a site administrator and as a visitor, I want the templates to never invent or assume field values, so that the published website only ever shows information that an authorized CMS user has explicitly entered.

#### Acceptance Criteria

1. THE Career_Updates_Hub, Archive_Template, Item_Card, Source_Attribution, and all Single_Template files SHALL only render a meta field's value when `get_post_meta()` returns a non-empty, non-null, non-zero (for integer types) value for that key.
2. THE Single_Template files SHALL NOT provide fallback text strings such as "Unknown", "N/A", "TBD", or similar in place of an empty meta value for any public-facing field.
3. THE Item_Card SHALL NOT render a deadline label or status badge based on assumed or calculated values; it SHALL only render deadline information when the meta value is explicitly set.
4. THE Single_Template for `tsa_job` SHALL NOT imply an application deadline, vacancy count, employer name, or eligibility requirement that is not stored in the corresponding meta key.
5. THE Single_Template for `tsa_announcement` SHALL NOT imply that an announcement is an admission notice, event, or batch opening unless the content explicitly states it in `post_content` or the `tsa_announcement_type` taxonomy term supplied by an authorized CMS user.
