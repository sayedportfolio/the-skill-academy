# The Skill Academy Website
## Document 08 — Design System

| Field | Details |
|---|---|
| Project | The Skill Academy Website |
| Document ID | 08 |
| Document | Design System |
| Version | 1.0 |
| Date | 26 November 2026 |
| Status | Approved by Sayed |
| Prepared for | The Skill Academy |
| Prepared by | Metubs |
| Depends on | Approved BRD v1.0, PRD v1.3, SRS v1.3, Sitemap v1.3, User Flows v1.0, Content Specification v1.0, UI/UX Specification v1.1 |
| Approval authority | Sayed |

---

## 1. Purpose

This document establishes the visual design language and reusable interface rules for The Skill Academy website. It translates the approved UI/UX direction into practical design tokens and standards that can be applied consistently across all public pages and the unified CMS interface where relevant.

The design should communicate a modern, professional, approachable, and skill-focused institute. It should feel energetic and contemporary without becoming childish, overly decorative, or visually crowded.

This document defines the design foundation. It is not a set of final page mockups or a guarantee that any unconfirmed brand asset, font licence, or content item exists.

## 2. Design goals

1. Establish a consistent visual identity across the website.
2. Use the four approved brand colours consistently.
3. Create a modern, graphic-led interface with purposeful illustrations and visual accents.
4. Maintain strong readability for English and Bengali content.
5. Make courses, career information, institute announcements, and calls to action easy to distinguish.
6. Provide reusable components so future pages can be designed without inventing new styles each time.
7. Keep the interface responsive, accessible, and performant.
8. Use motion to improve feedback and orientation without distracting visitors.

## 3. Visual direction

### 3.1 Overall style

**Direction:** Modern, clean, friendly, confident, and professional.

The visual language should combine:
- Clear typography and strong content hierarchy.
- Spacious layouts and consistent alignment.
- Soft geometric shapes, rounded forms, and restrained curves.
- Purposeful illustrations, icons, and photography.
- Cards and panels with clear separation and subtle depth.
- Strong, recognisable calls to action.
- Consistent use of the approved aqua, teal, cream, and coral palette.

Avoid:
- Excessive gradients or unrelated colours.
- Heavy shadows, overly rounded everything, or cluttered layouts.
- Generic education-themed clip art that does not relate to the content.
- Too many competing accent colours.
- Animation that delays reading or interaction.
- Overuse of decorative graphics behind dense text.

### 3.2 Graphic language

Use a coherent graphic system across the website:
- Abstract geometric shapes and soft curves derived from the brand palette.
- Simple line illustrations for learning, digital skills, technology, career development, and course categories.
- Consistent icon stroke weight and corner treatment.
- Supporting graphic elements around hero content and section introductions.
- Carefully selected photography where authentic institute, classroom, learner, or event images become available.

Graphics must support the message and must not replace important text. Do not imply facilities, equipment, partnerships, placements, or activities that have not been confirmed.

### 3.3 Illustration and photography rules

- Prefer original graphics or properly licensed assets.
- Maintain one consistent illustration style; do not mix unrelated illustration packs.
- Use authentic institute photographs only when supplied and approved.
- Avoid photos that could falsely imply a specific facility, faculty member, student outcome, or partnership.
- Use descriptive alternative text for meaningful images.
- Use empty alternative text for purely decorative images.
- Crop images consistently within a component type.
- Optimize images for their actual display dimensions and modern formats where supported.

## 4. Colour system

### 4.1 Approved core palette

The following four colours are approved and must remain the core brand palette.

| Token | Colour name | Hex | Primary usage |
|---|---|---|---|
| `color-brand-aqua` | Light Aqua | `#8AD6D1` | Soft section backgrounds, supporting cards, highlights |
| `color-brand-teal` | Teal | `#359FA0` | Primary brand colour, primary actions, links, active states |
| `color-brand-cream` | Warm Cream | `#FFF0C5` | Warm surfaces, highlighted panels, section backgrounds |
| `color-brand-coral` | Coral Orange | `#FF8C52` | Secondary accent, selected calls to action, badges, emphasis |

### 4.2 Semantic colour roles

