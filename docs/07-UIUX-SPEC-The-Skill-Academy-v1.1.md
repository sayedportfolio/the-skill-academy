# Document 07 — UI/UX Specification
## The Skill Academy Website

| Field | Value |
|---|---|
| Document ID | TSA-UIUX-007 |
| Version | 1.1 |
| Prepared on | 26 November 2026 |
| Status | Draft for review — updated with Sayed's design direction |
| Prepared by | Metubs |
| Project reviewer | Sayed |
| Related documents | 01-BRD v1.0; 02-PRD v1.3; 03-SRS v1.3; 04-SITEMAP v1.3; 05-USER-FLOWS v1.0; 06-CONTENT-SPEC v1.0 |
| Product | The Skill Academy Website |

> **Document status:** This document defines the user experience, interface structure, interaction behaviour, responsive expectations, and accessibility baseline for Release 1. It is not a final visual design or design system. The brand colour palette specified in this revision is the required palette baseline. Typography, detailed component styling, graphic language, imagery, and final screen layouts will be formalized in Document 08 — Design System and subsequent design work. Unconfirmed business information must remain clearly marked as pending and must not be fabricated.

---

## 1. Purpose

The purpose of this document is to define how visitors and authorized CMS users should experience The Skill Academy website.

It establishes:
- UX goals and design principles.
- Global navigation and page-level layout requirements.
- Page templates and key interface sections.
- Interaction patterns for course discovery, enquiries, Career & Updates, and sharing.
- Responsive behaviour across desktop, tablet, and mobile.
- Accessibility and usability requirements.
- UI states, feedback, and error handling.
- Design decisions that remain open for approval.

This specification translates the approved requirements and user flows into an interface and experience baseline. It does not select the technology stack, CMS product, or final visual design.

## 2. Product and Release 1 context

The Skill Academy is a skill-development institute website intended to help visitors understand the institute, explore courses, discover career-related information, and contact the institute.

Release 1 is a professional public-facing institute website with a unified CMS.

### 2.1 Release 1 includes
- Public homepage.
- About page.
- Courses catalogue.
- Individual course detail pages.
- Career & Updates hub.
- Category listing pages for Latest Jobs, Career Opportunities, News & Updates, Articles & Guidance, and Institute Announcements.
- Individual Career & Updates detail pages.
- Contact page and configured enquiry forms.
- Privacy notice.
- Footer with verified official social links.
- Share actions on course and content detail pages.
- Protected unified CMS for supported content types and editable page content.

### 2.2 Release 1 excludes
- Student accounts and dashboards.
- LMS lessons, online classes, tests, quizzes, and assessments.
- Course progress tracking.
- Student payments and online enrolment workflows.
- Employer accounts, job applications, or recruitment management.
- Job marketplace functionality.

The interface must not imply that excluded features are available.

---

## 3. UX goals

1. **Make the institute understandable:** Visitors should quickly understand what The Skill Academy offers.
2. **Make courses discoverable:** Visitors should be able to browse the course list and understand each course from its detail page.
3. **Encourage meaningful enquiries:** Contact and enquiry actions should be visible, clear, and straightforward.
4. **Make Career & Updates useful:** Visitors should be able to distinguish jobs, opportunities, news, guidance, and official institute announcements.
5. **Communicate freshness and trust:** External sources, deadlines, publication dates, and verification dates should be easy to find where relevant.
6. **Support mobile-first access:** Core journeys must work comfortably on small screens.
7. **Keep the interface consistent:** Reuse navigation, cards, buttons, typography patterns, and page structures.
8. **Support maintainable publishing:** CMS users should be able to manage content without needing separate content systems.
9. **Avoid misleading expectations:** No interface text should imply guaranteed employment, placement, salary, income, admission, or selection.
10. **Keep the experience focused:** Avoid adding unapproved features or unnecessary steps.

## 4. UX principles

### 4.1 Clarity over decoration
Use clear headings, concise summaries, descriptive links, and visible actions. Visual styling should support comprehension rather than compete with it.

