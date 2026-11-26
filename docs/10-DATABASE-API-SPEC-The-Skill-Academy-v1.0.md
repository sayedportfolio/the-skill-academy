# Document 10 — Database & API Specification
## The Skill Academy Website

| Field | Value |
|---|---|
| Document ID | TSA-DATA-010 |
| Version | 1.0 |
| Prepared on | 26 November 2026 |
| Status | Draft for review — awaiting Sayed's approval |
| Prepared by | Metubs |
| Project reviewer | Sayed |
| Product | The Skill Academy Website |
| Platform | WordPress only |
| Related documents | BRD v1.0; PRD v1.3; SRS v1.3; Sitemap v1.3; User Flows v1.0; Content Specification v1.0; UI/UX Specification v1.1; Design System v1.0; Technical Specification v1.1 |

> **Document status and interpretation:** This document defines the proposed WordPress data model, content relationships, metadata, enquiry data handling, and API requirements for Release 1. WordPress is the confirmed and exclusive platform. The data structures below are implementation specifications for review; any item explicitly marked proposed or pending is not a confirmed business policy. Unknown business information must not be invented.

---

## 1. Purpose

This document translates the approved product, content, and technical requirements into a practical data and API specification for the WordPress website.

It defines:

- WordPress content types and their responsibilities.
- Shared and content-specific fields.
- Taxonomies and content relationships.
- WordPress database storage principles.
- Enquiry submission data and handling.
- WordPress REST API requirements.
- Validation, permissions, security, retention, and backup considerations.
- Data lifecycle and migration expectations.
- Decisions that must be confirmed before implementation or launch.

The goal is to provide Codex and the development team with a clear, consistent data model while preserving WordPress-native behaviour wherever practical.

## 2. Scope

### 2.1 Included in Release 1

- One WordPress installation and one unified CMS.
- Courses and individual course details.
- Latest Jobs.
- Career Opportunities.
- News & Updates.
- Articles & Guidance.
- Institute Announcements.
- Approved editable institutional pages and page sections.
- Enquiry submissions through the approved website forms.
- Media references and metadata.
- WordPress REST API access where required by documented features or integrations.
- Administrative content management and publication lifecycle.

### 2.2 Excluded from Release 1

The data model must not introduce systems for:

- Student accounts, profiles, or dashboards.
- LMS lessons, enrolments, quizzes, assessments, or progress.
- Student payments, invoices, or fee management.
- Employer accounts or job applications.
- Recruitment management or a job marketplace.
- Full CRM or ERP functionality.
- Mobile application backends.
- Separate CMS installations or a separate headless application.

These may only be considered through separately approved future requirements.

## 3. Approved platform and database principles

### 3.1 Platform decision

**WordPress is the final and exclusive platform.**

The implementation must use:

- WordPress as the CMS and backend.
- A custom-coded WordPress theme for the public website.
- WordPress content structures and a WordPress-compatible database.
- Project-owned custom WordPress functionality, preferably in a dedicated site functionality plugin when it must remain independent of the theme.
- WordPress REST API only where a documented feature or integration requires it.

Do not introduce another CMS, a separate frontend application, or a separate database-backed application.

### 3.2 WordPress-native storage

Use WordPress core storage structures for their intended purposes:

| WordPress structure | Intended use in this project |
|---|---|
| `wp_posts` | Pages and records for registered custom post types |
| `wp_postmeta` | Structured metadata associated with content records |
| `wp_terms` | Taxonomy terms |
| `wp_term_taxonomy` | Taxonomy definitions and term relationships |
| `wp_term_relationships` | Assigning taxonomy terms to content records |
| `wp_users` | Authorized CMS user accounts |
| `wp_usermeta` | User profile and capability-related metadata |
| `wp_options` | Site-wide configuration that belongs in WordPress options |
| `wp_comments` | Not required for public comments in Release 1; keep disabled unless separately approved |

The actual table prefix must be read from the WordPress configuration. Developers must never assume that the prefix is literally `wp_`.

### 3.3 Custom database tables

Do not create custom database tables for courses, jobs, opportunities, news, articles, announcements, or ordinary page content. These are content records and must use WordPress content structures.

A custom table may only be considered if a confirmed requirement cannot be implemented appropriately with WordPress-native storage and a written technical justification is approved. No such custom table is currently required by the Release 1 scope.

### 3.4 Data ownership and portability

- Keep content records in WordPress rather than hard-coding content into theme templates.
- Register essential custom post types, taxonomies, and business-critical metadata through project-owned functionality that remains available if the visual theme changes.
- Use stable machine-readable keys for metadata.
- Avoid storing the same fact in multiple fields or records.
- Keep content export and backup procedures capable of preserving content, metadata, taxonomies, and media references.
- Document any plugin dependency that affects data storage or export.

---

## 4. Content model overview

### 4.1 Proposed WordPress content types

The following content types are required by the approved project scope. Machine names are proposed implementation identifiers and should remain stable once the site is populated.

