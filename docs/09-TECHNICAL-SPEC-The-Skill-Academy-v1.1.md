# The Skill Academy Website
## Document 09 — Technical Specification

| Document detail | Value |
|---|---|
| Document ID | TSA-TECH-009 |
| Version | 1.1 |
| Prepared on | 26 November 2026 |
| Status | Draft for review — WordPress architecture approved; operational decisions pending |
| Prepared by | Metubs |
| Approval authority | Sayed |
| Depends on | Approved BRD v1.0, PRD v1.3, SRS v1.3, Sitemap v1.3, User Flows v1.0, Content Specification v1.0, UI/UX Specification v1.1, Design System v1.0 |
| Product | The Skill Academy Website |

> **Document status:** WordPress is the approved and exclusive platform for this project, confirmed by Sayed on 26 November 2026. This document specifies a custom-coded WordPress implementation. No alternative CMS, headless architecture, or separate front-end platform is in scope. Hosting, domain, provider accounts, API credentials, and optional external integrations remain unconfirmed and must not be assumed to exist.

---

## 1. Purpose

This document defines the proposed technical architecture and implementation constraints for Release 1 of The Skill Academy website.

It covers:

- The approved WordPress application architecture and implementation constraints.
- CMS and content-management approach.
- Public website and administrative interface.
- Content model and data-handling principles.
- Enquiry processing and external integrations.
- Authentication, authorization, security, and privacy.
- SEO, accessibility, performance, and responsive implementation.
- Hosting, deployment, backups, monitoring, and maintenance.
- Technical decisions that must be approved before development.

This is an implementation-planning document. It is not source code, a final database schema, a detailed API contract, or a deployment runbook.

## 2. Project scope and technical boundaries

### 2.1 Release 1 scope

The implementation must support:

1. Public homepage.
2. About page.
3. Courses catalogue and individual course pages.
4. Career & Updates hub and category listings:
   - Latest Jobs
   - Career Opportunities
   - News & Updates
   - Articles & Guidance
   - Institute Announcements
5. Individual Career & Updates detail pages.
6. Contact page and approved enquiry mechanism.
7. Privacy notice.
8. Footer with verified official social profile links.
9. Share actions on relevant course and content detail pages.
10. One protected, unified CMS for supported website content.
11. Responsive, accessible, search-engine-friendly public pages.

### 2.2 Explicit exclusions

The technical architecture must not introduce these as Release 1 features:

- Student registration, login, or dashboards.
- LMS lessons, online classes, or live classrooms.
- Tests, quizzes, assessments, or progress tracking.
- Student enrolment and payment workflows.
- Student administration or attendance.
- Employer accounts, job applications, or recruitment management.
- Job marketplace functionality.
- Full CRM or ERP functionality.
- A mobile application.

Future educational-platform requirements may be considered separately. Release 1 should avoid unnecessary coupling that would prevent future integration, but must not implement future LMS functionality now.

### 2.3 Architectural principles

- Keep the first release as simple as the approved scope permits.
- Use one CMS and one administrative content system.
- Avoid unnecessary microservices and duplicated data stores.
- Keep public pages fast, responsive, and indexable.
- Protect personal information and administrative functions.
- Prefer maintainable, documented, widely supported technology.
- Do not make the website dependent on unapproved third-party services.
- Preserve the ability to export and back up website content.
- Keep business content editable without requiring code changes.
- Treat all unconfirmed business details as configuration/content dependencies, not developer assumptions.

## 3. Architecture overview

### 3.1 Proposed logical architecture

The system is expected to contain the following logical areas:

```text
Public Visitors
      |
      v
Public Website
(Home, About, Courses, Career & Updates, Contact)
      |
      v
Application / Presentation Layer
(Templates, navigation, forms, SEO, sharing)
      |
      v
Unified CMS and Content Layer
(Courses, Jobs, Opportunities, News, Articles,
Announcements, approved editable page content)
      |
      +--------------------------+
      |                          |
      v                          v
Persistent Data Store       Media Storage
      |
      v
Approved Integrations
(Enquiry delivery, optional analytics,
optional maps and standard share links)

Authorized CMS Users
      |
      v
Protected Admin Interface
(Authentication, roles, content lifecycle, settings)
```

