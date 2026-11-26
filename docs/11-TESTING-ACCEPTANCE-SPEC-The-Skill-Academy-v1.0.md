# The Skill Academy Website
# Document 11 — Testing & Acceptance Specification

**Document ID:** TSA-TEST-011  
**Version:** 1.0  
**Status:** Approved by Sayed
**Prepared for:** The Skill Academy  
**Project:** The Skill Academy Website  
**Platform:** WordPress (confirmed)  
**Prepared on:** 26 November 2026  
**Document owner:** Metubs / Project Team  
**Approval authority:** Sayed

---

## 1. Document Purpose

This document defines the testing strategy, quality standards, acceptance criteria, defect management process, and release approval requirements for The Skill Academy website.

It establishes how the implementation will be verified against the approved project documentation before the website is accepted and launched.

The document is intended to guide:
- Developers implementing the website.
- Testers performing manual and automated checks.
- Content administrators validating CMS workflows.
- Project stakeholders participating in User Acceptance Testing (UAT).
- The person responsible for approving the release.

Testing must verify both the public-facing website and the WordPress administration experience.

## 2. Scope

### 2.1 In Scope

Testing will cover the Release 1 website defined in the approved BRD, PRD, SRS, Sitemap, User Flows, Content Specification, UI/UX Specification, Design System, Technical Specification, and Database & API Specification.

The test scope includes:

1. Public website pages and navigation.
2. Course catalogue, course detail pages, and course enquiries.
3. Career & Updates listing and detail pages.
4. Jobs, career opportunities, news, articles, and institute announcements.
5. General enquiry and other approved forms.
6. Form validation, submission handling, and notifications.
7. WordPress authentication, roles, permissions, and CMS workflows.
8. Content creation, editing, publishing, updating, unpublishing, expiry, and archiving.
9. Media handling and content relationships.
10. Responsive layouts and mobile navigation drawer.
11. Supported browser compatibility.
12. UI states, loading indicators, animations, and reduced-motion behaviour.
13. Accessibility, using WCAG 2.2 Level AA as the target baseline.
14. Performance and Core Web Vitals-oriented checks.
15. Security and privacy controls.
16. SEO and technical metadata.
17. WordPress REST API behaviour where used by the implementation.
18. Backup, recovery, deployment, and release-readiness checks.
19. UAT and final acceptance.

### 2.2 Out of Scope

The following are not Release 1 features and must not be treated as acceptance requirements:

- Student accounts or student dashboards.
- LMS functionality.
- Online classes or live learning.
- Online tests, quizzes, or assessments.
- Student progress tracking.
- Online student payments.
- LMS enrolment or learning workflows.
- Guaranteed job placement or employment outcomes.
- AI features in the public website, unless separately approved as a future enhancement.

### 2.3 Testing Principles

- Test against approved requirements, not undocumented assumptions.
- Verify the complete user journey, not only isolated screens.
- Test public pages and CMS operations independently.
- Use realistic test content without publishing misleading real-world job information.
- Do not use production personal data in test environments.
- Record evidence for failures and important acceptance checks.
- Retest fixes and perform regression testing.
- Do not waive critical security, privacy, accessibility, or data-integrity defects without an explicit documented decision from the approval authority.

## 3. Reference Documents

The following approved documents are the primary testing references:

| Document | Reference |
|---|---|
| 01 — Business Requirements Document | BRD v1.0 |
| 02 — Product Requirements Document | PRD v1.3 |
| 03 — Software Requirements Specification | SRS v1.3 |
| 04 — Sitemap | Sitemap v1.3 |
| 05 — User Flows | User Flows v1.0 |
| 06 — Content Specification | Content Specification v1.0 |
| 07 — UI/UX Specification | UI/UX Specification v1.1 |
| 08 — Design System | Design System v1.0 |
| 09 — Technical Specification | Technical Specification v1.1 |
| 10 — Database & API Specification | Database & API Specification v1.0 |

If a conflict is found between implementation and approved documentation, record it as a requirement clarification or change request. Do not silently change the approved requirement during testing.

## 4. Test Strategy

### 4.1 Testing Levels

| Level | Purpose | Typical owner |
|---|---|---|
| Unit testing | Verify individual functions, components, validation rules, and custom code | Developer |
| Integration testing | Verify interactions between theme, plugins, WordPress core, database, forms, email, and APIs | Developer / Tester |
| System testing | Verify the complete website against approved requirements | Tester |
| Regression testing | Ensure fixes and changes do not break previously working features | Developer / Tester |
| Accessibility testing | Check keyboard, screen-reader, contrast, semantics, and motion behaviour | Tester |
| Security testing | Check access control, input handling, configuration, and common WordPress risks | Developer / Tester |
| User Acceptance Testing | Confirm that the delivered website meets agreed business and user needs | Sayed / nominated stakeholders |

