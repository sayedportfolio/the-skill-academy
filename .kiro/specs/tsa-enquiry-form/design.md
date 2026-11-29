# Design Document — TSA Enquiry Form

## Overview

This document describes the technical design for the enquiry form feature of The Skill Academy website. The feature spans two WordPress components: the `tsa-core` plugin handles all server-side concerns (AJAX endpoint, validation, spam protection, delivery, and admin settings), while `tsa-theme` handles all presentation concerns (HTML template, CSS, and JavaScript). Together they fulfil the two approved enquiry contexts — a **Course Enquiry** initiated from a `tsa_course` detail page and a **General Enquiry** available on the Contact page.

The placeholder `class-tsa-enquiry.php` already exists but contains only a stub. This feature replaces that stub with a complete implementation while leaving every other plugin file untouched. No real email is sent during development or automated tests. No contact details, course facts, or personal data are hardcoded in source files. The enquiry recipient is supplied exclusively at runtime through a WordPress filter or admin setting.

### Design goals

- Keep the AJAX submission invisible to the visitor (no page reload) with five clearly distinct UI states.
- Make the recipient fully configurable without code changes, through both a filter hook and an admin settings page.
- Apply defence in depth: client-side validation for immediate feedback, independent server-side validation as the security boundary.
- Ensure the form is operable by keyboard and screen reader alone, meeting the WCAG 2.2 AA baseline required by Documents 07 and 08.
- Use only the four approved brand colour tokens and existing theme design tokens; introduce no new colours or dependencies.
- Load form assets only on pages where the form is rendered.

---

## Architecture

### Component boundary

The plugin owns the AJAX action, all PHP validation and sanitization logic, the delivery mechanism, the rate limiter, the admin settings page, and the `tsa_enquiry_recipient` filter. The theme owns the rendered HTML template, the client-side JavaScript module, and the form CSS. This boundary is enforced by the fact that `class-tsa-enquiry.php` is loaded by the plugin's `plugins_loaded` hook, while enqueuing of `enquiry.js` and `form.css` is done by a theme-side hook that fires conditionally.

### Request flow

A visitor submitting the form triggers the following sequence:

1. The browser's Form_Script validates required fields client-side before any network request is made.
2. If client-side validation passes, Form_Script serialises the form data and the nonce value from the `tsaEnquiry` JavaScript object (localised by the theme), then sends a POST request to `admin-ajax.php` with the action `tsa_submit_enquiry`.
3. WordPress routes the request to the registered `wp_ajax_nopriv_tsa_submit_enquiry` hook, which invokes the Enquiry_Handler callback in `class-tsa-enquiry.php`.
4. The handler immediately verifies the nonce and checks the honeypot field. It then applies server-side validation, rate limiting, recipient resolution, and delivery in that order.
5. The handler returns a JSON response. Form_Script reads the response and transitions the UI to either the success state or the appropriate error state.

The sequence is entirely asynchronous. The public-facing WordPress page template does not change between states.

```mermaid
sequenceDiagram
    participant V as Visitor (Browser)
    participant JS as Form_Script
    participant WP as WordPress admin-ajax.php
    participant EH as Enquiry_Handler (tsa-core)
    participant ML as wp_mail()

    V->>JS: Clicks Submit
    JS->>JS: Client-side validation
    alt Validation fails
        JS->>V: Inline error messages, focus first error
    else Validation passes
        JS->>JS: Disable button, show spinner
        JS->>WP: POST tsa_submit_enquiry (FormData + nonce)
        WP->>EH: Dispatches to AJAX callback
        EH->>EH: Verify nonce
        EH->>EH: Check honeypot
        EH->>EH: Server-side validate fields
        EH->>EH: Check rate limit
        EH->>EH: Resolve recipient via filter
        EH->>ML: wp_mail() with sanitized data
        ML-->>EH: true / false
        EH-->>WP: JSON {success, data}
        WP-->>JS: HTTP 200 (or 429/403)
        alt Success
            JS->>V: Hide form, show success message
        else Error
            JS->>V: Show field errors or summary error
        end
    end
```

---

## Components and Interfaces

### Plugin component: class-tsa-enquiry.php

**Location:** `wordpress/wp-content/plugins/tsa-core/includes/enquiry/class-tsa-enquiry.php`

The existing file is a scaffold with an empty `register()` static method called at include time. The design retains the static class pattern used by `TSA_Post_Types` and `TSA_Meta` throughout `tsa-core`, keeping conventions consistent.

The class is restructured into the following responsibilities, each handled by a dedicated private method called in sequence from the AJAX callback:

