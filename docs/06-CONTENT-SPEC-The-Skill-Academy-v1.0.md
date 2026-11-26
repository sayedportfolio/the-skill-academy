# Document 06 — Content Specification
## The Skill Academy Website

| Field | Value |
|---|---|
| Document ID | TSA-CONTENT-006 |
| Version | 1.0 |
| Prepared on | 26 November 2026 |
| Status | Approved by Sayed |
| Prepared by | Metubs |
| Project reviewer | Sayed |
| Related documents | 01-BRD v1.0; 02-PRD v1.3; 03-SRS v1.3; 04-SITEMAP v1.3; 05-USER-FLOWS v1.0 |
| Product | The Skill Academy Website |

> **Document status:** This document defines the content requirements, structures, fields, and editorial rules for Release 1. It is a content-planning specification, not final website copy. All business facts, course details, contact information, credentials, claims, dates, and external opportunities must be verified and approved before publication. Unknown information is marked as **To be confirmed** and must not be invented.

---

## 1. Purpose

This document establishes a consistent content framework for The Skill Academy website. It defines:
- What content is required on each public page.
- The recommended content structure and hierarchy.
- The information fields required for courses and Career & Updates content.
- Content metadata, source attribution, dates, and publication states.
- Content governance and editorial quality requirements.
- How the unified CMS should support the agreed content types.

It translates the approved product scope, sitemap, and user flows into content requirements. It does not decide the CMS product, technical architecture, final design, or exact visual layout.

## 2. Content principles

1. **Accuracy first:** Publish only information supplied or verified by an authorized institute representative or a reliable, recorded source.
2. **No fabricated details:** Do not invent course duration, fees, eligibility, syllabus, certification, placement, faculty, facilities, contact details, statistics, testimonials, or affiliations.
3. **Clear and useful:** Use plain, accessible language and descriptive headings.
4. **Consistent structure:** Use reusable content templates for courses and Career & Updates items.
5. **Audience-aware:** Write for prospective learners, students, parents/guardians, job seekers, and other visitors without implying that every course suits every visitor.
6. **Responsible claims:** Do not guarantee employment, placement, income, freelance work, or career outcomes.
7. **Freshness:** Clearly show relevant publication, update, deadline, and verification dates for time-sensitive information.
8. **Source transparency:** External jobs, opportunities, news, and factual updates must identify their source and link to it where available.
9. **Accessible content:** Use meaningful link text, image alternative text, readable headings, and avoid conveying essential information through images alone.
10. **One content system:** Manage courses, Career & Updates items, institute announcements, and supported editable page content through the single unified CMS.

## 3. Release 1 content scope

### 3.1 Included
- Homepage content.
- About the institute.
- Course catalogue and individual course detail pages.
- Career & Updates hub and category listings.
- Individual Career & Updates detail pages.
- Institute announcements.
- Contact information and enquiry content.
- Privacy notice content.
- Footer content, including verified official social profile links.
- Shareable course and content detail pages.
- Unified CMS content for the supported content types.

### 3.2 Conditional or subject to confirmation

The following must not be treated as committed content until Sayed confirms they are included and the institute supplies approved material:
- FAQ page or FAQ sections.
- Testimonials.
- Gallery.
- Additional static pages or landing pages.
- Search and filters within Career & Updates.
- Additional website languages.
- Additional course categories or course records beyond the known course portfolio.

### 3.3 Excluded from Release 1
- Student dashboard, student accounts, and student profile content.
- LMS lessons, online classes, assessments, quizzes, and progress records.
- Student payment and enrolment workflows.
- Job application submission or recruitment management on behalf of employers.
- A job marketplace or employer portal.

---

## 4. Public website content structure

### 4.1 Homepage

**Purpose:** Introduce The Skill Academy and guide visitors towards course discovery, Career & Updates, and contact/enquiry actions.

**Recommended content sections:**

