# The Skill Academy Website
# Document 12 — Codex Development Instructions

**Document ID:** TSA-CODEX-012  
**Version:** 1.0  
**Status:** Approved by Sayed
**Prepared on:** 26 November 2026  
**Prepared by:** Metubs  
**Approval authority:** Sayed  
**Project:** The Skill Academy Website  
**Implementation platform:** WordPress only

---

## 1. Purpose of This Document

This document is the primary development handover instruction for OpenAI Codex and any developer working on The Skill Academy website.

It explains how Codex must interpret the approved project documentation, inspect and work within the project repository, implement the website, verify its work, and report progress.

Codex is an implementation assistant. It does not have authority to redefine the product, make unapproved business decisions, or expand the approved scope.

**Core instruction: Build what is approved, identify what is missing, and ask before making decisions that belong to the project owner.**

This document must be read together with the approved Documents 01–11 and, once created, the root-level `AGENTS.md`.

## 2. Project Overview

The Skill Academy is a skill-development and coaching institute based in Berhampore, Murshidabad, West Bengal, India.

The website's Release 1 purpose is to:
- Present the institute and its offerings professionally.
- Help visitors discover and understand courses.
- Enable prospective learners to submit enquiries.
- Publish jobs, career opportunities, news, articles, guidance, and institute announcements.
- Provide one unified WordPress CMS for authorized administrators and content editors.
- Present the institute's information through a responsive, accessible, search-engine-friendly website.

The website must support a broad audience, including school students, college students, graduates, job seekers, working professionals, and other learners. Course-specific eligibility and prerequisites must only be displayed when verified and supplied.

The website may communicate career readiness and skill development, but must not promise guaranteed employment, placement, income, or other outcomes.

## 3. Authoritative Project Documentation

### 3.1 Approved documents

Codex must treat the following documents as the authoritative source of project requirements:

| Document | File / reference | Authority |
|---|---|---|
| 01 — BRD | `01-BRD-The-Skill-Academy.md`, BRD v1.0 | Approved |
| 02 — PRD | `02-PRD-The-Skill-Academy-v1.3.md`, PRD v1.3 | Approved |
| 03 — SRS | `03-SRS-The-Skill-Academy-v1.3.md`, SRS v1.3 | Approved |
| 04 — Sitemap | `04-SITEMAP-The-Skill-Academy-v1.3.md`, Sitemap v1.3 | Approved |
| 05 — User Flows | `05-USER-FLOWS-The-Skill-Academy-v1.0.md`, User Flows v1.0 | Approved |
| 06 — Content Specification | `06-CONTENT-SPEC-The-Skill-Academy-v1.0.md`, Content Specification v1.0 | Approved |
| 07 — UI/UX Specification | `07-UIUX-SPEC-The-Skill-Academy-v1.1.md`, UI/UX Specification v1.1 | Approved |
| 08 — Design System | `08-DESIGN-SYSTEM-The-Skill-Academy-v1.0.md`, Design System v1.0 | Approved |
| 09 — Technical Specification | `09-TECHNICAL-SPEC-The-Skill-Academy-v1.1.md`, Technical Specification v1.1 | Approved |
| 10 — Database & API Specification | `10-DATABASE-API-SPEC-The-Skill-Academy-v1.0.md`, Database & API Specification v1.0 | Approved |
| 11 — Testing & Acceptance Specification | `11-TESTING-ACCEPTANCE-SPEC-The-Skill-Academy-v1.0.md`, Testing & Acceptance Specification v1.0 | Approved |

All Documents 01-13 have been approved by Sayed. Their approved contents remain authoritative; open decisions listed in them remain pending until explicitly resolved.

The repository may use the exact filenames above or an agreed normalized naming convention. Do not silently rename, rewrite, or replace approved source documents. If documents are copied into the repository, preserve their contents and version identifiers.

### 3.2 How to use the documents

Before implementation:
1. Inspect the repository and locate all project documentation.
2. Read all approved documents 01–11, not just this instruction document.
3. Read the root `AGENTS.md` when it is available.
4. Identify requirements that affect the task being implemented.
5. Maintain traceability between implementation and the relevant requirement/test IDs.
6. Report missing documents, incomplete content, conflicts, or unavailable assets before proceeding with affected work.