### 4.2 Testing Methods

Use a suitable combination of:
- Manual functional testing.
- Automated unit and integration tests where practical.
- Browser-based end-to-end testing where practical.
- Responsive viewport inspection.
- Keyboard-only testing.
- Screen-reader spot checks.
- Accessibility scanning tools.
- Performance measurement tools.
- Security and configuration checks.
- CMS editorial workflow testing.

Automated tools support testing but do not replace manual review, especially for accessibility, content quality, visual design, and UAT.

### 4.3 Test Environments

At minimum, use:

**Development environment**
- Used for implementation and developer-level checks.
- May contain incomplete features and test data.

**Staging / UAT environment**
- Production-like WordPress configuration.
- Used for system testing, content review, stakeholder acceptance, and release rehearsal.
- Must not be publicly indexed.
- Must use test credentials and non-production personal data.
- Email delivery should be safely controlled during testing.

**Production environment**
- Live website.
- Used for post-deployment smoke testing only, with real submissions handled according to the approved operational process.

Hosting provider, server specifications, PHP version, database version, caching, email service, and final environment configuration remain subject to the approved technical and deployment decisions. The selected configuration must be recorded before final environment-specific testing.

## 5. Test Data and Preparation

### 5.1 Test Data

Prepare representative test data for:
- Courses with complete and incomplete optional fields.
- Each Career & Updates content type.
- Active, expired, draft, scheduled, and archived content states where supported.
- Long and short titles.
- Bengali, English, and mixed Bengali-English content, where applicable.
- Content with and without featured images.
- Images with different aspect ratios and file sizes.
- Valid and invalid enquiry submissions.
- CMS users with different roles and permissions.

Use clearly identifiable test records, for example, titles prefixed with `TEST —`. Remove or archive test records before production launch.

### 5.2 Test Preparation Checklist

- [ ] Approved requirements and current document versions are available.
- [ ] Staging environment is deployed and access-controlled.
- [ ] WordPress core, theme, and plugins are installed in the intended configuration.
- [ ] Test accounts for each required CMS role are available.
- [ ] Test content and media are prepared.
- [ ] Form delivery and notification destinations are configured for testing.
- [ ] Email testing will not unintentionally contact real users.
- [ ] Browser and device/viewport test matrix is agreed.
- [ ] Test cases and defect log are ready.
- [ ] A backup or recoverable snapshot exists before destructive tests.

## 6. Functional Test Coverage

The following test cases establish the minimum functional coverage. Testers should add implementation-specific cases as the build becomes available.

### 6.1 Global Layout and Navigation

| ID | Test | Expected result | Priority |
|---|---|---|---|
| TSA-FUN-001 | Open the homepage | Homepage loads successfully with no blocking error | Critical |
| TSA-FUN-002 | Use the primary navigation links | Each link opens the correct approved route | High |
| TSA-FUN-003 | Use the logo link | Logo navigates to the homepage | High |
| TSA-FUN-004 | Open and close the mobile navigation drawer | Drawer opens, closes, and does not trap the user unexpectedly | High |
| TSA-FUN-005 | Navigate using keyboard | Navigation controls are reachable and usable in a logical order | High |
| TSA-FUN-006 | Open an invalid URL | A suitable not-found page or fallback is displayed | Medium |
| TSA-FUN-007 | Use breadcrumbs where provided | Breadcrumb links reflect the page hierarchy and work correctly | Medium |
| TSA-FUN-008 | Follow footer links | Each configured footer link opens the intended destination | Medium |
| TSA-FUN-009 | Refresh a nested page | The route loads directly without a routing error | High |
| TSA-FUN-010 | Use browser back and forward | Navigation history behaves as expected | Medium |

### 6.2 Homepage and Institute Pages

| ID | Test | Expected result | Priority |
|---|---|---|---|
| TSA-FUN-011 | Review homepage sections | Approved sections appear in the specified order and layout | High |
| TSA-FUN-012 | Follow homepage calls to action | Each CTA opens the correct page or starts the intended action | High |
| TSA-FUN-013 | Open About page | Approved institute information is displayed | High |
| TSA-FUN-014 | Open Contact page | Confirmed contact information and enquiry options are displayed | High |
| TSA-FUN-015 | Check social profile links | Only confirmed official profiles are linked | High |
| TSA-FUN-016 | Check missing optional content | Empty optional fields do not create broken or awkward UI | Medium |