| Public content type | Proposed post type key | Public route pattern | Purpose |
|---|---|---|---|
| Course | `tsa_course` | `/courses/{course-slug}/` | Course catalogue and course details |
| Job | `tsa_job` | `/career-updates/jobs/{job-slug}/` | External job and recruitment notices |
| Career Opportunity | `tsa_opportunity` | `/career-updates/opportunities/{opportunity-slug}/` | Internships, apprenticeships, freelance/work and other opportunities |
| News & Update | `tsa_news` | `/career-updates/news/{news-slug}/` | Relevant news and informational updates |
| Article & Guidance | `tsa_article` | `/career-updates/articles/{article-slug}/` | Articles, tutorials, career guidance and skill-development content |
| Institute Announcement | `tsa_announcement` | `/career-updates/announcements/{announcement-slug}/` | Official institute notices, admissions, batches and events |

**Implementation note:** WordPress custom post type keys have a maximum length of 20 characters. The proposed keys comply. Public rewrite routes must be registered and tested to match the approved Sitemap. If nested rewrite rules prove unreliable in the selected implementation, use explicit rewrite rules and canonical URL tests; do not silently change the approved public URL structure.

### 4.2 Static and institutional pages

Use the WordPress `page` post type for approved institutional pages, including:

- Home.
- About Us.
- Contact.
- Privacy Notice.
- Other static pages only when included in the approved sitemap or separately approved.

Editable page sections may use structured page metadata or a documented page-section model. Do not create a separate custom post type for every page section without a clear content-management need.

### 4.3 Content-type registration

- Register custom post types in the project-owned site functionality plugin, not exclusively in the theme.
- Use descriptive labels in the WordPress admin.
- Enable only the WordPress supports each type needs, such as title, editor, excerpt, featured image, revisions, and page attributes where appropriate.
- Set public visibility and archive behaviour according to the approved sitemap.
- Set `show_in_rest` to true for content types that require REST access or a block-editor-compatible editing experience.
- Do not expose private enquiry records through public REST endpoints.
- Set capability mappings deliberately; do not assume that default post capabilities are sufficient for every content type.
- Configure rewrite rules, archive pages, and canonical URLs consistently with the approved sitemap.
- Flush rewrite rules only during activation/deactivation or controlled configuration changes, never on every page request.

### 4.4 Shared content fields

All public content types should use WordPress core fields wherever appropriate:

| Field | WordPress storage | Requirement |
|---|---|---|
| Internal record ID | Post ID | Required; generated by WordPress |
| Title | `post_title` | Required |
| Slug | `post_name` | Required; unique per WordPress routing rules |
| Main content | `post_content` | Required or conditional by content type |
| Summary / excerpt | `post_excerpt` | Required for listing cards where specified |
| Publication status | `post_status` | Required |
| Publication date | `post_date` / `post_date_gmt` | Required when published |
| Created/modified timestamps | Core post timestamps | Required |
| Featured image | Featured media attachment relationship | Conditional by design/content |
| Author/editor | `post_author` and revision/audit context | According to editorial policy |
| Revision history | WordPress revisions | Enabled for relevant editable content |
| Taxonomy terms | WordPress taxonomy relationships | As required by content type |

Use core WordPress fields instead of duplicating the same information in custom metadata.

### 4.5 Shared custom metadata

Only add metadata when WordPress core fields do not represent the requirement adequately.

Potential shared metadata:

| Meta key | Type | Requirement | Notes |
|---|---|---|---|
| `_tsa_seo_title` | String | Required for indexable detail pages, unless supplied by an approved SEO integration | Unique, accurate title |
| `_tsa_seo_description` | String | Required for indexable detail pages, unless supplied by an approved SEO integration | Accurate summary; avoid duplicate descriptions |
| `_tsa_is_featured` | Boolean | Optional / pending | Only implement if featured content is approved |
| `_tsa_display_until` | Date | Conditional | For notices or items with a confirmed display end date |
| `_tsa_source_name` | String | Conditional | External publisher/organisation where relevant |
| `_tsa_source_url` | URL | Conditional | Original source page where applicable |

The SEO metadata keys above are a proposed project-owned model. If a maintained SEO plugin is selected and approved, use its documented fields rather than maintaining duplicate SEO values. The SEO plugin choice remains a technical implementation decision.

Do not expose metadata in REST unless it is needed. Metadata exposed through REST must be registered with an explicit type, sanitization, authorization rules, and schema.

---

## 5. Content-specific data specifications

### 5.1 Course (`tsa_course`)

**Purpose:** Store verified course information for the Courses catalogue and individual course pages.

| Field | Proposed meta key / source | Type | Requirement |
|---|---|---|---|
| Course title | `post_title` | String | Required |
| Course slug | `post_name` | Slug | Required |
| Short summary | `post_excerpt` | Text | Required |
| Full description | `post_content` | Rich text | Required before publication |
| Course category | `tsa_course_category` taxonomy | Term relationship | Conditional; taxonomy terms must be approved |
| Intended audience | `_tsa_course_audience` | Text / structured list | Conditional; course-specific |
| Eligibility | `_tsa_course_eligibility` | Rich text | Conditional; exact approved criteria |
| Prerequisites | `_tsa_course_prerequisites` | Rich text | Conditional |
| Syllabus / modules | `_tsa_course_modules` | Structured repeater or rich text | Conditional; exact syllabus must be supplied |
| Duration | `_tsa_course_duration` | String or structured value | Conditional; confirm exact value and unit |
| Schedule / batch | `_tsa_course_schedule` | String or structured value | Conditional and time-sensitive |
| Delivery mode | `_tsa_course_delivery_mode` | Controlled value | Conditional; only confirmed modes |
| Location | `_tsa_course_location` | String | Conditional |
| Certificate details | `_tsa_course_certificate` | Rich text | Conditional; verify issuer and completion conditions |
| Course image | Featured image | Media relationship | Optional |
| Enquiry destination | Course post ID / internal link | Relationship | Required CTA to configured enquiry route |
| Related courses | `_tsa_related_courses` | Array of course post IDs | Optional |
| SEO title/description | Shared SEO metadata | String | Required for indexable detail pages |
| Publication status | `post_status` | WordPress status | Required |