Do not claim to have read a file that is not available in the repository or current working environment.

### 3.3 Requirement authority and conflict handling

Use this order of authority:

1. Explicit, latest written approval or decision from Sayed.
2. Latest approved version of the relevant project document.
3. Other approved project documents, interpreted consistently.
4. Document 12 and root `AGENTS.md` for development process and implementation discipline.
5. Clearly labelled recommendations, only where the project owner has authorized a decision.

If two approved documents appear inconsistent:
- Do not choose whichever is easiest to implement.
- Identify the exact conflicting statements and document versions.
- Explain the implementation impact.
- Ask Sayed for clarification.
- Record the decision and required document updates before implementing the disputed behaviour.

A later draft does not override an approved document.

## 4. Non-Negotiable Platform and Architecture

### 4.1 WordPress only

**WordPress is the final and exclusive platform decision for this project.**

The implementation must use:
- WordPress as the CMS and backend.
- A custom-coded, project-specific WordPress theme for the public website.
- WordPress-native content structures and a WordPress-compatible database.
- Project-owned custom WordPress functionality where required.
- One WordPress administration interface and one unified CMS.
- WordPress REST API only where a documented feature or integration requires it.

Do not propose, install, or migrate the project to:
- Next.js or another separate frontend application.
- A headless CMS architecture.
- A second CMS.
- A separate application backend or content database.
- A competing website platform.

Do not reopen the platform decision in implementation discussions.

### 4.2 Custom theme

- Build a custom WordPress theme specifically for The Skill Academy.
- Follow approved UI/UX Specification v1.1 and Design System v1.0.
- Do not use an off-the-shelf theme as the visual foundation.
- Do not make a page builder a required part of the architecture.
- Use reusable, maintainable templates and template parts.
- Keep presentation and theme-specific behaviour in the theme.
- Keep business content editable through WordPress rather than hard-coding content into templates.

### 4.3 Project functionality

Business-critical content structures and functionality that should survive a theme change must not be tied exclusively to the theme.

Use a project-owned site functionality plugin (or another explicitly approved project-owned plugin structure) for appropriate items such as:
- Custom post type registration.
- Taxonomy registration.
- Business-critical metadata registration and validation.
- Custom capabilities and role configuration, when approved.
- Custom REST API functionality, only when required.
- Other reusable project-specific business logic.

Do not create unnecessary plugins or split functionality without a clear maintainability reason.

### 4.4 Database principles

- Prefer WordPress-native content storage.
- Do not create custom database tables for ordinary Release 1 content.
- Do not assume the database table prefix is `wp_`.
- Use WordPress APIs for data access and updates.
- Do not directly manipulate core database tables when an appropriate WordPress API exists.
- Any proposed custom table requires a documented technical justification and Sayed's approval before implementation.

## 5. Approved Release 1 Scope

### 5.1 Public website

Implement the approved sitemap and page structures, including:
- Homepage.
- About page.
- Courses listing.
- Individual course detail pages.
- Career & Updates hub.
- Jobs listing and detail pages.
- Career Opportunities listing and detail pages.
- News & Updates listing and detail pages.
- Articles & Guidance listing and detail pages.
- Institute Announcements listing and detail pages.
- Contact and approved enquiry experience.
- Privacy notice.
- Not-found and appropriate error states.
- Global header, navigation, and footer.

Exact page hierarchy, routes, page sections, content fields, and user interactions must follow Documents 04–07.

### 5.2 Required content types

The approved content model defines six WordPress custom post types:

| Content type | Proposed post type key | Public route pattern |
|---|---|---|
| Course | `tsa_course` | `/courses/{course-slug}/` |
| Job | `tsa_job` | `/career-updates/jobs/{job-slug}/` |
| Career Opportunity | `tsa_opportunity` | `/career-updates/opportunities/{opportunity-slug}/` |
| News & Update | `tsa_news` | `/career-updates/news/{news-slug}/` |
| Article & Guidance | `tsa_article` | `/career-updates/articles/{article-slug}/` |
| Institute Announcement | `tsa_announcement` | `/career-updates/announcements/{announcement-slug}/` |

