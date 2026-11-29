# Implementation Plan: TSA Enquiry Form

## Overview

Implement the enquiry form across two WordPress components following the dependency order
in the approved design: CSS first, then the plugin's settings class and AJAX handler,
then the plugin loader, then the theme template, then the JavaScript module, and finally
the conditional asset enqueue. All server-side code is PHP (WordPress Coding Standards);
all client-side code is vanilla JavaScript (ES2017+). Property-based tests use Eris (PHP)
and fast-check (JavaScript); unit/integration tests use PHPUnit and Jest.

---

## Tasks

- [ ] 1. Create `assets/css/components/form.css` — form styles
  - Create the directory `wordpress/wp-content/themes/tsa-theme/assets/css/components/`.
  - Create `form.css` with all ten logical sections described in the design: form container,
    field groups, labels (required asterisk via `--tsa-color-coral`), input/select/textarea
    base styles (`--tsa-radius-md`, `width: 100%`, border `--tsa-color-gray-200`), interactive
    states (focus `2px solid --tsa-color-teal`, hover, `.is-invalid` with `--tsa-color-coral`
    border + non-colour indicator, disabled), inline error messages (`role="alert"` revealed by
    JS, `--tsa-color-coral` text, `--tsa-text-sm`), submit button loading state (`.is-loading`
    hides label text via `visibility: hidden`, shows absolute spinner using `@keyframes` rotation
    with `--tsa-color-teal`), success region (`--tsa-color-aqua` tint, `--tsa-color-teal` text),
    summary error region (`--tsa-color-cream` background, `--tsa-color-coral` left border),
    honeypot off-screen container, and privacy notice paragraph.
  - Use only the four approved brand tokens and existing neutral tokens from `style.css`; introduce
    no new colour values.
  - Add a `@media (prefers-reduced-motion: reduce)` block that replaces the spinner `@keyframes`
    animation with an `opacity` pulse or static ellipsis.
  - _Requirements: 9.1, 9.2, 9.3, 9.4, 9.5, 9.6, 9.7, 8.3, 8.7_

- [ ] 2. Implement `class-tsa-enquiry-settings.php` — admin settings page
  - Create `wordpress/wp-content/plugins/tsa-core/includes/enquiry/class-tsa-enquiry-settings.php`.
  - Define class `TSA_Enquiry_Settings` with a public static `register()` method that hooks
    `admin_menu` to `register_settings_page` and `admin_init` to `register_fields`.
  - `register_settings_page()`: call `add_options_page()` with title "TSA Enquiry Settings",
    restricted to `manage_options` capability.
  - `register_fields()`: use the WordPress Settings API (`register_setting`, `add_settings_section`,
    `add_settings_field`) to bind a text input to the option key `tsa_enquiry_recipient_email`.
    Register a sanitize callback that calls `is_email()`; if the value is not a valid email, add
    an admin error notice via `add_settings_error` and return the previously stored value
    (discarding the invalid input), satisfying requirement 12.3.
  - Page template: call `settings_fields('tsa_enquiry_settings')` and `do_settings_sections()`
    for CSRF protection (Requirement 12.6).
  - The stored email is never rendered on any page visible to unauthenticated users (Requirement 12.7).
  - Add a PHPDoc block on the class documenting the `tsa_enquiry_recipient` filter with its name,
    expected return type `string`, and an example of registering a constant-based override in
    `wp-config.php` (Requirement 5.3).
  - Call `TSA_Enquiry_Settings::register()` at the end of the file, consistent with the plugin's
    static-class pattern.
  - _Requirements: 12.1, 12.2, 12.3, 12.5, 12.6, 12.7, 5.3_