**Rules:**

- Do not publish unverified course fees. Fees are excluded by default unless separately approved.
- Do not invent course duration, syllabus, eligibility, certification, delivery mode, or batch availability.
- Do not describe a certificate as accredited, government-recognized, or issued by a third party unless verified and approved.
- Employment, income, freelancing, or placement outcomes must not be guaranteed.
- Related course references must point to valid course records.
- A course CTA must use the configured enquiry flow; it must not imply online enrolment or payment.

### 5.2 Job (`tsa_job`)

**Purpose:** Store external job and recruitment notifications. This content type is informational and does not process applications.

| Field | Proposed meta key / source | Type | Requirement |
|---|---|---|---|
| Job title | `post_title` | String | Required |
| Summary | `post_excerpt` | Text | Required |
| Details | `post_content` | Rich text | Required before publication |
| Employer / issuer | `_tsa_job_employer` | String | Required when verified; otherwise label as unavailable |
| Role / post name | `_tsa_job_role` | String | Conditional |
| Location | `_tsa_job_location` | String | Conditional |
| Work arrangement | `_tsa_job_work_mode` | Controlled value | Conditional |
| Eligibility | `_tsa_job_eligibility` | Rich text | Conditional |
| Vacancy / post count | `_tsa_job_vacancies` | Integer or string | Conditional; only if source states it |
| Original publication date | `_tsa_job_original_date` | Date | Conditional |
| Application deadline | `_tsa_job_deadline` | Date / datetime | Conditional; timezone/meaning must be clear |
| Last verified date | `_tsa_job_verified_at` | Date | Required before marking an item active |
| Source organisation | `_tsa_job_source_name` | String | Required |
| Source URL | `_tsa_job_source_url` | URL | Required for external items where a source page exists |
| Application URL | `_tsa_job_apply_url` | URL | Conditional; must be verified |
| Status | `_tsa_job_status` | Controlled value | Required |
| Featured image | Featured image | Media relationship | Optional |
| SEO metadata | Shared SEO metadata | String | Required for indexable detail pages |

Allowed job status values:

- `active`
- `closed`
- `expired`
- `withdrawn`
- `archived`

**Rules:**

- An active job must have a recorded last-verified date and a reliable source.
- A passed deadline must not be presented as an active application opportunity unless the source explicitly confirms an extension or new deadline.
- Do not infer current availability from the WordPress publication status.
- Do not scrape, republish, or imply endorsement of third-party content without appropriate editorial and usage checks.
- External application links must be clearly identified as external.
- Automatic expiry policy is pending. Until approved, an authorized content owner must manually verify and update status.
- The detail page may remain available as a closed/expired reference according to the final expiry policy; it must not appear in active listings.

### 5.3 Career Opportunity (`tsa_opportunity`)

**Purpose:** Store internships, apprenticeships, freelance/work opportunities, and other career-related opportunities.

| Field | Proposed meta key / source | Type | Requirement |
|---|---|---|---|
| Opportunity title | `post_title` | String | Required |
| Summary | `post_excerpt` | Text | Required |
| Details | `post_content` | Rich text | Required before publication |
| Opportunity type | `tsa_opportunity_type` taxonomy | Term relationship | Required |
| Provider / organisation | `_tsa_opportunity_provider` | String | Conditional; where verified |
| Location | `_tsa_opportunity_location` | String | Conditional |
| Work arrangement | `_tsa_opportunity_work_mode` | Controlled value | Conditional |
| Eligibility / prerequisites | `_tsa_opportunity_eligibility` | Rich text | Conditional |
| Compensation / stipend | `_tsa_opportunity_compensation` | String | Optional; only when source confirms |
| Original publication date | `_tsa_opportunity_original_date` | Date | Conditional |
| Deadline | `_tsa_opportunity_deadline` | Date / datetime | Conditional |
| Last verified date | `_tsa_opportunity_verified_at` | Date | Required before marking active |
| Source organisation | `_tsa_opportunity_source_name` | String | Required |
| Source URL | `_tsa_opportunity_source_url` | URL | Required where external source exists |
| Application / information URL | `_tsa_opportunity_action_url` | URL | Conditional; verified |
| Status | `_tsa_opportunity_status` | Controlled value | Required |
| SEO metadata | Shared SEO metadata | String | Required for indexable detail pages |

Allowed opportunity type terms should include the approved categories needed by the editorial team, initially expected to cover internships, apprenticeships, freelancing/work, and other opportunities. Final term labels may be configured during implementation without changing the core data model.

