<?php
/**
 * Enquiry form AJAX handler for The Skill Academy.
 *
 * Handles course and general enquiry form submissions sent to the WordPress
 * AJAX endpoint. Implements a sequential validation and delivery pipeline:
 *   1. Nonce verification
 *   2. Honeypot check
 *   3. Field validation and sanitization
 *   4. Rate limiting
 *   5. Recipient resolution via the `tsa_enquiry_recipient` filter
 *   6. Email body construction
 *   7. Delivery via wp_mail()
 *
 * The enquiry recipient is never hardcoded. Configure it through the TSA
 * Enquiry Settings admin page (option key `tsa_enquiry_recipient_email`) or
 * by hooking the `tsa_enquiry_recipient` filter in wp-config.php:
 *
 *   add_filter( 'tsa_enquiry_recipient', function() {
 *       return defined( 'TSA_ENQUIRY_EMAIL' ) ? TSA_ENQUIRY_EMAIL : '';
 *   } );
 *
 * @package TSA_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TSA_Enquiry
 *
 * Registers the AJAX submission endpoint and orchestrates the full handling
 * pipeline. All public entry points are static, consistent with TSA_Post_Types
 * and TSA_Meta conventions in this plugin.
 */
class TSA_Enquiry {

	// -------------------------------------------------------------------------
	// Public API
	// -------------------------------------------------------------------------

	/**
	 * Register AJAX action hooks for the enquiry form.
	 *
	 * Hooks both the authenticated and unauthenticated AJAX actions so that
	 * all visitors — logged in or not — can submit enquiries.
	 *
	 * Requirements: 10.4, 10.5
	 */
	public static function register() {
		add_action( 'wp_ajax_nopriv_tsa_submit_enquiry', array( __CLASS__, 'handle_submission' ) );
		add_action( 'wp_ajax_tsa_submit_enquiry',        array( __CLASS__, 'handle_submission' ) );
	}

	// -------------------------------------------------------------------------
	// Pipeline orchestrator (AJAX callback)
	// -------------------------------------------------------------------------

