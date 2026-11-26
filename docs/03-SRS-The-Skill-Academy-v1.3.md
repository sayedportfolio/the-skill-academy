# Software Requirements Specification (SRS)
## The Skill Academy Website

| Document detail | Value |
|---|---|
| Document ID | TSA-SRS-003 |
| Version | 1.3 |
| Prepared on | 24 November 2026 |
| Status | Draft for review |
| Related documents | 01-BRD-The-Skill-Academy.md; 02-PRD-The-Skill-Academy.md |
| Product | The Skill Academy Website |

> **Document status:** This SRS translates the PRD into detailed, testable software requirements. Version 1.0 was approved by Sayed; amendments in versions 1.1 and 1.2 are pending his review. Technology choices and unresolved business decisions remain explicitly open.

---

## 1. Introduction

### 1.1 Purpose

This Software Requirements Specification defines the expected behaviour, interfaces, constraints, and quality requirements for Release 1 of The Skill Academy website.

It is intended to guide design, development, testing, and acceptance. It must be read alongside the approved BRD and PRD.

### 1.2 Product scope

Release 1 is a public-facing institute website focused on:
- Presenting The Skill Academy and its approved information.
- Publishing an approved course catalogue and course details.
- Helping visitors contact the institute.
- Collecting admission/course enquiries through an approved mechanism.
- Providing responsive, accessible, search-engine-friendly pages.
- Publishing external job and career-opportunity information, relevant news/information, and official institute announcements through a dedicated Career & Updates module.

The product is not an LMS in Release 1. Student accounts, dashboards, online classes, course progress, assessments, payments, and student administration are excluded unless separately approved through change control.

### 1.3 Intended audience

- Project owner and delivery lead.
- The Skill Academy business/client representatives.
- UI/UX designer.
- Developers.
- QA/testers.
- Future maintenance team.

### 1.4 Definitions

| Term | Meaning |
|---|---|
| Visitor | A person browsing the public website |
| Enquiry | A request from a prospective learner or guardian for information |
| Course catalogue | The collection of courses approved for public display |
| Career & Updates | The public content module for jobs, opportunities, news, articles/guidance, and institute announcements |
| External content | Information originating from an organisation, publisher, employer, government body, or other third-party source |
| Institute announcement | An official update published on behalf of The Skill Academy |
| Source attribution | Identification and linking of the origin of externally sourced information |
| CMS | Content Management System |
| Release 1 | The first public website release |
| Must / Should / Could | Requirement priority levels |

### 1.5 Requirement conventions

- **FR**: Functional requirement.
- **NFR**: Non-functional requirement.
- **IR**: Interface requirement.
- **DR**: Data requirement.
- **SEC**: Security/privacy requirement.
- **SEO**: Search-engine requirement.
- **Must**: Required for release acceptance.
- **Should**: Expected unless an approved reason justifies deferral.
- **Could**: Optional enhancement.

Each requirement is intended to be verifiable by inspection, demonstration, or test.

---

## 2. Overall description

### 2.1 Product perspective

The website is a standalone public web product. It may use a content management system or another maintainable content-delivery approach; the final choice will be recorded in the Technical Specification.

The public website must not depend on a future student platform to operate.

### 2.2 User classes

| User class | Main capabilities |
|---|---|
| Public visitor / prospective learner | Browse pages and courses, submit an enquiry, use contact links |
| Parent / guardian | Review institute and course information, contact the institute |
| Institute content owner | Supply and approve content; update workflow depends on the selected content solution |
| Website administrator / maintainer | Maintain the website, configuration, integrations, and operational settings |

No public visitor account or student role is required in Release 1.

### 2.3 Operating environment

The website shall:
- Be accessible through modern web browsers.
- Support mobile, tablet, laptop, and desktop screen sizes.
- Be served over HTTPS in production.
- Be deployable to a hosting environment selected during technical planning.

The exact browser support matrix, hosting provider, runtime, framework, and CMS are not fixed by this SRS.

### 2.4 Constraints