This is a logical view, not a commitment to separate deployable services. WordPress provides the CMS, administrative interface, content layer, and public rendering foundation within one installation.

### 3.2 Recommended deployment shape

For Release 1, prefer a single primary website application with its CMS/admin interface and persistent content store. Use external services only where there is a confirmed requirement and an approved provider.

A multi-service or microservice architecture is not justified by the current scope.

## 4. Approved platform and WordPress architecture

### 4.1 Final platform decision

**WordPress is the final and exclusive platform for The Skill Academy website.** This decision was confirmed by Sayed on 26 November 2026.

All project documents, implementation plans, repository instructions, and Codex prompts must consistently specify WordPress. Do not propose, evaluate, introduce, or migrate this project to another CMS or application platform. Do not introduce a separate headless CMS or a separate front-end application.

### 4.2 Required implementation architecture

The website must use:

- **CMS and backend:** WordPress.
- **Public frontend:** A custom-coded, project-specific WordPress theme.
- **Custom functionality:** Project-specific WordPress plugins where functionality should remain independent of the theme; otherwise, appropriately organized theme functionality.
- **Content storage:** WordPress content structures and the WordPress-compatible database provided by the approved hosting environment.
- **Content API:** WordPress REST API only where required by a documented feature or integration; the public website itself remains a WordPress-rendered website.
- **Administration:** One WordPress admin interface for all supported content types and site settings.
- **Development:** Version-controlled WordPress codebase, with OpenAI Codex used for AI-assisted implementation under human review.

### 4.3 Theme and design implementation

- Build a custom theme specifically for The Skill Academy.
- Follow the approved UI/UX Specification v1.1 and Design System v1.0.
- Do not use an off-the-shelf theme as the visual foundation.
- Do not make a page builder a required part of the architecture.
- Build reusable template parts and components using WordPress-supported theme conventions.
- Keep content and business data in WordPress content structures, not hard-coded into templates.
- Keep theme code focused on presentation and theme-specific behaviour.

### 4.4 Custom content model

Use WordPress custom post types and taxonomies, with structured custom fields as needed, for:

- Courses.
- Jobs.
- Career Opportunities.
- News & Updates.
- Articles & Guidance.
- Institute Announcements.

Use WordPress Pages for the approved static/institutional pages and editable page sections where appropriate. Avoid duplicate content records and avoid creating separate CMS installations for different sections.

### 4.5 Plugin governance

- Prefer WordPress core capabilities and project-owned code where practical.
- Add a third-party plugin only when there is a clear functional, security, maintenance, and compatibility justification.
- Keep the plugin set small and documented.
- Use reputable, maintained plugins and review permissions, update history, data handling, and compatibility before installation.
- Do not install multiple plugins that perform overlapping functions.
- Do not place critical project-specific business logic in an unmaintained or opaque plugin.
- Record each plugin's purpose and whether it is essential, optional, or replaceable.

### 4.6 Runtime and database

- Use a currently supported PHP version compatible with the selected WordPress release and required plugins.
- Use a WordPress-supported MySQL or MariaDB version compatible with the selected WordPress release and hosting environment.
- Confirm exact versions against official WordPress requirements and the hosting provider before deployment.
- Keep WordPress core, theme, plugins, PHP, and database updated under a tested maintenance process.
- Do not hard-code environment-specific credentials or configuration in source files.

### 4.7 WordPress-specific technical decisions still pending

The WordPress platform decision is closed. The following implementation details remain to be confirmed before deployment:

- Hosting provider, plan, and server region.
- Exact supported PHP and database versions offered by the host.
- Domain and DNS ownership/access.
- Final custom-field implementation approach.
- Named CMS users and role assignments.
- Whether a separate content review/publishing workflow is required.
- Enquiry delivery provider and verified recipient.
- Backup retention and recovery objectives.

These are configuration and implementation decisions within the approved WordPress architecture. They do not reopen platform selection.

## 5. Application structure

### 5.1 Public presentation layer

The public site must implement the approved sitemap and UI/UX specification.

Expected page/template groups:

- Global header and footer.
- Homepage.
- About page.
- Course listing template.
- Course detail template.
- Career & Updates hub.
- Category listing template.
- Career & Updates detail template.
- Contact/enquiry template.
- Privacy notice template.
- Not-found and error pages.

Shared templates and components should be reused. Content must be supplied from the CMS or approved configuration rather than duplicated across templates.

### 5.2 Administrative layer

The admin interface must:

- Require authentication.
- Restrict actions by assigned permissions.
- Provide a clear content list for each supported content type.
- Use content-specific fields.
- Support draft/save, preview where available, publish, update, unpublish, and archive.
- Make publication status and relevant dates visible.
- Prevent public exposure of drafts and unpublished content.
- Support safe media selection and replacement.
- Provide a usable editing experience on common desktop browsers.

The exact CMS roles and review workflow are pending confirmation.

### 5.3 Suggested administrative roles

The following is a proposed role model, not a confirmed list of users:

| Role | Proposed permissions |
|---|---|
| Administrator | Manage settings, users/roles, all content, and system configuration |
| Editor | Create and edit assigned content types; submit or publish according to approved policy |
| Reviewer/Publisher | Review and publish content, if a separate approval stage is required |
| Author/Contributor | Create and edit own drafts; cannot publish unless explicitly permitted |

At least one named, authorized administrator and an account-recovery process must be confirmed before launch. Avoid shared accounts.

## 6. Content architecture

### 6.1 Unified content model

The CMS must manage the following within one system:

| Content type | Purpose | Key technical considerations |
|---|---|---|
| Course | Course catalogue and detail pages | Display name, slug, summary, approved detail fields, publication status |
| Job | External job/recruitment notification | Source, source URL, employer/issuer where verified, location, deadline, verification date, status |
| Career opportunity | Internship, apprenticeship, freelance/work or other opportunity | Opportunity type, source, eligibility/details where verified, deadline, verification date, status |
| News & Update | Relevant technology, education, government-scheme and general updates | Category, source attribution, publication date, source URL where applicable |
| Article & Guidance | Educational articles, career advice, tutorials, skill-development guidance | Body content, author/byline if approved, category, SEO metadata |
| Institute announcement | Official admissions, batches, events and institute updates | Announcement type, effective dates if applicable, publication status |
| Editable page content | Approved editable content on supported pages | Page association, section/content fields, publication controls |

### 6.2 Shared content fields

Where appropriate, content records should support:

- Internal unique identifier.
- Title.
- URL slug.
- Short summary/excerpt.
- Main content/body.
- Featured image/media reference.
- Content category/type.
- Draft/published/archived status.
- Created timestamp.
- Updated timestamp.
- Publication timestamp.
- SEO title and description.
- Author/editor attribution where required.
- Optional featured/pinned flag, only if approved.

Do not force irrelevant fields onto content types. Use content-specific field groups.

### 6.3 External jobs and opportunities

For externally sourced items, support the following where available and verified:

- Source organisation/publisher.
- Source URL.
- Original publication date.
- Last-verified date.
- Application deadline.
- Location or work arrangement.
- Status: active, closed, expired, withdrawn, or archived as appropriate.
- External application destination.

The CMS must not infer that a job remains active merely because its page is still published. The public interface must clearly communicate closed/expired status according to the approved expiry policy.

Automatic expiry, manual status updates, or a combined approach remains an open decision. Until decided, content owners must manually verify and update status.

### 6.4 Slugs and URLs