### 4.2 Consistency
Use the same interaction patterns for similar content. Course cards should behave consistently with other listing cards, and Career & Updates items should share a predictable structure.

### 4.3 Progressive disclosure
Show the most useful summary information first. Place detailed information on the relevant detail page rather than overloading listing pages.

### 4.4 Trust and transparency
Show sources and dates for external information. Do not hide closed or expired status when a visitor opens an old link.

### 4.5 Accessible interaction
All key actions should be usable by keyboard, screen readers, touch, and pointer input.

### 4.6 Performance-aware experience
Avoid unnecessary animation, oversized media, and heavy interface elements that delay access to course or career information.

### 4.7 Content-led design
The approved Content Specification determines what information is available. Layouts must accommodate missing optional fields gracefully and must not display empty labels or invented placeholder facts.

---

## 5. Information architecture and global navigation

### 5.1 Primary navigation

The approved navigation baseline is:

- Home
- About Us
- Courses
- Career & Updates
- Contact

Career & Updates contains:
- Latest Jobs
- Career Opportunities
- News & Updates
- Articles & Guidance
- Institute Announcements

### 5.2 Navigation behaviour

**Desktop:**
- Display the primary navigation in the site header.
- Career & Updates may use a dropdown or another clear submenu pattern.
- The current page or section should have a visible active state.
- The logo/site identity should link to the homepage.
- Contact/enquiry may receive visual emphasis, provided it does not overpower other navigation.

**Mobile:**
- Use a slide-in drawer menu; a simple inline expandable menu is not sufficient.
- Provide a clearly visible menu button in the mobile header.
- The drawer must expose all primary links and Career & Updates subcategories in the approved sitemap order.
- The drawer should slide in from the right by default; the final direction may be adjusted only if the Design System establishes a consistent alternative.
- Include a clearly visible close control. Tapping the close control, selecting a navigation link, or tapping the backdrop should close the drawer.
- While open, prevent background content from being unintentionally operated; manage keyboard focus within the drawer and return focus to the menu button when it closes.
- Support Escape to close, keyboard navigation, touch interaction, and appropriate screen-reader semantics.
- Opening and closing must provide smooth, brief slide transitions and must respect reduced-motion preferences.

**General:**
- Navigation labels must match the approved sitemap and content terminology.
- Do not add LMS, student login, dashboard, or payment links in Release 1.
- Do not show social profile links until official URLs are confirmed.

---

## 6. Global page layout

### 6.1 Header

**Purpose:** Provide site identity and primary navigation.

Recommended elements:
- Approved institute logo or text-based identity.
- Primary navigation.
- Contact/enquiry action, if approved.
- Mobile menu control.

Requirements:
- Header layout must adapt to available viewport width.
- Logo must have an accessible name or alternative text.
- Header must not obscure page content when sticky behaviour is used.
- Sticky header behaviour, if any, must be decided during design and tested on mobile.

### 6.2 Main content area

- Use a consistent content container and readable line lengths.
- Maintain clear spacing between sections.
- Use a logical heading hierarchy.
- Keep page-specific content in the main landmark.
- Avoid excessive full-width text blocks on large screens.
- Ensure important actions are visible without requiring excessive scrolling.

### 6.3 Footer

Recommended content:
- Institute identity.
- Verified address and contact information.
- Links to key pages.
- Privacy Notice.
- Official social media links, once verified.
- Copyright line, with year handled appropriately.

Requirements:
- Do not invent contact information or social URLs.
- Do not display unverified social icons as links.
- Footer links must remain usable on small screens.
- Provide accessible names for icon-only links.

### 6.4 Breadcrumbs

Breadcrumbs are recommended on nested pages, especially:
- Course detail pages.
- Career & Updates category pages.
- Career & Updates detail pages.

They should:
- Reflect the approved sitemap hierarchy.
- Use descriptive labels.
- Make the current page clear without presenting it as a misleading link.
- Be omitted from the homepage.