- Only client-approved content may be published.
- No course facts may be inferred from course names.
- No guaranteed job, placement, accreditation, or certification claims may be made without explicit evidence and approval.
- The Release 1 scope must remain within the approved PRD.
- Personal information submitted through enquiries must be handled securely and only for an approved purpose.

### 2.5 Assumptions and dependencies

The client will provide or approve:
- Official institute name and logo.
- Course names and course-specific information.
- Institute description, mission, and vision.
- Phone, messaging, email, and postal/location details.
- Images and permissions for their use.
- Enquiry recipient and follow-up process.
- Privacy notice and data-handling decisions.

If a required item is not supplied, the corresponding content or feature must remain unpublished or use an explicitly approved alternative.

---

## 3. System context and high-level operation

### 3.1 Main visitor flow

1. Visitor opens a public page.
2. Website displays the requested content.
3. Visitor navigates to the course catalogue or a course detail.
4. Visitor chooses an enquiry or direct-contact action.
5. If using the enquiry form, visitor enters details and submits.
6. Website validates the input and attempts to deliver the enquiry using the configured mechanism.
7. Website displays an accurate success or failure state.

### 3.2 External systems

Potential external systems, subject to technical selection and client approval:
- Hosting and domain provider.
- Enquiry delivery destination (email, CRM, or another approved service).
- Messaging or telephone applications through standard links.
- Map/directions provider.
- Analytics provider, if approved.

No external service, account, API, or integration is assumed to be configured until confirmed.

---

## 4. Functional requirements

### 4.1 Global layout and navigation

**FR-001 — Consistent site structure**  
Priority: Must

The system shall provide a consistent site-wide layout containing the approved brand identity, primary navigation, page content area, and footer.

**Acceptance criteria**
- Shared navigation and footer elements are consistent across applicable pages.
- Navigation links lead to the correct destinations.
- No navigation item points to an unfinished or unavailable page in production.

**FR-002 — Responsive navigation**  
Priority: Must

The system shall provide navigation appropriate to the current viewport.

**Acceptance criteria**
- Navigation remains usable on mobile, tablet, and desktop.
- If a collapsed mobile menu is used, it can be opened and closed using keyboard and pointer/touch input.
- The menu does not obscure content in a way that prevents use.

**FR-003 — Active and focus states**  
Priority: Must

Interactive navigation elements shall provide visible focus states, and the current page may be indicated through an appropriate active state.

### 4.2 Home page

**FR-004 — Home page content**  
Priority: Must

The system shall display the approved home page content, including:
- Institute identity.
- Approved introductory/value-proposition content.
- A route to explore courses.
- A route to contact or submit an enquiry.
- Other sections only when supported by approved content.

**Acceptance criteria**
- A visitor can identify the institute and its purpose.
- Course discovery and contact actions are available without requiring account registration.
- No placeholder copy or unapproved claims appear in production.

### 4.3 About page

**FR-005 — Institute information**  
Priority: Must

The system shall display client-approved institute information.

**Acceptance criteria**
- Only approved statements about the institute, mission, vision, history, team, facilities, or achievements are displayed.
- Unsupported information is omitted.

### 4.4 Course catalogue

**FR-006 — Course listing**  
Priority: Must

The system shall display the courses approved for publication.

**Acceptance criteria**
- Each visible course has an approved display name.
- Each course links to its detail view or page.
- A course marked unavailable or not approved for publication is not displayed as open for admission.
- The catalogue remains usable on small screens.

**FR-007 — Course catalogue empty state**  
Priority: Should

If no courses are configured for publication, the system shall not display broken cards or empty placeholders. It shall display an approved fallback message or suppress the catalogue section.

### 4.5 Course details

**FR-008 — Course detail view**  
Priority: Must

For every published course, the system shall display a detail view containing only the fields approved for that course.

Potential fields include:
- Course name.
- Short description.
- Learning outcomes or topics.
- Eligibility.
- Duration.
- Delivery mode.
- Fees.
- Certification details.
- Admission availability.
- Enquiry action.