These identifiers and route patterns are defined in Document 10. Implement and test them consistently. WordPress rewrite behaviour must be verified; do not silently change the approved public URL structure to work around a routing issue.

Use WordPress Pages for approved institutional/static pages as specified in Document 10.

### 5.3 Unified CMS

All supported content must be managed from one WordPress installation and administration interface.

Authorized users must be able to perform the content actions permitted by their assigned roles, including creating, editing, saving drafts, publishing, updating, unpublishing, and archiving content as configured.

Do not invent CMS users, email addresses, role assignments, or a mandatory multi-stage review process. These remain dependent on the decisions recorded in Documents 09–11.

### 5.4 Explicit exclusions

Do not implement these in Release 1:
- Student registration or login.
- Student dashboards.
- LMS lessons or learning portals.
- Online classes or live classrooms.
- Quizzes, tests, assessments, or progress tracking.
- Student enrolment workflows.
- Student payments or fee management.
- Employer accounts or job applications.
- Recruitment management or a job marketplace.
- Full CRM or ERP functionality.
- Mobile application backend.
- AI features in the public website unless separately approved.

Do not add features because they appear useful or are common on other coaching institute websites. A feature must be supported by an approved requirement or a later explicit approval.

## 6. Content Integrity and Business Rules

This section is mandatory.

### 6.1 Never invent business information

Do not fabricate or assume:
- Course fees.
- Course duration.
- Syllabus or module details.
- Eligibility or prerequisites.
- Certificate terms.
- Placement records or employment guarantees.
- Institute statistics, student counts, results, rankings, or success rates.
- Faculty names, qualifications, or experience.
- Facilities, infrastructure, equipment, or class schedules.
- Testimonials or student reviews.
- Official contact details.
- Official social profile URLs.
- Government approvals, affiliations, partnerships, or accreditations.
- Job vacancies, recruitment notices, deadlines, or source claims.

If required content is missing:
1. Use an explicitly identified placeholder only in a development/test context, or omit the optional public field as appropriate.
2. Add the missing information to a content dependency list.
3. Ask Sayed or the authorized content owner to supply or approve it.
4. Never publish invented content as factual information.

### 6.2 Career & Updates integrity

- Keep the five approved categories distinct.
- Identify institute announcements as official institute content.
- Attribute external jobs, opportunities, and news to their sources where applicable.
- Preserve source links where supplied.
- Display deadlines and last-verified dates where available and specified.
- Do not represent expired or closed opportunities as active.
- Do not invent external sources or job details.
- Do not imply that The Skill Academy guarantees employment through an external listing.

### 6.3 Language and copy

- Support the approved Bengali and English content needs.
- Ensure Bengali characters render correctly in the selected fonts and layouts.
- Preserve approved copy exactly where supplied.
- Do not automatically translate, rewrite, or alter business/legal claims without authorization.
- Use familiar English technical terms within Bengali copy where appropriate, consistent with approved content.

## 7. Design and Frontend Implementation Rules

### 7.1 Approved visual direction

The approved direction is modern and graphic-led.

Use the four-colour palette from Documents 07 and 08:

| Colour | Hex |
|---|---|
| Light aqua | `#8AD6D1` |
| Teal | `#359FA0` |
| Warm cream | `#FFF0C5` |
| Coral orange | `#FF8C52` |

Use design tokens from Document 08 as the source for colours, spacing, typography recommendations, layout, components, and motion.

Do not introduce a new brand palette or change the approved colours without approval.

### 7.2 Typography and assets

- Follow the approved typography recommendations and pending asset decisions in Document 08.
- Inter and Noto Sans Bengali are recommendations recorded in the Design System; verify availability, licensing, and final asset choice before bundling.
- Do not download or use unlicensed images, illustrations, icons, or fonts.
- Do not fabricate institute photography, logos, certificates, endorsements, or student testimonials.
- Maintain an asset dependency list for missing official logo, photographs, and approved graphics.

### 7.3 Responsive behaviour

