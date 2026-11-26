# Document 13 — Deployment & Launch Checklist

**Project:** The Skill Academy Website  
**Document ID:** 13  
**Version:** 1.0  
**Status:** Approved by Sayed
**Prepared by:** Metubs  
**Prepared on:** 26 November 2026  
**Approval authority:** Sayed

---

## 1. Purpose

This document defines the operational checklist and release process for preparing, validating, deploying, launching, and handing over The Skill Academy website.

It translates the approved project requirements into a controlled deployment and launch procedure. It also records the infrastructure and operational decisions that remain unresolved.

This document does not select a hosting provider, prescribe an unapproved server architecture, or authorize production deployment.

## 2. Scope

This checklist covers:

- GitHub repository preparation and source-code management.
- Branching, pull-request, review, and release practices.
- CI/CD pipeline requirements.
- Development, staging/UAT, and production environment preparation.
- WordPress application deployment.
- Database and media migration.
- Domain, DNS, HTTPS, and production configuration.
- Backup, restore, rollback, and recovery preparation.
- Pre-launch, launch-day, and post-launch verification.
- Monitoring, maintenance, handover, and launch approval.

The website platform remains WordPress only, in accordance with the approved Technical Specification and Codex Development Instructions.

## 3. Reference Documents

This document must be used with the approved project documentation:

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
| 11 — Testing & Acceptance Specification | Testing & Acceptance Specification v1.0 |
| 12 — Codex Development Instructions | Codex Development Instructions v1.0 |
| Root-level project instructions | AGENTS.md |

If this document conflicts with an approved requirement, do not silently change the requirement. Record the conflict and obtain clarification from Sayed.

## 4. Confirmed Decisions and Pending Decisions

### 4.1 Confirmed decisions

| Area | Confirmed decision |
|---|---|
| Website platform | WordPress only |
| Public frontend | Custom-coded WordPress theme |
| CMS/backend | WordPress |
| Project-specific functionality | Project-owned WordPress plugin(s), as required |
| Source-code repository | GitHub |
| Delivery automation | A proper CI/CD pipeline is required |
| Development handover | OpenAI Codex will work against the project codebase and approved documentation |
| Production release | Requires explicit authorization from Sayed |

GitHub is the source-code repository and the platform for repository-based development automation. This decision does not mean that GitHub is the website hosting provider.

### 4.2 Pending decisions

The following must remain open until explicitly decided:

| ID | Decision | Status | Required before |
|---|---|---|---|
| DEP-01 | Hosting provider and hosting plan | Pending | Environment provisioning |
| DEP-02 | Production deployment target and deployment architecture | Pending | CI/CD deployment implementation |
| DEP-03 | Server region and infrastructure specifications | Pending | Production setup |
| DEP-04 | Supported PHP, database, web server, and WordPress versions | Pending | Environment configuration |
| DEP-05 | Domain registrar, DNS provider, and access arrangements | Pending | Domain connection |
| DEP-06 | Staging environment location and configuration | Pending | UAT and release rehearsal |
| DEP-07 | CI/CD implementation details and deployment mechanism | Pending | Pipeline implementation |
| DEP-08 | Branch protection, reviewers, and merge rules | Pending | Repository governance |
| DEP-09 | Backup frequency, retention, storage location, and recovery objectives | Pending | Production launch |
| DEP-10 | Database migration and production content-freeze procedure | Pending | Initial launch |
| DEP-11 | Email/SMTP or transactional email provider and verified sender | Pending | Real enquiry notification testing |
| DEP-12 | Monitoring, uptime alerting, and incident contact arrangements | Pending | Production launch |
| DEP-13 | Maintenance responsibility and support arrangements | Pending | Handover |

No hosting provider, server specification, domain, account, credential, or service subscription is assumed by this document.

## 5. GitHub Repository Preparation

### 5.1 Repository creation and ownership

- [ ] Create the project repository under the GitHub account or organization approved by Sayed.
- [ ] Confirm repository name and ownership.
- [ ] Decide repository visibility.
- [ ] Add authorized collaborators with least-privilege access.
- [ ] Enable appropriate account security, including multi-factor authentication for maintainers.
- [ ] Add the approved root-level `AGENTS.md`.
- [ ] Add the approved project documents or an agreed documentation location in the repository.
- [ ] Add a clear `README.md` with project purpose and setup guidance.
- [ ] Add `.gitignore` suitable for the selected WordPress development workflow.
- [ ] Add an `.env.example` or equivalent configuration template containing placeholders only.
- [ ] Confirm that no credentials, secrets, personal data, production database exports, or private uploads are present in the repository.