**Acceptance criteria**
- Unconfirmed fields are omitted.
- Course details are associated with the correct course.
- The visitor can identify how to enquire about that course.
- No course duration, fee, eligibility, certificate, or placement claim is fabricated.

**FR-009 — Course-specific enquiry context**  
Priority: Must

When a visitor starts an enquiry from a course detail page, the enquiry mechanism shall preserve or preselect the relevant course where technically supported.

**Acceptance criteria**
- The visitor can see which course the enquiry concerns.
- The course value is not silently replaced with an unrelated course.
- The visitor can change the selection if the approved form design allows it.

### 4.6 Enquiry form

**FR-010 — Enquiry form availability**  
Priority: Must

The system shall provide an approved enquiry form or an explicitly approved alternative enquiry mechanism.

**FR-011 — Enquiry fields**  
Priority: Must

The proposed minimum form fields are:
- Name — required.
- Phone number — required, subject to client confirmation.
- Course of interest — required or optional according to client decision.
- Message — optional.

The final field set must be confirmed before implementation.

**FR-012 — Client-side validation**  
Priority: Must

The interface shall validate required fields and obvious input-format errors before submission.

**Acceptance criteria**
- Required fields are clearly marked.
- Empty required fields are identified.
- Invalid phone input is rejected according to the agreed phone-number rules.
- Validation messages identify the field and explain how to correct it.
- The visitor's valid entries are retained when a correctable validation error occurs.

**FR-013 — Server-side validation**  
Priority: Must, if the selected architecture uses a server-side submission endpoint

The submission endpoint shall independently validate all submitted values. Client-side validation alone shall not be treated as a security control.

**FR-014 — Submission processing**  
Priority: Must

On submission, the system shall:
1. Prevent accidental duplicate submission while a request is in progress.
2. Validate submitted values.
3. Process the enquiry using the configured destination.
4. Record or transmit only the approved data.
5. Return an accurate result to the visitor.

**FR-015 — Submission success state**  
Priority: Must

After confirmed successful processing, the system shall display an understandable confirmation message.

The message must not promise a response time unless the institute has approved that commitment.

**FR-016 — Submission failure state**  
Priority: Must

If submission fails, the system shall display a clear failure message and an appropriate next step, such as retrying or using a verified direct-contact method.

The system shall not display a success message when delivery has not been confirmed.

**FR-017 — Spam and abuse protection**  
Priority: Should

The enquiry mechanism should include proportionate spam and abuse protection. The chosen method must not create an unreasonable barrier for genuine visitors.

**FR-018 — Enquiry data access**  
Priority: Must

Enquiries shall be delivered only to the client-approved destination and accessible only to authorized people or systems.

The exact destination, retention period, and access method are pending client confirmation.

### 4.7 Direct contact

**FR-019 — Phone contact link**  
Priority: Must, if a phone number is supplied and approved

The system shall provide a telephone link using the verified institute phone number.

**FR-020 — Messaging contact link**  
Priority: Must, if an official messaging number is supplied and approved

The system shall provide a messaging link using the verified account/number and an approved message template if one is desired.

**FR-021 — Email contact link**  
Priority: Should, if an official email address is supplied and approved

The system shall provide an email link using the verified address.

**FR-022 — No invented contact details**  
Priority: Must

The production website shall not display fabricated phone numbers, email addresses, messaging accounts, or map destinations.

### 4.8 Contact and location

**FR-023 — Contact information**  
Priority: Must

The Contact page shall display the contact and location information approved by the client.

**FR-024 — Directions or map link**  
Priority: Could

A map or directions link may be provided after the exact institute location has been verified.

### 4.9 Content management and updates

**FR-025 — Unified content management system**  
Priority: Must

The implementation shall provide one unified CMS and protected administrative interface for managing supported public website content, including courses, Career & Updates items, institute announcements, and approved editable page content. These content types shall be managed through the same system rather than separate CMS installations.

Whether this is through a CMS, structured source files, or developer-managed updates is a pending technical decision.