Final use of breadcrumbs is subject to detailed design review.

---

## 7. Page templates and UX requirements

### 7.1 Homepage

**Primary visitor question:** What is The Skill Academy, what can I learn here, and how do I take the next step?

**Recommended section order:**
1. Hero: institute value proposition and primary action.
2. Short institute introduction.
3. Courses overview.
4. Skills/learning value section using approved claims.
5. Career & Updates preview.
6. Institute announcements preview, if there are current items.
7. Contact/enquiry call to action.
8. Footer.

**Interaction requirements:**
- Hero action should lead to Courses or Contact, depending on approved copy.
- Course cards should open the relevant course detail page.
- Career & Updates previews should open the relevant detail page.
- Category links should lead to the corresponding listing page.
- Do not feature unpublished, expired, or closed content as active.

**Empty and unavailable states:**
- If no course is approved for public display, show a suitable institute-approved message and contact route rather than sample course cards.
- If there are no current updates, omit the preview or show an approved empty-state message.
- Do not fabricate statistics, student counts, success rates, testimonials, or partner logos.

### 7.2 About page

**Primary visitor question:** Who is the institute and what does it stand for?

Recommended layout:
- Page title and introduction.
- Institute overview.
- Mission and vision sections, when approved.
- Learning approach, if approved.
- Relevant image(s), if supplied and approved.
- Call to action to explore courses or contact the institute.

Requirements:
- Maintain a readable text width.
- Avoid unsupported history, accreditation, recognition, or outcome claims.
- If mission or vision copy is not supplied, do not generate final copy and present it as official.

### 7.3 Courses catalogue

**Primary visitor question:** What courses are available?

Recommended layout:
- Page title and concise introduction.
- Course listing grid or list.
- Optional categories/filters only if approved.
- Enquiry call to action.

**Course card hierarchy:**
1. Course image or neutral visual, if available.
2. Course title.
3. Short summary.
4. Optional verified category/level.
5. Clear action such as “View Course”.

Requirements:
- Cards should have consistent heights or a visually stable layout without truncating essential information.
- Entire-card click behaviour may be used only if keyboard and screen-reader interaction remain clear; otherwise provide a distinct link.
- Do not display fees, durations, eligibility, certificates, or course status unless confirmed.
- Do not use an unconfirmed “Popular”, “Best”, or “Trending” badge.
- If a course is not open for admission, do not imply immediate enrolment. The institute must confirm whether it remains listed and what status wording is appropriate.

### 7.4 Course detail page

**Primary visitor question:** What will I learn, is this course suitable for me, and how can I enquire?

Recommended layout:
1. Breadcrumb.
2. Course title and short summary.
3. Main course overview.
4. Topics/modules, when confirmed.
5. Learning outcomes, when confirmed.
6. Intended audience, eligibility, and prerequisites, when applicable.
7. Duration, schedule, delivery mode, and location, when confirmed.
8. Certificate details, when verified.
9. Enquiry panel or call to action.
10. Related courses, if available.
11. Share actions.
12. Footer.

Requirements:
- Keep the primary enquiry action easy to locate.
- On mobile, consider a clearly labelled action near the end of the course introduction; a sticky action is optional and must not obstruct content.
- Do not show empty sections or labels for missing optional data.
- Make eligibility and prerequisites easy to distinguish from general course description.
- Certificate statements must match approved terms and conditions.
- Avoid language that promises a job or income after course completion.

### 7.5 Career & Updates hub

**Primary visitor question:** What useful career information and institute updates can I find?

Recommended layout:
1. Breadcrumb, if used.
2. Page title and concise introduction.
3. Clear category navigation.
4. Recent or featured content sections.
5. Links to each category listing.
6. Footer.

Requirements:
- Make the five content categories visually distinguishable through labels and headings.
- Do not rely on colour alone to identify category.
- Avoid mixing institute announcements with external jobs in a way that obscures their origin.
- Do not display expired or closed items as current opportunities.

