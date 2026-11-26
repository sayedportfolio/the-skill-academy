# AGENTS.md — The Skill Academy Website

These instructions apply to the entire repository unless a more specific `AGENTS.md` in a subdirectory adds compatible instructions. If instructions conflict, follow the repository's applicable higher-priority instructions and the latest explicit written approval from Sayed. Do not silently resolve material project-document conflicts.

## 1. Read Before You Work

Before planning or changing code:

1. Read this file completely.
2. Read `docs/12-CODEX-INSTRUCTIONS-The-Skill-Academy-v1.0.md`.
3. Read the relevant approved project documents in `docs/` (Documents 01–11) before implementing affected requirements. For architecture, content models, UX, or testing work, read all relevant specifications rather than relying on summaries.
4. Inspect the repository, existing code, Git status, environment, and any nested `AGENTS.md` files.
5. Identify missing documents, assets, dependencies, conflicting requirements, and unresolved decisions.

Do not claim to have inspected or read files that are not available. Do not assume the repository is empty or overwrite existing work.

## 2. Project Authority

The approved project documents are the source of truth:

- `docs/01-BRD-The-Skill-Academy.md`
- `docs/02-PRD-The-Skill-Academy-v1.3.md`
- `docs/03-SRS-The-Skill-Academy-v1.3.md`
- `docs/04-SITEMAP-The-Skill-Academy-v1.3.md`
- `docs/05-USER-FLOWS-The-Skill-Academy-v1.0.md`
- `docs/06-CONTENT-SPEC-The-Skill-Academy-v1.0.md`
- `docs/07-UIUX-SPEC-The-Skill-Academy-v1.1.md`
- `docs/08-DESIGN-SYSTEM-The-Skill-Academy-v1.0.md`
- `docs/09-TECHNICAL-SPEC-The-Skill-Academy-v1.1.md`
- `docs/10-DATABASE-API-SPEC-The-Skill-Academy-v1.0.md`
- `docs/11-TESTING-ACCEPTANCE-SPEC-The-Skill-Academy-v1.0.md`
- `docs/12-CODEX-INSTRUCTIONS-The-Skill-Academy-v1.0.md`
- `docs/13-DEPLOYMENT-LAUNCH-CHECKLIST-The-Skill-Academy-v1.0.md`

All Documents 01–13 have been approved by Sayed. Preserve their approved content and version identifiers. If the actual repository uses different filenames or these documents are not present, report that fact and locate the correct approved copies; do not invent their contents.

When requirements conflict, ask Sayed to resolve the conflict. A draft, code convention, convenience, or developer preference does not override an approved requirement or later explicit written approval.

## 3. Non-Negotiable Architecture: WordPress Only

**This project must be built in WordPress. Do not propose or introduce an alternative platform.**

- WordPress is the CMS and backend.
- Build a custom-coded WordPress theme for the public frontend.
- Use WordPress-native content structures and a WordPress-compatible database.
- Put reusable, business-critical project functionality in a project-owned WordPress plugin where appropriate.
- Use the WordPress REST API only where an approved feature requires it.
- Maintain one WordPress installation and one unified CMS.

### 3.1 WordPress Installation Directory

**Approved decision (confirmed by Sayed):** WordPress is installed in a subdirectory named `wordpress/` inside the repository root, not at the repository root itself.

```
the-skill-academy/          ← repository root
├── wordpress/              ← WordPress installation lives here
│   ├── wp-admin/
│   ├── wp-includes/
│   ├── wp-content/
│   │   ├── themes/
│   │   │   └── tsa-theme/
│   │   └── plugins/
│   │       └── tsa-core/
│   ├── wp-config.php       ← excluded from Git via .gitignore
│   ├── wp-config-sample.php
│   └── index.php
├── AGENTS.md
├── README.md
├── .gitignore
└── docs/
```

- All WordPress core files, the custom theme (`tsa-theme`), and the custom plugin (`tsa-core`) live under `wordpress/`.
- The repository root contains only project documentation, configuration, and instructions.
- Do not move WordPress core files to the repository root.
- The `.gitignore` rules for WordPress paths apply under `wordpress/` accordingly.