### 6.3 Course Catalogue and Course Details

| ID | Test | Expected result | Priority |
|---|---|---|---|
| TSA-FUN-017 | Open course listing | Published courses appear in the catalogue | Critical |
| TSA-FUN-018 | Open a course detail page | Correct course information and enquiry CTA are displayed | Critical |
| TSA-FUN-019 | Open a course with optional fields empty | Page remains usable and omits or handles empty fields appropriately | High |
| TSA-FUN-020 | Open a draft course URL while logged out | Draft content is not publicly exposed | Critical |
| TSA-FUN-021 | Update a course in CMS | Public page reflects the saved published update | High |
| TSA-FUN-022 | Unpublish a course | Course is removed from public listings and access follows the agreed status behaviour | High |
| TSA-FUN-023 | Check course listing with multiple records | Cards, ordering, and pagination/load behaviour work as specified | Medium |
| TSA-FUN-024 | Submit an enquiry from a course page | Enquiry is submitted with the correct course context | Critical |
| TSA-FUN-025 | Check course taxonomy/filter controls, if implemented | Filters return the correct matching courses | Medium |

### 6.4 Career & Updates

Test each content type separately:
- Jobs.
- Career Opportunities.
- News & Updates.
- Articles & Guidance.
- Institute Announcements.

| ID | Test | Expected result | Priority |
|---|---|---|---|
| TSA-FUN-026 | Open each category listing | Correct published content type is displayed | Critical |
| TSA-FUN-027 | Open a content detail page | Title, body, metadata, media, and source details display correctly | High |
| TSA-FUN-028 | Open a draft or private item while logged out | Unpublished content is not publicly exposed | Critical |
| TSA-FUN-029 | Publish an item through CMS | Item appears in the correct public listing | Critical |
| TSA-FUN-030 | Update a published item | Updated content appears on the public page | High |
| TSA-FUN-031 | Unpublish or archive an item | Item is no longer presented as currently published | High |
| TSA-FUN-032 | Review an external job post | Source attribution/link and available verification/deadline information are displayed correctly | High |
| TSA-FUN-033 | Review an expired job | It is not presented as an active opportunity | Critical |
| TSA-FUN-034 | Open an external source link | Link opens the intended source and does not point to an unrelated destination | High |
| TSA-FUN-035 | Share a detail page | Available share actions use the correct page URL and title | Medium |
| TSA-FUN-036 | Use Copy Link | Correct canonical/public URL is copied | Medium |
| TSA-FUN-037 | Check long content and images | Content remains readable and does not break the layout | Medium |
| TSA-FUN-038 | Check listing with no published items | A useful empty state appears without broken layout | Medium |

The exact expiry automation and policy must follow the final decision recorded in the project configuration. Until then, testers must verify the agreed manual or configured process and ensure expired opportunities are not misleadingly shown as active.

### 6.5 Enquiry Forms

Test all approved enquiry forms, including general and course-specific forms.

| ID | Test | Expected result | Priority |
|---|---|---|---|
| TSA-FUN-039 | Submit a form with all required valid fields | Submission succeeds and a clear confirmation is shown | Critical |
| TSA-FUN-040 | Submit with required fields empty | Submission is blocked and clear field-level guidance is shown | Critical |
| TSA-FUN-041 | Submit invalid email format | Invalid email is rejected with an understandable message | High |
| TSA-FUN-042 | Submit invalid phone data according to configured rules | Invalid input is rejected or normalized according to the approved rule | High |
| TSA-FUN-043 | Submit excessively long input | Input is safely limited or validated | High |
| TSA-FUN-044 | Submit text containing HTML/script-like input | Input is safely handled; no script executes | Critical |
| TSA-FUN-045 | Submit the form more than once rapidly | Duplicate handling follows the implemented anti-spam/duplicate policy | Medium |
| TSA-FUN-046 | Simulate notification delivery failure | User receives an appropriate response and failure is logged for administrators | High |
| TSA-FUN-047 | Verify administrator notification | Notification reaches the configured recipient when delivery is available | High |
| TSA-FUN-048 | Verify user confirmation, if configured | Confirmation is sent only when this behaviour has been approved and configured | Medium |
| TSA-FUN-049 | Check privacy notice/consent, if required | Required notice and consent behaviour are accurate and functional | High |
| TSA-FUN-050 | Submit from a course detail page | Course identifier/context is associated correctly with the enquiry | High |
| TSA-FUN-051 | Test keyboard form completion | Labels, errors, controls, and submission are keyboard accessible | High |

