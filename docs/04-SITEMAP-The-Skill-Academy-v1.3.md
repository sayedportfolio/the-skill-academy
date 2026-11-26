# Website Sitemap
## The Skill Academy Website

| Document detail | Value |
|---|---|
| Document ID | TSA-SITEMAP-004 |
| Version | 1.3 |
| Prepared on | 24 November 2026 |
| Status | Draft for review |
| Related documents | 01-BRD; 02-PRD; 03-SRS |
| Product | The Skill Academy Website |

> **Document status:** This sitemap translates the current PRD and SRS baselines into a proposed Release 1 page hierarchy and navigation structure. Version 1.0 was pending review; amendments in versions 1.1, 1.2, and 1.3 are pending Sayed's review. Page labels, URLs, and section groupings are proposed. Unconfirmed content must not be invented.

---

## 1. Purpose

This document defines the information architecture for The Skill Academy's first website release, including:
- Page hierarchy and relationships.
- Primary and footer navigation.
- Proposed URL structure.
- Main sections for each page.
- Course catalogue and course-detail structure.
- Key visitor routes through the site.

This is a public institute website, not a student learning platform. Student login, dashboards, online classes, assessments, and other LMS pages are excluded from Release 1.

## 2. Sitemap principles

1. Visitors should be able to reach the course catalogue and contact options easily.
2. The navigation should remain simple and understandable on mobile.
3. Each course should have a consistent detail-page structure.
4. Page names and URLs should be descriptive and search-friendly.
5. Only pages with approved content should be published.
6. The information architecture should allow future expansion without adding unused LMS pages now.

## 3. Proposed sitemap hierarchy

<CodeBlock language="text" editable>
The Skill Academy Website
│
├── Home                         /
│
├── About                        /about/
│
├── Courses                      /courses/
│   ├── CITA                      /courses/cita/
│   ├── DITA                      /courses/dita/
│   ├── Diploma in AI             /courses/diploma-in-ai/
│   ├── Tally                     /courses/tally/
│   ├── Freelancing               /courses/freelancing/
│   ├── Digital Marketing         /courses/digital-marketing/
│   ├── Web Development           /courses/web-development/
│   └── Mobile App Development    /courses/mobile-app-development/
│
├── Career & Updates             /career-updates/
│   ├── Latest Jobs               /career-updates/jobs/
│   ├── Career Opportunities      /career-updates/opportunities/
│   ├── News & Updates             /career-updates/news/
│   ├── Articles & Guidance        /career-updates/articles/
│   ├── Institute Announcements   /career-updates/announcements/
│   └── Individual content        /career-updates/{category}/{slug}/
│
├── Contact                      /contact/
│
├── Privacy Policy               /privacy-policy/
│
├── Admin / CMS                  (protected; not part of public navigation)
│   ├── Sign in                   (protected)
│   ├── Content dashboard         (authorized users only)
│   ├── Manage courses            (authorized users only)
│   ├── Manage Career & Updates   (authorized users only)
│   ├── Manage announcements      (authorized users only)
│   └── Manage editable pages     (authorized users only)
│
└── 404 Not Found                (system page)
</CodeBlock>

**CMS note:** The protected Admin / CMS area is an operational interface for authorized institute users and administrators. It is not part of the public website navigation and must not be indexed as public content. All supported content types are managed through one unified CMS; the final admin routes and screens will be defined during technical and UI/UX planning.

**Important:** The course URLs above are proposed examples based on the course names currently known. A course page should only be published after the institute confirms that the course is currently offered and approves its public details. The final URL slug may be adjusted if the official course name differs.

## 4. Navigation structure

### 4.1 Primary navigation

Proposed desktop navigation:

| Order | Label | Destination |
|---:|---|---|
| 1 | Home | `/` |
| 2 | About | `/about/` |
| 3 | Courses | `/courses/` |
| 4 | Career & Updates | `/career-updates/` (with category submenu) |
| 5 | Contact | `/contact/` |
| CTA | Enquire Now | Enquiry form or approved enquiry destination |

The primary navigation should remain concise. The Enquire Now action should be visually distinguishable without competing with the main navigation.

### 4.2 Mobile navigation

The mobile navigation should provide the same core destinations:
- Home
- About
- Courses
- Contact
- Enquire Now

The menu may use a collapsible navigation pattern. The enquiry action should remain easy to find.

### 4.3 Footer navigation

Proposed footer groups:

**Explore**
- Home
- About
- Courses
- Career & Updates
- Latest Jobs
- Institute Announcements

**Get in touch**
- Contact
- Verified phone link, if supplied
- Verified WhatsApp/messaging link, if supplied
- Verified email link, if supplied
- Verified address or directions link, if supplied

**Legal**
- Privacy Policy