- [ ] 3. Replace `class-tsa-enquiry.php` — full AJAX handler implementation
  - Rewrite `wordpress/wp-content/plugins/tsa-core/includes/enquiry/class-tsa-enquiry.php`,
    replacing the placeholder stub entirely.
  - Restructure `TSA_Enquiry` with one public static method (`register`) and the following
    private static methods called in pipeline order from `handle_submission`:

  - [ ] 3.1 Implement `register()` and `handle_submission()`
    - `register()`: hooks `wp_ajax_nopriv_tsa_submit_enquiry` and `wp_ajax_tsa_submit_enquiry`
      to `handle_submission`. Remove the existing no-op body. Retain the `TSA_Enquiry::register()`
      call at the end of the file.
    - `handle_submission()`: orchestrates the pipeline by calling each private method in sequence:
      `verify_nonce()` → `check_honeypot()` → `validate_fields()` → `check_rate_limit()` →
      `resolve_recipient()` → `build_email_body()` → `deliver()`. Calls `log_debug()` after a
      successful delivery when `WP_DEBUG` is true.
    - _Requirements: 3.1, 3.5, 3.8, 10.4, 10.5_

  - [ ] 3.2 Implement `verify_nonce()`
    - Call `check_ajax_referer('tsa_enquiry_submit', '_tsa_nonce')` as the absolute first action
      before any `$_POST` reads. On failure, set HTTP status 403 and exit via
      `wp_send_json_error(['message' => '...'], 403)`.
    - _Requirements: 3.1, 11.3_

  - [ ] 3.3 Implement `check_honeypot()`
    - Read `$_POST['tsa_website_check']` via `sanitize_text_field`. If non-empty, call
      `wp_send_json_success(['message' => '...'])` and exit without delivery — the success shape
      prevents bots from distinguishing this from a real submission.
    - _Requirements: 4.1, 11.6_

  - [ ] 3.4 Implement `validate_fields()`
    - Sanitize and validate all fields in one method; return an array of validated values on success
      or an array keyed by field name containing error strings on failure.
    - **Name**: `sanitize_text_field`; non-empty; max 100 characters after sanitization.
    - **Phone**: `sanitize_text_field`; non-empty; 7–20 characters; matches `^[\d\s\-\+\(\)]+$`.
    - **Message**: `sanitize_textarea_field`; optional; max 2000 characters after sanitization.
    - **form_type**: `sanitize_text_field`; must be `'course'` or `'general'`; return JSON error
      if neither.
    - **course_id**: `absint` cast; if non-zero, call `get_post()` and confirm the post exists,
      is published, and is `post_type === 'tsa_course'`; if not confirmable, set `course_id` to
      `0` and continue (do not reject the submission).
    - If any required field fails, return `wp_send_json_error(['fields' => $errors])` without
      proceeding to delivery.
    - _Requirements: 3.2, 3.3, 3.4, 3.5, 3.6, 3.7, 11.1, 11.7_

  - [ ]* 3.5 Write property test for `validate_fields()` — Phone pattern (Property 2)
    - **Property 2: Phone validation is universal**
    - **Validates: Requirements 2.3, 3.3**
    - File: `tests/unit/test-tsa-enquiry-validation.php` using Eris.
    - Generate arbitrary strings with `$gen->string()`. Assert that any string whose stripped
      length is 7–20 and whose characters are exclusively `0–9 \s \- \+ \( \)` is accepted; any
      other string is rejected with an error keyed to `phone`.
    - Tag: `Feature: tsa-enquiry-form, Property 2: Phone validation is universal`

  - [ ]* 3.6 Write property test for `validate_fields()` — Name length (Property 4)
    - **Property 4: Name field server-side length enforcement**
    - **Validates: Requirements 3.2**
    - File: `tests/unit/test-tsa-enquiry-validation.php` using Eris.
    - Generate strings of arbitrary length. Assert that any sanitized Name longer than 100
      characters produces a `name` key in the error array; any sanitized Name of 1–100 characters
      is accepted.
    - Tag: `Feature: tsa-enquiry-form, Property 4: Name field server-side length enforcement`

  - [ ]* 3.7 Write property test for `validate_fields()` — Message length (Property 5)
    - **Property 5: Message field server-side length enforcement**
    - **Validates: Requirements 3.6**
    - File: `tests/unit/test-tsa-enquiry-validation.php` using Eris.
    - Generate strings of arbitrary length. Assert that any sanitized Message longer than 2000
      characters produces a `message` key in the error array; any string of 2000 characters or
      fewer is accepted as a valid (optional) Message.
    - Tag: `Feature: tsa-enquiry-form, Property 5: Message field server-side length enforcement`

  - [ ]* 3.8 Write example unit tests for `validate_fields()` and JSON response shape (Property 9)
    - **Property 9: JSON response structure is always valid**
    - **Validates: Requirements 3.7, 3.8**
    - File: `tests/unit/test-tsa-enquiry-validation.php` using PHPUnit.
    - Cover: missing Name, missing Phone, invalid Phone patterns, over-length Name, over-length
      Message, disallowed `form_type`, invalid `course_id` (non-existent post treated as absent).
    - For each scenario assert that `wp_send_json_error` is called with a `fields` array containing
      exactly the expected keys, and that the response is `Content-Type: application/json`.

  - [ ] 3.9 Implement `check_rate_limit()`
    - Retrieve `$_SERVER['REMOTE_ADDR']` and validate with `filter_var($ip, FILTER_VALIDATE_IP)`.
      If validation fails, treat as an unrecognised IP and allow the request through (conservative
      default).
    - Build the transient key: `'tsa_enq_rate_' . md5($sanitized_ip)` — no raw IP appears in the
      key or value.
    - `get_transient($key)`: if count ≥ 5, call `wp_send_json_error(['message' => '...'], 429)`
      and exit.
    - Otherwise `set_transient($key, $count + 1, 3600)`.
    - Document in a code comment that trusting `HTTP_X_FORWARDED_FOR` requires explicit opt-in
      via a filter, per the security decisions in the design.
    - _Requirements: 4.2, 4.3, 4.4_

  - [ ]* 3.10 Write property test for `check_rate_limit()` — universal IP constraint (Property 6)
    - **Property 6: Rate limiting universal IP constraint**
    - **Validates: Requirements 4.2**
    - File: `tests/unit/test-tsa-enquiry-spam.php` using Eris.
    - For each generated valid IPv4 string, delete the relevant transient before the test run.
      Simulate 5 successful calls, then assert that the 6th call receives HTTP 429 and no delivery
      is attempted.
    - Tag: `Feature: tsa-enquiry-form, Property 6: Rate limiting universal IP constraint`

  - [ ]* 3.11 Write example unit tests for `check_honeypot()`
    - File: `tests/unit/test-tsa-enquiry-spam.php` using PHPUnit.
    - Assert that a non-empty honeypot value returns a `wp_send_json_success`-shaped response
      without invoking `wp_mail`.

  - [ ] 3.12 Implement `resolve_recipient()`
    - Call `get_option('tsa_enquiry_recipient_email', '')`, then `apply_filters('tsa_enquiry_recipient', $email)`.
    - If the result is empty or fails `is_email()`, call `error_log('TSA Enquiry: recipient not configured or invalid.')` (no PII), then `wp_send_json_error(['message' => '...'])` and exit.
    - Return the validated email string for use by `deliver()`.
    - _Requirements: 5.1, 5.2, 12.4_

  - [ ] 3.13 Implement `build_email_body()`
    - Accept the validated fields array. Retrieve the course post title with `get_the_title($course_id)`
      when `$course_id > 0`.
    - Apply `esc_html()` to Name, Phone, course title, and Message before concatenation.
    - Return a plain-text string containing each of those values on labelled lines.
    - _Requirements: 6.1, 11.2_

  - [ ] 3.14 Implement `deliver()`
    - Compose the subject: `'New ' . ucfirst($form_type) . ' Enquiry — ' . get_bloginfo('name')`.
    - Set `From` header using `get_option('admin_email')` — never hardcode a sender address.
    - Call `wp_mail($recipient, $subject, $body, $headers)`.
    - If `wp_mail` returns `false`, call `wp_send_json_error(['message' => 'Your enquiry could not be delivered. Please contact us at [contact link].'])` with a code comment marking `[contact link]` as a placeholder for replacement before launch.
    - If `wp_mail` returns `true`, call `wp_send_json_success(['message' => 'Thank you. We have received your enquiry and will be in touch.'])`.
    - _Requirements: 6.1, 6.2, 6.3, 6.4, 13.2, 13.3_

  - [ ]* 3.15 Write example unit tests for `resolve_recipient()` and `deliver()`
    - File: `tests/unit/test-tsa-enquiry-delivery.php` using PHPUnit.
    - Register a `pre_wp_mail` or `phpmailer_init` stub before each test; assert no real email is
      dispatched.
    - Cover: empty recipient → error response; invalid email → error response; valid recipient +
      `wp_mail` returns `true` → success response; valid recipient + `wp_mail` returns `false` →
      error response.
    - For the success path, assert the intercepted `wp_mail` arguments contain the correct
      `form_type` in the subject and that the body contains Name, Phone, and (when present) course
      title.
    - _Requirements: 6.3, 6.4, 6.5, 6.6_

  - [ ] 3.16 Implement `log_debug()`
    - When `WP_DEBUG` is true, write a one-line `error_log` entry that records `form_type` only.
      No visitor name, phone, or message is included.
    - _Requirements: 5.5, 6.5_