Form fields, storage policy, recipient addresses, retention period, consent wording, and user confirmation behaviour must follow the final approved form configuration. Do not assume a field or consent requirement that has not been approved.

### 6.6 WordPress CMS and Editorial Workflow

| ID | Test | Expected result | Priority |
|---|---|---|---|
| TSA-FUN-052 | Sign in with a valid authorized account | User can access the WordPress administration area permitted by their role | Critical |
| TSA-FUN-053 | Sign in with invalid credentials | Access is denied with a safe error response | High |
| TSA-FUN-054 | Sign out | Session is ended and protected administration pages require authentication | Critical |
| TSA-FUN-055 | Create a course | Authorized user can create and save a course | Critical |
| TSA-FUN-056 | Create each Career & Updates content type | Authorized user can create the relevant content type | Critical |
| TSA-FUN-057 | Save as draft | Content remains unpublished | Critical |
| TSA-FUN-058 | Publish content | Content becomes publicly available in the correct location | Critical |
| TSA-FUN-059 | Edit published content | Authorized changes can be saved and reflected publicly | High |
| TSA-FUN-060 | Unpublish or archive content | Status changes are applied and public visibility is updated | High |
| TSA-FUN-061 | Upload and select media | Supported media uploads and displays correctly | High |
| TSA-FUN-062 | Assign categories/taxonomies | Allowed terms can be assigned and displayed correctly | Medium |
| TSA-FUN-063 | Attempt an unauthorized action | User is denied access to actions outside their capabilities | Critical |
| TSA-FUN-064 | Review content in a role with limited permissions | Only permitted content and actions are available | High |
| TSA-FUN-065 | Check required fields and validation | CMS prevents invalid or incomplete records where rules require it | High |
| TSA-FUN-066 | Check content revisions, if enabled | Revision behaviour matches the configured WordPress/editorial setup | Medium |

The actual user accounts, role names, capabilities, and approval/review workflow must match the final CMS permissions decision. Do not assume that a multi-stage editorial approval workflow exists unless it is configured and approved.

### 6.7 WordPress REST API and Integrations

Apply this section only to endpoints and integrations actually used by the implementation.

| ID | Test | Expected result | Priority |
|---|---|---|---|
| TSA-FUN-067 | Request a public read endpoint | Only intended public data is returned | High |
| TSA-FUN-068 | Request protected data without authentication | Protected data is not disclosed | Critical |
| TSA-FUN-069 | Submit invalid API data | Request is rejected with a safe, appropriate response | High |
| TSA-FUN-070 | Submit unauthorized write request | Request is denied | Critical |
| TSA-FUN-071 | Check API response fields | Response structure matches the documented contract | High |
| TSA-FUN-072 | Check API error handling | Errors do not expose secrets, credentials, or sensitive internals | High |

If no custom REST endpoint or external integration is used for a feature, mark the corresponding test not applicable with a short explanation.

## 7. UI, Responsive, and Browser Testing

### 7.1 Visual and Interaction Checks

Verify:
- Approved four-colour palette is applied consistently:
  - Light aqua: `#8AD6D1`
  - Teal: `#359FA0`
  - Warm cream: `#FFF0C5`
  - Coral orange: `#FF8C52`
- Typography and Bengali text render correctly.
- Headings, body text, cards, buttons, forms, and navigation follow the approved Design System.
- Graphic-led design is consistent with the UI/UX Specification.
- Hover, focus, active, disabled, loading, success, and error states are distinguishable.
- Slide animations and button interactions work without obstructing use.
- Loading operations show an appropriate spinner or loading state.
- Reduced-motion preferences are respected.
- No horizontal overflow, overlapping content, clipped controls, or unintended layout shifts occur.

Visual review must compare the implementation against the approved UI/UX Specification and Design System. Final page-specific mockups or pixel-perfect references should only be used if separately approved.

### 7.2 Responsive Viewport Matrix

Test representative widths, including:

| Device class | Suggested viewport width | Main checks |
|---|---:|---|
| Small mobile | 320–360 px | No horizontal overflow; readable text; usable controls |
| Standard mobile | 375–430 px | Mobile navigation drawer; cards and forms adapt |
| Large mobile | 431–767 px | Spacing and layout transitions remain consistent |
| Tablet | 768–1023 px | Grid changes and navigation behaviour |
| Small desktop | 1024–1279 px | Content width, columns, and navigation |
| Desktop | 1280–1599 px | Main layout and visual hierarchy |
| Large desktop | 1600 px and above | Content does not stretch excessively |

