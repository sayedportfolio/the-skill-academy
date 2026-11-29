<?php
/**
 * Abstract base class for all TSA meta box handlers.
 *
 * Every CPT meta box class extends this base and inherits shared nonce
 * verification, capability checking, and input-sanitization helpers.
 * Child classes implement their own registration, rendering, and saving
 * logic while this class enforces the security contract on every save.
 *
 * Hook-binding pattern for child classes
 * ----------------------------------------
 * Child classes MUST implement `register()` as follows to bind their
 * instance to the correct WordPress actions:
 *
 *   public static function register(): void {
 *       $instance = new static();
 *       add_action( 'add_meta_boxes', [ $instance, 'register_meta_boxes' ] );
 *       add_action( 'save_post_' . $instance->post_type, [ $instance, 'save_meta' ] );
 *   }
 *
 * Using `new static()` (late static binding) ensures the concrete child
 * class is instantiated even when `register()` is called through the
 * parent reference. The `save_post_{post_type}` hook restricts save
 * processing to the CPT that the child class owns (Requirement 3.11).
 *
 * @package TSA_Core\Admin
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Abstract base class that all TSA CPT meta box handlers must extend.
 *
 * Provides:
 * - Shared nonce, capability, autosave, and revision pre-save checks.
 * - Sanitization helpers for every field type used across CPT meta boxes.
 * - A nonce-field render helper that delegates to `wp_nonce_field()`.
 *
 * Child classes must supply:
 * - `$post_type`    — the CPT slug this handler belongs to.
 * - `$nonce_action` — a unique nonce action string for this CPT.
 * - `$nonce_name`   — the HTML name attribute for the nonce input.
 *
 * And must implement the three abstract methods:
 * - `register()`           — static factory; binds hooks via `add_action()`.
 * - `register_meta_boxes()` — calls `add_meta_box()` for this CPT.
 * - `save_meta()`          — persists meta after `pre_save_checks()`.
 *
 * @since 1.0.0
 */
abstract class TSA_Meta_Box_Base {

	// -------------------------------------------------------------------------
	// Properties — set by the child constructor.
	// -------------------------------------------------------------------------

	/**
	 * The post type slug this handler is registered for (e.g. `tsa_course`).
	 *
	 * Child constructors MUST set this before `register()` calls `add_action()`,
	 * because the value is used in the `save_post_{post_type}` hook name.
	 *
	 * @since 1.0.0
	 * @var   string
	 */
	protected string $post_type = '';

	/**
	 * Unique nonce action string used when generating and verifying the nonce.
	 *
	 * Must be unique per CPT to prevent cross-box nonce reuse.
	 * Example: `'tsa_save_course_meta'`.
	 *
	 * @since 1.0.0
	 * @var   string
	 */
	protected string $nonce_action = '';

	/**
	 * HTML `name` attribute value for the nonce input field.
	 *
	 * Example: `'tsa_course_meta_nonce'`.
	 *
	 * @since 1.0.0
	 * @var   string
	 */
	protected string $nonce_name = '';

	// -------------------------------------------------------------------------
	// Abstract methods — child classes MUST implement all three.
	// -------------------------------------------------------------------------

	/**
	 * Static factory method: instantiate the child class and bind WordPress hooks.
	 *
	 * Implementations MUST follow the documented hook-binding pattern (see file
	 * PHPDoc above), binding `add_meta_boxes` to `register_meta_boxes()` and
	 * `save_post_{post_type}` to `save_meta()`.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	abstract public static function register(): void;

	/**
	 * Register this CPT's meta boxes via `add_meta_box()`.
	 *
	 * Hooked to `add_meta_boxes` by `register()`. Implementations call
	 * `add_meta_box()` for each logical panel required for the CPT.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	abstract public function register_meta_boxes(): void;

	/**
	 * Persist submitted meta values when the post is saved.
	 *
	 * Hooked to `save_post_{post_type}` by `register()`. Implementations MUST
	 * call `pre_save_checks( $post_id )` first and return early when it returns
	 * `false`. On `true`, each field value is sanitized and stored with
	 * `update_post_meta()`.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id The ID of the post being saved.
	 * @return void
	 */
	abstract public function save_meta( int $post_id ): void;

	// -------------------------------------------------------------------------
	// Concrete helpers — shared by all child classes.
	// -------------------------------------------------------------------------

	/**
	 * Run all pre-save security and context checks.
	 *
	 * Returns `false` (abort save) in any of these conditions:
	 * - The nonce field is absent from `$_POST`.
	 * - The nonce is present but fails `wp_verify_nonce()`.
	 * - `current_user_can( 'edit_post', $post_id )` returns `false`.
	 * - WordPress is currently processing an autosave (`DOING_AUTOSAVE`).
	 * - The post ID refers to a post revision (`wp_is_post_revision()`).
	 *
	 * Requirements 3.1, 3.2, 3.3, 3.10.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id The ID of the post being saved.
	 * @return bool `true` when it is safe to proceed; `false` to abort.
	 */
	protected function pre_save_checks( int $post_id ): bool {
		// Nonce absent or invalid — Requirement 3.1 and 3.2.
		if (
			! isset( $_POST[ $this->nonce_name ] ) ||
			! wp_verify_nonce(
				sanitize_key( wp_unslash( $_POST[ $this->nonce_name ] ) ),
				$this->nonce_action
			)
		) {
			return false;
		}

		// Capability check — Requirement 3.3.
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return false;
		}