**FR-026 — Content publication control**  
Priority: Must

The CMS shall support content lifecycle actions including draft/save, review where configured, publish, update, unpublish, and archive. Unapproved, draft, unpublished, or archived content shall not be exposed as currently published production content unless an explicitly designed public archive state applies.

If a CMS is selected, its publishing permissions and workflow shall be defined in the Technical Specification.

### 4.10 Unified CMS administration

**FR-038 — Single administrative content system**  
Priority: Must

The system shall provide one authenticated administrative interface for the supported content types. At minimum, authorized maintainers shall be able to manage:
- Courses.
- Jobs and recruitment notifications.
- Career opportunities, including internships, apprenticeships, and freelance/work opportunities.
- News & Updates.
- Articles & Guidance.
- Official institute announcements.
- Approved editable page content and shared content elements where supported by the selected architecture.

**Acceptance criteria:**
- The listed content types are managed from one CMS/admin system.
- The CMS presents the appropriate fields for the selected content type.
- Creating or editing one content type does not require a separate management application.
- Administrative pages are not publicly accessible without authentication.
- The exact CMS product/framework and detailed role matrix are defined in the Technical Specification and approved before implementation.

**FR-039 — Administrative permissions and auditability**  
Priority: Must

The administrative interface shall restrict content-management actions to authenticated, authorized users. The permission model shall be defined before implementation. At minimum, the implementation shall distinguish administrative access from public visitor access; finer roles such as editor, reviewer, and administrator may be used if required.

**Acceptance criteria:**
- Unauthenticated visitors cannot access protected content-management functions.
- Users cannot perform actions outside their assigned permissions.
- Publishing and unpublishing are limited to authorized roles.
- The chosen roles, account ownership, and account-recovery process are documented before launch.

### 4.11 SEO

**FR-027 — Page metadata**  
Priority: Must

Each indexable public page shall support an appropriate page title and meta description.

**FR-028 — Semantic structure**  
Priority: Must

Pages shall use a logical heading hierarchy and meaningful link text.

**FR-029 — Crawlability**  
Priority: Must

The production website shall provide appropriate crawlability configuration, including a sitemap where applicable, and shall not unintentionally block important public pages from indexing.

**FR-030 — Image alternatives**  
Priority: Must

Informative images shall have meaningful alternative text. Decorative images shall be implemented so they do not create unnecessary screen-reader noise.

### 4.12 Official social media profile links

**FR-032 — Footer social profile links**  
Priority: Must

The system shall display links to the institute's official social media profiles in the global footer for each platform/account confirmed by the client.

**Acceptance criteria**
- Only client-confirmed official profile URLs are published.
- Each icon or text link has an accessible name (for example, “The Skill Academy on Instagram”).
- Each link opens the correct official profile.
- Unprovided or unverified platform accounts are omitted; placeholder links are prohibited.

### 4.13 Share website content

**FR-033 — Content sharing actions**  
Priority: Should

The system shall provide visitors with a way to share relevant public content, at minimum course detail pages.

Proposed options:
- WhatsApp share.
- Facebook share.
- LinkedIn share.
- Copy Link.

**Acceptance criteria**
- The shared destination is the canonical URL of the current page.
- The share action may include the page title and URL where supported.
- Share links work on supported mobile and desktop browsers.
- Copy Link copies the current page URL and provides success/failure feedback where clipboard access is available.
- If the Web Share API is used, a fallback sharing method or copy-link option is available when unsupported.
- No visitor account on The Skill Academy website is required.
- Sharing controls are keyboard accessible and have accessible names.

### 4.14 Career & Updates content

**FR-034 — Career & Updates landing and category listings**  
Priority: Must

The system shall provide a public Career & Updates landing page and category-based listings for:
- Latest Jobs.
- Career Opportunities.
- News & Updates.
- Articles & Guidance.
- Institute Announcements.

**Acceptance criteria**
- The landing page provides access to the supported categories.
- Each category listing displays only published items assigned to that category.
- Each item links to its own detail page.
- Empty categories use an approved empty state or are hidden from navigation until content is available.
- The module is accessible from the agreed site navigation.

