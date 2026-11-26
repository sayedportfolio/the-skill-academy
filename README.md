# The Skill Academy

A professional website for The Skill Academy, a technical skill-development institute based in Berhampore, Murshidabad, West Bengal, India.

This repository contains the WordPress website codebase, project documentation, and development guidance for the website.

> **Project status:** Documentation and planning have been approved. Implementation, environment configuration, hosting, and deployment decisions must follow the approved project documents and any subsequent decisions by the project owner.

---

## 1. Project overview

The website will present The Skill Academy, its courses, and relevant career and educational updates. It will help visitors understand the institute's offerings and submit enquiries.

The website is intended to support a broad audience, including school and college students, graduates, job seekers, working professionals, and other learners. Course-specific eligibility and prerequisites must be displayed accurately when confirmed.

Career-readiness is an important positioning goal. The website must not promise or imply guaranteed jobs, placements, earnings, or employment outcomes.

## 2. Platform and technology

The platform decision is final:

- **CMS and website platform:** WordPress only.
- **Frontend:** Custom-coded WordPress theme.
- **Project-specific functionality:** Project-owned WordPress plugin(s), including the `tsa-core` plugin.
- **Data storage:** WordPress-compatible database using WordPress-native content storage wherever appropriate.
- **API:** WordPress REST API where required by approved requirements.
- **Development assistance:** OpenAI Codex, following `AGENTS.md` and the approved project documentation.
- **Source-code hosting:** GitHub.
- **Automation:** A proper CI/CD pipeline is required.

GitHub is the source-code repository and automation platform; it is **not** the website hosting provider. The hosting provider, production server, deployment target, and deployment mechanism have not yet been finalized. Do not assume GitHub Pages or select a hosting provider without approval.

## 3. Release 1 scope

Release 1 is a professional institute website with a unified WordPress CMS.

The approved content areas include:

- Institute information and editable website pages.
- Course catalogue and individual course details.
- Course and general enquiry forms.
- Career & Updates content.
- Institute announcements.
- Social sharing on supported content detail pages.
- Search-engine and accessibility considerations described in the approved specifications.

The approved Career & Updates categories are:

1. Latest Jobs
2. Career Opportunities
3. News & Updates
4. Articles & Guidance
5. Institute Announcements

The CMS is intended to manage courses and Career & Updates content in one WordPress administration system.

### Explicitly out of scope for Release 1

Release 1 is not a Learning Management System (LMS). It does not include:

- Student accounts or student dashboards.
- Online classes.
- Tests, quizzes, or assessments.
- Course progress tracking.
- Student payments.
- LMS enrolment or learning workflows.

Do not add these features unless the project owner approves a scope change.

## 4. Repository structure

The intended repository layout uses a root-level WordPress installation. The following is the target structure; it may evolve as implementation details are finalized.

```text
the-skill-academy/              ← repository root
├── AGENTS.md
├── README.md
├── .gitignore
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
│   ├── 12-CODEX-INSTRUCTIONS-The-Skill-Academy-v1.0.md
│   └── 13-DEPLOYMENT-LAUNCH-CHECKLIST-The-Skill-Academy-v1.0.md
├── .github/
│   └── workflows/
└── wordpress/                  ← WordPress installation lives here
    ├── wp-admin/
    ├── wp-includes/
    ├── wp-content/
    │   ├── plugins/
    │   │   └── tsa-core/
    │   ├── themes/
    │   │   └── tsa-theme/
    │   └── uploads/            # Runtime media; excluded from Git
    ├── wp-config-sample.php
    ├── wp-config.php           # Excluded from Git; never commit credentials
    └── [other WordPress core files]
```

### Main project components

| Path | Responsibility |
|---|---|
| `AGENTS.md` | Persistent instructions and constraints for Codex and other coding agents. |
| `docs/` | Approved project requirements, specifications, testing and handover documents. |
| `wordpress/` | WordPress installation subdirectory. All WordPress core files live here. |
| `wordpress/wp-content/themes/tsa-theme/` | Public-facing presentation, templates, styling and frontend interactions. |
| `wordpress/wp-content/plugins/tsa-core/` | Project-specific functionality such as custom content types, taxonomies, metadata, forms and required integrations. |
| `.github/workflows/` | CI/CD workflow definitions, once the implementation and deployment approach are finalized. |
| `wordpress/wp-content/uploads/` | Runtime-uploaded media; do not commit user-uploaded or environment-specific media by default. |

Keep presentation concerns in the theme and essential project data/functionality in the custom plugin. Switching or updating the theme must not remove the site's courses, jobs, articles, announcements, or other essential content.

Do not modify WordPress core files to implement project-specific features.

## 5. Project documentation

The `docs/` directory contains the 13 approved project documents. They are the authoritative source for requirements and implementation decisions.

| No. | Document |
|---:|---|
| 01 | Business Requirements Document (BRD) |
| 02 | Product Requirements Document (PRD) |
| 03 | Software Requirements Specification (SRS) |
| 04 | Sitemap |
| 05 | User Flows |
| 06 | Content Specification |
| 07 | UI/UX Specification |
| 08 | Design System |
| 09 | Technical Specification |
| 10 | Database & API Specification |
| 11 | Testing & Acceptance Specification |
| 12 | Codex Development Instructions |
| 13 | Deployment & Launch Checklist |