### 5.2 Repository structure

The final structure must follow the implementation decisions documented by Codex and approved by Sayed. At minimum, the repository should clearly organize:

- Custom WordPress theme source.
- Project-owned functionality plugin source, if implemented.
- Project documentation.
- Automated tests and quality configuration.
- Dependency manifests and lock files, where applicable.
- CI/CD workflow definitions.
- Environment/configuration examples without secrets.
- Setup, deployment, backup, and recovery instructions.

The repository must not contain unnecessary copies of WordPress core, generated files, dependencies, uploads, or database content. The exact dependency and core-management approach must be documented before repository structure is finalized.

### 5.3 Git workflow

A simple, reviewable Git workflow should be adopted.

Proposed baseline:

- `main` represents the reviewed, release-ready code line.
- Feature and fix work is performed in short-lived branches.
- Changes are submitted through pull requests.
- Automated CI checks run before a pull request can be merged.
- Material changes receive human review.
- Releases are identified with version tags or another documented release identifier.

This is a proposed workflow, not a confirmed branch policy. Branch names, required reviewers, protection rules, merge strategy, and release versioning remain subject to approval.

### 5.4 Git safety checklist

- [ ] Check Git status before making changes.
- [ ] Preserve existing user work and uncommitted changes.
- [ ] Use focused, reviewable commits.
- [ ] Never commit secrets or credentials.
- [ ] Do not commit real enquiry records or personal data.
- [ ] Do not force-push or rewrite shared history without explicit authorization.
- [ ] Do not push, publish a release, or change repository settings without the required authorization.
- [ ] Review the contents of each release before deployment.

## 6. CI/CD Pipeline Requirements

### 6.1 Objective

The project must have a reliable CI/CD pipeline connected to the GitHub repository. The pipeline should reduce manual errors, enforce repeatable quality checks, and provide a controlled path from code changes to staging and production.

A CI/CD pipeline must not automatically publish unreviewed code to production.

### 6.2 Proposed pipeline stages

The exact implementation depends on the repository structure and selected hosting environment. The following stages define the expected behaviour.

**Stage A — Pull request validation**

- [ ] Trigger checks for pull requests targeting the release branch.
- [ ] Validate code formatting and coding standards.
- [ ] Run PHP syntax checks and relevant static analysis.
- [ ] Run JavaScript/CSS checks and build steps if those tools are used.
- [ ] Run automated unit and integration tests available for the project.
- [ ] Validate dependency manifests and lock-file consistency.
- [ ] Check for accidentally committed secrets using an appropriate scanning method.
- [ ] Report failures clearly and prevent merging when required checks fail.

**Stage B — Merge validation**

- [ ] Re-run required checks on the merged code.
- [ ] Produce a traceable build or release artifact where appropriate.
- [ ] Record the commit identifier associated with the candidate release.
- [ ] Keep deployment credentials unavailable to untrusted pull-request workflows.

**Stage C — Staging deployment**

- [ ] Deploy approved changes to the staging environment using the selected deployment mechanism.
- [ ] Apply environment-specific configuration securely.
- [ ] Run deployment health checks.
- [ ] Run relevant automated smoke tests.
- [ ] Keep staging protected from public indexing and unauthorized access.
- [ ] Use non-production test data and safely controlled email delivery.
- [ ] Make the deployed commit/release identifiable.

**Stage D — Production release**

- [ ] Require explicit release approval from the authorized person.
- [ ] Confirm that the candidate release passed required checks and staging/UAT.
- [ ] Confirm that a current backup exists and restoration instructions are available.
- [ ] Deploy the approved release using protected production credentials.
- [ ] Run post-deployment health checks and smoke tests.
- [ ] Record the release identifier, commit, deployment time, and result.
- [ ] Provide a documented rollback or recovery route.

### 6.3 Pipeline implementation

GitHub Actions may be evaluated as the repository automation implementation, but the specific CI/CD service and workflow configuration are not yet approved. Do not treat this recommendation as a final technology decision.

The selected pipeline must:

- Use supported and maintained actions/tools.
- Pin third-party actions to appropriate secure versions or immutable references where practical.
- Apply least-privilege permissions.
- Separate test, staging, and production environments.
- Protect production secrets and require approvals where supported.
- Avoid exposing secrets to untrusted pull requests or fork workflows.
- Fail safely when required checks or deployment prerequisites are missing.
- Preserve logs sufficient to diagnose failed runs without leaking secrets.
- Be documented in the repository.

### 6.4 Secrets and configuration

- [ ] Store deployment credentials in protected GitHub repository or environment secrets, or the approved secret-management facility.
- [ ] Use separate credentials for staging and production.
- [ ] Never store passwords, private keys, API tokens, database credentials, or SMTP credentials in source code.
- [ ] Never place real secrets in `.env.example`, documentation, screenshots, or CI logs.
- [ ] Restrict who can view or change production secrets.
- [ ] Rotate credentials when exposure is suspected or access changes require it.
- [ ] Keep environment-specific configuration outside version-controlled source where appropriate.

## 7. Environment Preparation

### 7.1 Development environment

- [ ] Provide documented local setup instructions.
- [ ] Record required PHP, database, WordPress, and tool versions after they are decided.
- [ ] Provide a safe local configuration template.
- [ ] Ensure developers can install dependencies reproducibly.
- [ ] Use synthetic or approved test data.
- [ ] Keep local credentials out of Git.

### 7.2 Staging/UAT environment

The staging environment must be sufficiently similar to production to make release testing meaningful.

- [ ] Provision staging on the approved infrastructure.
- [ ] Record its URL and access method in the secure project handover location.
- [ ] Match the selected production WordPress/PHP/database configuration as closely as practical.
- [ ] Configure HTTPS.
- [ ] Restrict access using an approved access-control method.
- [ ] Set appropriate no-index controls and verify that staging is not exposed to search engines.
- [ ] Use test accounts and non-production personal data.
- [ ] Prevent test enquiries from reaching real recipients unless a specifically authorized test is arranged.
- [ ] Confirm that staging can be refreshed without damaging production data.
- [ ] Verify that staging deployments are traceable to a Git commit or release.

### 7.3 Production environment

Production provisioning must wait until hosting and infrastructure decisions are approved.

- [ ] Confirm provider, plan, region, and account ownership.
- [ ] Confirm supported WordPress, PHP, database, and web server versions.
- [ ] Confirm resource limits and storage capacity.
- [ ] Configure secure administrative access.
- [ ] Configure database access with least privilege.
- [ ] Configure HTTPS and secure transport.
- [ ] Configure file permissions according to WordPress and hosting best practices.
- [ ] Disable unnecessary services and sample content.
- [ ] Configure caching and performance features only after compatibility checks.
- [ ] Configure a reliable email delivery service if required.
- [ ] Configure backup and recovery.
- [ ] Record operational ownership and escalation contacts.

## 8. WordPress Application Deployment

### 8.1 Deployment contents

The release process must identify which application components are deployed from Git and which are maintained as environment-specific or persistent data.

Expected version-controlled application components may include:

- Custom theme source.
- Project-owned plugin source.
- Dependency manifests and lock files.
- Build configuration and compiled assets where required by the chosen workflow.
- Automated tests and CI/CD definitions.
- Documentation and safe configuration templates.

The following must not be overwritten casually during deployment:

- Production database content.
- Production media uploads.
- Environment-specific configuration.
- Secrets and credentials.
- User-generated or operational data.

The exact deployment packaging and file synchronization strategy must be selected after the hosting environment is known.

### 8.2 WordPress configuration

- [ ] Configure the correct production site URL.
- [ ] Configure database connection securely.
- [ ] Configure WordPress salts and secret keys securely.
- [ ] Set production debug behaviour appropriately; do not expose debug output publicly.
- [ ] Ensure error logs are stored securely and do not disclose sensitive data.
- [ ] Verify permalink configuration.
- [ ] Verify required theme and plugin activation.
- [ ] Verify required post types, taxonomies, metadata, and rewrite rules.
- [ ] Verify REST API behaviour where used.
- [ ] Verify administrator and editorial permissions.
- [ ] Verify file upload limits and allowed file types.
- [ ] Verify scheduled tasks and content expiry behaviour where implemented.
- [ ] Remove development-only tools and test data from production.