### 7.6 Career & Updates category listing

**Primary visitor question:** What items are available in this category?

Recommended layout:
- Breadcrumb.
- Category title and description.
- Optional filters/search only if approved.
- Content list/grid.
- Pagination or “Load more” only if required by the approved technical plan.
- Helpful empty state.
- Footer.

**Content card hierarchy:**
1. Category/type label where useful.
2. Title.
3. Short summary.
4. Publication date.
5. Deadline or status where relevant.
6. Source or organization, where useful and available.
7. “Read more” or equivalent link.

Requirements:
- Dates must be labelled clearly (for example, “Published” versus “Application deadline”).
- Job/opportunity cards must not appear active after closure or expiry.
- A closed item may be shown in a separate closed/archived context only if that behaviour is approved.
- Empty categories should not display fabricated content.
- If pagination is implemented, preserve a clear way to move between pages.

### 7.7 Career & Updates detail page

**Primary visitor question:** What does this item say, is it current, and where can I verify or act on it?

Recommended layout:
1. Breadcrumb and category label.
2. Title.
3. Summary.
4. Relevant metadata (publication date, deadline, status, last verified date).
5. Main content.
6. Source attribution and external source link, when applicable.
7. Relevant action (such as visit official source), when available.
8. Related content, if available.
9. Share actions.
10. Footer.

Type-specific behaviour:
- **Jobs:** Show employer, location, eligibility, deadline, application instructions, source, and last-verified date only when supplied and verified.
- **Career opportunities:** Show opportunity type and relevant requirements/deadline/source where available.
- **News:** Clearly distinguish original publication date from the website publication date when both are shown.
- **Articles:** Use readable typography, heading hierarchy, and optional author/byline only when approved.
- **Institute announcements:** Make the official nature of the notice clear and show confirmed event/admission dates where applicable.

**Expired/closed detail behaviour:**
- If a visitor opens an old URL, do not silently present the item as active.
- Display an unmistakable closed/expired status when the record is retained publicly.
- If expired records are removed from public access, show an appropriate not-found or unavailable state and offer a route back to current listings.
- Final policy is pending confirmation.

### 7.8 Contact page

**Primary visitor question:** How can I contact the institute or send an enquiry?

Recommended layout:
- Page title and short introduction.
- Verified contact methods.
- Verified address and directions/map link, if approved.
- Enquiry form.
- Privacy notice link.
- Footer.

Requirements:
- Phone numbers, email addresses, address, and map destination must be verified.
- Contact links should use appropriate device actions where supported (call, email, messaging).
- Do not show a map centred on an assumed address.
- Keep form labels visible; do not rely on placeholder text as the only label.
- Clearly mark required fields and explain validation errors.
- Preserve user-entered values after validation errors where safe and practical.
- Prevent duplicate submissions where feasible.
- Show a success state only after confirmed submission.
- Provide a clear failure state and alternative contact route.

### 7.9 Privacy Notice page

**Primary visitor question:** What happens to the information I submit?

Requirements:
- Present approved privacy content in a readable text layout.
- Use a clear heading structure.
- Keep the page accessible from the footer and relevant forms.
- Do not publish claims about data handling that do not match the actual implementation.

---

## 8. Forms and interaction patterns

### 8.1 General form behaviour

All forms must:
- Have a visible label for each field.
- Indicate required fields.
- Provide clear instructions where needed.
- Validate input and explain errors in plain language.
- Associate error messages with the relevant fields.
- Preserve valid entered information when possible after an error.
- Provide submission progress feedback where appropriate.
- Prevent accidental repeated submission where feasible.
- Confirm success only after the server confirms successful processing.
- Provide a useful failure message if submission fails.

### 8.2 Course enquiry

- Identify the course context when the form is opened from a course detail page, if supported.
- Make it clear which course the visitor is enquiring about.
- Do not request unnecessary personal information.
- Final fields, recipient, notification route, consent wording, and retention rules remain pending.