| Section | Content requirement | Status / notes |
|---|---|---|
| Hero | Clear institute introduction, concise value proposition, primary call to action | Final headline and supporting copy to be approved |
| Institute introduction | Short, factual overview of the institute and its learning focus | Institute-supplied copy required |
| Courses overview | Selected courses linking to their detail pages | Course selection and availability to be confirmed |
| Why learn skills | Approved explanation of the value of practical/digital skills | Avoid guaranteed job or income claims |
| Career & Updates preview | Selected recent jobs, opportunities, news, articles, or announcements | Show only published and relevant items |
| Institute announcements | Current official notices, if any | Optional homepage preview |
| Contact call to action | Invite visitors to enquire or contact the institute | Use verified contact details and configured enquiry route |
| Footer | Contact details, navigation links, privacy link, and verified social profiles | All details and profile URLs to be confirmed |

**Content rules:**
- Homepage content should be concise and direct visitors to more detailed pages.
- Featured courses must be active and approved for publication.
- Time-sensitive content must not remain featured after expiry or closure.
- Do not publish unsupported claims such as guaranteed placement, assured salary, or guaranteed employment.

### 4.2 About page

**Purpose:** Explain who the institute is, what it focuses on, and its approved mission, vision, and learning approach.

**Recommended content structure:**
1. Page title and short introduction.
2. Institute overview.
3. Mission.
4. Vision.
5. Learning approach or educational philosophy, if supplied and approved.
6. Relevant call to action linking to Courses or Contact.

**Required source material / confirmation:**
- Official institute name and preferred spelling.
- Verified institute description and history, if it is to be mentioned.
- Approved mission and vision statements.
- Approved photographs and captions, if used.
- Any claims about recognition, affiliation, accreditation, infrastructure, or outcomes must have evidence and explicit approval.

Do not create a founding date, history, credentials, or institutional claims without confirmation.

### 4.3 Courses catalogue page

**Purpose:** Help visitors understand which courses are listed and navigate to an individual course page.

**Recommended content structure:**
1. Page title and brief introduction.
2. Course cards/list.
3. Optional course categories or filters, only if confirmed for Release 1.
4. Enquiry/contact call to action.

**Known course names supplied for planning:**
- CITA
- DITA
- Diploma in AI
- Tally
- Freelancing
- Digital Marketing
- Web Development
- Mobile App Development

These names are a working list, not confirmation that every course is currently open for admission or that the public-facing names are final. Each course's publication status and exact title must be confirmed.

**Course card content:**
- Course title.
- Short approved summary.
- Relevant approved image or illustration, if available.
- Optional category or level, only when confirmed.
- Link to the course detail page.
- Enquiry call to action, if appropriate.

Do not display fees, duration, eligibility, certification, placement claims, or other course facts unless confirmed and approved.

### 4.4 Course detail page

**Purpose:** Give prospective learners enough verified information to understand a course and make an enquiry.

**Recommended content structure:**
1. Course title.
2. Short course overview.
3. What the course covers.
4. Learning outcomes or skills developed.
5. Intended audience / eligibility, where confirmed.
6. Prerequisites, where applicable and confirmed.
7. Duration and schedule, if approved for publication.
8. Delivery mode and location, if confirmed.
9. Certificate information, only if confirmed, including completion requirements where relevant.
10. Enquiry call to action.
11. Related courses, if appropriate.
12. Share actions: WhatsApp, Facebook, LinkedIn, and Copy Link; native device share may be considered if supported and approved.

**Course-specific content fields:**