| Method / responsibility | Description |
|---|---|
| `register()` (public static) | Hooks `wp_ajax_nopriv_tsa_submit_enquiry` and `wp_ajax_tsa_submit_enquiry` to the submission callback. Called once at include time, consistent with other TSA_* classes. |
| `handle_submission()` (private static) | The AJAX callback. Orchestrates the full pipeline: nonce check → honeypot → validation → rate limit → recipient resolution → delivery. Returns `wp_send_json_success()` or `wp_send_json_error()`. |
| `verify_nonce()` (private static) | Calls `check_ajax_referer` with action string `tsa_enquiry_submit`. On failure, sets HTTP status 403 and exits via `wp_send_json_error`. Must run before any `$_POST` reads. |
| `check_honeypot()` (private static) | Reads and sanitizes the honeypot field. If non-empty, calls `wp_send_json_success` with a generic confirmation message and exits without delivery, so bots cannot distinguish it from a real success. |
| `validate_fields()` (private static) | Validates and sanitizes Name (required, max 100 chars via `sanitize_text_field`), Phone (required, 7–20 chars, allowed character set via regex), Message (optional, max 2000 chars via `sanitize_textarea_field`), form_type (must be `course` or `general`), and course_id (optional; if present, `absint` cast then confirmed as a published `tsa_course` post; if not confirmable, treated as absent without rejecting the submission). Returns an array of validated values or an array of field-keyed error strings. |
| `check_rate_limit()` (private static) | Derives the client IP from `$_SERVER['REMOTE_ADDR']`, sanitized with `filter_var( $ip, FILTER_VALIDATE_IP )`. Builds a transient key by hashing the sanitized IP (keeping no raw IP in the transient name). Reads the transient counter; if the count exceeds 5, sets HTTP status 429 and exits with a human-readable JSON error. Otherwise increments the counter, setting expiry to 3600 seconds (60 minutes). The key design ensures that no raw IP address persists beyond the transient expiry window. |
| `resolve_recipient()` (private static) | Reads `get_option('tsa_enquiry_recipient_email', '')`, passes it through `apply_filters('tsa_enquiry_recipient', $email)`. If the resolved value is empty or fails `is_email()`, logs a one-line warning via `error_log` without including submission data, then exits with a JSON error response indicating a configuration problem. |
| `build_email_body()` (private static) | Assembles a plain-text email body from the sanitized Name, Phone, the course post title resolved from a valid course_id (if present), and the sanitized Message. Each field is escaped with `esc_html` before inclusion. Returns the assembled string. |
| `deliver()` (private static) | Calls `wp_mail()` with the resolved recipient, a subject line of the form "New [form_type] Enquiry — [site name]", the email body, and a `From` header using `get_option('admin_email')`. If `wp_mail()` returns `false`, responds with a JSON error carrying a message that references a placeholder alternative contact link (marked with a code comment for replacement before launch). If it returns `true`, responds with `wp_send_json_success`. |
| `log_debug()` (private static) | Called only when `WP_DEBUG` is `true`. Writes a one-line entry to `error_log` confirming the form type processed, without including the visitor's name, phone, or message. |

**Admin settings class** — a separate, small class `TSA_Enquiry_Settings` is added in a new file `includes/enquiry/class-tsa-enquiry-settings.php`. This keeps the AJAX handler class focused and mirrors the plugin's pattern of one class per concern. It registers a Settings submenu page under the WordPress Settings menu, provides a single text input field bound to the option key `tsa_enquiry_recipient_email`, validates via `is_email()` on save (displaying an admin notice on failure and discarding the invalid value), restricts page access to `manage_options` capability, and uses `settings_fields` and `do_settings_sections` for CSRF protection. The stored email is never rendered to unauthenticated users.

The main plugin loader `tsa-core.php` gains a `require_once` for `class-tsa-enquiry-settings.php` inside `tsa_core_load()`.

### Theme component: enquiry-form.php

**Location:** `wordpress/wp-content/themes/tsa-theme/template-parts/forms/enquiry-form.php`

This is a new directory and file. The `forms/` subdirectory is created under `template-parts/` to give form template parts a logical home separate from `course/`, `career-updates/`, and `global/`.

The template is loaded with `get_template_part( 'template-parts/forms/enquiry-form' )` from course detail templates and the Contact page template. The calling context determines the form type: on a `tsa_course` singular page, the template detects the current `get_the_ID()` and uses it as the course context; on other pages it renders in general mode. This detection is performed inside the template part itself rather than relying on the caller to pass arguments, keeping the usage simple. The form carries a `data-tsa-enquiry-form` attribute so Form_Script can scope itself to it without interfering with any other forms on the page.

### Theme component: enquiry.js

**Location:** `wordpress/wp-content/themes/tsa-theme/assets/js/enquiry.js`

A new JavaScript module that handles the five UI state transitions described in the UI States section below. It is loaded separately from `main.js` and enqueued only on pages where the form is rendered.

### Theme component: form.css

**Location:** `wordpress/wp-content/themes/tsa-theme/assets/css/components/form.css`

A new CSS file inside a `components/` subdirectory under `assets/css/`. The `components/` directory does not yet exist and is created as part of this feature. The file is enqueued separately from `style.css` and only on pages where the form is rendered.

### Theme functions.php modification

The existing `tsa_enqueue_assets()` function is not modified. A new conditional enqueueing function `tsa_enqueue_enquiry_assets()` is added, hooked to `wp_enqueue_scripts`. It enqueues `form.css` and `enquiry.js` only when `tsa_is_enquiry_form_page()` returns `true`. A new helper function `tsa_is_enquiry_form_page()` returns `true` for `tsa_course` singular pages and for the page with the slug `contact` (or the page assigned as the contact page via a site option, once that decision is confirmed). This keeps the conditional logic in one testable place.