### 8.3 General enquiry

- Allow visitors to contact the institute without selecting a course.
- Keep the form short and purposeful.
- Provide an alternative verified contact method.
- Exact fields and submission destination remain pending.

### 8.4 Form states

| State | Expected interface behaviour |
|---|---|
| Default | Empty form with labels and instructions |
| Focus | Clear visible focus indicator |
| Invalid | Field-level error and concise explanation |
| Submitting | Progress feedback; prevent repeated submission where feasible |
| Success | Clear confirmation after successful processing |
| Failure | Explain that submission failed and provide retry/alternative route |
| Disabled | Explain why the form or action is unavailable, where relevant |

---

## 9. Sharing and external links

### 9.1 Share actions

Course and Career & Updates detail pages should support:
- WhatsApp.
- Facebook.
- LinkedIn.
- Copy Link.

Native device sharing may be considered if supported by the implementation and approved.

Requirements:
- Use the canonical public URL.
- Make each action's purpose clear.
- Provide accessible labels for icon buttons.
- Give confirmation when a link is copied.
- Do not make an icon-only action inaccessible to assistive technology.

### 9.2 External links

- External source links should be clearly distinguishable from internal navigation.
- Link text should describe the destination or action.
- Where links open a new tab/window, communicate this where appropriate.
- External links must be checked before publication.
- Do not use misleading button labels or obscure the identity of the source.

---

## 10. Responsive design requirements

The website must support common desktop, tablet, and mobile viewport sizes. Exact breakpoints will be defined in the Design System.

### 10.1 Desktop
- Use available width effectively while keeping text line lengths readable.
- Use multi-column layouts for course and content cards where appropriate.
- Keep navigation and page hierarchy clear.
- Avoid overly wide text paragraphs.

### 10.2 Tablet
- Reduce grid columns as space narrows.
- Preserve comfortable spacing and readable typography.
- Ensure navigation does not wrap awkwardly or overlap.
- Keep forms and metadata easy to scan.

### 10.3 Mobile
- Use a compact navigation menu.
- Prefer a single-column content flow for long-form pages.
- Ensure touch targets are comfortably sized and spaced.
- Avoid horizontal scrolling for ordinary page content.
- Stack form fields and card content where appropriate.
- Keep dates, status labels, and source links readable.
- Ensure share actions remain easy to reach.
- Avoid sticky elements that consume excessive screen space or obscure content.

### 10.4 Responsive acceptance baseline
- No unintended horizontal overflow at supported viewport widths.
- No overlapping text, navigation, buttons, or form controls.
- Images scale without distortion and do not exceed their containers.
- Primary user journeys remain available on mobile.
- Content order remains logical when columns stack.

---

## 11. Accessibility and usability baseline

The interface should target WCAG 2.2 Level AA as the accessibility baseline, subject to validation and any applicable legal requirements.

Requirements include:
- Semantic page landmarks and heading hierarchy.
- Keyboard access to all navigation and interactive controls.
- Visible keyboard focus.
- Sufficient text and interface contrast.
- Meaningful alternative text for informative images.
- Accessible form labels, instructions, and error messages.
- No colour-only communication of status or category.
- Descriptive link and button names.
- Appropriate accessible names for icon-only controls.
- Logical focus order.
- No keyboard traps.
- Reduced-motion preference respected for non-essential motion.
- Content remains usable when text is zoomed.
- Tables, if used in public content, must have appropriate headings and structure.

Accessibility should be considered during design and implementation, not added only at final testing.

---

## 12. UI feedback, states, and error handling

### 12.1 Loading
- Use restrained loading feedback when an action takes noticeable time.
- Avoid layout shifts where possible.
- Do not show a success message while a request is still pending.

### 12.2 Empty states
Provide useful empty states for:
- No courses currently published.
- No items in a Career & Updates category.
- No related content.
- No search results, if search is approved.

An empty state should explain the situation and offer a relevant next step where possible. It must not invent content.