Use readable, stable, lowercase slugs with hyphens. The proposed route structure follows Document 04.

Examples:

- `/courses/`
- `/courses/cita/`
- `/career-updates/jobs/`
- `/career-updates/opportunities/`
- `/career-updates/news/`
- `/career-updates/articles/`
- `/career-updates/announcements/`

Changing a published slug should trigger an appropriate redirect from the previous URL where the selected platform supports it. Avoid changing URLs unnecessarily.

### 6.5 Media management

- Use descriptive filenames and meaningful alternative text for informative images.
- Store only approved assets with known usage rights.
- Prefer modern optimized image formats where supported.
- Generate responsive image sizes rather than serving oversized originals to every viewport.
- Do not use unapproved institute logos, learner photographs, or third-party images.
- Keep source/permission information where practical.
- Do not store private enquiry attachments unless a separate requirement and security design are approved.

## 7. Enquiry processing

### 7.1 Processing flow

1. Visitor opens the approved enquiry form.
2. Visitor enters the approved fields.
3. Client-side validation provides immediate feedback.
4. The server or CMS submission handler validates the data independently.
5. Spam controls are applied.
6. The enquiry is passed to the approved destination.
7. The system reports success only after the configured processing step has succeeded.
8. On failure, the visitor receives a clear retry or verified alternative contact path.

### 7.2 Data minimization

Collect only the information needed to respond to the enquiry. The current proposed fields are name, phone number, course of interest, and optional message; the final set is pending confirmation.

Do not collect sensitive personal information unless a separate, justified, approved requirement exists.

### 7.3 Delivery options

Potential delivery methods:

- Email to a verified institute-owned address.
- A client-approved CRM or enquiry platform.
- Secure storage in the CMS/database with a restricted admin view, if explicitly required.

The delivery destination is not yet selected. Do not silently store enquiries in an unsecured database or send them to an unverified recipient.

### 7.4 Reliability and duplicate handling

- Prevent accidental repeated submissions while processing.
- Validate on the server.
- Use appropriate request limits and spam protection.
- Log technical failures without unnecessarily logging full personal message content.
- Define whether failed delivery is retried and how staff are notified.
- Do not promise a response time without institute approval.

## 8. Authentication and authorization

- Public visitors do not need accounts.
- Only authorized CMS users may access administrative functions.
- Use individual accounts; avoid shared administrator credentials.
- Apply least-privilege permissions.
- Require strong passwords and enable multi-factor authentication where supported.
- Protect login, password-reset, and session-management routes.
- Rate-limit or otherwise protect authentication endpoints.
- Revoke access promptly when a user no longer needs it.
- Keep the CMS, extensions, runtime, and dependencies updated.
- Do not expose private configuration, API keys, or credentials in public source code.

The final role matrix, user list, MFA policy, and account-recovery owner must be confirmed before launch.

## 9. Security and privacy requirements

### 9.1 Baseline controls

- Production traffic must use HTTPS.
- Use secure session and cookie settings supported by the selected platform.
- Validate and sanitize untrusted input on the server.
- Escape output appropriately to reduce cross-site scripting risk.
- Protect state-changing requests against CSRF where applicable.
- Use parameterized queries or platform-safe data access methods.
- Restrict file uploads by type, size, and permission.
- Keep secrets in environment/configuration management, not committed source files.
- Disable debug output and verbose error pages in production.
- Apply security updates to the CMS, plugins, runtime, and dependencies.
- Use least-privilege database and hosting accounts.
- Maintain an incident and credential-rotation procedure.

### 9.2 Privacy

Before collecting enquiries, the site must have an approved privacy notice that explains:

- What information is collected.
- Why it is collected.
- How it is used and who can access it.
- Whether it is sent to a third-party service.
- How long it is retained.
- How a person can contact the institute about their information.

Retention and deletion rules require client confirmation and appropriate review. Do not claim legal compliance solely because a privacy page exists.