`wp_localize_script` passes the `tsaEnquiry` object (with keys `ajaxUrl` and `nonce`) to `enquiry.js` immediately after its enqueue call, in the same function.

---

## Data Models

### Form submission payload (client to server, POST body)

The Form_Script submits a standard `application/x-www-form-urlencoded` POST body (via FormData) to `admin-ajax.php`. The fields in the payload are:

| Field name | Type | Required | Source |
|---|---|---|---|
| `action` | string | Yes | Hardcoded value `tsa_submit_enquiry` by Form_Script |
| `nonce` | string | Yes | Read from `tsaEnquiry.nonce`, placed in a hidden input by the template |
| `name` | string | Yes | Visitor input |
| `phone` | string | Yes | Visitor input |
| `course_id` | integer string | No | Hidden field populated by template from `get_the_ID()` on course pages |
| `form_type` | string | Yes | Hidden field: `course` or `general`, set by template |
| `message` | string | No | Visitor input |
| `tsa_hp_field` | string | No | Honeypot — must be empty on legitimate submissions |

### JSON success response

When delivery succeeds, the handler returns a WordPress success envelope with a `message` string key. Form_Script reads this message to populate the success region.

### JSON error response

When validation or delivery fails, the handler returns a WordPress error envelope. The `data` object carries either a `fields` key (map of field name to error string, for validation failures) or a `message` key (plain string, for non-field errors such as delivery failure or rate limiting). Form_Script uses the presence of `fields` to decide whether to show field-level inline errors or a summary message above the form.

### Rate limiter transient

The transient key is constructed as `tsa_enq_rate_` followed by an MD5 hash of the sanitized IP address. The transient value is an integer counter. The expiry is 3600 seconds. No raw IP address appears as a transient key or value. The transient system uses WordPress's default storage (the database) and expires automatically; there is no secondary cleanup needed.

### Admin option

The recipient email address is stored under the option key `tsa_enquiry_recipient_email` using `update_option`. The value is a plain string. It is not autoloaded unless WordPress chooses to do so by default; this is acceptable because the value is only needed during form submission processing.

---

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Course select alphabetical ordering

*For any* set of published `tsa_course` posts with arbitrary titles, the Course of Interest `<select>` element rendered by the Enquiry_Form must list all course titles as `<option>` elements in ascending alphabetical order after the default "— Select a course —" option.

**Validates: Requirements 1.5**

---

### Property 2: Phone validation is universal

*For any* string input submitted as the phone field: if the string — after the leading and trailing whitespace is stripped — has a length between 7 and 20 characters inclusive and contains only the characters `0–9`, space, `-`, `+`, `(`, and `)`, the validator must accept it; for any string that does not satisfy these constraints, the validator must reject it with an appropriate error.

**Validates: Requirements 2.3, 3.3**

---

### Property 3: Valid field values survive a submission error

*For any* state of the form where the visitor has entered non-empty values in the Name, Phone, and Message fields and a submission error occurs (whether from client-side validation failure, server-side validation failure, or a network error), all three field values must remain unchanged in the DOM after the error is displayed.

**Validates: Requirements 2.8, 7.9**

---

### Property 4: Name field server-side length enforcement

*For any* string submitted as the Name field, if its sanitized length (after `sanitize_text_field`) exceeds 100 characters, the Enquiry_Handler must include `name` in the fields error map and must not proceed to delivery; if the sanitized length is between 1 and 100 characters inclusive, the Name field must be accepted as valid.

**Validates: Requirements 3.2**

---

### Property 5: Message field server-side length enforcement

*For any* string submitted as the Message field, if its sanitized length (after `sanitize_textarea_field`) exceeds 2000 characters, the Enquiry_Handler must include `message` in the fields error map and must not proceed to delivery; if the sanitized length is 2000 characters or fewer, the Message field must be accepted.

**Validates: Requirements 3.6**

---

### Property 6: Rate limiting universal IP constraint

*For any* client IP address, after exactly 5 successful enquiry submissions within a 60-minute rolling window, every subsequent submission from that IP within the same window must receive an HTTP 429 JSON error response without delivery being attempted. Submissions 1 through 5 must succeed normally.

**Validates: Requirements 4.2**

---

### Property 7: Email delivery body completeness

*For any* valid submission with arbitrary Name, Phone, and Message values (and an optional verified Course title), the intercepted `wp_mail()` call must have a subject string that contains the `form_type` value, and the email body must contain the submitted Name value, the submitted Phone value, and — when a valid course ID was provided — the corresponding course post title. The body must not contain the raw form field names or PHP variable references.

**Validates: Requirements 6.1**

---

### Property 8: All form controls have programmatic labels

*For any* rendered form context (course or general), every `<input>`, `<select>`, and `<textarea>` element in the Enquiry_Form that is visible to assistive technology must have a programmatically associated `<label>` element via a matching `for`/`id` pair.

**Validates: Requirements 1.1, 8.2**

---

### Property 9: JSON response structure is always valid

*For any* request handled by the Enquiry_Handler — whether the outcome is nonce failure, honeypot trigger, validation error, rate limit, recipient misconfiguration, delivery failure, or delivery success — the HTTP response must have a `Content-Type: application/json` header and a body that is valid JSON conforming to the WordPress `{success: bool, data: ...}` envelope shape.