All 13 documents have been approved by the project owner. Preserve their approved decisions. If implementation reveals a conflict, ambiguity, or missing requirement, document it and request clarification rather than silently inventing a decision or changing scope.

## 6. Getting started

The exact local development environment and version requirements are not yet finalized. Before implementation, confirm the required versions and setup instructions against Document 09 and the decisions made for the development environment.

A typical WordPress development environment requires:

- A supported PHP runtime.
- A WordPress-compatible database server.
- A web server or local development environment capable of running WordPress.
- Node.js and package tooling only if the chosen theme/plugin build process requires them.
- Git.

### Initial setup checklist

1. Clone the GitHub repository.
2. Review `AGENTS.md` and the approved documents in `docs/`.
3. Set up the agreed local PHP, database, and web-server environment once their versions are confirmed.
4. Create a local database and configure WordPress using local-only credentials.
5. Use the approved local configuration approach. Never commit real credentials or secrets.
6. Activate the project theme and custom plugin when they are implemented.
7. Follow the testing requirements in Document 11.

Do not treat this outline as a finalized, executable installation guide. Add exact commands, version numbers, and environment-specific steps after those decisions are confirmed.

## 7. Development rules

All contributors and coding agents must follow these rules:

1. Read `AGENTS.md` before making changes.
2. Read and follow the approved project documents relevant to the task.
3. Preserve the WordPress-only architecture.
4. Do not introduce an alternative CMS, headless frontend, or separate application platform.
5. Do not expand Release 1 scope without approval.
6. Do not invent institute facts, course details, fees, durations, eligibility, facilities, credentials, placement records, or employment guarantees.
7. Keep project-specific functionality out of WordPress core.
8. Follow WordPress coding, security, accessibility, performance, and SEO requirements in the approved specifications.
9. Prefer maintainable, reusable, documented code over unnecessary complexity.
10. Run appropriate checks and tests, and report what was and was not verified.
11. Do not deploy to a live environment or perform destructive operations without explicit authorization.

`AGENTS.md` provides the detailed, persistent instructions and takes precedence over this overview for coding-agent workflow. The approved project documents remain authoritative for product and technical requirements.

## 8. GitHub and CI/CD

The project source code must be maintained in GitHub, and a proper CI/CD pipeline is required.

The exact repository settings and pipeline implementation remain to be finalized. These may include branch strategy, required checks, workflow jobs, protected environments, deployment automation, and release approvals.

Important safeguards:

- Never commit passwords, database credentials, API keys, private keys, tokens, or deployment secrets.
- Store required secrets using the approved secure repository or environment secret mechanism.
- Keep environment-specific configuration out of version control.
- Do not commit production database exports, private backups, or private user data.
- Do not assume that a successful CI workflow means production deployment is authorized.
- Do not configure production deployment until the hosting and deployment approach is approved.

## 9. Configuration and sensitive files

Use local or environment-specific configuration for secrets and machine-specific settings.

- `.env.example` may document the names and purpose of required environment variables, using placeholders only.
- Actual `.env` files and secret-bearing configuration must be excluded from Git.
- Use `wp-config-sample.php` only as a safe template; never place real credentials in a committed sample.
- Confirm the final WordPress configuration and secret-management approach before implementation.

The exact `.gitignore` rules must be reviewed for the selected WordPress repository strategy. In particular, distinguish tracked application code from runtime uploads, caches, logs, local configuration, generated dependencies, and backups.

## 10. Quality, testing and acceptance

Testing and acceptance must follow Document 11.

At a minimum, implementation must be checked against the approved requirements for:

- Functional behaviour and navigation.
- Course catalogue and enquiry workflows.
- Career & Updates content and lifecycle.
- WordPress CMS roles and editorial workflows.
- Forms and notification handling.
- Responsive behaviour and supported browsers.
- Accessibility, including the specified WCAG 2.2 AA baseline.
- Security and privacy.
- Performance and SEO.
- User acceptance testing and release approval.

Do not claim that a feature is complete merely because its code exists. Verify the expected behaviour and record test results.

## 11. Deployment status

Deployment must follow Document 13 and the approved deployment decisions.

The following are not yet finalized and must not be guessed:

- Hosting provider and production deployment target.
- Production server and runtime specifications.
- Domain and DNS arrangements.
- Exact deployment architecture and CI/CD implementation.
- Backup and restoration policy.
- Email delivery provider.
- Monitoring and maintenance ownership.

A live release requires the required checks, backups, migration and rollback preparation, post-deployment verification, and explicit release authorization.

## 12. Project ownership and change control

The project owner is responsible for approving changes to scope, requirements, architecture, design direction, and deployment decisions.

When a requested change conflicts with an approved document:

1. Identify the affected requirement and document.
2. Explain the conflict and its impact.
3. Propose a clear resolution if appropriate.
4. Obtain approval before changing the implementation or approved baseline.
5. Keep documentation and implementation aligned.

---

**For coding agents:** Start with `AGENTS.md`, then follow the reading order and development workflow in Document 12. Do not begin implementation until the repository has been inspected and the required planning and approval steps have been completed.
