# Document 05 — User Flows
## The Skill Academy Website

| Field | Value |
|---|---|
| Document ID | 05 |
| Version | 1.0 |
| Date | 24 November 2026 |
| Status | Approved by Sayed |
| Prepared by | Metubs |
| Approval | Approved by Sayed on 26 November 2026 |

---

## 1. Purpose and scope

This document defines the main journeys through The Skill Academy website and its unified CMS. It is based on the approved BRD v1.0, PRD v1.3, SRS v1.3, and Sitemap v1.3.

Release 1 is an institute website with course information, enquiries, Career & Updates content, institute announcements, and one unified CMS. It is not an LMS. Student accounts, dashboards, online classes, tests, progress tracking, and student payments remain out of scope.

## 2. Actors

- **Visitor:** Anyone browsing the public website.
- **Prospective learner:** A visitor exploring courses or considering joining.
- **Parent/guardian:** A visitor evaluating the institute or a course.
- **Content reader/job seeker:** A visitor reading career, job, news, or guidance content.
- **Authorized CMS user:** An institute-approved user who manages website content.

## 3. Public website flows

### UF-01 — Discover the institute

**Actor:** Visitor, prospective learner, parent/guardian

1. Visitor opens the homepage.
2. Website presents the institute introduction, approved value proposition, featured courses, and relevant calls to action.
3. Visitor chooses to explore courses, learn about the institute, view Career & Updates, or contact the institute.
4. Website opens the selected page or contact action.

**Alternative:** Visitor uses the main navigation or a confirmed social/contact link in the footer.

**End state:** Visitor reaches a relevant information page or enquiry/contact action.

### UF-02 — Browse the course catalogue

**Actor:** Prospective learner, parent/guardian

1. Visitor selects **Courses**.
2. Website displays the course catalogue and available summaries.
3. Visitor scans the courses.
4. Visitor selects a course.
5. Website opens its detail page.

**Alternative:** Visitor returns to the catalogue to select another course. Search or filters may be used if included in the approved implementation scope.

**End state:** Visitor views a course detail page or returns to the catalogue.

### UF-03 — View course details and submit an enquiry

**Actor:** Prospective learner, parent/guardian

1. Visitor opens a course detail page.
2. Website displays the approved course information available for publication.
3. Visitor selects the course enquiry call to action.
4. Website opens the enquiry form, preselecting the relevant course where supported.
5. Visitor enters the required contact and enquiry details.
6. Visitor submits the form.
7. Website validates the fields.
8. If valid, the website confirms successful submission and routes the enquiry to the configured destination.

**Alternative:** Visitor uses a confirmed direct contact method instead of the form, or shares the course page.

**Error states:** Missing/invalid fields receive clear guidance. Failed submissions show a retry message and must not display a false success confirmation.

**End state:** Enquiry is submitted or the visitor receives a clear alternative contact path.

### UF-04 — Submit a general enquiry

**Actor:** Visitor, prospective learner, parent/guardian

1. Visitor selects Contact or a general enquiry call to action.
2. Website opens the contact page/form.
3. Visitor enters required details and a message.
4. Visitor submits the form.
5. Website validates the fields and confirms successful submission.
6. Enquiry is delivered to the configured destination.

**Alternative:** Visitor uses a confirmed phone, WhatsApp, email, or map link.

**Error states:** Invalid fields are identified; failed submission displays a retry path.

**End state:** General enquiry submitted or visitor uses an alternative contact method.

### UF-05 — Find a job notification

**Actor:** Content reader/job seeker

1. Visitor opens **Career & Updates**.
2. Visitor selects **Latest Jobs**.
3. Website displays job listings and available summaries.
4. Visitor optionally searches or filters, if those controls are implemented.
5. Visitor opens a job detail page.
6. Visitor reviews organisation, role, location, eligibility, deadline, source, and other verified details where available.
7. Visitor checks the last-verified date where provided.
8. Visitor follows the application link, if provided and verified.

**Alternative:** Visitor returns to the listing, opens another job, visits the original source, or shares the job page.

**Expired item:** Clearly identify expired/closed opportunities. Do not present them as active. Retain the source link for reference where appropriate.

**End state:** Visitor understands the opportunity and can follow the available verified link.

### UF-06 — Explore career opportunities

**Actor:** Content reader/job seeker