		// Skip autosave — Requirement 3.10.
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return false;
		}

		// Skip revisions — Requirement 3.10.
		if ( wp_is_post_revision( $post_id ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Read a plain-text field from `$_POST` and sanitize it.
	 *
	 * Applies `wp_unslash()` before `sanitize_text_field()` to handle
	 * magic-quotes escaping that WordPress adds to superglobals.
	 *
	 * Requirement 3.4.
	 *
	 * @since 1.0.0
	 *
	 * @param string $key The `$_POST` key to read.
	 * @return string Sanitized single-line string, or empty string if absent.
	 */
	protected function sanitize_text( string $key ): string {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		return sanitize_text_field( wp_unslash( $_POST[ $key ] ?? '' ) );
	}

	/**
	 * Read a multi-line text field from `$_POST` and sanitize it.
	 *
	 * Applies `wp_unslash()` before `sanitize_textarea_field()`.
	 *
	 * Requirement 3.5.
	 *
	 * @since 1.0.0
	 *
	 * @param string $key The `$_POST` key to read.
	 * @return string Sanitized multi-line string, or empty string if absent.
	 */
	protected function sanitize_textarea( string $key ): string {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		return sanitize_textarea_field( wp_unslash( $_POST[ $key ] ?? '' ) );
	}

	/**
	 * Read a URL field from `$_POST` and sanitize it.
	 *
	 * Applies `wp_unslash()` before `esc_url_raw()`. Use only for storage;
	 * escape with `esc_url()` at the point of output.
	 *
	 * Requirement 3.6.
	 *
	 * @since 1.0.0
	 *
	 * @param string $key The `$_POST` key to read.
	 * @return string Sanitized URL string, or empty string if absent.
	 */
	protected function sanitize_url( string $key ): string {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		return esc_url_raw( wp_unslash( $_POST[ $key ] ?? '' ) );
	}

	/**
	 * Read a date field from `$_POST` and validate the YYYY-MM-DD format.
	 *
	 * Validates using a regex pre-check then `DateTime::createFromFormat()` to
	 * confirm the date is a real calendar date (e.g. rejects `2024-02-30`).
	 * Returns an empty string when the value is absent, non-matching, or
	 * represents an impossible date.
	 *
	 * Requirement 3.7.
	 *
	 * @since 1.0.0
	 *
	 * @param string $key The `$_POST` key to read.
	 * @return string Validated date string in `YYYY-MM-DD` format, or `''`.
	 */
	protected function sanitize_date( string $key ): string {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw   = sanitize_text_field( wp_unslash( $_POST[ $key ] ?? '' ) );
		$value = trim( $raw );

		// Quick structural check before the more expensive DateTime parse.
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
			return '';
		}

		$date = \DateTime::createFromFormat( 'Y-m-d', $value );

		// createFromFormat() may return false, or the parsed date may not match
		// the original string (e.g. overflow: 2024-01-32 → 2024-02-01).
		if ( false === $date || $date->format( 'Y-m-d' ) !== $value ) {
			return '';
		}

		return $value;
	}

	/**
	 * Read a status field from `$_POST` and validate against allowed values.
	 *
	 * Checks the submitted value exists in
	 * `TSA_Admin_Constants::JOB_OPPORTUNITY_STATUSES` using a strict `in_array()`
	 * comparison. Returns an empty string when the value is absent or not in the
	 * allowed set.
	 *
	 * Requirement 3.8.
	 *
	 * @since 1.0.0
	 *
	 * @param string $key The `$_POST` key to read.
	 * @return string One of the five allowed status strings, or `''`.
	 */
	protected function sanitize_status( string $key ): string {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$value = sanitize_text_field( wp_unslash( $_POST[ $key ] ?? '' ) );

		if ( in_array( $value, TSA_Admin_Constants::JOB_OPPORTUNITY_STATUSES, true ) ) {
			return $value;
		}

		return '';
	}

	/**
	 * Read a course ID field from `$_POST` and validate the reference.
	 *
	 * Converts the submitted value to a positive integer with `absint()`, then
	 * confirms the referenced post:
	 * - exists (`get_post()` returns a non-null object),
	 * - is of post type `tsa_course`,
	 * - has a `publish` post status.
	 *
	 * Returns `0` when the value is absent, non-positive, or refers to a post
	 * that does not meet all three conditions.
	 *
	 * Requirement 3.9.
	 *
	 * @since 1.0.0
	 *
	 * @param string $key The `$_POST` key to read.
	 * @return int Validated published `tsa_course` post ID, or `0`.
	 */
	protected function sanitize_course_id( string $key ): int {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$id = absint( $_POST[ $key ] ?? 0 );

		if ( $id <= 0 ) {
			return 0;
		}

		$post = get_post( $id );

		if (
			null === $post ||
			'tsa_course' !== get_post_type( $id ) ||
			'publish'    !== get_post_status( $id )
		) {
			return 0;
		}

		return $id;
	}

	/**
	 * Output the nonce hidden input field for this meta box.
	 *
	 * Delegates directly to `wp_nonce_field()`, which outputs the hidden input
	 * and a referrer field. Must be called inside every meta box render callback
	 * before any other field output.
	 *
	 * Requirement 4.5 (use `wp_nonce_field()` rather than manual nonce HTML).
	 *
	 * @since 1.0.0
	 * @return void
	 */
	protected function render_nonce_field(): void {
		wp_nonce_field( $this->nonce_action, $this->nonce_name );
	}

	/**
	 * Retrieve a stored meta value for rendering.
	 *
	 * Returns the single stored meta value for a key, or an empty string
	 * when none is stored. Used by render callbacks so optional fields
	 * with no value render empty rather than pre-filled.
	 *
	 * @since 1.0.0
	 *
	 * @param int    $post_id The post ID to read meta from.
	 * @param string $key     The meta key to retrieve.
	 * @return string The stored value or empty string if none.
	 */
	protected function get_field_value( int $post_id, string $key ): string {
		$value = get_post_meta( $post_id, $key, true );
		return is_string( $value ) ? $value : '';
	}
}