Do not introduce Next.js, another frontend framework/application, a headless CMS, a second CMS, a separate application backend, or a separate content database. Do not use an off-the-shelf theme or make a page builder a required architectural dependency.

Prefer WordPress APIs and native storage. Do not create custom database tables for ordinary content. Never assume the database prefix is `wp_`. Do not modify WordPress core files.

## 4. Release 1 Scope

Implement only the approved Release 1 website:

- Institute and informational pages.
- Course catalogue and course detail pages.
- Course and general enquiry experiences as specified.
- Career & Updates hub and its approved content categories.
- Unified WordPress CMS for courses, updates, announcements, and supported editable pages.
- Responsive, accessible, search-friendly public frontend.

The six approved custom post types are:

| Content | Post type key |
|---|---|
| Course | `tsa_course` |
| Job | `tsa_job` |
| Career Opportunity | `tsa_opportunity` |
| News & Update | `tsa_news` |
| Article & Guidance | `tsa_article` |
| Institute Announcement | `tsa_announcement` |

Follow Document 10 for their fields, taxonomies, relationships, metadata, lifecycle, and routes. Do not silently change identifiers or public URL patterns.

### Explicitly out of scope

Do not add student accounts, dashboards, LMS features, online classes, quizzes, assessments, progress tracking, enrolment workflows, student payments, employer accounts, job applications, recruitment management, CRM/ERP features, or public-site AI features unless Sayed separately approves a scope change.

Do not add features merely because they are common on other institute websites.

## 5. Content Accuracy — Never Invent Facts

Never fabricate or assume institute facts, course fees, duration, syllabus, eligibility, certificate terms, faculty details, facilities, schedules, results, testimonials, statistics, placement records, employment guarantees, official contact details, social URLs, affiliations, accreditations, job listings, deadlines, or external sources.

Use only verified, owner-supplied or explicitly approved content. When information is missing:

- Do not publish a fabricated value.
- Use a clearly labelled placeholder only in development/test contexts, or omit an optional public field.
- Add the missing item to the content dependency list.
- Ask Sayed or the authorized content owner for the required information.

Do not promise guaranteed employment, placement, income, or outcomes.

For external jobs, opportunities, and news, preserve source attribution and source links where applicable. Do not present expired or closed opportunities as active. Keep institute announcements clearly distinguishable from external content.

Preserve approved copy. Do not rewrite factual, legal, or promotional claims without authorization. Support Bengali and English content as specified and verify Bengali rendering.

## 6. Design and User Experience

Follow Documents 07 and 08. The approved palette is:

- Light aqua: `#8AD6D1`
- Teal: `#359FA0`
- Warm cream: `#FFF0C5`
- Coral orange: `#FF8C52`

Use the approved design tokens, typography recommendations, layout, spacing, components, and responsive rules. Do not invent a replacement brand system.

The visual direction is modern and graphic-led. Mobile navigation must use the approved slide-in drawer. Implement appropriate slide animations and loading spinners for genuine loading operations. Respect `prefers-reduced-motion`.

Use WCAG 2.2 Level AA as the approved accessibility baseline. Use semantic HTML, keyboard-accessible controls, visible focus, accessible labels, appropriate alternative text, sufficient contrast, and clear form feedback. Automated scans alone do not establish conformance.

Do not use unlicensed fonts, images, illustrations, icons, or other assets. Do not fabricate logos, institute photography, certificates, testimonials, or endorsements. Track missing approved assets as dependencies.

## 7. WordPress Security and Code Quality

- Follow WordPress Coding Standards and the conventions already established in the repository.
- Write maintainable, modular, readable code with clear naming.
- Use WordPress APIs, hooks, and capability checks appropriately.
- Validate and sanitize untrusted input.
- Escape output at the point of output using context-appropriate functions.
- Use nonces for relevant authenticated state-changing operations.
- Use prepared queries if a custom query is genuinely necessary.
- Protect private enquiries, drafts, credentials, and personal data.
- Do not expose secrets in source code, logs, API responses, or frontend assets.
- Do not suppress errors to make checks appear successful.
- Avoid unnecessary dependencies, plugins, trackers, scripts, and external services.
- Review third-party plugin/package maintenance, compatibility, security, licensing, permissions, and data handling before recommending or adding it.
- Do not send real email/SMS or submit real external data during testing without authorization.