### 8.3 Database changes

- [ ] Review database-affecting changes before release.
- [ ] Back up the production database before applying migrations or structural changes.
- [ ] Use repeatable, documented migration or activation procedures.
- [ ] Ensure deployment does not replace production content with development/staging content.
- [ ] Test database changes on staging first.
- [ ] Document recovery steps for failed database changes.
- [ ] Verify content counts and representative records after migration.

Database migrations must be designed to preserve existing production data. A code rollback does not automatically reverse database changes.

## 9. Initial Database and Media Migration

For the first production launch:

- [ ] Confirm the approved source of production content.
- [ ] Confirm that all required course and Career & Updates content is reviewed.
- [ ] Confirm official contact details and social profile URLs.
- [ ] Confirm that media assets are authorized for use.
- [ ] Prepare a migration plan for approved database content.
- [ ] Prepare a media upload/synchronization plan.
- [ ] Check image sizes, formats, filenames, and alternative text where applicable.
- [ ] Verify Bengali, English, and mixed-language content.
- [ ] Check internal links, public routes, and featured content.
- [ ] Record the final content freeze window, if one is required.
- [ ] Take a final source backup before migration.
- [ ] Verify migrated content and media on staging or the approved pre-production environment.
- [ ] Obtain approval before importing content into production.

Do not use a full staging database replacement as a routine way to publish changes after production begins. Production content may have changed independently and must be preserved.

## 10. Domain, DNS, and HTTPS

These tasks require the domain and DNS provider to be selected.

### 10.1 Domain readiness

- [ ] Confirm the official domain name with Sayed.
- [ ] Confirm registrar and account ownership.
- [ ] Confirm who controls DNS.
- [ ] Record current DNS records before making changes.
- [ ] Confirm the desired canonical hostname (www or non-www).
- [ ] Plan redirects between alternate hostnames.
- [ ] Confirm email-related DNS records are not accidentally removed or changed.

### 10.2 DNS change

- [ ] Confirm production environment is ready before changing DNS.
- [ ] Verify target DNS records with the hosting provider's instructions.
- [ ] Review existing records before modification.
- [ ] Schedule changes at an agreed time.
- [ ] Record the previous values to support recovery.
- [ ] Verify DNS resolution after the change.
- [ ] Do not change DNS without explicit authorization.

### 10.3 HTTPS

- [ ] Install and validate a trusted TLS certificate.
- [ ] Confirm automatic renewal or a documented renewal procedure.
- [ ] Redirect HTTP to HTTPS.
- [ ] Confirm WordPress uses the canonical HTTPS URL.
- [ ] Check for mixed-content warnings.
- [ ] Verify secure cookies and administrative access.
- [ ] Confirm certificate validity from an external browser/test.

## 11. Backup, Restore, and Rollback

### 11.1 Backup policy

A production backup policy must be approved before launch. It must cover:

- WordPress database.
- WordPress application files required for recovery.
- Uploaded media.
- Environment configuration and deployment documentation, stored securely.
- Any other persistent data introduced by approved integrations.

The policy must define:

- Backup frequency.
- Retention period.
- Storage location and access control.
- Encryption requirements.
- Backup monitoring and failure alerts.
- Recovery point objective (RPO).
- Recovery time objective (RTO).
- Responsibility for backup verification.

These values are pending and must not be invented.

### 11.2 Restore verification

- [ ] Document database restoration steps.
- [ ] Document media and file restoration steps.
- [ ] Document required configuration restoration.
- [ ] Perform a restore test in a non-production environment before launch, where feasible.
- [ ] Verify restored pages, media, content, and administrative access.
- [ ] Record the restore test date, scope, result, and issues.
- [ ] Ensure backup access is limited to authorized personnel.

A backup is not considered verified merely because a backup job reports success. A restore test provides evidence that recovery is possible.

### 11.3 Rollback and recovery

- [ ] Define how to redeploy the previous known-good application release.
- [ ] Define how to recover from a failed database migration.
- [ ] Define how to restore database and media backups.
- [ ] Define who can authorize rollback.
- [ ] Document how to disable a faulty release safely.
- [ ] Verify that rollback instructions match the selected hosting and deployment mechanism.

Do not promise zero-downtime deployment or automatic rollback until the selected infrastructure and implementation have been tested.