### 9.3 Logs

Operational logs should capture relevant technical events, such as application errors and administrative actions where supported. Avoid recording passwords, authentication tokens, API secrets, or unnecessary personal enquiry content.

## 10. SEO and sharing implementation

### 10.1 SEO

- Render meaningful page titles and meta descriptions.
- Use one clear primary page heading and a logical heading hierarchy.
- Provide canonical URLs where appropriate.
- Generate and maintain an XML sitemap.
- Configure robots directives carefully.
- Use clean, stable URLs.
- Provide meaningful image alternative text.
- Avoid indexing admin, draft, preview, or private routes.
- Use structured data only when the content genuinely qualifies and the implementation can keep it accurate.
- Redirect changed URLs where appropriate.
- Verify the production domain in relevant search tools if the owner authorizes it.

### 10.2 Social sharing

Course and Career & Updates detail pages should support the agreed actions:

- WhatsApp.
- Facebook.
- LinkedIn.
- Copy Link.

Use the canonical public URL and page title. Provide accessible labels and copy confirmation. Native device sharing may be added if approved and supported, with fallback actions available.

### 10.3 Social profile links

Only client-confirmed official profile URLs may appear in the footer. Do not create placeholder links.

## 11. Front-end and design implementation standards

### 11.1 Design-system compliance

The implementation must follow Document 08:

- Approved core palette:
  - Aqua: `#8AD6D1`
  - Teal: `#359FA0`
  - Warm cream: `#FFF0C5`
  - Coral: `#FF8C52`
- Inter and Noto Sans Bengali are recommended font families, subject to availability and licensing confirmation.
- Use the documented spacing, type scale, layout, radius, component, and motion tokens as the baseline.
- Verify all foreground/background combinations for WCAG 2.2 AA contrast.
- Use a consistent icon family and approved graphic assets.

### 11.2 Navigation

- Desktop navigation must follow the approved information architecture.
- Mobile navigation must use a slide-in drawer.
- The drawer must support keyboard operation, visible focus, Escape-to-close, focus management, and an accessible close control.
- Prevent background scrolling while the drawer is open where appropriate.
- Ensure the drawer does not trap users or leave focus behind an overlay.

### 11.3 Motion and loading states

- Implement restrained slide/fade animations for selected elements and buttons.
- Respect `prefers-reduced-motion`.
- Do not hide essential content until animation completes.
- Use loading indicators for noticeable asynchronous operations, especially form submission and CMS save/publish actions.
- Avoid false success states and duplicate submissions.
- Prefer transform/opacity transitions to avoid layout shifts.

### 11.4 Accessibility

Target WCAG 2.2 Level AA as the project baseline.

Include semantic HTML, keyboard navigation, visible focus, accessible labels, form error associations, sufficient contrast, meaningful alt text, logical focus order, and reduced-motion support. Validate with automated checks and manual keyboard/screen-reader testing.

## 12. Performance and reliability

### 12.1 Performance approach

- Optimize images and serve responsive sizes.
- Minimize unnecessary JavaScript and third-party scripts.
- Avoid large, blocking animation libraries for simple effects.
- Use caching appropriate to the selected platform.
- Minimize render-blocking resources.
- Load non-critical media lazily.
- Keep font loading efficient and provide fallbacks.
- Avoid excessive plugins, extensions, and external requests.

### 12.2 Proposed performance targets

These are proposed acceptance targets and must be validated on the selected hosting environment and representative pages:

| Metric | Proposed target |
|---|---|
| Largest Contentful Paint (LCP) | ≤ 2.5 seconds at the 75th percentile |
| Interaction to Next Paint (INP) | ≤ 200 ms at the 75th percentile |
| Cumulative Layout Shift (CLS) | ≤ 0.1 at the 75th percentile |
| Lighthouse performance | Aim for 85+ on representative public pages; not a substitute for field metrics |
| Image delivery | Responsive, compressed images; no unnecessary full-resolution uploads on mobile |