Allowed status values:

- `active`
- `closed`
- `expired`
- `withdrawn`
- `archived`

**Rules:** Apply the same source, verification, deadline, and status integrity rules as Jobs. Do not present the website as an application-processing platform.

### 5.4 News & Update (`tsa_news`)

**Purpose:** Publish relevant technology, education, government-scheme, and other approved informational updates.

| Field | Proposed meta key / source | Type | Requirement |
|---|---|---|---|
| Title | `post_title` | String | Required |
| Summary | `post_excerpt` | Text | Required |
| News/update body | `post_content` | Rich text | Required |
| Topic | `tsa_news_topic` taxonomy | Term relationship | Conditional |
| Publisher/source name | `_tsa_news_source_name` | String | Required when externally sourced |
| Source URL | `_tsa_news_source_url` | URL | Required where available for external items |
| Original publication date | `_tsa_news_original_date` | Date | Conditional |
| Last verified date | `_tsa_news_verified_at` | Date | Conditional for time-sensitive information |
| Featured image | Featured image | Media relationship | Optional |
| SEO metadata | Shared SEO metadata | String | Required for indexable detail pages |

**Rules:**

- Attribute external sources clearly and link to primary sources where available.
- Distinguish original publication date from the website publication date.
- For policy, scheme, eligibility, or deadline information, prefer the official issuing authority as the source.
- Review time-sensitive information and correct or unpublish outdated material.
- Do not present editorial summaries as official government or institutional notices.

### 5.5 Article & Guidance (`tsa_article`)

**Purpose:** Publish original educational articles, tutorials, career advice, and skill-development guidance.

| Field | Proposed meta key / source | Type | Requirement |
|---|---|---|---|
| Article title | `post_title` | String | Required |
| Summary | `post_excerpt` | Text | Required |
| Article body | `post_content` | Rich text | Required |
| Topic/category | `tsa_article_topic` taxonomy | Term relationship | Conditional |
| Author/byline | WordPress author or `_tsa_article_byline` | User relationship / string | Pending display decision |
| References/sources | `_tsa_article_sources` | Structured list | Conditional when external material informs factual claims |
| Original publication date | Core publication date | Date | Required |
| Materially updated date | Core modified date or explicit display rule | Date | Conditional |
| Featured image | Featured image | Media relationship | Optional |
| SEO metadata | Shared SEO metadata | String | Required for indexable detail pages |

**Rules:**

- Use WordPress revisions for editorial history.
- Distinguish the public author/byline policy from internal author/editor accountability.
- Credit and link to sources when external facts materially inform the article.
- Review technical tutorials when tools, software, or processes change.
- Do not make unsupported claims about jobs, earnings, or guaranteed outcomes.

### 5.6 Institute Announcement (`tsa_announcement`)

**Purpose:** Publish official institute notices, including admission notices, new batches, events, and general institute updates.

| Field | Proposed meta key / source | Type | Requirement |
|---|---|---|---|
| Announcement title | `post_title` | String | Required |
| Summary | `post_excerpt` | Text | Required |
| Notice/body | `post_content` | Rich text | Required |
| Announcement type | `tsa_announcement_type` taxonomy | Term relationship | Required |
| Related course | `_tsa_announcement_course_id` | Course post ID | Conditional |
| Start/event date | `_tsa_announcement_start_at` | Date / datetime | Conditional |
| End date | `_tsa_announcement_end_at` | Date / datetime | Conditional |
| Display-until date | `_tsa_announcement_display_until` | Date | Conditional |
| Contact instruction | `_tsa_announcement_contact` | Text / approved link | Conditional |
| Notice attachment | Attachment ID | Media relationship | Optional |
| Approved by | Editorial audit / user reference | User relationship | Required operationally; exact role pending |
| SEO metadata | Shared SEO metadata | String | Required where indexable |

**Rules:**

- Only an authorized institute representative may approve official announcements.
- Verify admission status, batch details, event dates, and instructions before publication.
- Do not imply a batch is open unless confirmed.
- Do not display expired notices as current.
- Attachment file type, size, accessibility, and permissions must be validated.

---

## 6. Taxonomy specification

Taxonomies should support meaningful browsing and administration. Avoid creating terms or filters that have no approved content or user need.

### 6.1 Proposed taxonomies

| Taxonomy key | Applies to | Purpose | Status |
|---|---|---|---|
| `tsa_course_category` | Courses | Organise courses into approved course groupings | Proposed; term list pending |
| `tsa_opportunity_type` | Career Opportunities | Classify internship, apprenticeship, freelance/work, and other opportunities | Required; final labels to be reviewed |
| `tsa_news_topic` | News & Updates | Organise technology, education, schemes, and other approved topics | Proposed; term list pending |
| `tsa_article_topic` | Articles & Guidance | Organise tutorials, career guidance, education, and skill-development articles | Proposed; term list pending |
| `tsa_announcement_type` | Institute Announcements | Classify admissions, new batches, events, and general notices | Required; initial types defined |

Jobs may use a separate job-category taxonomy only if the approved content volume and discovery requirements justify it. It is not required for the initial data model.

### 6.2 Taxonomy rules