1. Visitor opens Career & Updates.
2. Visitor selects **Career Opportunities**.
3. Website displays opportunities such as internships, apprenticeships, freelancing, and other career-related items.
4. Visitor opens an opportunity.
5. Website displays requirements, provider, location/remote status, deadline, source, and relevant links where known.
6. Visitor follows the information or application link if available.

**Alternative:** Visitor returns to the listing, explores another item, uses available filters, or shares the page.

**End state:** Visitor understands the opportunity and its next step.

### UF-07 — Read news and updates

**Actor:** Content reader

1. Visitor opens Career & Updates.
2. Visitor selects **News & Updates**.
3. Website displays news/update summaries and available metadata.
4. Visitor opens an item.
5. Website displays the content, source attribution, and original publication date where available.
6. Visitor follows the source link where provided.

**Alternative:** Visitor returns to the listing or shares the item.

**End state:** Visitor reads the update and can access its source where available.

### UF-08 — Read articles and guidance

**Actor:** Content reader, learner, parent/guardian

1. Visitor opens Career & Updates.
2. Visitor selects **Articles & Guidance**.
3. Website displays article summaries.
4. Visitor opens an article.
5. Website displays the full article.
6. Visitor optionally follows related content or shares the article.

**End state:** Visitor reads the article and may continue to related website content.

### UF-09 — View institute announcements

**Actor:** Visitor, learner, parent/guardian

1. Visitor opens Career & Updates.
2. Visitor selects **Institute Announcements**.
3. Website displays official announcements, such as admission notices, new batches, events, and institute updates.
4. Visitor opens an announcement.
5. Website displays the details and relevant dates/instructions.
6. Visitor follows any relevant contact or enquiry action.

**Alternative:** Visitor opens a featured announcement from the homepage or shares the announcement page.

**End state:** Visitor understands the official update and can take the stated next step.

### UF-10 — Share a course or content page

**Actor:** Visitor

1. Visitor opens a share-enabled detail page (course, job, opportunity, news, article, or announcement).
2. Visitor selects a sharing action.
3. Website offers the supported options: WhatsApp, Facebook, LinkedIn, and Copy Link.
4. Social sharing opens the selected destination with the canonical page URL.
5. Copy Link copies the canonical URL and displays success/failure feedback.

**Alternative:** Native device sharing may be offered as a fallback if confirmed and supported. If a platform cannot open, the visitor can use Copy Link.

**End state:** The page is shared/copied, or the visitor receives clear failure feedback.

### UF-11 — Follow official social profiles

**Actor:** Visitor

1. Visitor reaches the footer.
2. Website displays only confirmed official social profile links.
3. Visitor selects a platform.
4. Website opens the official profile.

**Alternative/error:** Do not display links for unconfirmed accounts. Invalid or unavailable links must be corrected or removed.

**End state:** Visitor reaches a confirmed official social profile.

## 4. Unified CMS flows

The CMS is one administrative system for courses, Career & Updates items, institute announcements, and supported editable website content. The CMS product, authentication approach, exact roles, and permission matrix will be finalized in the Technical Specification.

### UF-12 — Authorized CMS user signs in

**Actor:** Authorized CMS user

1. User opens the protected CMS sign-in destination.
2. System displays the sign-in interface.
3. User enters credentials.
4. System authenticates the user and checks authorization.
5. Authorized user reaches the CMS dashboard.

**Error states:** Invalid credentials, unauthorized access, or expired sessions are handled with safe messages and access is denied where appropriate. Account recovery follows the selected CMS/security process.

**End state:** Authorized dashboard access or safe denial.

### UF-13 — Create and publish a content item

**Actor:** Authorized CMS user with relevant permissions

1. User signs in and opens the dashboard.
2. User selects a content type: course, job, career opportunity, news, article, or institute announcement.
3. CMS displays the relevant type-specific fields.
4. User enters content and metadata.
5. For external content, user enters source details and relevant dates where available.
6. For time-sensitive jobs/opportunities, user enters deadline and last-verified date where applicable.
7. User saves a draft or submits for review according to the configured workflow.
8. An authorized publisher reviews the item where review is required.
9. Publisher publishes the item.
10. CMS confirms publication and the public website displays it in the relevant listing/detail page.

**Alternative:** Save as draft, edit later, cancel, or preview if preview is supported.

**Error states:** Missing/invalid fields are identified. Users without publishing permission cannot publish. Failed saves/publications show an error and preserve draft content where technically possible.

**End state:** Content is saved as a draft, submitted for review, or published.