Targets may be adjusted only with a documented reason and approval.

### 12.3 Browser support

Support current stable versions of major browsers used by the target audience, including Chrome, Edge, Firefox, and Safari, plus common Android and iOS browsers. The exact support matrix and minimum versions should be agreed before formal QA.

### 12.4 Availability

The required uptime target and support window have not been specified. Select hosting with reliable operational support and document provider service commitments. Do not advertise an uptime guarantee that has not been contracted.

## 13. Hosting and infrastructure

### 13.1 Environment separation

At minimum, maintain:

- Development/local environment.
- Staging or pre-production environment.
- Production environment.

Production data and credentials must not be copied into development without a documented, secure reason and appropriate sanitization.

### 13.2 Hosting selection criteria

Evaluate providers based on:

- Compatibility with the approved CMS/runtime/database.
- HTTPS and certificate management.
- Backup and restore capabilities.
- Security update support.
- Resource limits and expected traffic capacity.
- Staging support.
- Logging and monitoring.
- Data location and provider terms.
- Cost and renewal transparency.
- Access control and account ownership.

Hosting provider, plan, server region, and account owner remain pending.

### 13.3 Domain and DNS

- The domain must be owned or controlled by the institute or an explicitly authorized party.
- Use HTTPS as the canonical production scheme.
- Configure DNS records through the authorized domain owner.
- Redirect alternate hostnames to the canonical hostname.
- Keep domain renewal responsibility and recovery contacts documented.

No domain name has been assumed in this specification.

## 14. Backups, monitoring, and maintenance

### 14.1 Backups

The WordPress hosting and backup solution must support backups of:

- Database/content records.
- Uploaded media.
- Relevant application configuration and deployment artefacts.

Proposed baseline:

- Automated daily database backup.
- Regular media/file backup.
- Off-site or provider-independent backup copy where practical.
- Restricted backup access.
- Documented restore procedure.
- Restore test before launch and periodically thereafter.

Retention duration and recovery-point/recovery-time objectives require approval.

### 14.2 Monitoring

Monitor, as supported by the approved WordPress host and monitoring setup:

- Website availability.
- Application/server errors.
- Failed enquiry processing.
- Certificate expiry.
- Backup completion.
- Disk/storage and resource capacity.
- Security/update notices.

Alert recipients and monitoring services are pending confirmation.

### 14.3 Maintenance

- Apply security updates promptly after compatibility checks.
- Review and remove unused plugins/dependencies.
- Test updates in staging before production where practical.
- Keep a record of deployed versions and changes.
- Periodically test forms, key links, backups, and administrative access.
- Assign responsibility for content freshness and expired job/opportunity review.

## 15. Analytics and third-party services

Analytics is not confirmed for Release 1.

If approved:

- Select a provider and document the purpose of each collected event.
- Avoid collecting unnecessary personal information.
- Review consent and privacy requirements before enabling tracking.
- Do not load unapproved advertising or tracking scripts.
- Keep third-party scripts to the minimum necessary.

Potential integrations such as maps, analytics, email delivery, CAPTCHA/spam protection, and search tools must be individually approved. No provider is assumed to be selected or configured.

## 16. Error handling and operational states

The implementation must provide:

- A useful 404 page.
- A general server/application error state that does not expose internal details.
- Clear form validation messages.
- Accurate form success and failure states.
- Loading feedback for longer operations.
- Empty states for categories or catalogues with no published items.
- A visible closed/expired status for time-sensitive items according to the approved policy.
- Safe handling of unavailable external links.

Errors should be logged for maintenance without exposing sensitive technical details to visitors.

## 17. Development workflow and source control

### 17.1 Repository

Use a version-controlled Git repository with:

- A documented main branch strategy.
- Feature branches for scoped changes.
- Meaningful commit messages.
- A README with setup and run instructions.
- Environment variable documentation using example placeholders only.
- No secrets or production credentials committed.
- A `.gitignore` appropriate to the chosen stack.