- Use stable machine keys and readable public labels.
- Avoid duplicate or near-duplicate terms.
- Do not create public archive pages for taxonomies unless required by the approved sitemap or a later approved change.
- Do not add search/filter controls merely because a taxonomy exists.
- Keep term creation permissions appropriate to CMS roles.
- Use a taxonomy only when it improves content organisation, administration, or visitor discovery.

---

## 7. Relationships and integrity

### 7.1 Supported relationships

| Relationship | Data representation | Rule |
|---|---|---|
| Course → Related courses | Array of course post IDs | Optional; every ID must resolve to a published or otherwise permitted course |
| Announcement → Related course | Single course post ID | Optional; must reference a valid course |
| Course → Enquiry context | Course post ID passed as validated form context | The visitor's course selection must be retained safely |
| Content → Featured image | WordPress attachment relationship | Must reference an allowed image attachment |
| Content → Author/editor | WordPress user ID / core author field | Respect user privacy and byline policy |
| External item → Source | Source name and URL metadata | Source must be recorded and validated |

### 7.2 Relationship validation

- Validate referenced post IDs server-side.
- Confirm the referenced post type is correct.
- Do not accept arbitrary IDs from the browser without validation.
- Do not expose private records through public relationships.
- Handle deleted or unpublished related records gracefully.
- Prevent self-referential related-course selections.
- Avoid duplicate relationship IDs.

### 7.3 Data consistency

- Use a single canonical record for each course or update item.
- Do not duplicate one announcement across multiple post types.
- Use taxonomies for classification rather than copying category names into unrelated free-text fields.
- Use WordPress post status for editorial publication state and a separate type-specific field for real-world status (for example, an expired job).
- Do not treat a WordPress `publish` status as proof that an external job or opportunity is still active.

---

## 8. Enquiry data model and processing

### 8.1 Purpose and scope

The website collects enquiries so the institute can respond to prospective learners and visitors. Release 1 is not a CRM.

The enquiry process must collect only information necessary to respond.

### 8.2 Proposed enquiry fields

The following fields are proposed based on the current technical specification. Final form fields and policy require confirmation.

| Field | Proposed key | Type | Requirement |
|---|---|---|---|
| Name | `name` | String | Required |
| Phone number | `phone` | String | Required if confirmed as the primary reply channel |
| Course of interest | `course_id` | Course post ID / nullable | Conditional for course enquiry; optional for general enquiry |
| Message | `message` | Plain text | Optional |
| Privacy acknowledgement | `privacy_acknowledged` | Boolean / timestamp evidence | Only if approved by the final privacy/legal review |
| Submission timestamp | `submitted_at` | Datetime | Required |
| Form type | `form_type` | Controlled value | Required: course enquiry or general enquiry |
| Source page | `source_url` or page ID | Validated URL / ID | Optional, subject to privacy review |

Do not collect date of birth, identity documents, address, education records, or other sensitive information unless a separate approved requirement establishes a clear need.

### 8.3 Storage decision

The final enquiry storage and notification method is pending confirmation.

Implementation requirements:

- Use a maintained, security-reviewed WordPress form/submission handler or a project-owned handler.
- Do not store submissions in public post types.
- Do not expose enquiry data through public REST routes.
- If submissions are stored in WordPress, use a private storage model with strict capability checks and no public query access.
- If submissions are delivered by email without persistent website storage, document the delivery and failure behaviour.
- Do not store duplicate copies without a defined operational need.
- Do not log full message bodies or phone numbers in routine application/debug logs.
- Confirm the authorised recipient, delivery provider, retention period, deletion process, and privacy wording before launch.

### 8.4 Enquiry processing flow

1. Visitor opens a course enquiry or general enquiry form.
2. The form supplies its type and, where relevant, a valid course context.
3. Visitor submits the approved fields.
4. Client-side validation provides immediate feedback.
5. Server-side validation independently checks every field.
6. Input is sanitized and stored or transmitted using the approved method.
7. Spam controls and rate limits are applied.
8. The configured delivery/storage operation is attempted.
9. Success is shown only after the configured operation confirms success.
10. On failure, the visitor receives a clear retry or verified alternative contact route.

### 8.5 Validation

- Name: required, bounded length, plain-text handling.
- Phone: required/optional according to final form policy; validate sensible length and accepted characters without assuming one country format if international input is permitted.
- Course ID: must resolve to an allowed course record.
- Message: bounded length; treat as plain text unless rich text is explicitly required.
- Form type: allow only known values.
- Source page: do not trust arbitrary submitted URLs; derive from server-side context where possible.
- Privacy acknowledgement: record only if the final privacy design requires it.
- Reject oversized payloads and malformed requests.

### 8.6 Spam and abuse controls

Use layered protections appropriate to the selected form implementation:

- Server-side validation.
- Nonce or equivalent request integrity protection for browser-submitted forms.
- Rate limiting or abuse throttling.
- Honeypot or other low-friction bot mitigation where suitable.
- CAPTCHA only if justified and approved, considering accessibility and privacy.
- Safe error responses that do not reveal internal implementation details.

---

## 9. WordPress REST API specification

### 9.1 General principles

The website is a WordPress-rendered website. The REST API is used only for documented needs such as structured content retrieval, approved integrations, or asynchronous interface actions.