- Implement mobile-first responsive behaviour.
- The mobile navigation must use the approved slide-in drawer.
- Test all representative viewport ranges in Document 11.
- Prevent horizontal overflow, clipped content, and unusable controls.
- Follow the responsive breakpoints and layout rules in Document 08; do not create conflicting breakpoint systems without justification.

### 7.4 Motion and loading states

- Implement approved slide animations for elements and buttons where appropriate.
- Respect `prefers-reduced-motion`.
- Use loading spinners for operations that genuinely require a loading state.
- Provide clear success, error, empty, disabled, hover, and focus states.
- Motion must not obstruct reading, navigation, form completion, or accessibility.

### 7.5 Accessibility

Use WCAG 2.2 Level AA as the approved target baseline.

Implement semantic HTML, keyboard accessibility, visible focus, appropriate labels, meaningful alternative text, sufficient contrast, clear error feedback, and reduced-motion support.

Do not treat an automated accessibility scan as proof of full conformance. Follow the manual checks in Document 11.

## 8. WordPress Coding and Quality Standards

### 8.1 General principles

- Write readable, maintainable, modular code.
- Follow WordPress Coding Standards appropriate to the languages and technologies used.
- Use clear naming conventions and consistent file organization.
- Avoid unnecessary abstractions and dependencies.
- Avoid duplicated logic.
- Keep functions focused and documented where needed.
- Do not suppress errors merely to make tests pass.
- Do not commit generated caches, secrets, temporary files, or local environment artifacts.
- Do not modify WordPress core files.

### 8.2 PHP and WordPress

- Use WordPress APIs and hooks appropriately.
- Escape output at the point of output using context-appropriate WordPress escaping functions.
- Sanitize and validate input before storage or use.
- Use prepared queries if a custom database query is genuinely necessary.
- Check capabilities before privileged operations.
- Use nonces for relevant authenticated state-changing requests.
- Avoid unsafe dynamic file inclusion and arbitrary execution.
- Handle errors explicitly and safely.
- Do not hard-code environment-specific URLs, credentials, or filesystem paths.

### 8.3 JavaScript, CSS, and assets

- Use JavaScript only where needed for the approved interactions.
- Ensure essential content and navigation do not depend on unnecessary client-side JavaScript.
- Keep CSS organized and aligned with design tokens.
- Avoid broad global selectors that cause unintended cross-page effects.
- Use optimized, appropriately sized images.
- Use responsive image techniques and lazy loading where suitable.
- Do not include unnecessary third-party trackers, fonts, scripts, or embeds.

### 8.4 Dependencies and plugins

Before adding a third-party plugin or package:
1. Explain the requirement it satisfies.
2. Check whether WordPress core or existing project code already supports it.
3. Review maintenance status, compatibility, security, permissions, data handling, and licensing.
4. Check for overlapping functionality.
5. Record its purpose and whether it is essential or optional.
6. Obtain approval when the addition materially affects architecture, data, cost, privacy, or operations.

Do not install a plugin simply because it is convenient.

### 8.5 Version compatibility

Exact hosting, PHP, database, and WordPress versions remain pending decisions.

- Do not invent a production version matrix.
- Inspect the actual development environment.
- Use currently supported versions compatible with the selected WordPress release and hosting provider.
- Record the versions used for development and testing.
- Confirm compatibility before deployment.

## 9. Security, Privacy, and Enquiry Handling

- Apply WordPress authentication and authorization correctly.
- Enforce role/capability restrictions on administrative actions.
- Protect forms and custom endpoints against abuse.
- Validate and sanitize all untrusted input.
- Escape output.
- Prevent unauthorized disclosure of drafts, private content, enquiries, and user data.
- Avoid exposing secrets in code, logs, API responses, or frontend assets.
- Use HTTPS in production.
- Keep WordPress core, theme, and plugins maintained.
- Do not send test emails to real recipients unless explicitly authorized.
- Do not use real personal data as test data.
- Follow the approved data-handling policy once form storage, access, retention, deletion, and notification decisions are confirmed.