| Role | Default token | Usage guidance |
|---|---|---|
| Primary action | `color-brand-teal` | Main buttons and high-priority interactive elements |
| Primary action hover | Teal darkened variant | Hover and active feedback; exact value to be verified in implementation |
| Secondary accent | `color-brand-coral` | Secondary emphasis, selected highlights, small attention cues |
| Soft surface | `color-brand-aqua` | Section backgrounds, feature panels |
| Warm surface | `color-brand-cream` | Notice panels, editorial highlights |
| Main page background | White / neutral surface | Default reading and content canvas |
| Main text | Dark neutral | Body text and headings |
| Muted text | Mid neutral | Metadata, helper text, secondary information |
| Border | Light neutral | Dividers, input borders, card outlines |
| Success / warning / error | Accessible semantic colours | Functional feedback only; not additional brand colours |

Neutral and semantic colours may be added where required for usability and accessibility. They must not compete with or replace the four approved core colours.

### 4.3 Colour application rules

- Teal is the primary brand and action colour.
- Coral is an accent, not a second primary colour for every button.
- Aqua and cream should mainly be used as supporting surfaces.
- Use white or another suitable neutral surface to give the palette breathing room.
- Do not place small text on a coloured background until the text/background contrast has been checked.
- Do not rely on colour alone to communicate status, category, or interaction.
- Keep colour use consistent across page templates and shared components.
- Any tint or shade derived from a core colour must be documented as a token and checked for contrast.

### 4.4 Contrast verification

The implementation team must verify text and control contrast against WCAG 2.2 AA requirements. The supplied brand colours are not automatically approved for every foreground/background pairing. If a pairing fails contrast, adjust the foreground, use a neutral surface, or define a documented accessible shade without changing the four core hex values.

## 5. Typography

### 5.1 Typography objectives

- Support English and Bengali content cleanly.
- Maintain a clear hierarchy across headings, body text, metadata, and buttons.
- Remain readable on small mobile screens.
- Avoid decorative display fonts for long-form content.

### 5.2 Recommended font families

| Script / use | Recommended family | Notes |
|---|---|---|
| English interface and headings | Inter | Modern sans-serif with strong screen readability |
| Bengali content | Noto Sans Bengali | Reliable Bengali script coverage and readable forms |
| Fallback | System sans-serif stack | Use appropriate local/system fallbacks if web fonts fail |

These are design recommendations, not confirmation that font files or licences have already been procured. Confirm font availability, licensing, loading strategy, and rendering during implementation.

### 5.3 Type scale

Use a responsive type scale. Values below are starting design tokens and may be tuned during screen design while preserving hierarchy.

| Token | Desktop size | Mobile size | Weight | Usage |
|---|---:|---:|---|---|
| `type-display` | 48–56 px | 36–42 px | 700 | Main hero headline |
| `type-h1` | 40 px | 32 px | 700 | Page title |
| `type-h2` | 32 px | 26 px | 700 | Major section title |
| `type-h3` | 24 px | 21 px | 600–700 | Card group / subsection title |
| `type-h4` | 20 px | 18 px | 600 | Component heading |
| `type-body-lg` | 18 px | 17 px | 400 | Introductory text |
| `type-body` | 16 px | 16 px | 400 | Standard body text |
| `type-small` | 14 px | 14 px | 400 | Metadata and helper text |
| `type-caption` | 12 px | 12 px | 400–500 | Labels and compact metadata |

### 5.4 Typography rules

- Use sentence case for most headings and navigation labels.
- Keep paragraph line length comfortable, ideally around 60–80 characters on desktop.
- Use line height around 1.5–1.7 for body text and 1.15–1.3 for headings.
- Do not use all-caps for long labels or paragraphs.
- Use font weights consistently; avoid using many weights on one page.
- Check Bengali line wrapping, punctuation, numerals, and mixed English/Bengali terms at real mobile widths.
- Do not force English font metrics onto Bengali text if it causes clipping or awkward spacing.

## 6. Layout and spacing

### 6.1 Layout grid

- Use a centered responsive content container.
- Recommended maximum content width: 1200–1280 px.
- Use a consistent 12-column grid on wide desktop layouts where appropriate.
- Keep gutters consistent within each breakpoint.
- Align section headings, content blocks, and card edges to a shared grid.
- Avoid full-width text paragraphs on large screens.

### 6.2 Breakpoint guidance

| Breakpoint token | Width | Layout behaviour |
|---|---:|---|
| `breakpoint-sm` | 576 px | Small mobile and large phones |
| `breakpoint-md` | 768 px | Tablet layout transition |
| `breakpoint-lg` | 992 px | Desktop navigation and multi-column layouts |
| `breakpoint-xl` | 1200 px | Wide desktop content container |
| `breakpoint-2xl` | 1400 px | Large-screen refinements |