- Use WordPress core REST API conventions and namespace project-owned custom endpoints.
- Use the default `/wp-json/` REST base unless the environment has an approved configuration change.
- Use HTTPS in production.
- Do not create custom endpoints that duplicate WordPress core endpoints without a clear reason.
- Do not expose private enquiry submissions or sensitive administrative data.
- Register exposed metadata explicitly with `show_in_rest` and a schema.
- Validate and sanitize all incoming data.
- Apply permission callbacks to every custom route.
- Return only the minimum fields needed by the consumer.
- Document endpoint behaviour, authentication, permissions, and error responses.

### 9.2 Core content endpoints

If REST access is required, use the registered WordPress post-type routes. The final REST base values must be declared during implementation and documented in the repository.

| Content | Expected REST route pattern | Access |
|---|---|---|
| Courses | `/wp-json/wp/v2/tsa_course` or registered REST base | Public read for published records |
| Jobs | `/wp-json/wp/v2/tsa_job` or registered REST base | Public read for published records |
| Opportunities | `/wp-json/wp/v2/tsa_opportunity` or registered REST base | Public read for published records |
| News | `/wp-json/wp/v2/tsa_news` or registered REST base | Public read for published records |
| Articles | `/wp-json/wp/v2/tsa_article` or registered REST base | Public read for published records |
| Announcements | `/wp-json/wp/v2/tsa_announcement` or registered REST base | Public read for published records |
| Pages | `/wp-json/wp/v2/pages` | Public read for published pages, subject to WordPress configuration |

These are route patterns, not a requirement to expose every internal field. Configure REST visibility per content type and field.

### 9.3 Public read requirements

Public read responses must:

- Return published content only.
- Exclude private metadata and internal editorial notes.
- Include only fields needed by the approved public interface.
- Include canonical permalink, title, excerpt, content as needed, publication date, featured media reference, and approved public metadata.
- Provide pagination and total counts using WordPress REST conventions where listing endpoints are used.
- Respect the active/closed/expired status rules for jobs and opportunities.
- Avoid exposing private author data.
- Use appropriate cache headers and cache invalidation behaviour as configured by the hosting environment.

### 9.4 Administrative write access

- WordPress admin users must authenticate using WordPress-supported authentication and capability checks.
- Content creation, editing, publishing, unpublishing, and deletion must be limited by assigned capabilities.
- Never allow anonymous public requests to create or update content.
- Do not put credentials, application passwords, API secrets, or nonces in public theme JavaScript.
- Use nonces for authenticated browser requests where required by WordPress.
- Use application passwords or another approved authentication method only for trusted server-to-server integrations, if one is required and separately configured.
- Apply least privilege.

### 9.5 Custom endpoints

No custom REST endpoint is currently confirmed as mandatory for Release 1.

If a custom endpoint becomes necessary, document it using this template before implementation:

| Attribute | Required definition |
|---|---|
| Namespace | Project-owned namespace and version |
| Route | Exact path and HTTP method |
| Purpose | One documented business or technical requirement |
| Request schema | Allowed fields, types, limits, and required values |
| Authentication | Public, logged-in, or trusted integration |
| Permission callback | Explicit authorization logic |
| Validation | Server-side validation rules |
| Sanitization | Field-specific sanitization |
| Response schema | Minimum required response data |
| Error handling | Appropriate HTTP status and safe error body |
| Rate limiting | Required where abuse is possible |
| Logging | No secrets or unnecessary personal data |
| Tests | Permission, validation, success, and failure tests |

### 9.6 API error handling

Use suitable HTTP status codes and safe, consistent error responses.

Expected cases include:

- `400` — malformed or invalid request.
- `401` — authentication required or invalid.
- `403` — authenticated user lacks permission.
- `404` — requested record or route not found.
- `409` — conflicting state where applicable.
- `429` — rate limit exceeded where configured.
- `500` — unexpected server error; do not disclose stack traces or secrets.

The exact response body should follow WordPress REST conventions and avoid revealing private data.

---

## 10. Search, listing, and filtering data requirements

Search and filtering requirements for Career & Updates remain subject to the approved UI/UX and product decisions.

If listing search/filter controls are approved:

- Use WordPress query mechanisms or REST query parameters supported by the registered content types.
- Filter only by fields and taxonomies that have an approved visitor use case.
- Use pagination rather than returning unbounded result sets.
- Set a safe maximum page size.
- Validate and whitelist sortable fields and filter parameters.
- Do not allow arbitrary metadata keys or unrestricted database query fragments from request parameters.
- Exclude expired/closed/withdrawn items from active lists.
- Provide a separate closed/expired view only if approved.
- Preserve stable, shareable listing URLs where filters are part of the approved experience.

Do not add advanced faceted search or complex filtering to Release 1 without approval.

---

## 11. Media and attachment data

### 11.1 WordPress media library

Use the WordPress Media Library for approved images and notice attachments.

- Store media as WordPress attachment records.
- Associate featured images through the native featured-image relationship.
- Use descriptive filenames.
- Add meaningful alternative text to informative images.
- Provide captions/credits where required.
- Keep source and usage-permission information where practical.
- Generate and serve responsive image sizes.
- Optimise image file sizes without visibly degrading quality.
- Use only approved institute and third-party assets.