## 12. Pre-Launch Checklist

### 12.1 Project and approval readiness

- [ ] Documents 01–13 have been reviewed and applicable decisions are resolved.
- [ ] Any changes to approved scope have been authorized.
- [ ] Release 1 exclusions remain respected; no LMS or student-account functionality has been introduced without approval.
- [ ] Sayed has reviewed the release candidate.
- [ ] UAT has been completed and recorded.
- [ ] No unresolved critical or high-severity defects remain, unless explicitly accepted by Sayed.
- [ ] Launch authorization has been obtained.

### 12.2 Functional and content readiness

- [ ] Homepage and primary navigation work.
- [ ] About and contact information is accurate and approved.
- [ ] Course catalogue and course detail pages work.
- [ ] Course enquiry flow works according to the approved form and notification configuration.
- [ ] Career & Updates listing and detail pages work for all approved content types.
- [ ] Job and opportunity status/deadline information is accurate where applicable.
- [ ] Source attribution and external source links are present where required.
- [ ] Institute announcements display correctly.
- [ ] Social sharing actions work as implemented and approved.
- [ ] Official social profile links point to confirmed official accounts.
- [ ] No placeholder, fabricated, or unverified business claims remain.
- [ ] Bengali and English content is checked.
- [ ] Images and other assets have appropriate usage permission.
- [ ] Empty, loading, success, and error states are checked.

### 12.3 Quality and security readiness

- [ ] Document 11's required functional tests are complete.
- [ ] Responsive layout is checked on representative mobile, tablet, and desktop sizes.
- [ ] Supported browser checks are complete.
- [ ] Keyboard navigation and focus visibility are checked.
- [ ] Accessibility checks are complete, including manual review.
- [ ] Contrast and reduced-motion behaviour are checked.
- [ ] Form validation and error handling are checked.
- [ ] WordPress roles and capabilities are verified.
- [ ] Unauthenticated users cannot access protected administration or enquiry data.
- [ ] Inputs are validated and output is safely escaped.
- [ ] Dependencies and plugins are reviewed and maintained.
- [ ] Debug output and development tools are disabled or protected.
- [ ] No secrets or sensitive data are exposed in repository files or public responses.
- [ ] Security headers and HTTPS configuration are reviewed where supported.
- [ ] Performance checks are completed against the approved targets.
- [ ] SEO metadata, canonical URLs, sitemap, robots directives, and redirects are checked.
- [ ] Production indexing is configured correctly; staging remains non-indexable.

### 12.4 Operational readiness

- [ ] Production backup is completed and verified.
- [ ] Deployment package/release is identified.
- [ ] CI/CD production environment and secrets are configured securely.
- [ ] Rollback/recovery instructions are available.
- [ ] Monitoring and alerting are configured as approved.
- [ ] Enquiry notification delivery is tested with authorization.
- [ ] Operational contacts and responsibilities are confirmed.
- [ ] Launch window and communication plan are agreed.

## 13. Launch-Day Procedure

The launch must be performed by authorized personnel using the approved deployment procedure.

1. Confirm launch authorization from Sayed.
2. Confirm the approved release identifier and commit.
3. Confirm all required CI checks and staging/UAT results.
4. Confirm no unapproved changes have entered the release.
5. Confirm backup completion and recovery readiness.
6. Announce or begin the agreed content freeze, if applicable.
7. Deploy the approved application release.
8. Apply only the approved database/content migration steps.
9. Apply production configuration securely.
10. Verify the canonical domain and HTTPS.
11. Run the post-deployment smoke tests.
12. Verify enquiry handling and notification behaviour using an authorized test.
13. Check error logs and monitoring.
14. Record the deployment outcome and any incidents.
15. Communicate launch status to the project stakeholders.

If a critical issue occurs, stop further release activity and follow the approved rollback/recovery procedure. Do not improvise destructive database or DNS changes.

## 14. Post-Deployment Smoke Tests

Run and record these checks immediately after deployment:

| ID | Check | Expected result |
|---|---|---|
| PST-01 | Homepage loads over HTTPS | Successful page load with no certificate warning |
| PST-02 | Primary navigation | Links and mobile navigation operate correctly |
| PST-03 | Course catalogue | Listing and course detail pages load |
| PST-04 | Course enquiry | Validation and authorized delivery/storage flow work |
| PST-05 | Career & Updates | Each approved listing and detail route loads |
| PST-06 | Institute announcements | Published announcements display correctly |
| PST-07 | Media | Images and other approved assets load |
| PST-08 | Contact information | Approved contact details are visible and correct |
| PST-09 | CMS login | Authorized users can sign in |
| PST-10 | CMS permissions | Users can perform only their permitted actions |
| PST-11 | REST/API behaviour | Required routes respond as expected, if used |
| PST-12 | SEO/indexing | Production indexing directives are correct |
| PST-13 | Error handling | No critical PHP, application, or server errors are observed |
| PST-14 | Performance | Key pages meet the approved performance expectations |
| PST-15 | Security basics | HTTPS and protected administration behave as expected |

Record the test date, tester, environment, result, evidence, and defects. Do not mark a test passed if it was not actually performed.

## 15. Monitoring and Maintenance

The post-launch operating plan should address:

- Website availability and uptime.
- Server/application error logs.
- Failed CI/CD runs and deployment alerts.
- Backup job status and restore-test schedule.
- WordPress core, theme, and plugin updates.
- Security advisories and vulnerability response.
- SSL certificate validity and renewal.
- Storage, database, and resource usage.
- Enquiry submission and notification failures.
- Broken links and important public routes.
- Search indexing and SEO health.
- Performance and page loading.
- Content freshness, especially job and opportunity deadlines.
- CMS user access review and account removal when no longer needed.

Monitoring tools, alert thresholds, review frequency, and operational ownership remain pending until the hosting and maintenance arrangements are decided.

## 16. Handover Requirements

Before project handover, provide:

- [ ] GitHub repository URL and ownership/access details.
- [ ] Repository structure and branch/release workflow documentation.
- [ ] CI/CD workflow overview and operating instructions.
- [ ] Environment setup instructions.
- [ ] Hosting and infrastructure details, once selected.
- [ ] Secure configuration and secrets-management instructions without disclosing secret values.
- [ ] WordPress administrator and editor access handover through a secure method.
- [ ] Theme and project plugin documentation.
- [ ] Dependency and plugin inventory.
- [ ] Database, content type, taxonomy, and API documentation.
- [ ] Enquiry handling and notification documentation.
- [ ] Test report mapped to Document 11.
- [ ] Deployment and rollback instructions.
- [ ] Backup and restore instructions and latest verification result.
- [ ] Monitoring and maintenance instructions.
- [ ] Known issues, deferred work, and pending decisions.
- [ ] Warranty/support and maintenance responsibility, if agreed.

Credentials must not be placed in this Markdown document or committed to GitHub. Use an approved secure handover method.

## 17. Release Acceptance Criteria

The website may be recommended for production launch only when:

1. The approved Release 1 scope is implemented.
2. The WordPress-only architecture is respected.
3. The code is maintained in the approved GitHub repository.
4. Required CI checks are configured and passing.
5. Staging/UAT has been completed.
6. Document 11 acceptance requirements have been satisfied or exceptions have been explicitly accepted.
7. Critical launch blockers are resolved.
8. Production hosting and environment decisions are approved and recorded.
9. Backup and recovery arrangements are documented and verified to the agreed level.
10. Domain, HTTPS, and production configuration are validated.
11. Post-deployment smoke tests are ready.
12. Operational ownership and handover responsibilities are clear.
13. Sayed has explicitly authorized production deployment.

Passing automated checks alone does not constitute business acceptance or permission to launch.

## 18. Approval

This document was approved by Sayed on 26 November 2026. Approval of this checklist does not select hosting or authorize production deployment.

Approval confirms the deployment and launch checklist, GitHub/CI/CD requirements, release controls, and operational process baseline. It does not automatically approve a hosting provider, server configuration, domain, deployment architecture, CI/CD implementation details, backup policy, or production launch.

| Reviewer | Role | Status | Date |
|---|---|---|---|
| Sayed | Project and delivery lead | Approved | 26 November 2026 |

### Change history

| Version | Date | Description |
|---|---|---|
| 1.0 | 26 November 2026 | Initial Deployment & Launch Checklist prepared from approved Documents 01–12, AGENTS.md, and confirmed GitHub/CI/CD requirements |

---

**End of Document 13 — Deployment & Launch Checklist**