| Field | Requirement | Notes |
|---|---|---|
| Course title | Required | Exact approved public title |
| Slug / URL | Required | Unique, readable, stable |
| Short summary | Required | Concise and factual |
| Full description | Required for publication | Approved course overview |
| Course category | Optional / to confirm | Use a controlled list if categories are adopted |
| Key topics / modules | Conditional | Publish only after syllabus confirmation |
| Learning outcomes | Conditional | Describe realistic skills, not guaranteed outcomes |
| Intended audience | Conditional | Course-specific; do not assume universal eligibility |
| Eligibility | Conditional | Exact approved criteria |
| Prerequisites | Conditional | State clearly when applicable |
| Duration | Conditional | Confirm exact duration and unit |
| Schedule / batch details | Conditional | Time-sensitive; maintain current information |
| Delivery mode | Conditional | Confirm before publication |
| Location | Conditional | Confirm whether institute-based, online, or otherwise |
| Fees | Not included by default | Do not publish unless separately approved |
| Certificate details | Conditional | Verify issuer, conditions, and completion requirements |
| Course image | Optional | Approved asset with alt text |
| Enquiry CTA | Required | Link to the configured enquiry route |
| Related courses | Optional | Only link to valid published course records |
| SEO title and description | Required for indexable detail pages | Unique and accurate |
| Publication status | Required | Draft, review, published, unpublished, or archived |

**Important:** A certificate must not be described as accredited, government-recognized, or issued by a third party unless this is verified and approved. Course completion certificates, if offered, may be subject to completion requirements; exact terms must be confirmed.

### 4.5 Contact page and enquiry content

**Purpose:** Give visitors a reliable way to contact the institute or submit an enquiry.

**Recommended content structure:**
1. Page title and short invitation.
2. Verified phone number(s).
3. Verified email address(es).
4. Verified messaging/contact link, if used.
5. Full postal address.
6. Map or directions link, if approved.
7. Enquiry form.
8. Brief privacy reassurance linked to the Privacy Notice.

**Enquiry form content:**
- Field labels, instructions, required/optional status, and validation messages must be specified after the final form fields are confirmed.
- A course enquiry should identify the relevant course when the visitor starts from a course detail page, if supported.
- A general enquiry should allow the visitor to describe their request.
- The success message must appear only after the system confirms successful submission.
- The failure message must explain that the enquiry was not submitted and provide a retry or alternative contact route.
- Do not promise a response time unless the institute confirms one.

**To be confirmed:** Exact fields, recipient/destination, notification method, data retention, consent wording, and spam-protection approach.

### 4.6 Privacy notice

**Purpose:** Explain how personal information submitted through the website is collected, used, stored, and handled.

The final notice must be based on the actual implementation and institute-approved practices. It should cover, as applicable:
- Information collected through forms.
- Purpose of collection and use.
- Who can access submitted information.
- Service providers or systems that process it, if applicable.
- Retention and deletion approach.
- Contact route for privacy-related queries.
- Any analytics or cookies used and relevant consent requirements.

Do not publish generic legal wording as though it describes confirmed practices. Obtain appropriate review before publication.

---

## 5. Career & Updates content specification

### 5.1 Module purpose

Career & Updates is a central information module for:
- External job notifications.
- Career opportunities such as internships, apprenticeships, freelance/work opportunities, and related openings.
- Relevant news and updates.
- Articles, tutorials, and career/skill guidance.
- The Skill Academy's own official announcements.

It is an information and publishing module. It is not a job marketplace, recruitment system, or application-processing service.

### 5.2 Categories

| Category | Proposed URL | Content purpose | Typical examples |
|---|---|---|---|
| Latest Jobs | `/career-updates/jobs/` | Share external job notifications and vacancies | Recruitment notices, vacancy updates |
| Career Opportunities | `/career-updates/opportunities/` | Share non-standard and broader career opportunities | Internships, apprenticeships, freelance opportunities |
| News & Updates | `/career-updates/news/` | Share relevant developments and useful information | Technology, education, government schemes, relevant general updates |
| Articles & Guidance | `/career-updates/articles/` | Publish original or properly attributed educational content | Career advice, tutorials, skill-development guidance |
| Institute Announcements | `/career-updates/announcements/` | Publish official institute notices | Admissions, new batches, events, institute updates |

The category labels and URLs follow the approved information architecture baseline. Final copy and URL changes require review.

### 5.3 Career & Updates hub page

**Purpose:** Help visitors discover current and useful content across the five categories.

