<?php
/**
 * PHPUnit bootstrap for The Skill Academy test suite.
 *
 * Defines WordPress function stubs required by the production code under test
 * (TSA_Enquiry, TSA_Enquiry_Settings, etc.). These stubs replicate the
 * relevant WordPress function signatures without booting a full WordPress
 * installation, allowing fast unit and property tests to run against the
 * plugin class files directly.
 *
 * None of these stubs make real network requests, database queries, or send
 * emails. Functions that "exit" in production (wp_send_json_error,
 * wp_send_json_success, wp_die) instead throw a testable exception so tests
 * can capture the response payload.
 */

// ---------------------------------------------------------------------------
// 1. Testable exception types
// ---------------------------------------------------------------------------

/**
 * Thrown by the wp_send_json_* stubs instead of calling exit(), so tests
 * can catch the response rather than dying.
 */
class TSA_Test_Json_Response_Exception extends RuntimeException {
	/** @var bool */
	public bool $success;
	/** @var mixed */
	public mixed $data;
	/** @var int */
	public int $status;

	public function __construct( bool $success, mixed $data, int $status ) {
		$this->success = $success;
		$this->data    = $data;
		$this->status  = $status;
		parent::__construct(
			sprintf( 'JSON response: success=%s, status=%d', $success ? 'true' : 'false', $status )
		);
	}
}

// ---------------------------------------------------------------------------
// 2. WordPress function stubs
// ---------------------------------------------------------------------------

if ( ! function_exists( 'sanitize_text_field' ) ) {
	/**
	 * Minimal sanitize_text_field stub: trims whitespace only.
	 * Production WordPress also strips tags and encodes HTML entities, but for
	 * the phone/name validation tests trim behaviour is sufficient and matches
	 * the validation semantics (length checked after sanitization).
	 */
	function sanitize_text_field( string $str ): string {
		return trim( $str );
	}
}

if ( ! function_exists( 'sanitize_textarea_field' ) ) {
	function sanitize_textarea_field( string $str ): string {
		return trim( $str );
	}
}

if ( ! function_exists( 'wp_unslash' ) ) {
	function wp_unslash( mixed $value ): mixed {
		if ( is_string( $value ) ) {
			return stripslashes( $value );
		}
		return $value;
	}
}

if ( ! function_exists( 'absint' ) ) {
	function absint( mixed $maybeint ): int {
		return abs( (int) $maybeint );
	}
}

if ( ! function_exists( '__' ) ) {
	/**
	 * Translation stub — returns the original string unchanged.
	 */
	function __( string $text, string $domain = 'default' ): string {
		return $text;
	}
}

if ( ! function_exists( 'wp_send_json_error' ) ) {
	/**
	 * Throws TSA_Test_Json_Response_Exception instead of exiting.
	 */
	function wp_send_json_error( mixed $data = null, int $status_code = 0 ): void {
		throw new TSA_Test_Json_Response_Exception( false, $data, $status_code ?: 400 );
	}
}

if ( ! function_exists( 'wp_send_json_success' ) ) {
	function wp_send_json_success( mixed $data = null, int $status_code = 0 ): void {
		throw new TSA_Test_Json_Response_Exception( true, $data, $status_code ?: 200 );
	}
}

if ( ! function_exists( 'wp_die' ) ) {
	function wp_die( mixed $message = '', mixed $title = '', mixed $args = array() ): void {
		throw new RuntimeException( 'wp_die called: ' . (string) $message );
	}
}

if ( ! function_exists( 'check_ajax_referer' ) ) {
	function check_ajax_referer( mixed $action = -1, mixed $query_arg = false, bool $die = true ): int|false {
		return 1; // always passes in tests
	}
}

if ( ! function_exists( 'get_post' ) ) {
	function get_post( mixed $post = null, string $output = 'OBJECT', string $filter = 'raw' ): mixed {
		return null; // no post found by default
	}
}

if ( ! function_exists( 'add_action' ) ) {
	function add_action( string $tag, mixed $function_to_add, int $priority = 10, int $accepted_args = 1 ): bool {
		return true;
	}
}

if ( ! function_exists( 'apply_filters' ) ) {
	function apply_filters( string $tag, mixed $value, ...$args ): mixed {
		return $value;
	}
}

if ( ! function_exists( 'get_option' ) ) {
	function get_option( string $option, mixed $default_value = false ): mixed {
		return $default_value;
	}
}

if ( ! function_exists( 'is_email' ) ) {
	function is_email( string $email ): string|false {
		return filter_var( $email, FILTER_VALIDATE_EMAIL ) ? $email : false;
	}
}

if ( ! function_exists( 'wp_mail' ) ) {
	function wp_mail( mixed $to, string $subject, string $message, mixed $headers = '', mixed $attachments = array() ): bool {
		return false; // never sends mail in tests
	}
}

if ( ! function_exists( 'get_bloginfo' ) ) {
	function get_bloginfo( string $show = '', string $filter = 'raw' ): string {
		return 'Test Site';
	}
}

if ( ! function_exists( 'admin_url' ) ) {
	function admin_url( string $path = '', string $scheme = 'admin' ): string {
		return 'http://localhost/wp-admin/' . ltrim( $path, '/' );
	}
}

if ( ! function_exists( 'wp_create_nonce' ) ) {
	function wp_create_nonce( mixed $action = -1 ): string {
		return 'test-nonce';
	}
}

if ( ! function_exists( 'wp_nonce_field' ) ) {
	function wp_nonce_field( mixed $action = -1, string $name = '_wpnonce', bool $referer = true, bool $display = true ): string {
		return '<input type="hidden" name="' . htmlspecialchars( $name, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) . '" value="test-nonce">';
	}
}

if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( string $text ): string {
		return htmlspecialchars( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	}
}

if ( ! function_exists( 'esc_attr' ) ) {
	function esc_attr( string $text ): string {
		return htmlspecialchars( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	}
}

if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( string $url, mixed $protocols = null, string $_context = 'display' ): string {
		return htmlspecialchars( $url, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	}
}

// ---------------------------------------------------------------------------
// 3. WordPress constant stubs
// ---------------------------------------------------------------------------

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/wordpress/' );
}

// ---------------------------------------------------------------------------
// 4. Load the class under test
// ---------------------------------------------------------------------------

require_once __DIR__ . '/../wordpress/wp-content/plugins/tsa-core/includes/enquiry/class-tsa-enquiry.php';