These are test viewports, not a replacement for the approved responsive breakpoint tokens in Document 08. Record actual device/browser combinations used.

### 7.3 Browser Compatibility

Test current stable versions available at the time of release:

- Google Chrome (desktop and Android where available).
- Microsoft Edge (desktop).
- Mozilla Firefox (desktop).
- Safari (macOS/iOS where available).
- Android browser/WebView behaviour where relevant to the target audience.

If a browser/device cannot be tested, record it as unverified rather than claiming compatibility.

## 8. Accessibility Testing

### 8.1 Standard

Use WCAG 2.2 Level AA as the target baseline, consistent with the approved UI/UX Specification.

Automated accessibility scans are useful but cannot establish full WCAG conformance by themselves.

### 8.2 Required Checks

- [ ] All meaningful images have appropriate alternative text; decorative images are handled appropriately.
- [ ] Pages use a logical heading hierarchy.
- [ ] Landmark regions and page structure are understandable.
- [ ] All functionality is available using a keyboard.
- [ ] Keyboard focus is visible and not obscured.
- [ ] Focus order follows a logical reading and interaction sequence.
- [ ] Mobile navigation drawer can be operated and dismissed by keyboard.
- [ ] Forms have programmatic labels and clear instructions.
- [ ] Validation errors are identified in text and associated with relevant fields.
- [ ] Colour is not the only means of communicating status or meaning.
- [ ] Text and interactive component contrast are checked against WCAG 2.2 AA requirements.
- [ ] Text can be resized to 200% without loss of content or functionality, subject to WCAG criteria.
- [ ] Content reflows at narrow viewport widths without unnecessary two-dimensional scrolling.
- [ ] Buttons and controls have accessible names and usable target sizes.
- [ ] Motion-sensitive users receive reduced-motion behaviour.
- [ ] Screen-reader output is checked on representative pages and forms.
- [ ] Bengali and English content are exposed with suitable language information where practicable.

### 8.3 Accessibility Defect Handling

A defect that blocks a user from accessing essential navigation, submitting an enquiry, or using a core feature is a release-blocking issue unless the approval authority explicitly documents an exception and mitigation.

## 9. Performance Testing

### 9.1 Objectives

Verify that the website loads efficiently on realistic mobile and desktop connections and that performance is not undermined by oversized images, unnecessary scripts, unoptimized assets, or excessive server work.

### 9.2 Checks

- [ ] Measure representative public pages using Lighthouse or an equivalent tool.
- [ ] Review Core Web Vitals where field data is available.
- [ ] Check image dimensions, formats, compression, and responsive delivery.
- [ ] Check lazy loading for suitable below-the-fold images.
- [ ] Check CSS and JavaScript payloads for unnecessary code.
- [ ] Check caching configuration where enabled.
- [ ] Check repeated page navigation and asset caching.
- [ ] Check listing pages with realistic content volume.
- [ ] Check performance on a throttled mobile connection.
- [ ] Check that loading indicators do not remain indefinitely.
- [ ] Check that performance optimizations do not break forms, navigation, or dynamic content.

### 9.3 Provisional Performance Targets

The following are proposed acceptance targets and must be confirmed against the final hosting environment and measurement conditions:

| Metric | Proposed target |
|---|---|
| Largest Contentful Paint (LCP) | 2.5 seconds or less |
| Interaction to Next Paint (INP) | 200 milliseconds or less |
| Cumulative Layout Shift (CLS) | 0.1 or less |
| Lighthouse performance score | Aim for 85+ on representative pages, with no score treated as a substitute for user-centred review |

Core Web Vitals thresholds are intended to be evaluated using appropriate field data at the 75th percentile when sufficient data exists. Lab results are diagnostic and may vary by device, network, and test conditions.

A failure to meet a provisional target must be recorded with measurement conditions, impact, and an agreed remediation or documented acceptance decision. Targets are not to be represented as guaranteed outcomes before testing.

## 10. Security and Privacy Testing

### 10.1 WordPress Security