Use content-driven responsive behaviour rather than assuming every device fits a named category. The mobile drawer navigation is required below the desktop navigation breakpoint selected during implementation.

### 6.3 Spacing scale

Use a consistent 4 px base spacing scale.

| Token | Value |
|---|---:|
| `space-1` | 4 px |
| `space-2` | 8 px |
| `space-3` | 12 px |
| `space-4` | 16 px |
| `space-5` | 20 px |
| `space-6` | 24 px |
| `space-8` | 32 px |
| `space-10` | 40 px |
| `space-12` | 48 px |
| `space-16` | 64 px |
| `space-20` | 80 px |
| `space-24` | 96 px |

Typical section spacing:
- Desktop: 64–96 px vertical padding.
- Tablet: 48–72 px vertical padding.
- Mobile: 40–56 px vertical padding.

Use smaller spacing within compact components and larger spacing between major page sections.

## 7. Shape, borders, and elevation

### 7.1 Corner radius

| Token | Value | Usage |
|---|---:|---|
| `radius-sm` | 6 px | Small controls, compact labels |
| `radius-md` | 10 px | Inputs, standard buttons |
| `radius-lg` | 16 px | Cards and content panels |
| `radius-xl` | 24 px | Feature panels and large graphic containers |
| `radius-pill` | 999 px | Pills and selected compact tags |

Do not use pill-shaped styling for every component. Match the radius to the component's purpose.

### 7.2 Borders

- Prefer subtle neutral borders for cards, form fields, and dividers.
- Use stronger borders for focused or invalid controls.
- Keep border thickness consistent, generally 1 px for standard surfaces.
- Avoid using a brand-colour border on every card.

### 7.3 Elevation and shadows

- Use shadows sparingly to establish hierarchy or indicate an overlay.
- Cards may use a very subtle shadow or a border, not necessarily both.
- Menus, drawers, and dialogs may use stronger elevation to separate them from page content.
- Avoid heavy, dark, or blurred shadows that reduce visual clarity.

## 8. Iconography

- Use one consistent icon family throughout the site.
- Prefer simple line icons with consistent stroke width and visual weight.
- Use icons to reinforce meaning, not as a substitute for text labels.
- Keep icon sizes consistent within each component.
- Use accessible labels for icon-only buttons, including menu, close, search, and share controls.
- Do not use emoji as production interface icons.
- Course-category icons should be selected from a consistent visual set and should not imply a course feature that is not confirmed.

## 9. Component design standards

### 9.1 Header and navigation

- Desktop header: clear logo/brand area, primary navigation, and a prominent but restrained enquiry action if approved in page content.
- Header height and spacing must remain consistent across public pages.
- Mobile header: compact brand area and a visible menu trigger.
- Mobile navigation: slide-in drawer, with backdrop, close button, focus management, Escape support, and body-scroll handling while open.
- Active navigation state must be visually distinct and accessible.
- Career & Updates sub-navigation must be clear on desktop and mobile.

### 9.2 Buttons

Define three button priorities:

| Variant | Visual treatment | Usage |
|---|---|---|
| Primary | Teal background with verified high-contrast label | Main action, e.g. submit enquiry |
| Secondary | Light/neutral surface with teal border or text | Supporting action |
| Accent | Coral background or accent treatment with verified contrast | Occasional highlighted action |

Button rules:
- Use consistent height, padding, radius, and typography.
- Include default, hover, focus-visible, active, disabled, and loading states.
- Use a clear label that describes the action.
- Provide adequate touch target size; aim for at least 44 × 44 CSS px where practical.
- Do not rely on colour alone to distinguish variants.
- Do not animate button geometry in a way that changes layout or moves the target away from the pointer/finger.

### 9.3 Links

- Use teal as the default link colour where contrast permits.
- Links must be visually distinguishable from body text without relying only on colour where ambiguity exists.
- Provide visible hover and focus states.
- Avoid vague labels such as “Click here” when a descriptive label is possible.

### 9.4 Cards

Card patterns may include:
- Course card.
- Career opportunity / job card.
- News and article card.
- Institute announcement card.
- Feature / benefit card.

Card rules:
- Keep title, supporting description, metadata, and action hierarchy consistent.
- Use images or graphic accents only when they add meaning.
- Keep card heights aligned within a row where practical, without truncating essential information.
- Make the action area clear; do not make nested links or controls ambiguous.
- On mobile, use a single-column layout unless a compact horizontal pattern is clearly more usable.