**FR-035 — Individual Career & Updates detail pages**  
Priority: Must

The system shall render an individual public detail page for each published Career & Updates item.

Common content fields, when supplied and approved:
- Title.
- Category.
- Short summary.
- Main content/body.
- Featured image, if supplied and approved.
- Publication date, last-updated date, and last-verified date for time-sensitive external information, where applicable.

Type-specific fields may include:
- Jobs: employer/organisation, job title, location, eligibility/requirements, salary or compensation only if verified, application deadline, source, source URL, application link, original publication date where available, and last-verified date.
- Career opportunities: opportunity type, provider/organisation, location or remote status, requirements, deadline, source, source URL, application/information link, original publication date where available, and last-verified date.
- News & Updates: publisher/source, original publication date where available, source link, and summary/content.
- Articles & Guidance: author/byline where confirmed, topic/category, and publication/update dates.
- Institute Announcements: announcement type, relevant dates, and official institute content.

**Acceptance criteria**
- Only supplied, verified, and approved fields are displayed.
- Unknown salary, eligibility, deadline, date, or other facts are not inferred.
- External items visibly identify and link to their source where a source URL is available.
- Official institute announcements are distinguishable from third-party content.
- Each detail page has a stable, shareable canonical URL.

**FR-036 — Content publication and status handling**  
Priority: Must

The selected content solution shall support a controlled process for preparing, reviewing, publishing, updating, and withdrawing Career & Updates items. The exact interface and roles depend on the CMS/content architecture selected in the Technical Specification.

**Acceptance criteria**
- Draft or unapproved items are not publicly accessible as published content.
- Published content can be corrected or withdrawn by an authorized maintainer.
- Time-sensitive job and opportunity items can be marked expired, archived, or otherwise clearly identified as no longer current.
- Authorized maintainers can record/update the last-verified date for time-sensitive external items; the public page displays it where applicable.
- The responsible content owner and review process are documented before launch.
- The implementation does not imply that The Skill Academy is the employer or opportunity provider unless that is explicitly true and approved.

**FR-037 — Career & Updates discovery and sharing**  
Priority: Should

The system should support category navigation and may provide keyword search or filters if approved for Release 1. Share actions shall be available on individual Career & Updates detail pages using the same supported mechanisms as other shareable public content.

**Acceptance criteria**
- Category links lead to the correct listing.
- If search or filters are implemented, results are limited to published content and behave consistently.
- Share actions use the canonical URL of the current detail page.
- Sharing is keyboard accessible and has accessible names.

### 4.15 Analytics

**FR-031 — Analytics integration**  
Priority: Could

If the client approves an analytics provider, the system may record agreed usage and conversion events.

Potential events:
- Course catalogue view.
- Course detail view.
- Click on phone or messaging contact.
- Enquiry form submission success.

Analytics must not be configured until the provider, consent requirements, and data policy are approved.

---

## 5. External interface requirements

### 5.1 User interface

**IR-001**
The interface shall follow the separately approved UI/UX Specification and Design System.

**IR-002**
All form controls shall have programmatically associated labels.

**IR-003**
Interactive controls shall have visible hover, focus, disabled, loading, success, and error states where applicable.

**IR-004**
The website shall not rely on colour alone to convey form errors or status.

### 5.2 Browser and device interface

**IR-005**
The website shall support the agreed browser and device matrix. The exact versions are to be defined before QA.

**IR-006**
The website shall support common touch and pointer interactions.

### 5.3 External service interface

**IR-007**
Any email, CRM, messaging, map, or analytics integration shall use client-approved accounts and configuration.

**IR-008**
API keys, credentials, and private integration settings shall not be exposed in public client-side code.

---

## 6. Data requirements

### 6.1 Course data

**DR-001 — Course record**

The logical course content model should support the following fields as applicable:

| Field | Required for every course? | Notes |
|---|---|---|
| Internal identifier | Yes | Stable unique identifier |
| Display name | Yes | Client-approved |
| URL slug | Yes | Unique and URL-safe |
| Short description | To be confirmed | Approved copy |
| Full description | To be confirmed | Approved copy |
| Publication status | Yes | Draft / published / unpublished or equivalent |
| Eligibility | No | Only when confirmed |
| Duration | No | Only when confirmed |
| Fees | No | Only when confirmed |
| Delivery mode | No | Only when confirmed |
| Certification information | No | Only when confirmed |
| SEO title/description | Recommended | May use approved defaults |

The final data model depends on the selected architecture.

### 6.2 Enquiry data

**DR-002 — Enquiry record or payload**

The enquiry mechanism may process:
- Name.
- Phone number.
- Course of interest.
- Message.
- Submission timestamp.
- Technical metadata strictly necessary for security or delivery, if approved.

The final fields and storage approach must be confirmed.

**DR-003 — Data minimization**

The system shall not request sensitive personal information or collect unrelated data for a basic course enquiry.

**DR-004 — Retention**

The client must define how long enquiries are retained and how they are deleted. Do not assume an indefinite retention period.

### 6.3 Unified CMS content data

The logical content model shall support multiple content types within one CMS. Shared fields should include, as applicable:
- Unique identifier and content type.
- Title and URL slug.
- Summary/excerpt and main body.
- Featured image/media reference, where approved.
- Category and relevant tags.
- Draft/published/unpublished/archived status.
- Publication date and last-updated timestamp.
- Author/editor or responsible content owner, where required by the CMS.
- SEO title and description, where supported.

Type-specific fields shall be available where relevant:
- **Jobs:** employer/organisation, role, location or remote status, eligibility/requirements, salary only when verified, application deadline, source/publisher, original publication date where available, source URL, application URL, and last-verified date.
- **Career opportunities:** opportunity/provider, type, location or remote status, requirements, deadline, source, original publication date where available, source URL, relevant information/application URL, and last-verified date.
- **News:** publisher/source, original publication date where available, source URL, and editorial summary.
- **Articles:** author/byline where approved, topic/category, and article content.
- **Institute announcements:** announcement type, relevant start/end dates where applicable, and official institute content.
- **Courses:** course-specific approved information as defined in the course data requirements.

The CMS shall not require every field for every content type. Conditional validation shall apply only to fields relevant to the selected type. Unknown or unverified information shall not be fabricated or displayed.

### 6.4 Data integrity

**DR-005**
Course names and details must remain associated with the correct course.

**DR-006**
The system shall not silently discard an enquiry after reporting successful submission.

**DR-007**
If persistent storage is selected, backup and recovery expectations shall be defined in the Technical Specification.

---

## 7. Non-functional requirements

The thresholds below are proposed starting requirements. They should be reviewed against the chosen hosting, architecture, content, and testing environment before being treated as final contractual targets.

### 7.1 Performance

**NFR-001 — Responsive loading**
The website should render useful content quickly on typical mobile connections.

**NFR-002 — Core Web Vitals**
The implementation should aim for good Core Web Vitals on representative production pages. Final measurement and acceptance methodology will be specified in the testing plan.

**NFR-003 — Asset optimization**
Images, fonts, scripts, and styles shall be optimized to avoid unnecessary transfer and execution cost.

**NFR-004 — Avoid unnecessary dependencies**
Only dependencies justified by product needs should be included.

### 7.2 Availability and reliability

**NFR-005**
The production hosting and deployment setup should provide reliable public access. A formal uptime target is pending hosting and service-level decisions.

**NFR-006**
A failed enquiry delivery must not be represented to the visitor as a successful submission.

**NFR-007**
Operational monitoring and backup requirements shall be documented according to the selected architecture.

### 7.3 Security

**SEC-001 — HTTPS**
All production pages and form submissions shall use HTTPS.

**SEC-002 — Input handling**
All user-submitted values shall be validated and safely handled to reduce injection and related risks.

**SEC-003 — Secret management**
Credentials, API keys, and private configuration shall be stored outside public source code and client bundles.