**Recommended content structure:**
1. Page title and short introduction.
2. Category navigation or category sections.
3. Recent or featured published items.
4. Clear links to each category listing.
5. Optional search/filter controls, only if approved for Release 1.

The hub must not show unpublished, archived, expired, or closed items as active opportunities.

### 5.4 Category listing pages

Each category listing should provide:
- Category title and short description.
- Published content cards or rows.
- Content title.
- Short summary/excerpt.
- Publication date.
- Relevant status or deadline information where applicable.
- Thumbnail image, if available and approved.
- Link to the full detail page.

**Listing behaviour:**
- Only published content eligible for public display should appear.
- Jobs and opportunities that have expired or closed must not be presented as active.
- Sorting, pagination, search, and filters are implementation decisions to be confirmed in later planning.
- If a category has no current items, show a helpful empty state rather than fabricated sample content.

### 5.5 Shared Career & Updates detail-page structure

**Recommended content structure:**
1. Category label.
2. Title.
3. Short summary.
4. Main content/body.
5. Relevant dates and status.
6. Source attribution and source link, when external.
7. Last-verified date, where relevant.
8. Related content, if available.
9. Share actions: WhatsApp, Facebook, LinkedIn, and Copy Link.
10. Relevant call to action, if applicable.

The exact fields shown depend on the content type. Do not display irrelevant or empty metadata labels.

### 5.6 Content-type fields

#### A. Latest Jobs

| Field | Requirement | Notes |
|---|---|---|
| Job title | Required | Use the source's accurate role title |
| Employer / organization | Required when supplied by source | Do not infer |
| Short summary | Required | Factual, concise |
| Full description / notice details | Required for publication | Summarize accurately or reproduce only within permitted use |
| Location | Conditional | State remote/hybrid/on-site only when source confirms |
| Employment type | Conditional | Full-time, part-time, contract, etc., only when stated |
| Eligibility / qualifications | Conditional | Preserve source meaning |
| Application method | Required when available | External link or stated instructions |
| Application deadline | Conditional | Exact date/time and timezone if specified |
| Source name | Required for external item | Publisher, employer, or official authority |
| Source URL | Required where available | Prefer official source |
| Published date | Required | Website publication date |
| Last verified date | Required for active time-sensitive listing | Record date checked |
| Status | Required | Draft, review, published, closed/expired, unpublished, archived |
| Featured image | Optional | Use only with appropriate rights/permission |
| SEO metadata | Required for indexable detail page | Accurate title and description |

**Editorial rules:**
- Prefer the employer's or issuing authority's official notification.
- Clearly distinguish the source's information from the institute's own commentary.
- Never imply that The Skill Academy is the employer or recruiter unless that relationship is explicitly confirmed.
- Never promise selection, interview calls, or employment.
- A deadline must not be guessed. If unavailable, omit it and make that absence clear where necessary.
- Once a deadline passes or the source confirms closure, the item must no longer appear as an active opening.
- The expiry/review automation policy remains to be decided.

#### B. Career Opportunities

This category may include internships, apprenticeships, freelance opportunities, work opportunities, and similar career-related information.

| Field | Requirement | Notes |
|---|---|---|
| Opportunity title | Required | Accurate title |
| Organization / provider | Conditional | Include when supplied |
| Opportunity type | Required | Controlled category, e.g. internship, apprenticeship, freelance |
| Summary | Required | Concise and factual |
| Description | Required for publication | Explain the opportunity accurately |
| Eligibility / requirements | Conditional | Source-confirmed only |
| Location / work mode | Conditional | Source-confirmed only |
| Compensation / stipend | Conditional | Publish only if source states it |
| Application / participation method | Required when available | External link or instructions |
| Deadline | Conditional | Do not infer |
| Source name and URL | Required for external content | Official source preferred |
| Published date | Required | Website publication date |
| Last verified date | Required for active time-sensitive items | Record verification |
| Status | Required | Include closure/expiry handling |
| SEO metadata | Required for indexable detail page | Accurate and unique |