### 17.2 Code quality

- Follow WordPress coding standards and the documented conventions for the custom theme and project plugins.
- Use reusable components and templates.
- Keep business content separate from presentation logic.
- Avoid unnecessary dependencies.
- Validate inputs at trust boundaries.
- Add tests for critical logic and form processing.
- Document custom CMS fields and content types.
- Keep configuration explicit and environment-specific.

### 17.3 AI-assisted implementation

If OpenAI Codex is used:

- Provide the approved documentation pack as the source of truth.
- Add a root-level `AGENTS.md` with repository-specific instructions.
- Ask Codex to inspect the repository before modifying files.
- Implement in small, reviewable phases.
- Require tests and a summary of changed files for each phase.
- Do not allow it to invent missing business facts, credentials, integrations, or content.
- Do not let it expand Release 1 into LMS or CRM functionality.
- Review generated code and security-sensitive changes before merging.

Detailed instructions belong in Document 12 — Codex Instructions.

### 17.4 Non-negotiable platform instruction for AI coding tools

The implementation platform is WordPress only. Codex and any other AI coding assistant must:

- Build and modify a WordPress codebase using PHP, WordPress APIs, a custom theme, and project plugins as specified.
- Never scaffold a Next.js, React standalone, Payload, Strapi, or other non-WordPress application for this project.
- Never introduce a second CMS, headless CMS, or separate frontend runtime.
- Never replace WordPress content management with custom non-WordPress admin functionality.
- Ask for clarification only about missing WordPress implementation details; do not reopen the approved platform decision.

## 18. Testing and release readiness

Technical acceptance must include, at minimum:

- Public route and navigation verification.
- CMS authentication and permission tests.
- Content create/edit/publish/unpublish/archive tests for each content type.
- Draft and unpublished content privacy checks.
- Course and Career & Updates rendering tests.
- Job source/deadline/status display checks.
- Enquiry validation, successful delivery, failure handling, spam protection, and duplicate-submission checks.
- Responsive tests across agreed viewports.
- Keyboard and accessibility checks.
- SEO metadata, canonical URL, sitemap, and robots checks.
- Share action and official social link verification.
- Broken-link and media checks.
- Performance checks on representative pages.
- Backup and restore test.
- Production HTTPS and security configuration checks.

Document 11 will define the detailed test cases, evidence, defect handling, and acceptance sign-off.

## 19. Technical decision register

The following items must be resolved before the affected implementation begins.

| ID | Decision | Current status | Required action |
|---|---|---|---|
| TECH-OD-01 | CMS/platform selection | **Closed — WordPress only, approved by Sayed on 26 November 2026** | No further platform selection; all project documents and Codex instructions must specify WordPress only |
| TECH-OD-02 | Front-end architecture | **Closed — custom-coded WordPress theme** | Implement the public website as a WordPress-rendered custom theme; no separate front-end application |
| TECH-OD-03 | Programming language/runtime and versions | WordPress requirement established; exact versions pending | Use supported PHP and WordPress-compatible versions confirmed with the host |
| TECH-OD-04 | Database | WordPress-compatible MySQL/MariaDB; exact version pending | Confirm supported version with the selected WordPress host |
| TECH-OD-05 | Hosting provider, plan, and server region | Open | Confirm provider/account and operational requirements |
| TECH-OD-06 | Domain and DNS ownership | To be confirmed | Supply domain and authorized account owner |
| TECH-OD-07 | CMS users and role assignments | Open | Provide named users and permissions |
| TECH-OD-08 | Mandatory review/publish workflow | Open | Decide whether author and publisher must be separate |
| TECH-OD-09 | Enquiry fields and destination | Open | Confirm form fields and verified recipient/service |
| TECH-OD-10 | Enquiry storage and retention | Open | Decide whether to store submissions and for how long |
| TECH-OD-11 | Spam protection method | Open | Select proportionate solution after form design |
| TECH-OD-12 | Analytics provider and consent approach | Not approved | Decide whether analytics is required |
| TECH-OD-13 | Map/directions integration | Not approved | Supply verified location and approve provider/link |
| TECH-OD-14 | Job/opportunity expiry policy | Open | Choose manual, automatic, or combined status management |
| TECH-OD-15 | Career & Updates search/filter at launch | Open | Confirm scope before selecting implementation |
| TECH-OD-16 | Listing pagination/loading pattern | Open | Decide during technical/UI planning |
| TECH-OD-17 | Native device sharing | Optional/pending | Confirm whether to include Web Share API |
| TECH-OD-18 | Privacy notice, retention, and deletion process | Pending client input/review | Approve policy before collecting enquiries |
| TECH-OD-19 | Backup retention and recovery objectives | Open | Agree retention and restore expectations |
| TECH-OD-20 | Browser support matrix | Proposed modern browser support | Confirm minimum supported versions |
| TECH-OD-21 | Performance targets | Proposed in Section 12 | Approve or amend targets |
| TECH-OD-22 | Email delivery service and sender-domain configuration | Open | Confirm provider and authorized domain access |
| TECH-OD-23 | Media storage and asset permissions | Open | Confirm host storage approach and approved assets |