- [ ] 4. Checkpoint — plugin side complete
  - Ensure all PHPUnit and Eris tests in `tests/unit/` pass. Ask the user if any questions arise
    before proceeding to the theme files.

- [ ] 5. Wire `class-tsa-enquiry-settings.php` into the plugin loader
  - In `wordpress/wp-content/plugins/tsa-core/tsa-core.php`, add inside `tsa_core_load()`:
    ```php
    require_once TSA_CORE_DIR . 'includes/enquiry/class-tsa-enquiry-settings.php';
    ```
    Place this line before the existing `class-tsa-enquiry.php` require so the settings class
    is available when the enquiry handler resolves the recipient.
  - _Requirements: 12.1, 10.4, 10.5_

- [ ] 6. Create `template-parts/forms/enquiry-form.php` — HTML form template
  - Create the directory `wordpress/wp-content/themes/tsa-theme/template-parts/forms/`.
  - Create `enquiry-form.php` with the full template structure described in the design.

  - [ ] 6.1 Implement context detection and variable setup
    - At the top of the template, call `is_singular('tsa_course')`.
    - If true: `$course_id = get_the_ID(); $form_type = 'course';`.
    - If false: `$course_id = 0; $form_type = 'general';`.
    - Build the course select options: `WP_Query` with `post_type = 'tsa_course'`,
      `post_status = 'publish'`, `orderby = 'title'`, `order = 'ASC'`, `nopaging = true`.
    - If no published courses exist, render only the default option.
    - _Requirements: 1.4, 1.5, 3.4, 13.5_

  - [ ] 6.2 Render the form markup
    - Wrap in a `<section>` or `<div>` with `data-tsa-enquiry-form` attribute.
    - Add the accessible `<h2>` heading ("Course Enquiry" or "Make an Enquiry") and wire
      `<form aria-labelledby="...">` to it.
    - Render all fields in order: Name (`type="text"`, `required`, `aria-required="true"`,
      `autocomplete="name"`, `maxlength="100"`), Phone (`type="tel"`, `required`,
      `aria-required="true"`, `autocomplete="tel"`, `minlength="7"`, `maxlength="20"`), Course of
      Interest `<select>` with correct options and `selected` attribute when in course context,
      Message `<textarea maxlength="2000" rows="5">`.
    - Every visible control must have a matching `<label for="...">` / `id="..."` pair.
    - Add inline error container `<span>` after each required field, with a unique `id` referenced
      by `aria-describedby` on the field. Initially hidden by CSS.
    - Add four hidden fields: `form_type`, `course_id`, plus the nonce field via
      `wp_nonce_field('tsa_enquiry_submit', '_tsa_nonce', true, false)`.
    - Add the honeypot `<div aria-hidden="true">` containing `<input type="text" name="tsa_website_check">`.
      Honeypot positioning handled by `form.css`, not inline styles.
    - Add the privacy notice `<p>` with link to `esc_url(home_url('/privacy-notice/'))`.
    - Add the submit `<button type="submit" class="tsa-btn tsa-btn--primary">` with inner
      `<span>` for label text and hidden `<span class="tsa-btn-spinner" aria-hidden="true">`.
    - Add the success region `<div role="status" ...>` and summary error region
      `<div role="alert" ...>`, both outside `<form>` but inside the section wrapper, initially
      hidden.
    - Use `esc_html()`, `esc_attr()`, and `esc_url()` at every output point.
    - _Requirements: 1.1–1.10, 8.1, 8.2, 8.3, 8.7, 8.8, 13.1, 13.4_

  - [ ]* 6.3 Write integration test for template rendering — course select ordering (Property 1)
    - **Property 1: Course select alphabetical ordering**
    - **Validates: Requirements 1.5**
    - File: `tests/unit/test-enquiry-form-template.php` using PHPUnit + Eris and WP_UnitTestCase.
    - Generate sets of between 1 and 20 `tsa_course` posts with arbitrary titles. Load the template
      in both course and general context. Assert that the rendered `<option>` elements appear in
      ascending alphabetical order after the default "— Select a course —" option.
    - Tag: `Feature: tsa-enquiry-form, Property 1: Course select alphabetical ordering`

  - [ ]* 6.4 Write integration tests for form field presence and hidden field values (Property 8)
    - **Property 8: All form controls have programmatic labels**
    - **Validates: Requirements 1.1, 8.2**
    - File: `tests/unit/test-enquiry-form-template.php` using PHPUnit + WP_UnitTestCase.
    - In both general and course context, assert: every visible `<input>`, `<select>`, and
      `<textarea>` has a corresponding `<label>` with a matching `for`/`id` pair; `form_type`
      hidden field value matches context; `course_id` hidden field contains the correct post ID in
      course context and `0` in general context; privacy link `href` equals `home_url('/privacy-notice/')`;
      when no published courses exist, only the default option is rendered.
    - Tag: `Feature: tsa-enquiry-form, Property 8: All form controls have programmatic labels`