#### C. News & Updates

| Field | Requirement | Notes |
|---|---|---|
| Title | Required | Accurate and descriptive |
| Summary | Required | Brief overview |
| Article body | Required for publication | Original or properly attributed content |
| Topic / tag | Optional | E.g. technology, education, government schemes |
| Source / publisher | Required when externally sourced | Identify source clearly |
| Source URL | Required when available | Link to original or authoritative source |
| Original publication date | Conditional | Do not confuse with website publication date |
| Website publication date | Required | Date published on this website |
| Last updated date | Conditional | When content is materially revised |
| Last verified date | Conditional | Use for time-sensitive facts |
| Featured image | Optional | Rights-cleared and described |
| SEO metadata | Required for indexable detail page | Accurate and unique |
| Status | Required | CMS publication state |

**Editorial rules:**
- Prioritize primary and authoritative sources for government schemes, official notices, and policy information.
- Clearly identify the source and the date of the information.
- Do not present outdated policy, scheme, or news information as current.
- Explain uncertainty or eligibility limitations where relevant.
- Avoid copying full third-party articles. Use original summaries and link to the source.

#### D. Articles & Guidance

| Field | Requirement | Notes |
|---|---|---|
| Article title | Required | Clear and descriptive |
| Summary / excerpt | Required | Explain what the reader will learn |
| Main body | Required | Structured with headings and paragraphs |
| Author / byline | Conditional | Publish only an approved name or organization |
| Topic / category | Required | E.g. career guidance, tutorials, skill development |
| Tags | Optional | Controlled and relevant |
| Featured image | Optional | Approved asset with alt text |
| References / sources | Conditional | Required for factual claims relying on external material |
| Published date | Required | Website publication date |
| Updated date | Conditional | When materially revised |
| Reading time | Optional | May be calculated by the implementation |
| SEO metadata | Required for indexable detail page | Accurate and unique |
| Status | Required | CMS publication state |

**Editorial rules:**
- Provide practical, understandable, and accurate guidance.
- Separate general advice from official eligibility or policy information.
- Keep technical instructions current and review them when tools or processes change.
- Avoid unsupported claims about guaranteed jobs, earnings, or business success.
- Credit and link to sources when external facts or references materially inform the article.

#### E. Institute Announcements

| Field | Requirement | Notes |
|---|---|---|
| Announcement title | Required | Official, specific title |
| Summary | Required | Brief explanation |
| Main notice/body | Required | Approved institute information |
| Announcement type | Required | Admission, new batch, event, general notice, etc. |
| Relevant course / batch | Conditional | Link to a valid course or batch record if supported |
| Start date / event date | Conditional | Exact confirmed date |
| End date | Conditional | If relevant |
| Enquiry/contact instruction | Conditional | Use verified contact route |
| Attachment / notice document | Optional | Approved, accessible file |
| Published date | Required | Website publication date |
| Display-until date | Conditional | Only when the notice has a known end date |
| Status | Required | CMS publication state |
| SEO metadata | Required where indexable | Accurate and unique |

**Editorial rules:**
- Only authorized institute representatives may approve official announcements.
- Verify dates, batch details, admission status, and instructions before publication.
- Remove or clearly mark outdated notices according to the approved expiry policy.
- Do not imply a batch is open for admission unless confirmed.

---

## 6. Unified CMS content model

The CMS must provide one protected administrative system for the agreed content types. The specific CMS product and technical implementation will be decided in Document 09 — Technical Specification.

### 6.1 Content types

| Content type | Managed in unified CMS | Public destination |
|---|---|---|
| Course | Yes | Courses catalogue and course detail |
| Job | Yes | Career & Updates / Latest Jobs |
| Career opportunity | Yes | Career & Updates / Career Opportunities |
| News item | Yes | Career & Updates / News & Updates |
| Article / guidance | Yes | Career & Updates / Articles & Guidance |
| Institute announcement | Yes | Career & Updates / Institute Announcements |
| Supported editable page content | Yes, within approved scope | Home, About, Contact and other agreed editable sections |