### 11.2 Attachment restrictions

- Do not allow arbitrary public file uploads.
- Restrict upload capability to authorised roles.
- Validate file extension, MIME type, and file size.
- Do not rely on filename extension alone.
- Disallow executable files and unsafe formats.
- PDF notices may be supported if approved; ensure they are accessible and safe to download.
- Do not store private enquiry attachments in Release 1 unless separately approved and secured.

---

## 12. User accounts and permissions

### 12.1 Account storage

Use WordPress users and capabilities. Do not create a parallel user table or separate login system.

### 12.2 Proposed role model

The following is a proposed permission model, not a confirmed user list:

| Role | Proposed access |
|---|---|
| Administrator | Manage WordPress configuration, users, roles, all content, and site functionality |
| Editor | Manage assigned content types and editorial work according to approved policy |
| Reviewer/Publisher | Review and publish content if a separate approval stage is approved |
| Author/Contributor | Create and edit permitted drafts; cannot publish unless explicitly authorised |

Final role names, named users, and exact capabilities remain pending confirmation.

### 12.3 Permission requirements

- Use least privilege.
- Do not use shared CMS accounts.
- Do not grant Administrator access for routine content entry.
- Define content-type-specific capabilities where needed.
- Restrict official institute announcement publishing to authorised users.
- Restrict user management and plugin/theme changes to administrators.
- Review accounts periodically and disable access when no longer required.
- Require secure passwords and enable additional authentication protection if supported by the approved hosting/security configuration.

---

## 13. Data lifecycle and publication states

### 13.1 Editorial state

Use WordPress publication states and the approved editorial workflow:

- Draft.
- Pending Review, if the review stage is configured.
- Published.
- Private, only for a documented administrative need.
- Unpublished/draft or another approved non-public state.
- Archived, implemented through a documented status or archival convention if required.

Do not invent a custom WordPress post status without a clear need and an implementation specification.

### 13.2 Real-world status

Jobs and opportunities require a separate status field because a WordPress published record may no longer represent an active opportunity.

Allowed values:

- Active.
- Closed.
- Expired.
- Withdrawn.
- Archived.

### 13.3 Expiry and archival

- Automatic expiry policy is pending confirmation.
- Until confirmed, content owners must manually verify time-sensitive items.
- A deadline passing must not be silently ignored.
- Closed or expired records must be excluded from active listings.
- Whether expired detail pages remain public with a status label, are redirected, or are archived is pending confirmation.
- Do not permanently delete expired items automatically.

### 13.4 Deletion

- Prefer unpublishing or archiving over permanent deletion when an editorial record may be needed.
- Permanent deletion must be limited to authorised users.
- Confirm whether deleted content has dependent links or references.
- Handle related-content references safely.
- Follow the approved data-retention and backup policy.

---

## 14. Privacy, security, and data protection

- Collect only personal information required for the enquiry purpose.
- Publish a privacy notice that accurately reflects the implemented data flows.
- Confirm the enquiry recipient, service providers, retention period, deletion process, and access roles before launch.
- Restrict enquiry data to authorised users.
- Do not expose personal data in public APIs, HTML source, analytics events, or routine logs.
- Use HTTPS in production.
- Keep WordPress core, PHP, database, theme, and plugins on supported versions.
- Validate and sanitize all user input server-side.
- Escape output according to context.
- Use prepared database queries if custom SQL is ever justified.
- Protect administrative actions with WordPress capabilities and nonces.
- Keep secrets outside version control and public web directories.
- Apply secure backup access and storage.
- Review third-party plugins for maintenance, permissions, data handling, and security history.
- Define incident response and access revocation procedures before launch.

This specification is technical guidance, not legal advice. The institute must approve the final privacy notice and actual data-handling practices.

---

## 15. Performance and query requirements

- Use WordPress query APIs rather than ad hoc SQL for ordinary content retrieval.
- Avoid unbounded queries and excessive post-meta filtering.
- Use taxonomies for repeatable classification where appropriate.
- Keep listing page sizes bounded and paginated.
- Avoid unnecessary metadata and duplicate fields.
- Use responsive image sizes and lazy loading for below-the-fold images where appropriate.
- Cache public pages and public content queries where compatible with the hosting configuration.
- Ensure publishing, editing, and expiry updates invalidate relevant cached pages and listings.
- Do not cache private enquiry data or authenticated administrative responses publicly.
- Measure query performance with realistic content volumes before launch.

---

## 16. Backup, export, and recovery

The production backup plan must cover:

- WordPress database.
- Uploaded media files.
- Custom theme.
- Project-owned plugins.
- Relevant WordPress configuration and deployment settings, excluding exposed secrets.
- Any approved integration configuration needed for recovery.

Requirements:

- Backups must be automated by the approved hosting or backup solution.
- Backup frequency and retention period remain pending confirmation.
- Backups must be stored separately from the primary production environment where practical.
- Access to backups must be restricted.
- A restore procedure must be documented and tested before launch.
- A backup is not considered reliable until restoration has been tested.
- Export procedures must preserve content, metadata, taxonomies, and media relationships.
- Confirm recovery objectives appropriate to the institute's operational needs.

---

## 17. Implementation guidance for Codex