**Validates: Requirements 3.7, 3.8**

---

## Error Handling

### Nonce failure

The handler exits immediately with HTTP 403 and a JSON error. Form_Script receives a non-200 status with no parseable success body and treats this as a network-level failure, displaying a summary error message that asks the visitor to try again or use an alternative contact method.

### Honeypot triggered

The handler returns a success-shaped JSON response. Form_Script transitions to the success UI state, identical to a real successful delivery. This prevents bots from distinguishing the honeypot check from genuine processing.

### Validation errors

The handler returns a JSON error envelope with a `fields` map. Form_Script iterates the map, inserts or updates inline error messages adjacent to each named field, sets `aria-describedby` on each field, and moves keyboard focus to the first errored field.

### Rate limit exceeded

The handler returns HTTP 429 with a JSON error carrying a `message` string. Form_Script displays this as a summary error above the form fields and restores the submit button to its active state so the visitor can try again later.

### Recipient misconfiguration

The handler returns a JSON error with a `message` referencing a placeholder alternative contact link (a code comment marks the placeholder for replacement before launch). Form_Script displays it as a summary error. `error_log` receives a warning without PII.

### Delivery failure (wp_mail returns false)

The handler returns a JSON error with the same placeholder alternative contact message described above. Form_Script displays it as a summary error and restores the submit button.

### Network / fetch failure

If the fetch call rejects outright (network offline) or the server returns a non-200 status with no parseable JSON body, Form_Script catches the exception and displays a summary error message instructing the visitor to check their connection or use an alternative contact method. The submit button is restored to its active state.

### Absent course context

If the submitted `course_id` does not resolve to a published `tsa_course` post, the handler treats the course context as absent and continues processing the submission as a general enquiry. It does not reject the entire submission.

---

## UI States

Form_Script manages exactly five named states for the form region identified by the `data-tsa-enquiry-form` attribute. All state transitions are driven by the script; no full page reload occurs.

### State 1: Idle (default)

The form is fully rendered with all fields empty and enabled, the submit button is active with its default label, and no error or success messages are visible. This is the initial state when the page loads.

### State 2: Validating (client-side failure)

Triggered when the visitor activates the submit button and one or more required fields fail client-side validation. The form fields remain visible and retain their entered values. An inline error message appears adjacent to each failing field. Each error container uses `role="alert"` so screen readers announce it. Focus moves to the first errored field. The submit button returns to or remains in its active state. When the visitor corrects a field, its inline error is removed and the field's visual state resets.

### State 3: Submitting (in-flight)

Triggered when client-side validation passes and the fetch request has been dispatched. The submit button is disabled, its label is replaced by a visually hidden text equivalent ("Submitting…") plus a branded inline spinner using `--tsa-color-teal`. The `aria-busy="true"` attribute is set on the button. All form fields remain visible and their values are preserved. No further submission can be triggered.

### State 4: Success

Triggered when the server returns a JSON success response. The form fields section is hidden. A success message region is revealed in the same container; it carries `aria-live="polite"` or is itself focused so screen readers announce the confirmation. The script scrolls the success message into the viewport. The success message does not promise a specific response time; it uses the generic approved text from the requirements.

### State 5: Error (server or network failure)

Triggered by a server JSON error response or a fetch-level rejection. If the response contains a `fields` map, inline errors are shown per field (same visual treatment as State 2). If the error is non-field-specific — delivery failure, rate limiting, recipient misconfiguration, or network failure — a summary error message is inserted above the form fields in an element with `role="alert"`. In all error sub-cases, the submit button is restored to its active state so the visitor can retry or choose an alternative contact method. All field values are preserved.

**Transition diagram:**

```mermaid
stateDiagram-v2
    [*] --> Idle
    Idle --> Validating : submit with invalid fields
    Validating --> Idle : visitor corrects all fields
    Idle --> Submitting : submit with valid fields
    Submitting --> Success : server returns success JSON
    Submitting --> Error : server returns error JSON or fetch fails
    Error --> Submitting : visitor retries submit
    Validating --> Submitting : all inline errors resolved
```

### Reduced-motion handling

When `window.matchMedia('(prefers-reduced-motion: reduce)').matches` is true, Form_Script skips all CSS transition class additions and scroll-to-view animation. Functional state changes (showing/hiding elements, setting focus, announcing ARIA) are unaffected. This aligns with the global `prefers-reduced-motion` rule already established in `style.css`.

---

## enquiry-form.php Template Structure

The template part renders a single `<section>` element (or `<div>`) containing the form. It has an accessible name via an associated `<h2>` heading whose text is either "Course Enquiry" or "Make an Enquiry", depending on context. The `<form>` element itself carries `aria-labelledby` pointing to that heading's `id`.

### Context detection

At the top of the template, the template checks `is_singular('tsa_course')`. If true, it reads `$course_id = get_the_ID()` and queries the course post title for display. If false, `$course_id` is set to `0` and the form renders in general mode. A `$form_type` variable is set to `'course'` or `'general'` accordingly.

### Field structure

The form renders fields in this order:

**Name field:** A `<label>` with `for` pointing to a unique `id` on the `<input type="text">`. The label text is "Your Name". The input carries `required`, `aria-required="true"`, `autocomplete="name"`, and a `maxlength="100"` attribute. A required indicator (an asterisk with a visually hidden explanation) follows the label text.

**Phone field:** Same structure as Name. Label text is "Phone Number". The input is `type="tel"`, carries `required`, `aria-required="true"`, `autocomplete="tel"`, `minlength="7"`, and `maxlength="20"`. An inline error container element (initially hidden, identified by a unique `id`) is placed immediately after the input element and referenced by the input via `aria-describedby`.

**Course of Interest field:** A `<label>` with `for` pointing to a `<select>`. Label text is "Course of Interest". The select is optional on general enquiry pages. The select is populated server-side: a `WP_Query` retrieves all published `tsa_course` posts ordered `orderby=title, order=ASC`. The first `<option>` is "— Select a course —" with an empty value. Each subsequent `<option>` has the course post ID as its `value` and the course post title as its display text. When the template runs in course context, the option matching `$course_id` has the `selected` attribute applied. If no published courses exist, only the default option is rendered; no error or placeholder course is shown. The select is not marked required because it is optional for general enquiries.

**Message field:** A `<label>` for a `<textarea>`. Label text is "Message (optional)". The textarea carries a `maxlength="2000"` attribute and `rows="5"`.

**Hidden fields:** Four hidden `<input type="hidden">` fields follow the visible fields: `form_type` (value `course` or `general`), `course_id` (value is the course post ID as an integer, or `0` for general enquiries; on the server side `0` is treated as absent), and the nonce field generated by `wp_nonce_field('tsa_enquiry_submit', '_tsa_nonce', true, false)` which renders a hidden input named `_tsa_nonce`. The action name is passed as `action` in the POST body by Form_Script rather than being a hidden input, keeping the nonce logic consistent with the handler's `check_ajax_referer` call.

**Honeypot field:** A `<div>` with inline style `position: absolute; left: -9999px; opacity: 0;` (not `display: none`, to remain consistent with common honeypot practice that avoids easily-detected CSS display properties) contains a `<input type="text">` for the honeypot. The surrounding `<div>` carries `aria-hidden="true"` to prevent assistive technology from announcing it. The input has no visible label. The field name is an intentionally innocuous-sounding string such as `tsa_website_check` to attract unsophisticated bots that fill all text fields.

**Privacy notice:** A `<p>` element placed immediately before the submit button contains a brief privacy sentence with a link to `home_url('/privacy-notice/')`. This link uses `esc_url()` on the URL and `esc_html()` on the link text. No domain is hardcoded.

**Submit button:** A `<button type="submit">` with descriptive label text "Send Enquiry". It uses the primary button class already established in the theme's design system (`tsa-btn tsa-btn--primary`). Inside the button there is a `<span>` for the label text and a `<span class="tsa-btn-spinner" aria-hidden="true">` for the spinner graphic, initially hidden via CSS.

**Success and error regions:** Two additional regions exist within the form container but outside the `<form>` element. The success region is a `<div>` with `role="status"` (or is focused programmatically), initially hidden with a CSS class. The summary error region is a `<div>` with `role="alert"`, initially hidden. Form_Script makes these visible by toggling a CSS class.

---

## form.css Sections

The `form.css` file is organized into the following logical sections. All values reference CSS custom properties already defined in `style.css`. No new colour values are introduced.

**Section 1 — Form container.** Sets the form's maximum width within the page container, ensures it stacks as a single column at all viewport widths below 768 px, and allows a wider layout above 768 px consistent with the page container. Uses `--tsa-container-padding` for horizontal padding consistency.

**Section 2 — Field groups.** A wrapper for each label+input pair. Provides consistent vertical spacing between fields using `--tsa-space-4` and `--tsa-space-6`. Stacks the label above the control on all viewports.

**Section 3 — Labels.** Applies `--tsa-font-weight-medium`, `--tsa-text-sm`, and `--tsa-color-gray-800` to labels. The required asterisk indicator uses `--tsa-color-coral` and is wrapped in a `<span>` with a visually hidden text explanation.

**Section 4 — Input, select, and textarea.** Sets `width: 100%`, `--tsa-radius-md` (8 px) border-radius, a 1 px border using `--tsa-color-gray-200`, padding using `--tsa-space-3` and `--tsa-space-4`, `--tsa-text-base` font size, and `--tsa-color-gray-800` text colour. The background is `--tsa-color-white`.

**Section 5 — Interactive states.** Focus state: a `2px solid --tsa-color-teal` outline with 2 px offset, satisfying the WCAG 2.2 AA focus indicator requirement from Requirement 8.3. Hover state: border colour shifts to `--tsa-color-gray-400`. Invalid state (class `.is-invalid`): border colour `--tsa-color-coral` plus a non-colour indicator (a small warning icon inserted via CSS `background-image` on the input, or a heavier border weight of 2 px) to satisfy the non-colour-alone requirement. Disabled state: reduced opacity and `cursor: not-allowed`.