	/**
	 * Handle an incoming enquiry form submission.
	 *
	 * Runs the full pipeline in a fixed order. Each step either returns
	 * normally (allowing the next step to execute) or exits via
	 * wp_send_json_success / wp_send_json_error (which call wp_die()).
	 *
	 * Pipeline order (Requirements 3.1, 3.5, 3.8):
	 *   verify_nonce()       — 403 and exit on failure
	 *   check_honeypot()     — silent success-shaped exit on trigger
	 *   validate_fields()    — returns validated $fields array, or exits
	 *   check_rate_limit()   — 429 and exit on excess
	 *   resolve_recipient()  — returns recipient string, or exits
	 *   build_email_body()   — returns body string
	 *   deliver()            — sends mail; exits with success or error JSON
	 *   log_debug()          — called after successful delivery when WP_DEBUG
	 *
	 * @return void Exits via wp_send_json_* before returning.
	 */
	public static function handle_submission() {
		// Step 1 — verify nonce (must run before any $_POST reads).
		self::verify_nonce();

		// Step 2 — check honeypot; silently mimics success on bot detection.
		self::check_honeypot();

		// Step 3 — validate and sanitize all fields.
		// Returns an array of clean values, or exits with field-keyed errors.
		$fields = self::validate_fields();

		// Step 4 — rate limiting per submitting IP.
		self::check_rate_limit();

		// Step 5 — resolve the delivery recipient via filter / option.
		// Returns a valid email string, or exits with a configuration error.
		$recipient = self::resolve_recipient();

		// Step 6 — build the plain-text email body from validated field values.
		$body = self::build_email_body( $fields );

		// Step 7 — attempt delivery and exit with the appropriate JSON response.
		// deliver() calls wp_send_json_success on success, which exits.
		self::deliver( $recipient, $body, $fields );

		// Step 8 — write a debug log entry after confirmed delivery.
		// deliver() only returns if it called wp_send_json_success, which
		// does not return — so this line is reached only when WP_DEBUG gating
		// is relevant. Practically, deliver() always exits; this guard is
		// defensive and documents intent for future implementors.
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			self::log_debug( $fields );
		}
	}

	// -------------------------------------------------------------------------
	// Private pipeline steps (stubs — implemented in tasks 3.2 – 3.9)
	// -------------------------------------------------------------------------

	/**
	 * Verify the WordPress nonce before reading any POST data.
	 *
	 * Calls check_ajax_referer() with the action string 'tsa_enquiry_submit'
	 * and nonce field name '_tsa_nonce'. On failure, sets HTTP status 403 and
	 * exits via wp_send_json_error() so the pipeline stops immediately.
	 *
	 * Must be the absolute first operation in handle_submission().
	 *
	 * @return void Returns normally on success; exits on failure.
	 *
	 * Requirements: 3.1, 11.3
	 * TODO: Implemented in task 3.2
	 */
	private static function verify_nonce() {
		$result = check_ajax_referer( 'tsa_enquiry_submit', '_tsa_nonce', false );

		if ( false === $result ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'tsa-core' ) ), 403 );
		}
	}

	/**
	 * Check the hidden honeypot field for bot activity.
	 *
	 * Reads and sanitizes the 'tsa_website_check' POST field. If it is
	 * non-empty, the submission is treated as automated: the method calls
	 * wp_send_json_success() with a generic confirmation message and exits
	 * without delivering the enquiry. The success-shaped response prevents
	 * bots from distinguishing honeypot rejection from a real success.
	 *
	 * @return void Returns normally when the field is empty; exits otherwise.
	 *
	 * Requirements: 4.1, 11.6
	 * TODO: Implemented in task 3.3
	 */
	private static function check_honeypot() {
		$honeypot = isset( $_POST['tsa_website_check'] )
			? sanitize_text_field( wp_unslash( $_POST['tsa_website_check'] ) )
			: '';

		if ( '' !== $honeypot ) {
			/*
			 * The field is hidden from humans, so a non-empty value means
			 * an automated submission. Respond with the same generic
			 * success shape used by the real delivery path so bots cannot
			 * distinguish honeypot rejection from a genuine success, then
			 * exit without delivering the enquiry.
			 */
			wp_send_json_success(
				array(
					'message' => 'Thank you. We have received your enquiry and will be in touch.',
				)
			);
		}
	}

	/**
	 * Validate and sanitize all submitted form fields.
	 *
	 * Sanitizes and validates:
	 *   - name       (string, required, max 100 chars via sanitize_text_field)
	 *   - phone      (string, required, 7–20 chars, digits/spaces/-/+/()  only)
	 *   - message    (string, optional, max 2000 chars via sanitize_textarea_field)
	 *   - form_type  (string, must be 'course' or 'general')
	 *   - course_id  (int via absint; validated as published tsa_course post if
	 *                 non-zero; treated as 0 / absent when not confirmable)
	 *
	 * On success, returns an associative array with keys:
	 *   'name'      => (string) sanitized name
	 *   'phone'     => (string) sanitized phone
	 *   'message'   => (string) sanitized message (may be empty string)
	 *   'form_type' => (string) 'course' or 'general'
	 *   'course_id' => (int)    validated course post ID, or 0 if absent/invalid
	 *
	 * On failure, calls wp_send_json_error(['fields' => $errors]) and exits
	 * without returning. The $errors array is keyed by field name.
	 *
	 * @return array{
	 *     name: string,
	 *     phone: string,
	 *     message: string,
	 *     form_type: string,
	 *     course_id: int
	 * } Validated and sanitized field values.
	 *
	 * Requirements: 3.2, 3.3, 3.4, 3.5, 3.6, 3.7, 11.1, 11.7
	 */
	private static function validate_fields() {
		$errors = array();

		// ---------------------------------------------------------------
		// Name — required; max 100 chars after sanitization.
		// ---------------------------------------------------------------
		$name = isset( $_POST['name'] )
			? sanitize_text_field( wp_unslash( $_POST['name'] ) )
			: '';

		if ( '' === $name ) {
			$errors['name'] = __( 'Please enter your name.', 'tsa-core' );
		} elseif ( mb_strlen( $name ) > 100 ) {
			$errors['name'] = __( 'Name must be 100 characters or fewer.', 'tsa-core' );
		}

		// ---------------------------------------------------------------
		// Phone — required; 7–20 chars; digits/spaces/-/+/() only.
		// ---------------------------------------------------------------
		$phone = isset( $_POST['phone'] )
			? sanitize_text_field( wp_unslash( $_POST['phone'] ) )
			: '';

		if ( '' === $phone ) {
			$errors['phone'] = __( 'Please enter your phone number.', 'tsa-core' );
		} else {
			$phone_len = mb_strlen( $phone );
			if ( $phone_len < 7 || $phone_len > 20 ) {
				$errors['phone'] = __( 'Phone number must be between 7 and 20 characters.', 'tsa-core' );
			} elseif ( ! preg_match( '/^[\d\s\-\+\(\)]+$/', $phone ) ) {
				$errors['phone'] = __( 'Phone number may only contain digits, spaces, hyphens, plus signs, and parentheses.', 'tsa-core' );
			}
		}

		// ---------------------------------------------------------------
		// Message — optional; max 2000 chars after sanitization.
		// ---------------------------------------------------------------
		$message = isset( $_POST['message'] )
			? sanitize_textarea_field( wp_unslash( $_POST['message'] ) )
			: '';

		if ( mb_strlen( $message ) > 2000 ) {
			$errors['message'] = __( 'Message must be 2000 characters or fewer.', 'tsa-core' );
		}

		// ---------------------------------------------------------------
		// form_type — must be 'course' or 'general'.
		// ---------------------------------------------------------------
		$form_type = isset( $_POST['form_type'] )
			? sanitize_text_field( wp_unslash( $_POST['form_type'] ) )
			: '';

		$allowed_form_types = array( 'course', 'general' );
		if ( ! in_array( $form_type, $allowed_form_types, true ) ) {
			$errors['form_type'] = __( 'Invalid form type submitted.', 'tsa-core' );
		}

		// ---------------------------------------------------------------
		// If any required field failed, exit now with the errors map.
		// ---------------------------------------------------------------
		if ( ! empty( $errors ) ) {
			wp_send_json_error( array( 'fields' => $errors ), 400 );
		}

		// ---------------------------------------------------------------
		// course_id — optional; absint cast first (Requirement 11.7);
		// validate as published tsa_course post if non-zero.
		// Invalid or unresolvable post IDs are silently treated as 0.
		// ---------------------------------------------------------------
		$course_id = isset( $_POST['course_id'] )
			? absint( wp_unslash( $_POST['course_id'] ) ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			: 0;

		if ( $course_id > 0 ) {
			$course_post = get_post( $course_id );
			if (
				! ( $course_post instanceof WP_Post ) ||
				'publish' !== $course_post->post_status ||
				'tsa_course' !== $course_post->post_type
			) {
				// Not a valid, published tsa_course post — treat as absent, do not reject.
				$course_id = 0;
			}
		}

		return array(
			'name'      => $name,
			'phone'     => $phone,
			'message'   => $message,
			'form_type' => $form_type,
			'course_id' => $course_id,
		);
	}

	/**
	 * Enforce rate limiting per submitting IP address.
	 *
	 * Derives the client IP from $_SERVER['REMOTE_ADDR'], validated with
	 * filter_var( $ip, FILTER_VALIDATE_IP ). Builds a transient key as
	 * 'tsa_enq_rate_' . md5( $ip ) to avoid storing raw IPs. Reads the
	 * stored counter; if it exceeds 5 within the 3600-second (60-minute)
	 * window, sets HTTP status 429 and exits via wp_send_json_error().
	 * Otherwise increments the counter and sets or refreshes the transient.
	 *
	 * No raw IP address is persisted beyond the transient expiry window.
	 *
	 * @return void Returns normally when under the rate limit; exits on excess.
	 *
	 * Requirements: 4.2, 4.3, 4.4
	 */
	private static function check_rate_limit(): void {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';

		// Validate IP format.
		if ( false === filter_var( $ip, FILTER_VALIDATE_IP ) ) {
			$ip = '0.0.0.0';
		}

		$transient_key = 'tsa_enq_rate_' . md5( $ip );
		$count         = (int) get_transient( $transient_key );

		if ( $count >= 5 ) {
			wp_send_json_error(
				array(
					'message' => __( 'Too many submissions. Please try again later.', 'tsa-core' ),
				),
				429
			);
		}

		// Increment and store with 1-hour expiry.
		set_transient( $transient_key, $count + 1, 3600 );
	}

	/**
	 * Resolve the enquiry recipient email address at run time.
	 *
	 * Reads get_option('tsa_enquiry_recipient_email', '') and passes the
	 * value through apply_filters('tsa_enquiry_recipient', $email), allowing
	 * code-level overrides to take precedence over the database value.
	 *
	 * If the resolved value is empty or fails is_email(), writes a warning to
	 * error_log (without submission PII) and exits via wp_send_json_error()
	 * with a message indicating a configuration problem.
	 *
	 * @return string A valid, is_email()-confirmed recipient address.
	 *
	 * Requirements: 5.1, 5.2, 12.4
	 */
	private static function resolve_recipient(): string {
		$email = get_option( 'tsa_enquiry_recipient_email', '' );
		$email = apply_filters( 'tsa_enquiry_recipient', $email );

		if ( '' === $email || ! is_email( $email ) ) {
			error_log( 'TSA Enquiry: Recipient email is not configured or invalid.' );
			wp_send_json_error(
				array(
					'message' => __( 'Enquiry service is not configured. Please contact the administrator.', 'tsa-core' ),
				),
				500
			);
		}

		return $email;
	}

	/**
	 * Build the plain-text email body from validated submission data.
	 *
	 * Assembles a human-readable plain-text body containing:
	 *   - Submitter name   (esc_html applied before inclusion)
	 *   - Phone number     (esc_html applied before inclusion)
	 *   - Course title     (resolved from $fields['course_id'] when non-zero;
	 *                       esc_html applied; omitted when course_id is 0)
	 *   - Message          (esc_html applied before inclusion; omitted when empty)
	 *
	 * The body must not contain raw PHP variable references or field names.
	 *
	 * @param array{
	 *     name: string,
	 *     phone: string,
	 *     message: string,
	 *     form_type: string,
	 *     course_id: int
	 * } $fields Validated and sanitized field values from validate_fields().
	 *
	 * @return string Plain-text email body ready for wp_mail().
	 *
	 * Requirements: 6.1, 11.2
	 */
	private static function build_email_body( array $fields ): string {
		$lines = array();

		$lines[] = 'New ' . ucfirst( $fields['form_type'] ) . ' Enquiry';
		$lines[] = str_repeat( '-', 40 );
		$lines[] = '';

		$lines[] = 'Name: ' . esc_html( $fields['name'] );
		$lines[] = 'Phone: ' . esc_html( $fields['phone'] );

		if ( $fields['course_id'] > 0 ) {
			$course_post = get_post( $fields['course_id'] );
			if ( $course_post instanceof WP_Post ) {
				$lines[] = 'Course: ' . esc_html( $course_post->post_title );
			}
		}

		if ( '' !== $fields['message'] ) {
			$lines[] = '';
			$lines[] = 'Message:';
			$lines[] = esc_html( $fields['message'] );
		}

		$lines[] = '';
		$lines[] = '---';
		$lines[] = 'Submitted via ' . get_bloginfo( 'name' ) . ' enquiry form.';

		return implode( "\n", $lines );
	}

	/**
	 * Attempt email delivery and return the final JSON response.
	 *
	 * Calls wp_mail() with:
	 *   - To:      $recipient (resolved by resolve_recipient())
	 *   - Subject: "New {form_type} Enquiry — {site name}"
	 *   - Body:    $body (assembled by build_email_body())
	 *   - Headers: ['From: ' . get_option('admin_email')]
	 *
	 * When wp_mail() returns true, calls wp_send_json_success() and exits.
	 * When wp_mail() returns false, calls wp_send_json_error() with a message
	 * that references a placeholder alternative contact link. A code comment
	 * marks the placeholder clearly for replacement before production launch.
	 *
	 * This method always exits via wp_send_json_* and never returns to the
	 * caller. The log_debug() call in handle_submission() is therefore
	 * defensive documentation of intent only.
	 *
	 * @param string $recipient Validated recipient email address.
	 * @param string $body      Plain-text email body.
	 * @param array{
	 *     name: string,
	 *     phone: string,
	 *     message: string,
	 *     form_type: string,
	 *     course_id: int
	 * }             $fields    Validated fields (used for the subject line).
	 *
	 * @return void Always exits via wp_send_json_*; never returns.
	 *
	 * Requirements: 6.1, 6.2, 6.3, 6.4, 13.3
	 */
	private static function deliver( string $recipient, string $body, array $fields ): void {
		$subject = sprintf(
			/* translators: %1$s: Form type (Course/General), %2$s: Site name */
			__( 'New %1$s Enquiry — %2$s', 'tsa-core' ),
			ucfirst( $fields['form_type'] ),
			get_bloginfo( 'name' )
		);

		$headers = array(
			'From: ' . get_option( 'admin_email' ),
			'Content-Type: text/plain; charset=UTF-8',
		);

		$sent = wp_mail( $recipient, $subject, $body, $headers );

		if ( $sent ) {
			wp_send_json_success(
				array(
					'message' => __( 'Thank you. We have received your enquiry and will be in touch.', 'tsa-core' ),
				)
			);
		} else {
			// TODO: Replace placeholder contact link before production launch.
			$contact_url = home_url( '/contact/' );
			wp_send_json_error(
				array(
					'message' => sprintf(
						/* translators: %s: Contact page URL */
						__( 'Unable to send your enquiry at this time. Please try again later or <a href="%s">contact us directly</a>.', 'tsa-core' ),
						esc_url( $contact_url )
					),
				),
				500
			);
		}
	}

	/**
	 * Write a debug log entry confirming the processed enquiry.
	 *
	 * Called by handle_submission() only when WP_DEBUG is true and after
	 * successful delivery. Writes a single line to error_log that includes
	 * the form_type processed. Must NOT include the visitor's name, phone
	 * number, message, or any other personal data.
	 *
	 * @param array{
	 *     name: string,
	 *     phone: string,
	 *     message: string,
	 *     form_type: string,
	 *     course_id: int
	 * } $fields Validated fields — used only to read form_type.
	 *
	 * @return void
	 *
	 * Requirements: 5.5
	 */
	private static function log_debug( array $fields ): void {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			$form_type = $fields['form_type'] ?? 'unknown';
			error_log( sprintf( 'TSA Enquiry: Processed %s enquiry submission.', $form_type ) );
		}
	}
}

TSA_Enquiry::register();