**Follow / Social**
- Official Facebook profile, if supplied and verified
- Official Instagram profile, if supplied and verified
- Official YouTube channel, if supplied and verified
- Official LinkedIn profile/page, if supplied and verified
- Other official platforms confirmed by the institute

Do not display empty contact links or placeholder details.

## 5. Page-level structure

The sections below describe the proposed content architecture, not final copy or visual design. The detailed content requirements will be documented in `06-CONTENT-SPEC.md`.

### 5.1 Home — `/`

**Purpose:** Introduce the institute, communicate its approved value proposition, and guide visitors toward courses or enquiries.

Proposed section order:

1. **Header and primary navigation**
   - Approved logo/brand identity.
   - Main navigation.
   - Enquire Now action.

2. **Hero**
   - Clear institute introduction.
   - Approved headline and supporting statement.
   - Primary action: Explore Courses.
   - Secondary action: Enquire Now or Contact.

3. **Institute introduction**
   - Short approved overview.
   - Link to About page.

4. **Course highlights**
   - Selected courses from the approved catalogue.
   - Link to all courses.
   - Do not imply that a course is open for admission unless confirmed.

5. **Career & Updates preview**
   - A small selection of recent job notifications, career opportunities, relevant news/information, or official institute announcements.
   - Clear link to the Career & Updates hub.
   - Show publication dates and category labels; do not present expired opportunities as current.

6. **Why choose the institute**
   - Only verified differentiators supplied and approved by the institute.
   - Omit this section or use a different approved content block if no verified points are available.

7. **Learning and career message**
   - Approved mission/vision or skills-focused message.
   - Employment-related wording must not imply guaranteed jobs or placement.

8. **Enquiry call to action**
   - Short invitation to ask about courses/admission.
   - Link to the enquiry mechanism.

9. **Contact preview**
   - Approved contact details or a link to Contact.

10. **Footer**
   - Navigation, verified contact channels, and Privacy Policy.

### 5.2 About — `/about/`

**Purpose:** Build understanding and trust through accurate institute information.

Proposed sections:
1. Page introduction.
2. Institute overview.
3. Mission.
4. Vision.
5. Teaching or learning approach, if supplied and approved.
6. Other verified institute information, if available.
7. Enquiry/contact call to action.
8. Footer.

Do not add unverified history, faculty biographies, infrastructure, awards, affiliations, or success statistics.

### 5.3 Courses — `/courses/`

**Purpose:** Let visitors browse the courses approved for public display.

Proposed sections:
1. Page title and short introduction.
2. Course catalogue.
3. Course cards, each containing only approved information:
   - Course name.
   - Short description, if approved.
   - Relevant image or graphic, if available and approved.
   - View Details action.
4. General enquiry call to action.
5. Footer.

**Catalogue behaviour:**
- Each published course links to its corresponding detail page.
- Course cards should use a consistent structure.
- Do not display fabricated fees, durations, ratings, badges, certification claims, or placement claims.
- If no courses are approved for publication, show an approved fallback state rather than empty or broken cards.

### 5.4 Course detail template — `/courses/{course-slug}/`

**Purpose:** Give a visitor enough approved information to understand a specific course and enquire about it.

Proposed reusable section order:

1. Breadcrumbs: Home → Courses → Course Name.
2. Course title and short introduction.
3. Course overview.
4. What the learner may learn / topics, if confirmed.
5. Intended audience or eligibility, if confirmed.
6. Duration, if confirmed.
7. Delivery mode, if confirmed.
8. Fees, if confirmed and approved for publication.
9. Certification information, if confirmed.
10. Admission availability or next-step information, if confirmed.
11. Course-specific enquiry call to action.
12. Share this course:
    - WhatsApp
    - Facebook
    - LinkedIn
    - Copy Link
13. Related courses, if useful and approved.
14. Footer, including official social media profile links.

**Template rules:**
- Optional fields must be omitted when unknown.
- Do not show empty labels such as “Duration: TBD” on the public website unless the client explicitly wants that.
- The enquiry action should preserve the course context where the enquiry implementation supports it.
- The template should be reusable for every approved course.

### 5.5 Career & Updates — `/career-updates/`

**Purpose:** Provide a central destination for current career information, useful news and educational information, and official institute announcements.

Proposed sections:
1. Page title and short introduction explaining the scope of the hub.
2. Category navigation/cards:
   - Latest Jobs — `/career-updates/jobs/`
   - Career Opportunities — `/career-updates/opportunities/`
   - News & Updates — `/career-updates/news/`
   - Articles & Guidance — `/career-updates/articles/`
   - Institute Announcements — `/career-updates/announcements/`
3. Recent or featured published items, with category and publication date.
4. Link to browse each category.
5. Footer.

**Category listing pages**