**Section 6 — Inline error messages.** A small text block in `--tsa-color-coral` with `--tsa-text-sm`, placed directly below the relevant field. Initially `display: none`; shown by Form_Script by adding a class. Each error element carries `role="alert"` as set by Form_Script via `setAttribute`.

**Section 7 — Submit button.** The button inherits the existing `tsa-btn tsa-btn--primary` styles already defined globally (teal background, white label). The loading state class (`.is-loading`) hides the label text via `visibility: hidden` (preserving button dimensions) and shows the spinner absolutely within the button. The spinner uses a CSS `@keyframes` animation rotating a 20×20 circle whose border uses `--tsa-color-teal` on the active arc and `rgba(53,159,160,0.2)` on the remaining arc. Under `prefers-reduced-motion`, the spinner animation is replaced with a static ellipsis or `opacity` pulse.

**Section 8 — Success and summary error regions.** Both regions are hidden by default. The success region uses `--tsa-color-aqua` as a background tint with `--tsa-color-teal` text and a `--tsa-radius-md` border radius. The summary error region uses a light `--tsa-color-cream` background with a left border in `--tsa-color-coral`. Both use `--tsa-space-4` padding and `--tsa-text-base` font size.

**Section 9 — Honeypot container.** Applies the off-screen positioning. This is included in `form.css` rather than inline in the template to prevent inline style scanners from flagging the form.

**Section 10 — Privacy notice.** Small `--tsa-text-sm` text in `--tsa-color-gray-600`, with the link in `--tsa-color-teal` following the global link styles.

---

## WordPress Hooks and Functions

| Hook / function | Location | Purpose |
|---|---|---|
| `add_action('plugins_loaded', 'tsa_core_load')` | `tsa-core.php` (existing) | Loads all plugin includes including the new `class-tsa-enquiry-settings.php` |
| `add_action('wp_ajax_nopriv_tsa_submit_enquiry', [TSA_Enquiry, 'handle_submission'])` | `class-tsa-enquiry.php` | Handles public (unauthenticated) form submissions via AJAX |
| `add_action('wp_ajax_tsa_submit_enquiry', [TSA_Enquiry, 'handle_submission'])` | `class-tsa-enquiry.php` | Handles authenticated user submissions via AJAX |
| `apply_filters('tsa_enquiry_recipient', $email)` | `class-tsa-enquiry.php`, `resolve_recipient()` | Allows code-level override of the recipient email without hardcoding it; defaults to the admin settings option value |
| `add_action('admin_menu', [TSA_Enquiry_Settings, 'register_settings_page'])` | `class-tsa-enquiry-settings.php` | Adds the "TSA Enquiry Settings" submenu page under Settings |
| `add_action('admin_init', [TSA_Enquiry_Settings, 'register_fields'])` | `class-tsa-enquiry-settings.php` | Registers the settings field and section using the Settings API |
| `get_option('tsa_enquiry_recipient_email', '')` | `class-tsa-enquiry.php`, `resolve_recipient()` | Reads the saved recipient email address |
| `update_option('tsa_enquiry_recipient_email', $email)` | `class-tsa-enquiry-settings.php` | Saves the validated recipient email from the settings form |
| `add_action('wp_enqueue_scripts', 'tsa_enqueue_enquiry_assets')` | `functions.php` (new function) | Conditionally enqueues `enquiry.js` and `form.css` only on pages where the form renders |
| `wp_enqueue_style('tsa-enquiry-form-style', ...)` | `functions.php`, `tsa_enqueue_enquiry_assets()` | Enqueues `assets/css/components/form.css` |
| `wp_enqueue_script('tsa-enquiry-form-script', ..., ['in_footer' => true, 'strategy' => 'defer'])` | `functions.php`, `tsa_enqueue_enquiry_assets()` | Enqueues `assets/js/enquiry.js` deferred in footer |
| `wp_localize_script('tsa-enquiry-form-script', 'tsaEnquiry', ['ajaxUrl' => ..., 'nonce' => ...])` | `functions.php`, `tsa_enqueue_enquiry_assets()` | Passes AJAX URL and fresh nonce to the script |
| `wp_nonce_field('tsa_enquiry_submit', '_tsa_nonce', true, false)` | `enquiry-form.php` | Renders the hidden nonce input in the form |
| `check_ajax_referer('tsa_enquiry_submit', '_tsa_nonce')` | `class-tsa-enquiry.php`, `verify_nonce()` | Verifies the nonce as the first action in the AJAX callback |
| `wp_send_json_success($data)` | `class-tsa-enquiry.php`, various exit points | Sends a JSON success envelope and exits |
| `wp_send_json_error($data, $status_code)` | `class-tsa-enquiry.php`, various exit points | Sends a JSON error envelope with an appropriate HTTP status and exits |
| `sanitize_text_field($value)` | `class-tsa-enquiry.php`, `validate_fields()` | Sanitizes Name and form_type fields |
| `sanitize_textarea_field($value)` | `class-tsa-enquiry.php`, `validate_fields()` | Sanitizes Message field |
| `absint($value)` | `class-tsa-enquiry.php`, `validate_fields()` | Casts course_id to a non-negative integer before `get_post()` |
| `get_post($course_id)` | `class-tsa-enquiry.php`, `validate_fields()` | Retrieves the course post to verify it is a published `tsa_course` |
| `esc_html($value)` | `class-tsa-enquiry.php`, `build_email_body()` | Escapes all user-supplied values before including them in the email body |
| `get_option('admin_email')` | `class-tsa-enquiry.php`, `deliver()` | Provides the From address for `wp_mail()` |
| `wp_mail($to, $subject, $body, $headers)` | `class-tsa-enquiry.php`, `deliver()` | Sends the enquiry email |
| `set_transient($key, $value, $expiry)` | `class-tsa-enquiry.php`, `check_rate_limit()` | Stores the IP-keyed submission counter |
| `get_transient($key)` | `class-tsa-enquiry.php`, `check_rate_limit()` | Reads the current submission count for the IP |
| `is_singular('tsa_course')` | `enquiry-form.php` | Detects course page context |
| `get_the_ID()` | `enquiry-form.php` | Gets the current course post ID |
| `home_url('/privacy-notice/')` | `enquiry-form.php` | Generates the privacy notice link without hardcoding a domain |
| `esc_url($url)` | `enquiry-form.php` | Escapes the privacy notice URL at output |
| `get_template_part('template-parts/forms/enquiry-form')` | Course detail template, Contact page template | Loads the form template part |