## 20. Dependencies and implementation prerequisites

The following inputs are required before the relevant features can be completed:

- Approved official logo and brand files.
- Final, verified course information.
- Approved institute content, mission, vision, and claims.
- Verified phone, email, messaging contact, address, and map destination if used.
- Confirmed enquiry fields, recipient, and follow-up process.
- Approved privacy notice and retention instructions.
- Confirmed CMS users and permission assignments.
- Approved social profile URLs.
- Approved source/editorial rules for external jobs, opportunities, and news.
- Content owners responsible for verification and expiry updates.
- Approved photography and media usage permissions.
- Domain, hosting, and provider account access from the authorized owner.

Missing inputs must be recorded and must not be fabricated to complete a page or feature.

## 21. Traceability

| Source document | Technical Specification coverage |
|---|---|
| BRD v1.0 | Business objectives, Release 1 boundaries, and change control |
| PRD v1.3 | Public features, unified CMS, Career & Updates, sharing, and future scope |
| SRS v1.3 | Functional, security, privacy, SEO, and non-functional requirements |
| Sitemap v1.3 | Public routes, navigation, and content hierarchy |
| User Flows v1.0 | Visitor journeys and CMS publishing journeys |
| Content Specification v1.0 | Content types, field structures, source attribution, freshness, and editorial rules |
| UI/UX Specification v1.1 | Page behaviour, mobile drawer, responsive states, accessibility, and loading |
| Design System v1.0 | Palette, typography recommendations, tokens, components, motion, and asset standards |

## 22. Approval

Approval of this document confirms the technical direction and constraints accepted for subsequent implementation planning. The WordPress-only platform decision is already confirmed by Sayed and is not conditional on approval of this document. Remaining operational and configuration decisions stay open until explicitly resolved.

Approval does not confirm that external accounts, credentials, hosting, content, integrations, or pending business decisions have been supplied.

| Reviewer | Role | Status | Date |
|---|---|---|---|
| Sayed | Project and delivery lead | WordPress-only platform decision confirmed; document review pending | 26 November 2026 |
| The Skill Academy representative | Business/client validation, where required | Pending | — |

### Change history

| Version | Date | Description |
|---|---|---|
| 1.0 | 26 November 2026 | Initial Technical Specification prepared from the approved project documentation; platform choices and dependencies marked for review |
| 1.1 | 26 November 2026 | Finalized WordPress as the sole platform; removed alternative CMS/headless options; specified custom WordPress theme, WordPress backend, WordPress-compatible database, custom plugins, and REST API usage where required |

---

**End of Document 09 — Technical Specification v1.1**