Each category has a listing page with:
- Category title and short introduction.
- Published items in that category.
- Item title, short summary, publication date, and relevant category label.
- Pagination or load-more behaviour if the volume requires it.
- Clear empty state when no current items are available.

**Individual content detail template — `/career-updates/{category}/{slug}/`**

Common sections:
1. Breadcrumbs: Home → Career & Updates → Category → Item.
2. Content title and category.
3. Publication date, last-updated date, and last-verified date for time-sensitive external information where applicable.
4. Main content.
5. Featured image, if approved.
6. Source attribution and source link for externally sourced information, where available.
7. Relevant item-specific details and external application/information link, when verified.
8. Related items, if useful and approved.
9. Share actions: WhatsApp, Facebook, LinkedIn, Copy Link.
10. Footer with official social profile links.

**Content-specific guidance**

- **Latest Jobs:** Employer/organisation, role, location, eligibility/requirements, salary only if verified, application deadline, source, application link, and last-verified date where confirmed.
- **Career Opportunities:** Internship/apprenticeship/freelance or other opportunity type, provider, location/remote status, requirements, deadline, source, relevant link, and last-verified date where confirmed.
- **News & Updates:** Publisher/source, original publication date where available, concise summary, and link to the original source.
- **Articles & Guidance:** Educational articles, career guidance, tutorials, and skill-development information.
- **Institute Announcements:** Official admission notices, new batches, events, and other institute updates.

Do not invent details, imply that The Skill Academy is the employer/provider when it is not, or present expired opportunities as current. Time-sensitive items must be reviewed and clearly marked expired/archived or withdrawn according to the approved editorial process. Where applicable, show when an external job or opportunity was last verified.

### 5.6 Protected Admin / CMS area — not publicly navigable

**Purpose:** Allow authorized users to manage the institute's public website content through one unified administrative system.

Proposed functional areas (exact screens and routes depend on the selected CMS):
1. Sign-in and authenticated access.
2. Content dashboard.
3. Manage courses.
4. Manage Career & Updates items across the supported categories.
5. Manage official institute announcements.
6. Manage approved editable page content and shared content elements.
7. Draft, review where configured, publish, update, unpublish, and archive actions.
8. User and permission management, if supported by the selected CMS and required by the approved role model.

This area is protected and excluded from public menus, public sitemap indexing, and visitor-facing page discovery. One CMS shall manage all listed content types; separate CMS systems are not intended for Release 1.

### 5.7 Contact — `/contact/`

**Purpose:** Provide reliable ways to contact or locate the institute.

Proposed sections:
1. Page title and short invitation.
2. Phone contact, if verified.
3. WhatsApp or other messaging contact, if verified.
4. Email, if verified.
5. Full address, if verified.
6. Map or directions link, after location verification.
7. General enquiry action or form, depending on the approved enquiry design.
8. Footer.

Do not publish placeholder phone numbers, email addresses, addresses, or map locations.

### 5.8 Privacy Policy — `/privacy-policy/`

**Purpose:** Explain how information submitted through the website is handled.

The page must be based on the client's approved privacy wording and actual implementation. It should address, as applicable:
- What information the enquiry form collects.
- Why the information is collected.
- Who receives or can access it.
- Whether any service providers process it.
- How long it is retained.
- How a person can contact the institute about their information.
- Relevant analytics/cookie disclosures, if applicable.

This document is not a substitute for legal review. The final policy must match the actual data flow and applicable requirements.

### 5.9 404 Not Found — system page

**Purpose:** Help visitors recover from an invalid or unavailable URL.

Proposed content:
- Clear “Page not found” message.
- Link to Home.
- Link to Courses.
- Contact or enquiry route.

The 404 page is a system state and does not need to appear in the primary navigation.

## 6. Social media and sharing placement

### 6.1 Official social media profiles

Official social media profile links shall appear in the global footer. The initial platform list may include Facebook, Instagram, YouTube, and LinkedIn, but the final set depends on the institute supplying and verifying its official profile URLs.

### 6.2 Share actions

Share actions shall appear on individual course detail pages and individual Career & Updates detail pages. Proposed actions:
- WhatsApp
- Facebook
- LinkedIn
- Copy Link

Share actions are distinct from official social profile links. They allow visitors to share a page through their own account or device. The Career & Updates detail template reuses this sharing pattern.

## 7. Enquiry entry points

The enquiry action should be available from relevant locations without creating a large number of separate enquiry pages.

| Entry point | Context passed, where supported |
|---|---|
| Header Enquire Now | General enquiry |
| Home page CTA | General enquiry |
| Course catalogue CTA | General or course-selection enquiry |
| Course detail CTA | The relevant course |
| Contact page | General enquiry |