---

## Security Decisions

| Security check | Location | Rationale |
|---|---|---|
| `check_ajax_referer` called before any `$_POST` reads | `verify_nonce()`, first action in `handle_submission()` | Prevents CSRF. No field data is accessed before the nonce is confirmed, so no request can reach validation or delivery without a valid nonce. |
| Honeypot check returns success-shaped response on trigger | `check_honeypot()` | A distinct error response would let bots identify the honeypot and skip it. Returning a success shape removes that signal. |
| Rate limit uses hashed IP as transient key | `check_rate_limit()` | Prevents raw IP addresses from persisting as a personal data record beyond the transient expiry window, reducing privacy exposure. |
| IP taken from `REMOTE_ADDR` only; proxy header requires explicit opt-in via filter | `check_rate_limit()` | Prevents IP spoofing via `HTTP_X_FORWARDED_FOR` on deployments without a trusted reverse proxy. The decision to trust a proxy header must be explicitly documented and enabled, not assumed. |
| `sanitize_text_field` and `sanitize_textarea_field` on all user input before use | `validate_fields()` | Strips tags and normalises whitespace before any comparison or storage, preventing HTML or script injection via field values. |
| `absint` cast on `course_id` before passing to `get_post` | `validate_fields()` | Prevents type-confusion attacks where a crafted string value might behave unexpectedly as a post ID. |
| `esc_html` applied to all user-supplied values in email body | `build_email_body()` | Prevents HTML injection in the email body for clients that render HTML mail. |
| `wp_send_json_error` with HTTP 403 on nonce failure, before any further processing | `verify_nonce()` | Ensures that requests without a valid nonce are rejected before any field reading or database access. |
| `wp_send_json_error` with HTTP 429 on rate limit breach | `check_rate_limit()` | Returns a standard rate-limit status code, allowing upstream proxies or monitors to detect and act on abuse patterns. |
| Recipient email address never hardcoded; always resolved at runtime | `resolve_recipient()` | No email address can be accidentally committed to the repository. If the filter returns an invalid value, delivery is aborted and an error is logged. |
| Settings page restricted to `manage_options` capability | `TSA_Enquiry_Settings` | Only administrators can change the recipient. The option value is never rendered to unauthenticated users. |
| Settings page protected by `settings_fields` / `do_settings_sections` | `TSA_Enquiry_Settings` | Standard WordPress Settings API CSRF protection for the admin form. |
| Enquiry submissions not exposed through public REST endpoints | `class-tsa-enquiry.php` | Only the `wp_ajax_*` hooks are registered. No REST route is registered for enquiry submission or retrieval. |
| `enquiry.js` reads AJAX URL and nonce exclusively from `tsaEnquiry` object | `enquiry.js` | No URL or nonce is hardcoded in the script file; both are populated server-side by `wp_localize_script`, keeping them environment-independent and unguessable. |
| `enquiry.js` scoped to `[data-tsa-enquiry-form]` forms only | `enquiry.js` | Prevents the script from interfering with other form elements on the page, reducing the risk of unintended DOM manipulation. |
| `error_log` entries contain no PII from submission fields | `log_debug()`, `resolve_recipient()` | Operational logs record processing events (form type, error type) but not visitor name, phone, or message, satisfying Requirement 6.5 and the privacy rules in Documents 09 and 10. |
| No real email dispatched during automated tests | Test configuration | Tests use a `wp_mail` stub registered via the `phpmailer_init` action or a `pre_wp_mail` filter, ensuring the CI/CD pipeline never sends email to real addresses. |

---

## Testing Strategy

This section maps the testing approach to the TSA-FUN-039 to TSA-FUN-051 test cases from Document 11 and the correctness properties above. The project uses PHP for server-side code (WordPress 6.4+, PHP 8.1+) and vanilla JavaScript for the client. The recommended property-based testing library for PHP is **Eris** (a PHPUnit-compatible library for property-based testing); for JavaScript, **fast-check** is recommended.