**SEC-004 — Access control**
Any administrative interface or enquiry store shall require appropriate authentication and least-privilege access.

**SEC-005 — Dependency maintenance**
Production dependencies shall be maintained and reviewed for known security issues.

**SEC-006 — Error disclosure**
Public error messages shall not expose stack traces, credentials, internal paths, or sensitive implementation details.

### 7.4 Privacy

**SEC-007**
The website shall collect only information necessary for the stated enquiry purpose.

**SEC-008**
The enquiry form shall display the approved privacy information and any required consent control.

**SEC-009**
Access, retention, and deletion of enquiries shall follow the client-approved policy and applicable requirements.

**SEC-010**
Analytics and third-party scripts shall be configured in accordance with the approved privacy and consent approach.

### 7.5 Accessibility

**NFR-008**
The website should target WCAG 2.2 Level AA as a design and testing goal, subject to agreed scope and audit.

**NFR-009**
All essential functionality shall be operable using a keyboard.

**NFR-010**
Text and controls shall have sufficient contrast and visible focus indicators.

**NFR-011**
Images, forms, navigation, and status messages shall use appropriate accessible semantics.

**NFR-012**
Layouts shall support zoom and text resizing without loss of essential content or functionality.

### 7.6 Compatibility

**NFR-013**
The website shall be tested against the browser/device matrix approved before release.

**NFR-014**
The website shall remain usable across common mobile viewport widths and orientations.

### 7.7 Maintainability

**NFR-015**
The codebase shall follow the conventions documented in the Technical Specification and project instructions.

**NFR-016**
Content updates shall follow a documented process.

**NFR-017**
Configuration shall be separated from application logic where appropriate.

### 7.8 Extensibility

**NFR-018**
The Release 1 design shall not unnecessarily prevent a future authenticated learning platform.

**NFR-019**
Future LMS requirements shall be handled as a separate product phase with its own approved requirements.

**NFR-020**
No unused LMS functionality shall be implemented in Release 1 solely on the assumption that it may be needed later.

---

## 8. Error handling and system states

### 8.1 General error behaviour

- Errors shall be understandable to a non-technical visitor.
- The interface shall provide a next step where possible.
- Internal diagnostic details shall be logged securely where logging is implemented.
- The website shall not show a false success state.

### 8.2 Enquiry form states

The enquiry form shall support these states:

| State | Expected behaviour |
|---|---|
| Idle | Form is ready for input |
| Invalid | Relevant fields show validation guidance |
| Submitting | Submission is in progress; duplicate action is prevented |
| Success | Confirmation is shown only after successful processing |
| Failure | Failure guidance and a retry/direct-contact option are shown |

### 8.3 Page states

- Loading: avoid unnecessary layout shifts where practical.
- Not found: display a useful 404 page with a route back to the main site.
- Unavailable content: do not show broken or misleading course content.
- Server/service error: display a generic visitor-friendly message.

---

## 9. SEO and content requirements

- Public pages shall use descriptive titles and URLs.
- Content shall be readable and organized with a logical heading structure.
- Course pages shall contain unique, approved information where possible.
- Images shall be optimized and appropriately described.
- Structured data may be added only when the represented facts are accurate and eligible.
- No fabricated ratings, reviews, awards, accreditation, or employment outcomes may be published.
- Search indexing configuration shall be checked before launch.

---

## 10. Testing and verification requirements

Every Must-priority requirement shall be verified before release.

Minimum verification areas:
1. Page and navigation checks.
2. Course catalogue and course detail checks.
3. Enquiry form validation.
4. Enquiry success and failure handling.
5. Direct-contact link checks.
6. Responsive checks across agreed viewports.
7. Keyboard and accessibility checks.
8. SEO metadata and crawlability checks.
9. Security and privacy configuration checks.
10. Cross-browser checks.
11. Broken-link and missing-content checks.

Detailed test cases, test data, defect severity, and sign-off procedures will be defined in Document 11 — Testing & Acceptance.

---

## 11. Traceability to PRD