Codex must implement this specification within the approved WordPress-only architecture.

1. Inspect the existing repository and project instructions before changing files.
2. Use the approved custom WordPress theme for presentation.
3. Register project content types, taxonomies, capabilities, and essential metadata in a project-owned site functionality plugin.
4. Use WordPress core post fields and relationships wherever practical.
5. Use stable machine keys from this document unless an approved change is recorded.
6. Do not create custom database tables for ordinary content.
7. Do not expose enquiry data publicly or through public REST endpoints.
8. Register REST-visible metadata with explicit schemas, sanitization, and authorization.
9. Implement custom REST routes only when a documented requirement needs them.
10. Keep business data out of hard-coded templates.
11. Add migrations or activation routines only when needed, safely and idempotently.
12. Do not flush rewrite rules on every request.
13. Add automated tests for content registration, validation, permissions, status rules, and any custom API routes.
14. Preserve content when the theme is switched.
15. Do not invent missing business information or silently decide pending editorial policies.
16. Record deviations from this specification and request review before changing approved data structures.

---

## 18. Open decisions and dependencies

| ID | Decision / input required | Current status | Dependency |
|---|---|---|---|
| DATA-OD-01 | Confirm final custom-field implementation approach | Pending | Technical implementation |
| DATA-OD-02 | Confirm whether an SEO plugin will own SEO metadata or project-owned fields will be used | Pending | Plugin selection |
| DATA-OD-03 | Confirm exact course categories and any public course filters | Pending | Content and UI |
| DATA-OD-04 | Confirm final opportunity type terms | Pending | Editorial setup |
| DATA-OD-05 | Confirm news and article topic taxonomy terms | Pending | Editorial setup |
| DATA-OD-06 | Confirm whether job categories/filters are required in Release 1 | Pending | Product/UI decision |
| DATA-OD-07 | Confirm whether Career & Updates search and filters are included | Pending | UI/UX decision |
| DATA-OD-08 | Confirm whether expired/closed detail pages remain public | Pending | Editorial and UX policy |
| DATA-OD-09 | Confirm automatic, manual, or combined job/opportunity expiry policy | Pending | Editorial workflow |
| DATA-OD-10 | Confirm enquiry form fields and whether phone is mandatory | Pending | Business decision |
| DATA-OD-11 | Confirm enquiry storage method and delivery provider | Pending | Hosting/integration decision |
| DATA-OD-12 | Confirm enquiry recipient and notification route | Pending | Institute input |
| DATA-OD-13 | Confirm enquiry retention and deletion period | Pending | Privacy review |
| DATA-OD-14 | Confirm privacy acknowledgement/consent wording and requirement | Pending | Privacy/legal review |
| DATA-OD-15 | Confirm named CMS users and exact roles/capabilities | Pending | Institute input |
| DATA-OD-16 | Confirm mandatory content review/publishing workflow | Pending | Governance decision |
| DATA-OD-17 | Confirm author/byline display policy for articles | Pending | Content decision |
| DATA-OD-18 | Confirm whether announcement attachments are required and allowed file types | Pending | Content decision |
| DATA-OD-19 | Confirm backup frequency, retention, and recovery objectives | Pending | Hosting/operations |
| DATA-OD-20 | Confirm hosting provider and supported WordPress/PHP/database versions | Pending | Deployment |
| DATA-OD-21 | Confirm whether any custom REST integration is required beyond WordPress core routes | Pending | Feature/integration review |

These are implementation and operational decisions within the approved WordPress platform. They do not reopen platform selection.

---

## 19. Traceability

| Source document | Requirements reflected here |
|---|---|
| BRD v1.0 | Website objectives, audience, business scope, and constraints |
| PRD v1.3 | Course catalogue, Career & Updates, enquiries, unified CMS, and Release 1 exclusions |
| SRS v1.3 | Functional validation, content lifecycle, security, privacy, and non-functional requirements |
| Sitemap v1.3 | Public content routes and page hierarchy |
| User Flows v1.0 | Course discovery, enquiry, job/opportunity discovery, content reading, and CMS workflows |
| Content Specification v1.0 | Content fields, sources, dates, editorial states, and content governance |
| UI/UX Specification v1.1 | Listing/detail page behaviour, forms, sharing, and accessibility |
| Design System v1.0 | Design implementation context; no database structure is defined by the design system |
| Technical Specification v1.1 | WordPress-only architecture, custom theme, site functionality plugin, database platform, and REST API principles |

---

## 20. Approval

Approval confirms the proposed WordPress content model, data-field requirements, relationship rules, enquiry data-handling requirements, and API baseline for subsequent implementation planning.

Approval does not mean that pending business information, hosting details, privacy decisions, CMS users, or external service accounts have been supplied. Items marked pending remain unresolved until explicitly confirmed.

| Reviewer | Role | Status | Date |
|---|---|---|---|
| Sayed | Project and delivery lead | Pending review | — |
| The Skill Academy representative | Business validation, where required | Pending | — |

### Change history

| Version | Date | Description |
|---|---|---|
| 1.0 | 26 November 2026 | Initial Database & API Specification prepared from approved project documents and the confirmed WordPress-only architecture |

---

**End of Document 10 — Database & API Specification**