### Dual testing approach

**Example-based unit and integration tests** (using PHPUnit for PHP, Jest for JavaScript) cover specific scenarios, error paths, and state transitions that do not vary meaningfully across a wide input space. These are the primary tests for AJAX flow, hook registration, settings page behaviour, and DOM state management.

**Property-based tests** (using Eris for PHP, fast-check for JavaScript) cover the nine correctness properties identified above. Each property test must run a minimum of 100 iterations. Each test is tagged with a comment in the format `Feature: tsa-enquiry-form, Property N: <property title>`.

The two approaches are complementary. Unit tests catch concrete bugs in specific paths; property tests verify universal rules across the full input space.

### PBT applicability assessment

Property-based testing is appropriate here because the feature has significant pure-function logic: PHP validation functions, the course select ordering logic, and the JavaScript value-preservation logic all take inputs and produce outputs where the input space is large and universal rules apply. PBT is not used for the WordPress hook registration checks, the settings page, the honeypot behaviour, or the CSS/visual requirements, which are tested as examples or smoke checks respectively.

### Test file locations

| Test file | Tests |
|---|---|
| `tests/unit/test-tsa-enquiry-validation.php` | PHPUnit + Eris property tests for Name length, Phone pattern, Message length, JSON response structure, rate limiter counter logic |
| `tests/unit/test-tsa-enquiry-delivery.php` | PHPUnit example tests for recipient resolution, email body assembly, wp_mail stub interactions (success/failure paths) |
| `tests/unit/test-tsa-enquiry-spam.php` | PHPUnit example tests for honeypot silent success; Eris property test for rate limit universal IP constraint |
| `tests/unit/test-tsa-enquiry-settings.php` | PHPUnit example tests for settings page registration, capability check, is_email validation, option storage |
| `tests/unit/test-enquiry-form-template.php` | PHPUnit + WP integration tests for course select alphabetical ordering (Eris), field presence, hidden field values, context detection |
| `tests/js/enquiry.test.js` | Jest + fast-check tests for all five UI states, value preservation property (fast-check), phone pattern property (fast-check), fetch lifecycle mocking |

### Mapping to TSA-FUN test cases

| Test ID | Test description | Test type | Maps to property / example test |
|---|---|---|---|
| TSA-FUN-039 | Valid form submission succeeds with confirmation | Integration | test-tsa-enquiry-delivery.php — delivery success example |
| TSA-FUN-040 | Required fields empty: blocked with field guidance | Example (JS + PHP) | enquiry.test.js — State 2; test-tsa-enquiry-validation.php — required field examples |
| TSA-FUN-041 | Invalid email format rejected | Not applicable | The form does not collect an email field; this test does not apply |
| TSA-FUN-042 | Invalid phone data rejected | Property | Property 2 — Phone validation is universal |
| TSA-FUN-043 | Excessively long input safely limited | Property | Properties 4, 5 — Name and Message length enforcement |
| TSA-FUN-044 | HTML/script-like input safely handled | Example | test-tsa-enquiry-validation.php — XSS input examples; sanitization confirmed by unit test |
| TSA-FUN-045 | Rapid duplicate submissions handled | Property | Property 6 — Rate limiting universal IP constraint |
| TSA-FUN-046 | Delivery failure: appropriate user response, logged | Example | test-tsa-enquiry-delivery.php — wp_mail false path example |
| TSA-FUN-047 | Administrator notification reaches recipient | Manual (staging) | Verified in staging environment with controlled email capture; not automated |
| TSA-FUN-048 | User confirmation (not applicable for Release 1) | Not applicable | The feature does not send a confirmation copy to the visitor |
| TSA-FUN-049 | Privacy notice / consent check | Example + Manual | test-enquiry-form-template.php — privacy link presence; manual review of link target and display |
| TSA-FUN-050 | Course enquiry: course context associated correctly | Example + Property | test-enquiry-form-template.php — course context detection; Property 7 — email body completeness |
| TSA-FUN-051 | Keyboard form completion | Manual | Manual keyboard test against rendered form in staging environment |

### Additional test notes

**wp_mail stubbing:** The test suite must register a `pre_wp_mail` filter or use the `phpmailer_init` hook to intercept all `wp_mail` calls and record arguments without dispatching real email. All delivery tests assert against the intercepted arguments. No test may send a real email to any address.

**Nonce handling in tests:** Integration tests must bootstrap the WordPress test environment (WP_UnitTestCase) to generate valid nonces. Tests that verify nonce rejection must call the AJAX handler with an intentionally absent or forged nonce value.

**Rate limiter isolation:** Each rate-limit test must delete the relevant transient before running to avoid cross-test contamination. The test should use a known, unique IP address string per test case.

**JavaScript test environment:** Jest with jsdom provides the DOM environment. `fetch` is mocked using `jest-fetch-mock` or a manual mock. `window.matchMedia` is mocked for reduced-motion tests.

**Accessibility checks (TSA-FUN-051):** Manual keyboard testing is the primary method for keyboard accessibility. Automated DOM assertions in `enquiry.test.js` verify `aria-required`, `aria-describedby`, `role="alert"`, and `aria-busy` attributes as a supporting check, but these do not replace manual testing.