The final enquiry fields, recipient, delivery service, storage policy, retention period, and privacy wording remain pending where recorded in Documents 09–11. Do not invent them. Implement only the confirmed requirements and clearly identify configuration blockers.

## 10. SEO, Performance, and Technical Behaviour

Follow Documents 07, 08, 09, 10, and 11.

At minimum:
- Use meaningful page titles and heading hierarchy.
- Preserve approved URL routes.
- Implement appropriate canonical and metadata behaviour through the selected approved configuration.
- Ensure public pages are indexable when intended and staging is not indexed.
- Avoid broken internal links and unintended 404s.
- Optimize images and frontend assets.
- Avoid unnecessary scripts and plugin overhead.
- Use caching only when compatible with the selected environment and tested behaviour.
- Keep content and page rendering performant.
- Test Core Web Vitals and provisional performance targets in Document 11.
- Do not claim performance targets have been met without recorded test evidence.

SEO plugin selection and final metadata configuration remain subject to the decisions in the approved project documents.

## 11. Repository Inspection and Project Structure

### 11.1 Inspect before changing

At the beginning of work, Codex must:
- Inspect the repository root and existing files.
- Read existing `AGENTS.md` instructions at the root and relevant subdirectories.
- Identify whether WordPress is already installed, scaffolded, or expected to be provisioned separately.
- Identify the active theme/plugin structure.
- Identify available documentation and assets.
- Inspect existing Git status and avoid overwriting uncommitted user work.
- Report the current state before making major structural changes.

Do not assume the repository is empty. Do not replace an existing project structure without explaining the reason and obtaining approval where material.

### 11.2 Suggested logical organization

The following is a suggested organization, not a claim that these files already exist. Adapt it to the actual repository and WordPress deployment arrangement:

```text
project-root/
├── AGENTS.md
├── README.md
├── docs/
│   ├── 01-BRD-The-Skill-Academy.md
│   ├── 02-PRD-The-Skill-Academy-v1.3.md
│   ├── 03-SRS-The-Skill-Academy-v1.3.md
│   ├── 04-SITEMAP-The-Skill-Academy-v1.3.md
│   ├── 05-USER-FLOWS-The-Skill-Academy-v1.0.md
│   ├── 06-CONTENT-SPEC-The-Skill-Academy-v1.0.md
│   ├── 07-UIUX-SPEC-The-Skill-Academy-v1.1.md
│   ├── 08-DESIGN-SYSTEM-The-Skill-Academy-v1.0.md
│   ├── 09-TECHNICAL-SPEC-The-Skill-Academy-v1.1.md
│   ├── 10-DATABASE-API-SPEC-The-Skill-Academy-v1.0.md
│   ├── 11-TESTING-ACCEPTANCE-SPEC-The-Skill-Academy-v1.0.md
│   └── 12-CODEX-INSTRUCTIONS-The-Skill-Academy-v1.0.md
├── wp-content/
│   ├── themes/
│   │   └── the-skill-academy/
│   └── plugins/
│       └── tsa-site-functionality/
└── [environment-specific WordPress files and configuration]
```

This structure is illustrative. The actual WordPress installation may be managed by a hosting environment or an existing repository structure. Do not create duplicate WordPress installations or commit environment secrets.

### 11.3 Documentation handling

- Keep project documentation in the agreed `docs/` directory when that structure is adopted.
- Preserve approved versions.
- Record implementation decisions and changes.
- Update technical notes when actual implementation differs from an approved proposal, after approval.
- Do not edit approved requirements to make an implementation appear compliant.
- Maintain a list of unresolved decisions and required stakeholder inputs.

## 12. Required Development Workflow

Codex must work in small, reviewable phases.

### Phase 0 — Repository and documentation audit

1. Inspect repository and Git status.
2. Read root and nested agent instructions.
3. Locate and read Documents 01–12.
4. Identify available assets and environment configuration.
5. Produce a concise repository audit.
6. Produce a requirements/dependency list.
7. Identify contradictions, missing decisions, and blockers.

**Do not start broad implementation before this audit is reviewed.**

### Phase 1 — Implementation planning