### 12.3 Error states
Provide understandable handling for:
- Page not found.
- Content unavailable or unpublished.
- Network or server failure.
- Form submission failure.
- Invalid or expired external destination, where detectable.
- Unauthorized CMS access.

Error messages should avoid exposing technical details, internal identifiers, or sensitive system information.

### 12.4 Not-found page
Recommended elements:
- Clear “Page not found” heading.
- Brief explanation.
- Link to homepage.
- Link to Courses or Career & Updates where relevant.

### 12.5 CMS interface states
The CMS is an administrative interface and should provide:
- Sign-in and sign-out feedback.
- Permission-denied state.
- Clear save/draft/publish status.
- Validation errors beside relevant fields.
- Confirmation for destructive or high-impact actions.
- Clear distinction between saving a draft and publishing publicly.
- Feedback after successful save, update, publish, unpublish, or archive actions.

Detailed CMS screens and role-specific workflows will be specified during technical and implementation planning.

---

## 13. Content presentation rules

The UI must follow Document 06 — Content Specification.

- Do not render optional metadata when no verified value exists.
- Distinguish website publication date from original source publication date.
- Label deadlines clearly.
- Show last-verified dates where required.
- Keep source attribution visible for external content.
- Do not represent closed/expired opportunities as active.
- Do not show unapproved testimonials, statistics, logos, awards, or claims.
- Do not publish unconfirmed course details.
- Keep important notice information available as text, even when a PDF or image attachment is provided.
- Use consistent category names and course titles.

---

## 14. Performance and motion guidance

- Prioritize fast access to the homepage, course catalogue, and Career & Updates listings.
- Optimize images and avoid unnecessarily large media.
- Lazy-load below-the-fold media where appropriate.
- Avoid autoplaying audio or video.
- Use animation only when it clarifies interaction or provides useful feedback.
- Respect reduced-motion preferences.
- Avoid motion that delays access to content or causes distraction.
- Performance budgets and technical metrics will be defined in the Technical Specification.

---



### 14.1 Approved colour palette

The website's visual design must use the following approved four-colour palette consistently across public-facing pages and shared interface components. Document 08 — Design System must formalize the usage tokens, shades (if any), and contrast-safe pairings without replacing these approved core colours.

| Colour | Hex value | Intended role |
|---|---|---|
| Light aqua | `#8AD6D1` | Soft section backgrounds, cards, highlights, and supporting visual areas |
| Teal | `#359FA0` | Primary brand colour; primary buttons, links, active navigation, and key interface accents |
| Warm cream | `#FFF0C5` | Warm neutral backgrounds, highlighted panels, and gentle section contrast |
| Coral orange | `#FF8C52` | Secondary accent for selected calls to action, badges, icons, and emphasis |

**Colour-use rules:**
- Maintain a consistent balance; do not use all four colours at equal intensity in every section.
- Use teal as the principal action/brand colour, with coral as a controlled accent.
- Use light aqua and warm cream primarily as supporting backgrounds and surfaces.
- Keep body text and essential interface labels highly legible. Do not assume that a palette colour is suitable for small text on every background; verify actual contrast ratios in the Design System.
- Do not communicate status, errors, success, or category solely through colour. Pair colour with text, icons, or other visual cues.
- Avoid introducing unrelated colours into the core brand interface. Neutral text, borders, and accessible status colours may be defined where functionally necessary in Document 08, with documented usage.
- The four supplied hex values must be reproduced exactly in the design tokens.

### 14.2 Modern graphic-led visual direction

The page designs should feel modern, polished, welcoming, and appropriate for a professional skill-development institute. The interface must use purposeful graphics rather than relying only on plain text blocks and generic rectangular cards.

Recommended graphic treatments:
- A strong hero composition combining clear headline copy with a relevant illustration, photograph, or custom graphic.
- Abstract geometric shapes, soft curves, layered colour panels, and restrained decorative forms that complement the approved palette.
- Simple line icons or consistent illustrative assets for course areas, learning themes, and Career & Updates categories.
- Course and content cards with considered visual hierarchy, imagery or graphic accents, and clear calls to action.
- Section transitions and background treatments that create visual rhythm without making the pages feel crowded.