### 6.2 Common fields

| Field | Purpose |
|---|---|
| Internal content ID | Unique record identification |
| Content type | Identifies the relevant template and validation rules |
| Title | Public-facing title |
| Slug | Unique URL segment |
| Summary / excerpt | Short description for listings and previews |
| Main body | Full content where applicable |
| Featured image / media | Approved visual asset |
| Image alternative text | Accessibility description |
| Category / tags | Classification and discovery |
| SEO title | Search result title |
| SEO description | Search result summary |
| Author / source attribution | Identifies author or external source where relevant |
| Created date | Record creation timestamp |
| Updated date | Last record update timestamp |
| Published date | Public publication date |
| Content status | Draft/review/published/unpublished/archived or type-specific state |
| Created by / updated by | Editorial accountability, subject to CMS capability |
| Review / verification date | Used where content freshness matters |

The final technical schema may adjust field names and storage types without changing the content requirements.

### 6.3 Content states

The CMS should support the following editorial states, subject to the final permission and workflow configuration:
- **Draft:** Work in progress; not publicly visible.
- **In review:** Submitted for review, if a review workflow is enabled.
- **Published:** Approved and publicly visible.
- **Unpublished:** Removed from public display but retained for future editing.
- **Archived:** Retained for records but not publicly listed.
- **Closed / Expired:** Type-specific state for a job or opportunity that is no longer active.

A closed or expired item is not the same as a deleted record. Preserve the record for editorial history where appropriate.

### 6.4 CMS validation

- Required fields must be validated before publication.
- Slugs must be unique.
- External jobs and opportunities must include source attribution and available source links.
- Active time-sensitive items must have a recorded verification date.
- A job or opportunity must not be published as active when its confirmed deadline has passed or the source says it is closed.
- Course details must not be published with unverified factual claims.
- Images should have suitable alternative text when they convey information.
- SEO title and description should be present for indexable public detail pages.
- The CMS must prevent unauthorized users from performing actions outside their permissions.

### 6.5 Permissions and review workflow

One unified CMS is confirmed. The following remain to be decided before implementation:
- Named CMS users.
- Exact roles and permissions.
- Whether one person may draft and publish, or a separate reviewer is required.
- Who can publish official institute announcements.
- Who verifies external jobs, opportunities, and news.
- Whether a formal approval step is mandatory before publication.

Do not assume that every CMS user has permission to publish.

---

## 7. Content governance and editorial workflow

### 7.1 Recommended workflow

1. **Create:** An authorized content user creates a record in the correct content type.
2. **Research / collect:** The author gathers institute-approved details or reliable source material.
3. **Verify:** Dates, eligibility, claims, links, and factual details are checked.
4. **Edit:** Content is written in the appropriate template and checked for clarity.
5. **Review:** A designated reviewer checks content if a review step is configured.
6. **Publish:** An authorized user publishes the approved content.
7. **Monitor:** Time-sensitive content is checked again according to the agreed review policy.
8. **Update / close / archive:** Content is updated, marked closed/expired, unpublished, or archived when appropriate.

This is a recommended editorial process. Exact roles, review gates, and automation are pending confirmation.

### 7.2 Responsibility matrix — proposed, not yet assigned

| Activity | Proposed responsible party | Confirmation |
|---|---|---|
| Supply official institute information | The Skill Academy representative | Named contact to be confirmed |
| Confirm course details and admission status | The Skill Academy representative | Course-wise confirmation required |
| Prepare and format website content | Authorized content editor / Metubs, as agreed | Responsibility to be confirmed |
| Verify external job and opportunity information | Designated research/content owner | Owner to be confirmed |
| Approve official institute announcements | Authorized institute representative | Name/role to be confirmed |
| Publish or unpublish CMS content | CMS users with assigned permissions | User list and roles to be confirmed |
| Review expired or outdated items | Designated content owner | Review frequency to be confirmed |