- [ ] 7. Create `assets/js/enquiry.js` — JavaScript form module
  - Create `wordpress/wp-content/themes/tsa-theme/assets/js/enquiry.js`.

  - [ ] 7.1 Implement module initialisation and form scoping
    - On `DOMContentLoaded`, find all elements with `[data-tsa-enquiry-form]` and initialise the
      module for each form independently.
    - Read `tsaEnquiry.ajaxUrl` and `tsaEnquiry.nonce` exclusively from the `window.tsaEnquiry`
      object; never hardcode a URL or nonce value.
    - Detect `window.matchMedia('(prefers-reduced-motion: reduce)')` once at init time and store
      the result for use by all state transitions.
    - _Requirements: 7.1, 7.11, 10.3_

  - [ ] 7.2 Implement client-side validation (State 2)
    - On submit, prevent default and validate Name (non-empty) and Phone (non-empty; matches
      `/^[\d\s\-\+\(\)]{7,20}$/`).
    - For each failing field: insert or update an inline error message adjacent to the field, set
      `role="alert"` on the error container, wire `aria-describedby` from the field to the error
      container id, add `.is-invalid` CSS class to the field, and preserve the entered value.
    - When a field is corrected (on `input` or `change` event), remove the error message, remove
      `.is-invalid`, and clear `aria-describedby`.
    - If any error exists, move keyboard focus (`element.focus()`) to the first errored field.
    - If `prefers-reduced-motion` is false, apply a brief transition class when showing/hiding
      error messages.
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5, 2.6, 2.8, 8.4_

  - [ ] 7.3 Implement the submitting state (State 3) and AJAX dispatch
    - On validation pass: disable the submit button, set `aria-busy="true"` on it, replace its
      visible label with a visually hidden "Submitting…" span and reveal the `.tsa-btn-spinner`.
    - Serialise the form via `FormData`; append `action: 'tsa_submit_enquiry'` and the nonce value
      read from `tsaEnquiry.nonce`.
    - Send via `fetch(tsaEnquiry.ajaxUrl, { method: 'POST', body: formData })`.
    - _Requirements: 7.1, 7.2, 7.3, 2.7, 8.6_

  - [ ] 7.4 Implement success state (State 4)
    - When `fetch` resolves and the JSON body has `success: true`: hide the form fields section,
      reveal the success region, populate it with the message text from `data.data.message`, and
      (unless `prefers-reduced-motion`) scroll the region into view with
      `scrollIntoView({ behavior: 'smooth' })`. Move keyboard focus to the success region.
    - _Requirements: 7.4, 8.5_

  - [ ] 7.5 Implement error state (State 5) — field errors, summary errors, network failures
    - When the JSON body has `success: false` and `data.data.fields` is present: apply per-field
      inline error treatment (same as State 2) for each named field; move focus to the first
      errored field.
    - When the JSON body has `success: false` and only `data.data.message` is present: reveal the
      summary error region with `role="alert"`, populate with the message, move focus to it.
    - When `fetch` rejects or the response is non-200 with no parseable JSON: display a generic
      summary error message ("Something went wrong. Please try again or contact us at [contact link].").
    - In all error sub-cases: restore the submit button to its active state (remove `disabled`,
      remove `aria-busy`, restore the label span, hide the spinner).
    - Preserve Name, Phone, and Message field values in all error sub-cases.
    - _Requirements: 7.5, 7.6, 7.7, 7.8, 7.9, 8.4, 8.5_

  - [ ]* 7.6 Write Jest + fast-check property test — value preservation (Property 3)
    - **Property 3: Valid field values survive a submission error**
    - **Validates: Requirements 2.8, 7.9**
    - File: `tests/js/enquiry.test.js` using Jest + fast-check and jsdom.
    - Generate arbitrary non-empty strings for Name, Phone (valid pattern), and Message. Mock
      `fetch` to return various error responses (field errors, summary errors, network rejection).
      After the error handler runs, assert that the DOM values of the Name, Phone, and Message
      inputs are unchanged.
    - Tag: `Feature: tsa-enquiry-form, Property 3: Valid field values survive a submission error`

  - [ ]* 7.7 Write Jest + fast-check property test — Phone pattern (Property 2, JS side)
    - **Property 2: Phone validation is universal (JS)**
    - **Validates: Requirements 2.3**
    - File: `tests/js/enquiry.test.js` using Jest + fast-check.
    - Generate strings over the full Unicode space. Assert that the client-side validation regex
      `^[\d\s\-\+\(\)]{7,20}$` accepts exactly those strings whose stripped length is 7–20 and
      contain only allowed characters; all others are rejected.
    - Tag: `Feature: tsa-enquiry-form, Property 2: Phone validation is universal`

  - [ ]* 7.8 Write Jest example tests for all five UI states and reduced-motion handling
    - File: `tests/js/enquiry.test.js` using Jest + jsdom + jest-fetch-mock.
    - Cover: idle initial state; validation failure moves focus to first error; submitting state
      disables button and sets `aria-busy`; success response hides form and reveals success region;
      field-error response applies per-field errors; summary-error response reveals alert region;
      network rejection displays generic error; button restored after error; reduced-motion flag
      skips scroll and transition classes.
    - _Requirements: 7.1–7.11, 8.4, 8.5, 8.6_