Graphic and imagery requirements:
- Graphics must support the content and audience; avoid unrelated stock illustrations or decorative clutter.
- Use a consistent illustration/icon style throughout the site.
- Prefer original or properly licensed images and graphics. Do not use unlicensed logos, photographs, or third-party artwork.
- Important information must remain available as text and must not be embedded only inside an image.
- Decorative graphics must not interfere with reading, focus indicators, controls, or responsive layouts.
- Ensure graphics are optimized for performance and have suitable alternative text when informative; decorative assets should be ignored by assistive technology.
- The final visual treatment, illustration style, image direction, and component styling will be detailed in Document 08 — Design System.

### 14.3 Motion and slide animations

Use purposeful, smooth slide-based motion to make the interface feel responsive and modern. Animation should support hierarchy, orientation, and feedback rather than distract from content.

**Page and element entrance:**
- Sections and key elements may use subtle slide-up or fade-and-slide entrance effects as they enter the viewport.
- Cards, text groups, and supporting graphics may animate with a small stagger, provided the delay does not make content feel slow or block interaction.
- Use short, consistent durations and restrained movement distances.
- Avoid animating every item independently when it creates excessive motion or visual noise.

**Buttons and interactive controls:**
- Buttons must provide a clear animated interaction state.
- Use a subtle slide, lift, or positional transition on hover/focus where appropriate, and a responsive pressed state on activation.
- The button label and hit area must remain stable and readable; animation must not cause layout shifts.
- Apply equivalent usable feedback for touch devices, where hover is unavailable.
- Focus indicators must remain visible and must never be replaced by animation alone.

**Navigation and panels:**
- The mobile drawer must use a smooth slide-in/slide-out transition.
- Dropdowns, accordions, and other approved panels may use restrained expansion or slide transitions.
- Motion must not delay access to navigation or content.

**Motion implementation constraints:**
- Prefer transform and opacity-based effects to reduce layout recalculation.
- Avoid parallax, continuous floating effects, flashing, rapid zooming, or large movement that can distract or cause discomfort.
- Do not make essential content visible only after an animation completes.
- Respect the operating-system/browser `prefers-reduced-motion` setting. When reduced motion is requested, remove or substantially reduce non-essential slide and entrance animations while preserving immediate state feedback.
- Animation timings and easing curves will be standardized in Document 08.

### 14.4 Loading spinner and progress feedback

A loading spinner must be included for operations that genuinely require waiting, such as form submission, asynchronous content loading, and CMS actions.

Requirements:
- Use a consistent branded spinner treatment based on the approved palette, with sufficient contrast against its background.
- Pair the spinner with a concise text label when the action or wait state may not be obvious (for example, “Submitting…” or “Loading…”).
- For buttons, show an inline spinner and a clear disabled/in-progress state while the request is pending.
- For page or content loading, use a restrained spinner or skeleton placeholder appropriate to the expected wait; avoid showing a full-screen loader for minor operations.
- Do not use a spinner for content that is already available or for delays that are imperceptible.
- Announce meaningful loading status accessibly where appropriate, and ensure the spinner itself is hidden from assistive technology if an equivalent text status is provided.
- Stop the spinner and show success or error feedback only after the operation has completed.
- Respect reduced-motion preferences by using a static progress indicator or otherwise minimizing animation.


## 15. UX analytics and measurement

Analytics requirements and platform selection are not yet confirmed.

If analytics are approved, consider measuring privacy-appropriate events such as:
- Course detail page views.
- Course enquiry starts and successful submissions.
- General enquiry submissions.
- Career & Updates category visits.
- Job/opportunity detail views.
- External source link clicks.
- Share action usage.
- Contact link interactions.