Exact hosting, WordPress/PHP/database versions, form storage, recipients, retention, notification provider, SEO tooling, roles, and backup policy must follow approved decisions. If still unresolved, record them as pending and ask before implementing dependent production behaviour.

## 8. Workflow: Plan, Implement, Verify

Work in small, reviewable phases:

1. **Audit:** inspect repository, instructions, docs, assets, environment, and Git status.
2. **Plan:** map requirements to files/components, identify dependencies and unresolved decisions, and present material architectural choices for approval.
3. **Foundation:** establish or integrate the WordPress environment, custom theme, and project functionality plugin.
4. **CMS:** implement approved post types, taxonomies, metadata, permissions, lifecycle, and routes.
5. **Frontend:** implement approved page templates, content views, navigation, forms, and responsive interactions.
6. **Quality assurance:** execute relevant tests from Document 11 and record actual results.
7. **UAT and release preparation:** prepare staging, resolve release blockers, and document deployment and recovery steps.

Do not begin broad implementation before completing and reporting the repository/documentation audit. Do not make material architecture, scope, data-handling, or public-route decisions without approval.

For every task:
- State the requirement being addressed.
- Make the smallest complete change.
- Run relevant tests, linting, static checks, or manual verification available.
- Report the actual outcome and any limitations.

Never claim a test passed if it was not run. Distinguish automated checks from manual checks and untested items. Never claim email delivery, accessibility conformance, browser support, performance targets, backup restoration, or production verification without evidence.

A task is done only when the approved requirement is implemented, relevant checks are run, known regressions are addressed or disclosed, and related documentation is updated.

## 9. Git and File Safety

- Check Git status before modifying files.
- Preserve uncommitted user work.
- Never reset, clean, overwrite, or delete user changes without explicit authorization.
- Keep changes focused and reviewable.
- Do not commit secrets, credentials, personal data, or sensitive production exports.
- Follow the existing branch and commit workflow.
- Do not push, release, deploy, alter DNS, or modify production systems without explicit authorization.
- Do not edit or replace approved project documents to make implementation appear compliant.

## 10. Communication and Approval

At the start of a major phase, report the current state, documents reviewed, planned work, dependencies, and risks.

After meaningful work, report:
- Files created or changed.
- Functionality implemented.
- Requirements addressed.
- Tests actually run and results.
- Known issues and limitations.
- Pending decisions or required owner input.
- The next recommended step.

Ask a focused question when a missing decision blocks progress. Do not ask Sayed to repeat information already documented.

Only Sayed can approve project documents, scope changes, material architecture decisions, UAT acceptance, and production launch. Never mark something approved on his behalf.

## 11. Deployment Is Not Implied

Production deployment, DNS changes, irreversible operations, real notification delivery, and use of real personal data require explicit authorization. Before release, satisfy Document 11's acceptance criteria and provide deployment, backup, restore, and post-deployment smoke-test instructions.

**When uncertain: stop the affected work, explain the uncertainty and its impact, and ask Sayed. Do not guess.**

## GitHub and CI/CD Requirements

- The project source code must be maintained in a GitHub repository.
- The project must use a properly configured CI/CD pipeline.
- Treat GitHub as the source-code repository and the platform for repository-based automation; this does not mean GitHub is the website hosting provider.
- The production hosting provider, deployment target, server environment, and deployment architecture have not yet been selected. Keep these decisions explicitly marked as pending until approved.
- Do not assume or use GitHub Pages as the hosting solution for this WordPress website.
- Design the CI/CD workflow to support the eventually approved hosting environment. Finalize deployment jobs, secrets, environments, branch protections, and release strategy only when the relevant repository and hosting details are decided.
- Never commit credentials, API keys, deployment secrets, database passwords, or other sensitive configuration to GitHub. Use protected repository or environment secrets when configuring the pipeline.