- [ ] 8. Checkpoint — theme assets complete
  - Ensure all Jest tests in `tests/js/` pass. Confirm `enquiry.js` does not interact with any
    form that lacks `[data-tsa-enquiry-form]`. Ask the user if questions arise.

- [ ] 9. Add conditional asset enqueue to `functions.php`
  - In `wordpress/wp-content/themes/tsa-theme/functions.php`, add two new functions after
    `tsa_enqueue_assets()`.
  - **`tsa_is_enquiry_form_page()`**: returns `true` when `is_singular('tsa_course')` or
    `is_page('contact')` is true. Add a code comment noting that the contact page slug may need
    to match a future site option once that decision is confirmed.
  - **`tsa_enqueue_enquiry_assets()`**: hooked to `wp_enqueue_scripts`. Guard with
    `tsa_is_enquiry_form_page()`. Inside the guard:
    - `wp_enqueue_style('tsa-enquiry-form-style', TSA_THEME_URL . '/assets/css/components/form.css', ['tsa-theme-style'], TSA_THEME_VERSION)`.
    - `wp_enqueue_script('tsa-enquiry-form-script', TSA_THEME_URL . '/assets/js/enquiry.js', [], TSA_THEME_VERSION, ['strategy' => 'defer', 'in_footer' => true])`.
    - `wp_localize_script('tsa-enquiry-form-script', 'tsaEnquiry', ['ajaxUrl' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('tsa_enquiry_submit')])`.
  - _Requirements: 10.1, 10.2, 10.3, 10.6_