- [ ] WordPress core, theme, and plugins are on supported, approved versions.
- [ ] Unused themes and plugins are removed or disabled as appropriate.
- [ ] Administrative access uses authorized accounts.
- [ ] Role and capability checks prevent unauthorized actions.
- [ ] Authentication and session behaviour are checked.
- [ ] HTTPS is enforced in production.
- [ ] Secrets and credentials are not committed to source control or exposed in frontend code.
- [ ] Debug output and detailed error messages are not exposed publicly in production.
- [ ] File upload restrictions and validation are applied.
- [ ] Sensitive configuration files are not publicly accessible.
- [ ] Security updates and backup responsibilities are documented.

### 10.2 Input and Application Security

Test for safe handling of:
- Cross-site scripting (XSS).
- SQL injection risks in custom code.
- Cross-site request forgery (CSRF) protections for relevant actions.
- Broken access control and privilege escalation.
- Unsafe file uploads.
- Open redirects.
- Spam and automated form abuse.
- Sensitive information exposure.
- Insecure direct object references where applicable.

Custom code should use WordPress APIs and security practices appropriately, including capability checks, nonces for relevant authenticated actions, input validation/sanitization, and context-appropriate output escaping.

### 10.3 Privacy

- [ ] Forms collect only approved information.
- [ ] Privacy notice and consent language, where required, match the approved policy.
- [ ] Enquiry records are accessible only to authorized users.
- [ ] Data retention and deletion behaviour follows the approved policy.
- [ ] Test data is removed before production launch.
- [ ] No personal data is exposed through public pages, APIs, logs, or error messages.
- [ ] Third-party services and their data handling are documented where used.

This specification does not itself establish a legal privacy policy. Applicable legal requirements and the final data-handling policy must be confirmed by the responsible project stakeholder.

## 11. SEO and Technical Testing

- [ ] Each indexable public page has an appropriate page title.
- [ ] Meta descriptions are present where configured.
- [ ] Canonical URLs are correct where required.
- [ ] Heading structure is meaningful.
- [ ] Image alternative text is appropriate.
- [ ] Internal links work and do not lead to unintended destinations.
- [ ] XML sitemap is available if enabled by the chosen SEO configuration.
- [ ] Robots directives are correct for public and non-public environments.
- [ ] Staging is not indexed.
- [ ] Production pages intended for indexing are not accidentally blocked.
- [ ] Open Graph/social metadata is correct where configured.
- [ ] Structured data, if implemented, is valid and reflects visible page content.
- [ ] Redirects are configured for approved URL changes.
- [ ] Broken links and unintended 404s are checked.
- [ ] The production site uses HTTPS consistently.

The final SEO plugin or implementation approach remains a configuration decision. Tests must verify the selected implementation rather than assume a specific plugin.

## 12. Content Quality and Editorial Review

Content review is a required acceptance activity, not merely a visual check.

Verify:
- Institute name and confirmed contact details are accurate.
- Course names and descriptions match approved source material.
- No unverified course duration, fee, eligibility, syllabus, certificate, or placement claim is introduced.
- Career and job content has appropriate source attribution where applicable.
- Expired or closed jobs are not represented as active.
- Dates, deadlines, and last-verified information are accurate where provided.
- Institute announcements are clearly distinguishable from external opportunities.
- Bengali and English spelling, grammar, punctuation, and terminology are reviewed.
- Images are relevant, appropriately licensed/authorized, and optimized.
- No placeholder text, test content, broken media, or sample credentials remain.
- Calls to action are clear and lead to the correct destination.

Do not publish fabricated jobs, recruitment notices, government schemes, testimonials, statistics, or institutional claims as real content.

## 13. User Acceptance Testing (UAT)

### 13.1 Objective

UAT confirms that the completed website is suitable for the agreed Release 1 business purpose and that key user journeys work as expected.

### 13.2 Suggested UAT Participants

- Sayed — project approval and overall acceptance.
- A nominated Skill Academy representative — business/content validation, if designated.
- A nominated CMS administrator/content editor — editorial workflow validation, if designated.
- Metubs/development team — support and defect resolution.

Participant roles must be confirmed before the UAT session.

### 13.3 UAT Scenarios