### 9.5 Forms and inputs

- Use persistent labels; do not rely on placeholder text as the only label.
- Clearly identify required and optional fields.
- Provide inline validation messages near the relevant field.
- Use a visible focus ring.
- Show success and error feedback in text as well as colour.
- Maintain entered values after recoverable validation errors.
- Show a loading state during submission and prevent accidental repeated submission.
- Use appropriate input types and autocomplete attributes during implementation.

### 9.6 Badges and status labels

- Use compact badges for categories, content types, or statuses only when useful.
- Use text labels with colour, not colour alone.
- Use coral sparingly for emphasis.
- Job and opportunity statuses must accurately reflect the content state; expired or closed items must not look active.

### 9.7 Content detail pages

- Use a consistent reading column and comfortable line length.
- Present title, category, publication date, and relevant metadata in a predictable order.
- For external jobs/opportunities, show source attribution and source link where available, plus deadline and last-verified date where available.
- Provide social share controls as defined in the UI/UX Specification.
- Use related-content sections only where relevant content exists.

### 9.8 Footer

- Use a consistent footer across public pages.
- Organize navigation, contact information, and official social profile links into clear groups.
- Only display contact details and social profiles that have been confirmed as official.
- Do not invent address, phone, email, map location, or social URLs.

## 10. Motion and interaction

### 10.1 Motion principles

Motion should be subtle, purposeful, consistent, and short. It must not obstruct content or interaction.

### 10.2 Motion tokens

| Token | Recommended duration | Usage |
|---|---:|---|
| `motion-fast` | 120–160 ms | Button press, small control feedback |
| `motion-standard` | 180–240 ms | Hover, focus-adjacent transitions, small panels |
| `motion-emphasis` | 240–360 ms | Drawer and larger panel transitions |
| `motion-reveal` | 300–500 ms | Subtle section entrance, when appropriate |

Recommended easing:
- Standard: `cubic-bezier(0.2, 0, 0, 1)`
- Enter: `cubic-bezier(0, 0, 0.2, 1)`
- Exit: `cubic-bezier(0.4, 0, 1, 1)`

These are starting values. Keep motion consistent and test on lower-powered mobile devices.

### 10.3 Element animations

- Use restrained fade-and-slide-up entrance for selected sections or cards.
- Use small stagger intervals only for grouped content.
- Avoid animating all content on every page load.
- Avoid hiding important content until a scroll-triggered animation runs.
- Prefer transform and opacity to avoid layout shifts.

### 10.4 Button animations

- Provide subtle hover feedback on pointer devices.
- Provide clear pressed feedback on activation.
- Preserve stable dimensions and hit area.
- Keep focus indication independent from hover animation.
- Ensure touch users receive equivalent feedback.

### 10.5 Drawer and panel animations

- The mobile drawer must slide into and out of view.
- The backdrop may fade in/out.
- The drawer must remain operable and correctly focus-managed during the transition.
- Do not use animation to delay access to links or controls.

### 10.6 Reduced motion

When `prefers-reduced-motion: reduce` is active:
- Disable non-essential entrance and stagger animations.
- Replace large slide movement with immediate state change or a minimal fade.
- Keep state feedback clear and immediate.
- Do not remove essential loading or status information.

## 11. Loading and feedback states

### 11.1 Branded spinner

Use a consistent spinner based on the approved palette. Teal should be the primary spinner colour; aqua or coral may be used as a restrained secondary element where contrast is sufficient.

### 11.2 Usage

Use loading feedback for:
- Form submission.
- Asynchronous page or content requests.
- Search/filter requests when they take noticeable time.
- CMS save, publish, update, and archive actions.

### 11.3 Rules

- Prefer inline spinners for button-level operations.
- Use skeletons for page regions when they better communicate the expected content shape.
- Avoid full-screen loading for minor tasks.
- Pair meaningful loading states with concise text.
- Prevent duplicate submissions while a request is pending.
- Stop the spinner only when the operation completes; then show success or error feedback.
- Use an accessible status announcement where appropriate.
- For reduced-motion users, use a static progress indicator or minimize spinner movement.

## 12. Responsive design standards

### Desktop
- Use the full navigation bar.
- Use multi-column layouts where content benefits from comparison or scanning.
- Keep content within the maximum-width container.
- Use larger hero compositions and supporting graphics.