| PRD requirement area | SRS coverage |
|---|---|
| Home page | FR-004 |
| About information | FR-005 |
| Course catalogue | FR-006, FR-007 |
| Course details | FR-008, FR-009 |
| Enquiry submission | FR-010 to FR-018 |
| Direct contact | FR-019 to FR-022 |
| Contact and location | FR-023, FR-024 |
| Responsive experience | FR-002, NFR-013, NFR-014 |
| SEO foundations | FR-027 to FR-030 |
| Content updates and unified CMS administration | FR-025, FR-026, FR-038, FR-039 |
| Analytics | FR-031 |
| Official social media profile links | FR-032 |
| Share course/content pages | FR-033; FR-037 |
| Career & Updates listings and detail pages | FR-034; FR-035 |
| Content review, publishing, and expiry handling | FR-036 |
| Career & Updates category discovery | FR-034; FR-037 |
| Future extensibility | NFR-018 to NFR-020 |

---

## 12. Open decisions and clarifications

These decisions are required before the relevant implementation details can be finalized.

| ID | Decision | Status |
|---|---|---|
| SRS-OD-01 | Final course catalogue and publication status of each course | To be confirmed |
| SRS-OD-02 | Exact course fields to publish for each course | To be confirmed |
| SRS-OD-03 | Final enquiry form fields and required/optional rules | To be confirmed |
| SRS-OD-04 | Enquiry destination: email, CRM, database, or other approved workflow | To be confirmed |
| SRS-OD-05 | Whether enquiries need persistent storage and an admin view | To be decided |
| SRS-OD-06 | Verified phone, messaging, email, and full address | To be confirmed |
| SRS-OD-07 | Required website languages at launch | To be confirmed |
| SRS-OD-08 | CMS versus developer-managed content updates | Decided: one unified CMS; product/implementation selection pending |
| SRS-OD-09 | Analytics provider and consent requirements | To be decided |
| SRS-OD-10 | Hosting, domain, deployment, backup, and uptime expectations | To be decided |
| SRS-OD-11 | Browser support matrix and measurable performance targets | To be agreed |
| SRS-OD-12 | Privacy notice, enquiry retention, and deletion process | To be confirmed |
| SRS-OD-13 | Whether FAQ, gallery, and testimonials are included in Release 1 | To be confirmed |
| SRS-OD-14 | Final brand assets and visual direction | To be confirmed |
| SRS-OD-15 | Responsible person/team for researching, verifying, reviewing, and publishing external information | To be confirmed |
| SRS-OD-16 | Approved source list and attribution rules for jobs, opportunities, and news | To be confirmed |
| SRS-OD-17 | Expiry, review, and archive policy for time-sensitive posts | To be confirmed |
| SRS-OD-18 | CMS/content-management approach and publishing permissions for Career & Updates | Unified CMS approach decided; exact CMS, named users, and permission matrix to be confirmed |
| SRS-OD-19 | Whether keyword search and additional filters are required at launch | To be decided |

---

## 13. Approval

This SRS is a draft for review. Approval confirms that the described system behaviour is an acceptable basis for design and technical planning. Open decisions may remain pending only where they do not block the next activity; they must be resolved before the affected feature is implemented or released.

| Reviewer | Role | Status | Date |
|---|---|---|---|
| Sayed / Metubs | Project and delivery lead | Pending review | — |
| The Skill Academy representative | Client/business approver | Pending review | — |

### Change history

| Version | Date | Description |
|---|---|---|
| 1.0 | 24 November 2026 | Initial SRS draft based on the approved BRD and PRD |
| 1.1 | 24 November 2026 | Added requirements for official social profile links and page-sharing actions |
| 1.2 | 24 November 2026 | Added Career & Updates listings, detail pages, content metadata, source attribution, publishing controls, and expiry handling |
| 1.3 | 24 November 2026 | Confirmed a unified CMS for courses, Career & Updates content, institute announcements, and supported editable pages; specified administrative access, permissions, and shared/type-specific content data |

---

**End of Document**