Do not collect unnecessary personal information through analytics. Any tracking must match the approved privacy notice and applicable consent requirements. Tool selection and event implementation belong in the Technical Specification.

---

## 16. Open decisions and required inputs

| ID | Decision / input required | Status |
|---|---|---|
| UX-OD-01 | Supply approved logo, brand assets, and existing brand guidelines | To be supplied |
| UX-OD-02 | Confirm primary website language and whether Bengali, English, or both are required | To be decided |
| UX-OD-03 | Confirm final homepage headline, value proposition, and primary CTA | To be approved |
| UX-OD-04 | Confirm header CTA wording and destination | To be decided |
| UX-OD-05 | Confirm whether the header should be sticky | To be decided during design |
| UX-OD-06 | Confirm whether breadcrumbs will be used on nested pages | Proposed; review during design |
| UX-OD-07 | Confirm whether Career & Updates search and filters are in Release 1 | To be decided |
| UX-OD-08 | Confirm whether listing pages use pagination or another loading pattern | To be decided in technical/design planning |
| UX-OD-09 | Confirm whether closed/expired job and opportunity pages remain publicly accessible with a status label | To be decided |
| UX-OD-10 | Confirm enquiry form fields, recipient, notification route, consent, and retention | To be supplied / decided |
| UX-OD-11 | Supply verified contact details and approved map/directions destination | To be supplied |
| UX-OD-12 | Supply official social media URLs and confirm which profiles may appear in the footer | To be supplied |
| UX-OD-13 | Confirm whether FAQ, testimonials, gallery, and additional landing pages are included | To be decided |
| UX-OD-14 | Confirm whether native device sharing is required in addition to the four agreed share actions | To be decided |
| UX-OD-15 | Confirm whether analytics/tracking is required and approve the privacy approach | To be decided |
| UX-OD-16 | Confirm the CMS users and whether publishing requires a separate review/approval step | To be decided |
| UX-OD-17 | Confirm the approved visual assets and image permissions for course and institute content | To be supplied |
| UX-OD-18 | Confirm whether any accessibility requirements exceed the WCAG 2.2 AA baseline | To be decided |
| UX-OD-19 | Confirm final illustration style, image direction, and graphic asset sources in the Design System | To be defined in Document 08 |

---

## 17. Traceability to approved project documents

| Source document | UI/UX Specification coverage |
|---|---|
| BRD v1.0 | Website purpose, target audiences, and business objectives |
| PRD v1.3 | Public website features, course discovery, enquiries, Career & Updates, social sharing, and unified CMS |
| SRS v1.3 | Functional behaviour, form handling, content states, access control, and system constraints |
| Sitemap v1.3 | Navigation hierarchy and page templates |
| User Flows v1.0 | Visitor journeys, sharing, enquiries, and CMS publishing flows |
| Content Specification v1.0 | Page content, field structures, editorial rules, source attribution, and content states |

---

## 18. Approval

Approval of this document confirms the UX structure, interface behaviour, responsive expectations, accessibility baseline, supplied core colour palette, modern graphic-led direction, mobile drawer requirement, and motion/loading requirements for further design work. It does not approve final typography, detailed component styling, illustration assets, screen mockups, or unconfirmed business content.

| Reviewer | Role | Status | Date |
|---|---|---|---|
| Sayed / Metubs | Project and delivery lead | Pending review of v1.1 | — |
| The Skill Academy representative | Business/client validation, if required | Pending | — |

### Change history

| Version | Date | Description |
|---|---|---|
| 1.0 | 26 November 2026 | Initial UI/UX Specification based on approved BRD v1.0, PRD v1.3, SRS v1.3, Sitemap v1.3, User Flows v1.0, and Content Specification v1.0 |
| 1.1 | 26 November 2026 | Added the approved four-colour palette, modern graphic-led visual direction, mandatory mobile drawer navigation, slide animations for elements and buttons, and loading spinner requirements based on Sayed's feedback |

---

**End of Document 07 — UI/UX Specification v1.1**