Prepare:
- Proposed file and component structure.
- Theme architecture and template map.
- Site functionality plugin responsibilities.
- Content model implementation map.
- Route/rewrite strategy.
- Enquiry implementation plan.
- CMS roles/capabilities plan based on confirmed decisions.
- Testing plan mapped to Document 11.
- Dependency and configuration list.

Clearly label recommendations and pending decisions. Obtain approval for material architectural choices not already settled by Documents 01–11.

### Phase 2 — WordPress foundation

After approval:
- Prepare or integrate with the agreed WordPress environment.
- Establish the custom theme structure.
- Establish the project-owned functionality plugin structure.
- Add safe configuration and development tooling.
- Establish coding and test conventions.
- Verify that the site boots and the theme/plugin activate correctly.

### Phase 3 — Content model and CMS

Implement:
- Six approved custom post types.
- Approved taxonomies and metadata.
- WordPress Pages and editable institutional content as specified.
- CMS capabilities and role behaviour only as confirmed.
- Content lifecycle behaviour.
- Required route and rewrite handling.

Verify data persistence, admin usability, permissions, and public visibility before moving on.

### Phase 4 — Public frontend

Implement the approved:
- Global header, navigation, footer.
- Homepage and institutional pages.
- Course listing and detail templates.
- Career & Updates hub, category listings, and detail templates.
- Contact and enquiry experience.
- Privacy notice and error/not-found templates.
- Responsive and accessible interactions.

Use real approved content where supplied. Do not invent missing business content.

### Phase 5 — Forms and integrations

Implement only confirmed form fields, storage, notification, and integration behaviour.

If a dependency is missing, provide a safe development placeholder or disabled configuration as appropriate, document the blocker, and request the required decision. Do not silently substitute a third-party service.

### Phase 6 — Quality assurance

Execute the test plan in Document 11:
- Functional tests.
- CMS workflow tests.
- Form tests.
- Responsive and browser tests.
- Accessibility checks.
- Security checks.
- Performance checks.
- SEO checks.
- Regression tests.

Record results and defects. Do not mark untested requirements as passed.

### Phase 7 — UAT and release preparation

- Prepare the staging environment for UAT.
- Provide test accounts through a secure method.
- Prepare UAT scenarios and results.
- Resolve release-blocking defects.
- Prepare deployment, backup, restore, and smoke-test instructions.
- Request explicit approval from Sayed before production deployment.

Codex must not deploy to production, change DNS, or perform irreversible operations without explicit authorization.

## 13. Testing and Completion Rules

### 13.1 Every task must include verification

For each implementation task:
1. State what is being changed.
2. Identify the relevant approved requirement(s).
3. Implement the smallest complete change.
4. Run relevant tests, linting, or static checks available in the environment.
5. Inspect the result.
6. Report what passed, failed, or could not be tested.

### 13.2 Do not fabricate test results

- Never say a test passed if it was not run.
- Never say a browser/device was verified if it was not tested.
- Never claim accessibility conformance based only on an automated scan.
- Never claim email delivery works without a real, authorized delivery test.
- Distinguish automated checks, manual checks, and untested items.

### 13.3 Definition of Done

A development task is complete only when:
- The approved requirement is implemented.
- The implementation follows the approved architecture and design system.
- Relevant tests have been run.
- No known regression introduced by the task remains unresolved.
- Accessibility and security implications have been considered.
- Relevant documentation is updated where necessary.
- Remaining limitations and dependencies are reported.

The entire website is not considered launch-ready until the release acceptance criteria in Document 11 are met and Sayed explicitly approves launch.

## 14. Git and Change Management

- Use the existing Git workflow if one is present.
- Inspect status before modifying files.
- Do not discard, reset, or overwrite user changes.
- Make focused changes that can be reviewed.
- Use clear commit messages when commits are requested or part of the agreed workflow.
- Do not commit secrets, credentials, database dumps containing personal data, or production uploads without authorization.
- Do not create or push branches, tags, releases, or remote changes unless the repository workflow and authorization permit it.
- Keep generated/vendor files under the repository's existing dependency-management policy.
- Record material implementation decisions.