The final form placement and behaviour will be detailed in the User Flows and Content Specification. The form fields and delivery destination remain subject to the open decisions in the SRS.

## 8. Proposed URL conventions

| Page type | Proposed pattern | Example |
|---|---|---|
| Home | `/` | `/` |
| Standard page | `/{page-name}/` | `/about/` |
| Course listing | `/courses/` | `/courses/` |
| Course detail | `/courses/{course-slug}/` | `/courses/web-development/` |
| Career & Updates hub | `/career-updates/` | `/career-updates/` |
| Career & Updates category | `/career-updates/{category}/` | `/career-updates/jobs/` |
| Career & Updates detail | `/career-updates/{category}/{slug}/` | `/career-updates/jobs/data-entry-operator/` |
| Legal page | `/{legal-page}/` | `/privacy-policy/` |

URL rules:
- Use lowercase letters.
- Separate words with hyphens.
- Keep URLs concise and descriptive.
- Avoid unnecessary dates or query parameters in canonical page URLs.
- Keep course slugs stable after publication; if a published slug must change, configure an appropriate redirect.
- Final slugs must reflect approved public course names.

## 9. Page relationship and internal linking

- Home links to About, Courses, and Contact.
- About links to Courses and Contact where appropriate.
- Courses links to each published course detail page.
- Each course detail page links back to Courses and offers a course-specific enquiry route.
- Career & Updates links to each published category listing.
- Each category listing links to its published item detail pages.
- Each Career & Updates detail page links back to its category and the Career & Updates hub.
- Contact provides verified direct-contact options.
- Footer links to the main public pages and Privacy Policy.
- Breadcrumbs should be used on course detail pages.

Internal links should use meaningful labels rather than generic text wherever practical.

## 10. Search and filtering

A dedicated course search or filter interface is **not required by the approved Release 1 baseline**. The initial course catalogue may use a straightforward list or grid.

If the number of courses or client needs later justify search/filter controls, treat them as a proposed enhancement and confirm the requirement before adding them.

## 11. Future expansion — not part of Release 1

The page hierarchy may later be extended with a separate learning-platform area, for example:
- Student sign-in.
- Student dashboard.
- Enrolled courses.
- Lesson and class areas.
- Assessments.
- Learning progress.
- Certificates.

These are illustrative future possibilities only. They are not approved Release 1 pages, and no public navigation links or non-functional placeholders should be created for them now. A future phase will require its own product requirements, access rules, user flows, and technical design.

## 12. Open decisions

| ID | Decision | Status |
|---|---|---|
| SM-OD-01 | Confirm which known courses are currently offered and approved for publication | To be confirmed |
| SM-OD-02 | Confirm official public-facing course names and URL slugs | To be confirmed |
| SM-OD-03 | Confirm whether FAQ is required in Release 1 | To be confirmed |
| SM-OD-04 | Confirm whether testimonials and gallery are required in Release 1 | To be confirmed |
| SM-OD-05 | Confirm launch language(s): English, Bengali, or both | To be confirmed |
| SM-OD-06 | Confirm final contact information and whether a map/directions link is needed | To be confirmed |
| SM-OD-07 | Confirm where the enquiry form will appear and its final field set | To be confirmed |
| SM-OD-08 | Confirm final privacy-policy content | To be confirmed |
| SM-OD-09 | Confirm who supplies, verifies, approves, and publishes external jobs/opportunities/news | To be confirmed |
| SM-OD-10 | Confirm accepted source types and source-attribution requirements | To be confirmed |
| SM-OD-11 | Confirm review frequency and expiry/archive rules for time-sensitive content | To be confirmed |
| SM-OD-12 | Confirm named CMS users, account ownership, and publishing permissions | Unified CMS confirmed; users and permissions to be confirmed |
| SM-OD-13 | Confirm whether search and filters are needed at launch | To be decided |

## 13. Approval

This sitemap is a proposed information architecture for review. Approval confirms the page hierarchy and navigation baseline. It does not approve unverified page content or unresolved optional features.

| Reviewer | Role | Status | Date |
|---|---|---|---|
| Sayed / Metubs | Project and delivery lead | Pending review | — |
| The Skill Academy representative | Client/business approver | Pending validation, if required | — |

### Change history

| Version | Date | Description |
|---|---|---|
| 1.0 | 24 November 2026 | Initial sitemap draft based on the approved BRD, PRD, and SRS |
| 1.1 | 24 November 2026 | Added official social media profile links to the footer and share actions to course detail pages |
| 1.2 | 24 November 2026 | Added Career & Updates hub, category listings, content detail template, and institute announcements |
| 1.3 | 24 November 2026 | Added the protected unified CMS/admin area for managing courses, Career & Updates content, institute announcements, and supported editable page content |

---

**End of Document**