### 7.3 External source standards

Preferred sources, depending on content type:
- Employer or recruiting organization's official careers page.
- Government department or official recruitment portal.
- Official educational institution or examination authority.
- Original publisher or primary source for news and policy information.
- First-party organization source for opportunity details.

Avoid relying solely on forwarded messages, unattributed social posts, copied graphics, or unverified third-party claims. If an item cannot be verified adequately, do not publish it as a confirmed active opportunity.

### 7.4 Freshness and expiry

- Record a last-verified date for active jobs and opportunities.
- Review time-sensitive information at an agreed frequency.
- Mark items closed/expired when the deadline passes or the source confirms closure.
- Do not silently change a source's deadline or eligibility criteria.
- Keep the original source link where possible so readers can verify details.
- Decide whether expiry is automatic, manual, or a combination before implementation.
- Define what happens to expired content: hidden from active listings, shown with a closed label, redirected, or archived. This remains an open decision.

---

## 8. Writing, language, and tone

### 8.1 General tone
- Professional, welcoming, clear, and informative.
- Avoid exaggerated promotional language.
- Prefer short paragraphs, descriptive headings, and direct calls to action.
- Explain technical terms when the intended audience may not know them.
- Use consistent naming for courses, categories, and institute references.

### 8.2 Language

The launch language or languages have not yet been confirmed. The content system should not assume a bilingual or multilingual release until this is decided.

Before publication, confirm:
- Primary website language.
- Whether Bengali, English, or both are required.
- Whether separate translations or mixed-language copy are preferred.
- Who will review translations for accuracy and consistency.

### 8.3 Calls to action

Use action labels that accurately describe the next step, such as:
- Explore Courses
- View Course Details
- Enquire About This Course
- Contact the Institute
- Read More
- View Opportunity
- Visit Official Source
- Share This Page

Do not use labels that imply guaranteed admission, employment, or selection.

---

## 9. Images, documents, and media

### 9.1 General requirements
- Use only institute-approved, licensed, or otherwise permitted assets.
- Do not use images that falsely imply institute facilities, faculty, students, partnerships, or outcomes.
- Provide meaningful alternative text for informative images.
- Decorative images should not contain essential information that is unavailable in text.
- Use captions where context or attribution is needed.
- Optimize media for performance while preserving acceptable quality.

### 9.2 Course media

Possible assets include course-related illustrations, approved classroom photographs, or other relevant visuals. The institute must supply or approve the actual assets. Do not assume that every course has a dedicated photograph.

### 9.3 Career & Updates media and attachments
- Use a featured image only when it is relevant and legally usable.
- Attribute third-party images where required.
- Official notices may be attached as documents when supplied and approved.
- Important information in an attached notice must also be summarized in accessible page text.
- Check uploaded documents for readability and ensure links work.

---

## 10. SEO and sharing content

For indexable public pages and content detail pages, provide:
- Unique page title / SEO title.
- Accurate meta description.
- Descriptive URL slug.
- One clear primary page heading.
- Logical heading hierarchy.
- Relevant internal links.
- Descriptive image alternative text.
- Canonical URL handling, to be specified technically.

For shareable course and Career & Updates detail pages:
- Provide a meaningful share title and description.
- Use an appropriate preview image when available.
- Support the agreed share actions: WhatsApp, Facebook, LinkedIn, and Copy Link.
- Native device sharing is optional and subject to technical confirmation.
- Sharing must point to the canonical public page URL.

Do not stuff pages with repetitive keywords or create misleading titles for search visibility.

---

## 11. Content quality checklist