- [ ] 10. Write example unit test for settings page
  - File: `tests/unit/test-tsa-enquiry-settings.php` using PHPUnit + WP_UnitTestCase.
  - Cover: settings page is registered under `manage_options`; saving a valid email stores it via
    `update_option`; saving an invalid email displays an admin error notice and discards the value;
    `get_option('tsa_enquiry_recipient_email')` returns the last saved valid value after a failed
    save attempt.
  - _Requirements: 12.1, 12.2, 12.3, 12.5_

- [ ] 11. Final checkpoint — full test suite
  - Run the complete test suite: PHPUnit (all files in `tests/unit/`), Jest (`tests/js/`).
  - Ensure all required (non-optional) sub-tasks pass. Record any skipped optional property tests
    with a note.
  - Ensure all WordPress Coding Standards checks pass on the new and modified PHP files.
  - Ask the user if any questions arise before marking the feature complete.

---

## Notes

- Tasks marked with `*` are optional property-based or supplementary unit tests. They can be
  skipped for a faster MVP but are strongly recommended for the validation and rate-limiting logic.
- The design has a full Correctness Properties section; each `*` property test sub-task references
  the relevant property number and requirement clause.
- No real email is dispatched during any test run. All `wp_mail` calls must be intercepted via
  `pre_wp_mail` filter or `phpmailer_init` hook before each delivery test.