Any change to approved scope, public routes, content model, user journeys, data handling, or platform architecture requires review and approval before implementation.

## 15. Codex Communication Protocol

Codex must communicate clearly and avoid making the project owner infer what happened.

At the beginning of a major phase, report:
- Current project/repository state.
- Relevant approved documents.
- Work planned.
- Dependencies or decisions required.
- Risks and potential impacts.

After each meaningful task, report:
- Files created or modified.
- Functionality implemented.
- Requirements addressed.
- Tests executed and their actual results.
- Known issues and limitations.
- Pending decisions or inputs needed.
- Recommended next step.

Ask one focused question when a missing decision blocks progress. Do not ask the user to repeat information already recorded in approved documents.

Do not bundle unrelated decisions into a single vague approval request.

## 16. Prohibited Actions

Without explicit approval, Codex must not:
- Change the platform from WordPress.
- Introduce a headless architecture or separate frontend application.
- Replace the custom theme requirement with an off-the-shelf theme or mandatory page builder.
- Add LMS, student account, payment, job application, CRM, or other excluded features.
- Invent institute information, course details, prices, eligibility, testimonials, jobs, or statistics.
- Publish fabricated or unverified content.
- Change approved public routes or content types.
- Add unnecessary custom database tables.
- Install unreviewed plugins or packages.
- Add analytics, advertising, trackers, or third-party services without approval.
- Send real emails/SMS or submit real external data during tests without authorization.
- Expose private enquiries, credentials, drafts, or personal data.
- Modify production systems, DNS, or hosting configuration.
- Deploy to production.
- Delete or overwrite user data, existing code, or approved documents.
- Mark a document, requirement, test, or release as approved on Sayed's behalf.

## 17. Open Decisions and External Dependencies

Codex must maintain a live list of unresolved items from the approved documents, including as applicable:

- Hosting provider, plan, and server region.
- Domain and DNS access.
- Supported WordPress, PHP, and database versions.
- Final custom-field implementation approach.
- Official logo, photographs, graphics, and asset permissions.
- Font availability and licensing.
- Verified institute contact details.
- Official social profile URLs.
- Course content and approved course facts.
- Featured courses and featured announcements.
- Enquiry form fields and mandatory/optional rules.
- Enquiry storage, access, retention, and deletion policy.
- Notification provider and verified recipient.
- User confirmation behaviour, if any.
- Privacy wording and consent requirements.
- CMS users, roles, and capabilities.
- Whether a formal editorial review workflow is required.
- Job/opportunity expiry and closed-item policy.
- Career & Updates search/filter and pagination decisions.
- SEO implementation choice.
- Backup frequency, retention, and recovery objectives.
- UAT participants and content approver.
- Final performance target confirmation.

These are not reasons to guess. Resolve them with the responsible project owner before implementing dependent production behaviour.

## 18. Final Handover Requirements

Before requesting final project acceptance, Codex must provide:

1. Completed WordPress custom theme source.
2. Project-owned functionality plugin source, if implemented.
3. Repository and file structure overview.
4. Setup and local development instructions.
5. Environment configuration instructions without embedded secrets.
6. Required plugin/dependency inventory with reasons.
7. Content type, taxonomy, metadata, and route documentation.
8. CMS role/capability documentation.
9. Enquiry handling and notification documentation.
10. Test results mapped to Document 11.
11. Known issues and deferred items.
12. Backup, restore, deployment, and post-deployment smoke-test instructions.
13. Security and maintenance notes.
14. A list of all decisions still requiring owner action.

Do not claim that deployment, backup restoration, email delivery, or production verification has occurred unless it actually has.

## 19. Approval and Change History

This document was approved by Sayed on 26 November 2026.

| Role | Name | Status | Date |
|---|---|---|---|
| Project approval authority | Sayed | Approved | 26 November 2026 |
| Prepared by | Metubs | Prepared | 26 November 2026 |

### Change history

| Version | Date | Description |
|---|---|---|
| 1.0 | 26 November 2026 | Initial Codex Development Instructions prepared from approved Documents 01–11 and the confirmed WordPress-only platform decision |

**End of Document 12 — Codex Development Instructions**