### UF-14 — Update, unpublish, expire, or archive content

**Actor:** Authorized CMS user with relevant permissions

1. User signs in and opens the relevant content list.
2. User finds and opens an item.
3. User edits its content or metadata.
4. User saves the update or submits it for review.
5. Authorized publisher approves and publishes the update where review is required.
6. CMS updates the public page/listing.

**Alternative actions:**
- Unpublish content that should no longer be public.
- Archive content that should be retained but removed from active public listings.
- Mark jobs/opportunities as expired or closed when no longer available.
- Correct source information or update the last-verified date.

**End state:** Content is updated, unpublished, archived, or clearly marked expired/closed.

### UF-15 — Manage courses and institute announcements in the same CMS

**Actor:** Authorized CMS user

1. User signs in to the unified CMS.
2. User selects Courses or Institute Announcements.
3. CMS displays the relevant content list and type-specific fields.
4. User creates or edits an item.
5. User saves a draft or publishes according to permission and workflow.
6. The public website reflects the published content in the relevant location.

**End state:** Courses and announcements are managed through the same CMS used for Career & Updates.

## 5. Shared behaviour and rules

1. Public pages and forms must work on mobile, tablet, and desktop.
2. Visitors must be able to navigate back to relevant parent listings.
3. Draft, unpublished, and archived content must not appear as active public content.
4. External job, opportunity, and news content should show source attribution and a source link where available.
5. Publication, deadline, updated, and last-verified dates must be clearly labelled and shown only when relevant and known.
6. Expired/closed opportunities must not be represented as active.
7. Share actions must use the canonical URL of the current detail page.
8. Forms must provide clear validation, success, and failure feedback.
9. Interactive controls must have meaningful labels, keyboard access, and visible focus states.
10. CMS functions require authentication and authorization.
11. The website must not fabricate course details, job details, salary, dates, sources, or institute announcements.
12. Job and opportunity listings are informational and must not imply guaranteed placement or employment by The Skill Academy.

## 6. Items requiring confirmation

| ID | Item | Notes |
|---|---|---|
| UF-OD-01 | Enquiry form fields and required/optional status | Confirm before Content Specification/UI design finalization |
| UF-OD-02 | Enquiry recipient and notification method | Confirm institute email/phone or selected destination |
| UF-OD-03 | Official contact details and map destination | Publish only verified details |
| UF-OD-04 | Official social platforms and profile URLs | Display only confirmed official accounts |
| UF-OD-05 | Whether content requires review before publishing | Define CMS workflow |
| UF-OD-06 | Named CMS users and permission levels | Confirm who can draft, review, publish, administer |
| UF-OD-07 | Job/opportunity expiry policy | Confirm automatic, manual, or combined approach |
| UF-OD-08 | Content sourcing and editorial responsibility | Confirm who sources, verifies, writes, and updates content |
| UF-OD-09 | Search/filter scope for Career & Updates | Confirm required search and filters |
| UF-OD-10 | Native device sharing fallback | Confirm during technical/UI planning |

## 7. Traceability

| User flow | Related approved scope |
|---|---|
| UF-01 | Homepage and institute information |
| UF-02, UF-03 | Course catalogue, course details, course enquiry |
| UF-04 | Contact and general enquiry |
| UF-05 | Latest Jobs |
| UF-06 | Career Opportunities |
| UF-07 | News & Updates |
| UF-08 | Articles & Guidance |
| UF-09 | Institute Announcements |
| UF-10 | Social sharing |
| UF-11 | Official social profile links |
| UF-12 to UF-15 | Unified CMS and content administration |

## 8. Out of scope for Release 1

- Student registration/login and dashboards.
- Online classes or live lesson access.
- Online tests, quizzes, or assessments.
- Course progress tracking.
- Student fee/payment processing.
- LMS enrolment and learning workflows.
- Job application submission or recruitment management on behalf of employers.

## 9. Change history

| Version | Date | Description |
|---|---|---|
| 1.0 | 24 November 2026 | Initial User Flows based on approved BRD v1.0, PRD v1.3, SRS v1.3, and Sitemap v1.3 |

## 10. Review and approval

| Role | Name | Status | Date |
|---|---|---|---|
| Prepared by | Metubs | Prepared | 24 November 2026 |
| Project reviewer | Sayed | Approved | 26 November 2026 |
| Client validation | The Skill Academy | Pending, if required | — |

---

**End of Document 05 — User Flows**