- Each rate-limit test must delete its transient before running to avoid cross-test contamination.
- `enquiry.js` must be scoped exclusively to `[data-tsa-enquiry-form]` elements.
- The enquiry recipient is never hardcoded; it is resolved at run time via filter and admin option.
- The placeholder text `[contact link]` in the delivery failure message must be marked with a code
  comment and replaced with verified contact information before production launch.
- The contact page detection in `tsa_is_enquiry_form_page()` uses `is_page('contact')` as a
  reasonable interim; this should be revisited once the final page assignment is confirmed.

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1"] },
    { "id": 1, "tasks": ["2", "3.1"] },
    { "id": 2, "tasks": ["3.2", "3.3"] },
    { "id": 3, "tasks": ["3.4"] },
    { "id": 4, "tasks": ["3.5", "3.6", "3.7", "3.8"] },
    { "id": 5, "tasks": ["3.9"] },
    { "id": 6, "tasks": ["3.10", "3.11"] },
    { "id": 7, "tasks": ["3.12"] },
    { "id": 8, "tasks": ["3.13", "3.15"] },
    { "id": 9, "tasks": ["3.14"] },
    { "id": 10, "tasks": ["3.16"] },
    { "id": 11, "tasks": ["4"] },
    { "id": 12, "tasks": ["5", "6.1"] },
    { "id": 13, "tasks": ["6.2"] },
    { "id": 14, "tasks": ["6.3", "6.4"] },
    { "id": 15, "tasks": ["7.1"] },
    { "id": 16, "tasks": ["7.2", "7.3"] },
    { "id": 17, "tasks": ["7.4", "7.5"] },
    { "id": 18, "tasks": ["7.6", "7.7", "7.8"] },
    { "id": 19, "tasks": ["8"] },
    { "id": 20, "tasks": ["9", "10"] },
    { "id": 21, "tasks": ["11"] }
  ]
}
```
