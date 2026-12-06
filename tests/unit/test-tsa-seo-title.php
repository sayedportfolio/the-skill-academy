<?php
/**
 * Tests for TSA SEO title handling.
 */

if ( ! function_exists( 'is_singular' ) ) {
	function is_singular( $post_types = '' ) {
		return ! empty( $GLOBALS['tsa_seo_test_is_singular'] );
	}
}

if ( ! function_exists( 'is_preview' ) ) {
	function is_preview() {
		return ! empty( $GLOBALS['tsa_seo_test_is_preview'] );
	}
}

if ( ! function_exists( 'get_queried_object_id' ) ) {
	function get_queried_object_id() {
		return isset( $GLOBALS['tsa_seo_test_post_id'] ) ? $GLOBALS['tsa_seo_test_post_id'] : 1;
	}
}

if ( ! function_exists( 'get_post_meta' ) ) {
	function get_post_meta( $post_id, $key, $single = false ) {
		return isset( $GLOBALS['tsa_seo_test_meta'][ $post_id ][ $key ] )
			? $GLOBALS['tsa_seo_test_meta'][ $post_id ][ $key ]
			: '';
	}
}

if ( ! function_exists( 'wp_verify_nonce' ) ) {
	function wp_verify_nonce( $nonce, $action = -1 ) {
		return 'valid-test-nonce' === $nonce;
	}
}

if ( ! function_exists( 'wp_is_post_revision' ) ) {
	function wp_is_post_revision( $post_id ) {
		return false;
	}
}

if ( ! function_exists( 'current_user_can' ) ) {
	function current_user_can( $capability, ...$args ) {
		return ! empty( $GLOBALS['tsa_seo_test_can_edit'] );
	}
}

if ( ! function_exists( 'user_can' ) ) {
	function user_can( $user_id, $capability, ...$args ) {
		return ! empty( $GLOBALS['tsa_seo_test_can_edit'] );
	}
}

if ( ! function_exists( 'update_post_meta' ) ) {
	function update_post_meta( $post_id, $meta_key, $meta_value ) {
		$GLOBALS['tsa_seo_test_meta'][ $post_id ][ $meta_key ] = $meta_value;
	}
}

if ( ! function_exists( 'delete_post_meta' ) ) {
	function delete_post_meta( $post_id, $meta_key ) {
		unset( $GLOBALS['tsa_seo_test_meta'][ $post_id ][ $meta_key ] );
	}
}

require_once __DIR__ . '/../../wordpress/wp-content/plugins/tsa-core/includes/seo/class-tsa-seo.php';

use PHPUnit\Framework\TestCase;

class TSA_SEO_Title_Test extends TestCase {

	private array $original_post;

	protected function setUp(): void {
		$this->original_post                  = $_POST;
		$_POST                                 = array();
		$GLOBALS['tsa_seo_test_is_singular'] = true;
		$GLOBALS['tsa_seo_test_is_preview']  = false;
		$GLOBALS['tsa_seo_test_post_id']      = 42;
		$GLOBALS['tsa_seo_test_meta']         = array();
		$GLOBALS['tsa_seo_test_can_edit']     = true;
	}

	protected function tearDown(): void {
		$_POST = $this->original_post;
	}

	public function test_editor_title_overrides_document_title() {
		$GLOBALS['tsa_seo_test_meta'][42]['_tsa_seo_title'] = '  Approved SEO title  ';

		$this->assertSame( 'Approved SEO title', TSA_SEO::filter_document_title( 'WordPress title' ) );
	}

	public function test_missing_editor_title_preserves_document_title() {
		$this->assertSame( 'WordPress title', TSA_SEO::filter_document_title( 'WordPress title' ) );
	}

	public function test_preview_does_not_use_editor_title() {
		$GLOBALS['tsa_seo_test_is_preview']                 = true;
		$GLOBALS['tsa_seo_test_meta'][42]['_tsa_seo_title'] = 'Preview SEO title';

		$this->assertSame( 'WordPress title', TSA_SEO::filter_document_title( 'WordPress title' ) );
	}

	public function test_page_seo_fields_are_saved_after_nonce_and_capability_checks() {
		$_POST = array(
			'tsa_page_seo_nonce'  => 'valid-test-nonce',
			'_tsa_seo_title'      => '  Page SEO title  ',
			'_tsa_seo_description' => '  Page meta description  ',
		);

		TSA_SEO::save_page_meta( 42 );

		$this->assertSame( 'Page SEO title', $GLOBALS['tsa_seo_test_meta'][42]['_tsa_seo_title'] );
		$this->assertSame( 'Page meta description', $GLOBALS['tsa_seo_test_meta'][42]['_tsa_seo_description'] );
	}

	public function test_page_seo_fields_are_not_saved_without_a_valid_nonce() {
		$_POST = array(
			'tsa_page_seo_nonce' => 'invalid-test-nonce',
			'_tsa_seo_title'     => 'Untrusted title',
		);

		TSA_SEO::save_page_meta( 42 );

		$this->assertSame( array(), $GLOBALS['tsa_seo_test_meta'] );
	}

	public function test_page_seo_fields_are_not_saved_without_edit_capability() {
		$GLOBALS['tsa_seo_test_can_edit'] = false;
		$_POST                            = array(
			'tsa_page_seo_nonce' => 'valid-test-nonce',
			'_tsa_seo_title'     => 'Unauthorized title',
		);

		TSA_SEO::save_page_meta( 42 );

		$this->assertSame( array(), $GLOBALS['tsa_seo_test_meta'] );
	}
}