| UAT ID | Scenario | Acceptance outcome |
|---|---|---|
| TSA-UAT-001 | A visitor discovers the institute from the homepage | Visitor can understand the institute offering and find key pages |
| TSA-UAT-002 | A visitor browses courses | Visitor can locate a course and understand its published information |
| TSA-UAT-003 | A visitor submits a course enquiry | Enquiry is submitted and handled through the configured process |
| TSA-UAT-004 | A visitor submits a general enquiry | Form works and confirmation/notification behaviour is correct |
| TSA-UAT-005 | A visitor finds a job notification | Visitor can identify relevant details, source, and deadline/verification information where available |
| TSA-UAT-006 | A visitor explores career opportunities | Opportunity content is clearly presented and links work |
| TSA-UAT-007 | A visitor reads news or an article | Content is readable and navigation works |
| TSA-UAT-008 | A visitor views an institute announcement | Official institute information is distinguishable from external content |
| TSA-UAT-009 | A visitor shares a content page | Available sharing actions work correctly |
| TSA-UAT-010 | An authorized CMS user creates and publishes content | Content appears in the correct public location |
| TSA-UAT-011 | An authorized CMS user updates or unpublishes content | Public visibility reflects the CMS status |
| TSA-UAT-012 | A visitor uses the website on a mobile device | Layout and navigation are usable without blocking issues |

### 13.4 UAT Result

Each scenario must be marked:
- **Pass** — expected result achieved.
- **Fail** — expected result not achieved.
- **Blocked** — cannot be tested due to an environment, dependency, or access issue.
- **Not Applicable** — feature is not part of the approved implementation, with reason recorded.

All failed and blocked scenarios must be logged and resolved or explicitly accepted before release approval.

## 14. Defect Management

### 14.1 Severity Definitions

| Severity | Definition | Release treatment |
|---|---|---|
| S1 — Critical | Site unavailable, serious security/privacy exposure, data loss/corruption, unauthorized privileged access, or a core journey completely unusable | Must be fixed before launch |
| S2 — High | Major feature broken, enquiry workflow failing, significant content exposure, or serious accessibility barrier | Must be fixed before launch unless explicitly waived with documented mitigation |
| S3 — Medium | Feature works with a limitation, non-critical layout/functional issue, or moderate usability problem | Normally fix before launch; may be accepted with documented owner and plan |
| S4 — Low | Minor visual inconsistency, cosmetic issue, or low-impact improvement | May be scheduled after launch with approval |

Severity is based on impact, not the order in which a defect was reported.

### 14.2 Defect Record Fields

Each defect should include:
- Defect ID.
- Date reported.
- Reporter.
- Environment and build/version.
- Related requirement or test case.
- Page/URL or CMS location.
- Browser/device/viewport.
- Reproduction steps.
- Expected result.
- Actual result.
- Severity and priority.
- Screenshot, recording, or relevant log where appropriate.
- Assigned owner.
- Status.
- Fix version.
- Retest result.
- Closure date.

### 14.3 Defect Lifecycle

Suggested lifecycle:

`New → Triaged → Assigned → In Progress → Fixed → Ready for Retest → Verified → Closed`

If a defect cannot be reproduced or is rejected, record the reason and evidence. Reopened defects must retain their history.

## 15. Regression Testing

After a code, configuration, plugin, or content-model change, run relevant regression tests.

Minimum regression suite:
- Homepage and primary navigation.
- Course listing and course detail.
- Course enquiry.
- All Career & Updates category listings and a representative detail page for each type.
- General enquiry.
- CMS login and role restrictions.
- Create, edit, publish, and unpublish workflows.
- Mobile navigation and responsive layout.
- Form validation and notification delivery.
- Accessibility checks for affected components.
- SEO metadata and canonical/redirect checks for affected routes.

A security-sensitive change requires relevant security regression checks. A change to shared templates or global styles requires cross-page and responsive regression testing.

## 16. Backup, Recovery, and Deployment Verification

Before production deployment:
- [ ] A verified backup of the existing production state exists, if replacing an existing site.
- [ ] Database and file backup responsibilities are known.
- [ ] Restore procedure is documented.
- [ ] Staging-to-production configuration differences are reviewed.
- [ ] Production credentials and secrets are stored securely.
- [ ] Debug mode is disabled or safely configured for production.
- [ ] HTTPS and redirects are verified.
- [ ] Production indexing directives are correct.
- [ ] Forms and notification delivery are configured for production.
- [ ] Test content and accounts are removed or disabled as appropriate.
- [ ] Cache is cleared where required.
- [ ] A post-deployment smoke test is completed.

A backup is not considered verified merely because a backup file exists. Where feasible, test restoration in a safe environment.

## 17. Release Acceptance Criteria

The website may be recommended for launch when all of the following conditions are met:

1. All Release 1 pages and approved features are implemented.
2. All critical functional test cases have passed.
3. Core visitor journeys have passed system testing and UAT.
4. Course and general enquiry forms work through the configured process.
5. CMS users can perform their authorized content-management tasks.
6. Unauthorized CMS actions and protected data access are blocked.
7. Draft, unpublished, expired, and archived content is not incorrectly exposed as active public content.
8. No open S1 defects remain.
9. No open S2 defects remain unless an explicit written exception and mitigation are approved by Sayed.
10. S3 and S4 defects are documented with agreed disposition.
11. Responsive testing has no unresolved release-blocking defects.
12. Accessibility testing has no unresolved critical barriers in core journeys; remaining exceptions are documented and approved.
13. Security and privacy checks have no unresolved release-blocking findings.
14. SEO and technical checks are complete for the selected configuration.
15. Content has been reviewed and approved by the responsible stakeholder.
16. Production backup and recovery arrangements are documented.
17. Deployment and post-deployment smoke-test plans are ready.
18. Sayed has provided explicit release approval.

A test pass does not automatically authorize launch. Final release approval remains a separate decision.

## 18. Launch Approval Record

Complete this section at the end of UAT and before production launch.

| Approval item | Record |
|---|---|
| Release/build identifier | To be completed |
| Staging URL | To be completed |
| Test execution period | To be completed |
| Total test cases | To be completed |
| Passed | To be completed |
| Failed | To be completed |
| Blocked | To be completed |
| Not applicable | To be completed |
| Open S1 defects | To be completed |
| Open S2 defects | To be completed |
| Accepted S3/S4 defects | To be completed |
| UAT result | Pending |
| Content approval | Pending |
| Security review | Pending |
| Backup/recovery readiness | Pending |
| Final decision | Pending |

**Release decision:** Pending

**Approved by:** Sayed

**Approval date:** Pending

**Comments / conditions:** Pending

## 19. Open Decisions and Dependencies

The following items must be confirmed or resolved before the corresponding tests can be finalized:

| ID | Decision / dependency | Why it matters | Status |
|---|---|---|---|
| TSA-OD-01 | Final hosting and staging environment | Determines environment-specific performance, security, and deployment tests | Pending |
| TSA-OD-02 | Supported PHP, database, WordPress, and browser versions | Establishes compatibility test matrix | Pending |
| TSA-OD-03 | Final CMS users, roles, and capabilities | Required for permission and workflow tests | Pending |
| TSA-OD-04 | Whether a formal content review/approval workflow is required | Determines editorial workflow acceptance cases | Pending |
| TSA-OD-05 | Final enquiry form fields and validation rules | Required for exact form test cases | Pending |
| TSA-OD-06 | Enquiry storage, access, retention, and deletion policy | Required for privacy and data-handling tests | Pending |
| TSA-OD-07 | Notification recipient(s) and email delivery method | Required for notification testing | Pending |
| TSA-OD-08 | User confirmation email/SMS behaviour, if any | Determines whether confirmation tests apply | Pending |
| TSA-OD-09 | Anti-spam and duplicate-submission approach | Determines form abuse and duplicate tests | Pending |
| TSA-OD-10 | Job expiry policy and automation/manual handling | Determines expiry test expectations | Pending |
| TSA-OD-11 | SEO implementation/plugin choice | Determines exact metadata and sitemap test procedure | Pending |
| TSA-OD-12 | Final browser/device support policy | Determines formal compatibility coverage | Pending |
| TSA-OD-13 | Backup frequency, retention, and restore responsibility | Required for operational acceptance | Pending |
| TSA-OD-14 | Final performance target confirmation | Converts provisional targets into agreed acceptance thresholds | Proposed |
| TSA-OD-15 | UAT participants and content approver | Establishes who validates business and content accuracy | Pending |
| TSA-OD-16 | Accessibility exception approval process | Defines how any remaining barriers are handled | Pending |

These dependencies do not change the confirmed WordPress-only platform decision.

## 20. Change Control

Any change to an approved requirement, test scope, acceptance criterion, or Release 1 feature must be recorded and reviewed before implementation or acceptance.

A change record should include:
- Change ID.
- Description and reason.
- Affected approved documents.
- Impact on scope, schedule, cost, design, architecture, and testing.
- Decision and approver.
- Updated document/version references.

Do not use this testing document to silently expand Release 1 scope.

## 21. Approval

This document was approved by Sayed on 26 November 2026. Release approval remains a separate decision and pending test dependencies must be resolved before launch.

| Role | Name | Status | Date |
|---|---|---|---|
| Project approval authority | Sayed | Approved | 26 November 2026 |
| Development / documentation | Metubs | Prepared | 26 November 2026 |

**End of Document 11 — Testing & Acceptance Specification v1.0**