Before publishing any page or content item, confirm:
- [ ] Correct content type and category selected.
- [ ] Title and summary are accurate.
- [ ] All factual claims have been checked.
- [ ] Course facts match the latest institute-approved information.
- [ ] External source and source URL are recorded where applicable.
- [ ] Deadline, event date, and other relevant dates are accurate.
- [ ] Last-verified date is recorded where required.
- [ ] Expired or closed information is not shown as active.
- [ ] No guaranteed job, salary, placement, or income claim is made.
- [ ] Images and attachments are approved and usable.
- [ ] Alternative text and captions are supplied where needed.
- [ ] Links and calls to action work.
- [ ] SEO title and description are appropriate.
- [ ] Content is proofread and uses consistent terminology.
- [ ] The correct authorized person has approved publication.

---

## 12. Open decisions and required inputs

| ID | Decision / input required | Status |
|---|---|---|
| CS-OD-01 | Confirm final public-facing course names and which courses are currently active | To be confirmed |
| CS-OD-02 | Supply verified course descriptions, syllabus/modules, outcomes, eligibility, prerequisites, and other applicable details | To be supplied course-wise |
| CS-OD-03 | Confirm whether course duration, schedule, delivery mode, fees, and certificate information may be published | To be confirmed |
| CS-OD-04 | Supply approved institute overview, mission, vision, and About-page copy | To be supplied / approved |
| CS-OD-05 | Confirm primary website language and whether Bengali, English, or both are required | To be decided |
| CS-OD-06 | Confirm homepage featured courses and any featured announcements/content | To be decided |
| CS-OD-07 | Confirm official phone, email, messaging contact, postal address, and map/directions destination | To be supplied |
| CS-OD-08 | Confirm enquiry form fields, recipient, notification method, data retention, and privacy wording | To be decided |
| CS-OD-09 | Confirm whether FAQ, testimonials, and gallery are included in Release 1 | To be decided |
| CS-OD-10 | Confirm official social media platforms and profile URLs | To be supplied and verified |
| CS-OD-11 | Assign responsibility for researching, writing, verifying, reviewing, and publishing external content | To be assigned |
| CS-OD-12 | Approve source standards and any preferred/allowed sources for jobs, opportunities, and news | To be confirmed |
| CS-OD-13 | Decide review frequency and automatic/manual expiry policy for jobs and opportunities | To be decided |
| CS-OD-14 | Decide whether expired items are hidden, shown as closed, redirected, or archived | To be decided |
| CS-OD-15 | Confirm Career & Updates search/filter requirements for Release 1 | To be decided |
| CS-OD-16 | Confirm CMS users, roles, publishing permissions, and whether a mandatory review workflow is needed | To be decided |
| CS-OD-17 | Confirm approved image library, brand assets, document formats, and media permissions | To be supplied |
| CS-OD-18 | Confirm whether author names/bylines should be displayed for articles | To be decided |
| CS-OD-19 | Confirm privacy notice content and applicable legal review | To be supplied / reviewed |

---

## 13. Traceability to approved project documents

| Source document | Content Specification coverage |
|---|---|
| BRD v1.0 | Institute website purpose, audience, business information, and project boundaries |
| PRD v1.3 | Public pages, course discovery, enquiry, Career & Updates, social links/sharing, and unified CMS |
| SRS v1.3 | Content validation, publication controls, source attribution, freshness, CMS protection, and functional behaviour |
| Sitemap v1.3 | Page hierarchy, category pages, course details, Career & Updates, announcements, footer |
| User Flows v1.0 | Visitor discovery, course enquiry, content discovery, sharing, and CMS content management |

---

## 14. Approval

Approval of this document confirms the content structure, content types, field requirements, and editorial baseline for further planning. It does not mean that missing business information has been supplied or that every optional feature has been approved.

| Reviewer | Role | Status | Date |
|---|---|---|---|
| Sayed / Metubs | Project and delivery lead | Approved | 26 November 2026 |
| The Skill Academy representative | Business/client validation, if required | Pending | — |

### Change history

| Version | Date | Description |
|---|---|---|
| 1.0 | 26 November 2026 | Initial Content Specification based on approved BRD v1.0, PRD v1.3, SRS v1.3, Sitemap v1.3, and User Flows v1.0 |

---

**End of Document 06 — Content Specification**