### Tablet
- Reduce column count and spacing as needed.
- Prevent text and cards from becoming cramped.
- Switch to the mobile drawer when the full navigation no longer fits comfortably.

### Mobile
- Use the slide-in drawer navigation.
- Prioritize one-column content layouts.
- Keep headings, buttons, form controls, and metadata readable.
- Avoid horizontal overflow.
- Ensure controls have comfortable touch targets.
- Scale or reposition graphics so they do not crowd text or obscure actions.
- Test mixed Bengali and English content at narrow widths.

## 13. Accessibility standards

Target WCAG 2.2 AA as the baseline.

- Verify text and non-text contrast.
- Support keyboard navigation and visible focus.
- Use semantic headings and landmarks.
- Provide accessible names for icon-only controls.
- Associate form labels and error messages with inputs.
- Ensure the mobile drawer supports focus management and Escape-to-close.
- Do not rely on colour, animation, or imagery alone to communicate information.
- Respect reduced-motion preferences.
- Provide appropriate alternative text.
- Ensure responsive zoom and text resizing do not hide content or controls.
- Test with keyboard-only navigation and at least one screen reader during QA.

## 14. Design asset requirements

The design and implementation process should maintain an organized asset library.

Recommended asset groups:
- Logo and approved brand marks.
- Hero graphics and illustrations.
- Course-category icons.
- Career & Updates category icons.
- Institute photography, if supplied and approved.
- Social media icons.
- UI icons.
- Decorative shapes and background patterns.

Asset rules:
- Use descriptive filenames.
- Prefer SVG for simple vector graphics and icons.
- Use optimized WebP/AVIF or other supported formats for photographs.
- Keep source files where licensing permits.
- Record asset source and licence/permission status.
- Do not create or modify the institute logo without an approved source or explicit design approval.

## 15. Design consistency and governance

- Reuse defined tokens and components rather than creating one-off styling.
- Any new colour, font, radius, shadow, or animation value must be justified and documented.
- Shared components must look and behave consistently across page templates.
- Design changes must not contradict the approved sitemap, content specification, or UI/UX behaviour.
- Visual polish must not introduce unapproved business claims or unsupported functionality.
- Changes to this design system should be versioned and reviewed by Sayed.

## 16. Open decisions and dependencies

The following items require confirmation or later project inputs. This document does not assume they are already available.

| ID | Item | Current status / next action |
|---|---|---|
| DS-OD-01 | Official logo and brand asset files | Awaiting approved source files |
| DS-OD-02 | Confirmation of font choice and licensing | Recommended fonts listed; verify before implementation |
| DS-OD-03 | Photography of institute, learners, classrooms, events | Awaiting approved assets, if available |
| DS-OD-04 | Final illustration style and asset set | Direction defined; select/create during visual design |
| DS-OD-05 | Final responsive breakpoint values | Starting values provided; validate against layouts |
| DS-OD-06 | Contrast-tested colour pairings and any derived shades | Must be verified during design/implementation |
| DS-OD-07 | Final logo placement and header treatment | Depends on approved logo |
| DS-OD-08 | Exact component dimensions and page-specific layouts | To be detailed in screen design |
| DS-OD-09 | Official social profile icons/URLs and contact details | Use only after confirmation |

## 17. Relationship to subsequent documents

This Design System establishes the shared visual rules. The next design activities should apply it to actual page layouts and reusable components while remaining consistent with:
- Approved Sitemap v1.3.
- Approved User Flows v1.0.
- Approved Content Specification v1.0.
- Approved UI/UX Specification v1.1.

Technical implementation details such as CSS architecture, component framework, CMS selection, API design, database design, hosting, and deployment belong in the Technical Specification and related engineering documents, not this Design System.

## 18. Review and approval

Approval confirms the visual direction, design tokens, palette usage rules, typography recommendations, component standards, motion guidance, loading feedback, and accessibility baseline.

Approval does not confirm that pending assets have been supplied, fonts have been licensed, or final page mockups have been completed.

| Reviewer | Role | Status | Date |
|---|---|---|---|
| Sayed | Project and delivery lead | Approved | 26 November 2026 |

## 19. Version history

| Version | Date | Description |
|---|---|---|
| 1.0 | 26 November 2026 | Initial Design System draft based on approved project documentation and Sayed's visual direction |

---

**End of Document 08 — Design System v1.0**
