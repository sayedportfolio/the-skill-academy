<?php
/**
 * TSA Theme — Career & Updates Helper Functions
 *
 * Contains constants, label mappings, date formatting, status checks,
 * and asset enqueueing for the Career & Updates section.
 *
 * @package TSA_Theme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Number of posts per page for Career & Updates queries.
 */
define( 'TSA_CU_POSTS_PER_PAGE', 10 );

/**
 * Get the display label for a Career & Updates post type.
 *
 * @param string $type Post type key (e.g., 'tsa_job', 'tsa_opportunity').
 * @return string Display label, or empty string if unrecognised.
 */
function tsa_get_career_updates_label( string $type ): string {
	$labels = array(
		'tsa_job'          => __( 'Latest Job', 'tsa-theme' ),
		'tsa_opportunity'  => __( 'Career Opportunity', 'tsa-theme' ),
		'tsa_news'         => __( 'News & Update', 'tsa-theme' ),
		'tsa_article'      => __( 'Article & Guidance', 'tsa-theme' ),
		'tsa_announcement' => __( 'Institute Announcement', 'tsa-theme' ),
	);

	return isset( $labels[ $type ] ) ? $labels[ $type ] : '';
}

/**
 * Format a date meta value using WordPress i18n date formatting.
 *
 * @param string $meta_value Raw date string from post meta.
 * @param string $format     PHP date format string (default: 'j F Y').
 * @return string Formatted date, or empty string if parsing fails.
 */
function tsa_format_cu_date( string $meta_value, string $format = 'j F Y' ): string {
	if ( empty( $meta_value ) ) {
		return '';
	}

	$timestamp = strtotime( $meta_value );
	if ( false === $timestamp ) {
		return '';
	}

	return date_i18n( $format, $timestamp );
}

/**
 * Check if a Career & Updates post has an inactive status.
 *
 * @param string $status_key Meta key for the status field (e.g., '_tsa_job_status').
 * @param int    $post_id    Post ID.
 * @return bool True if status is anything other than 'active' (including empty).
 */
function tsa_cu_is_inactive_status( string $status_key, int $post_id ): bool {
	$status = get_post_meta( $post_id, $status_key, true );
	return $status !== 'active';
}

/**
 * Check whether a homepage career preview item is eligible for active display.
 *
 * @param WP_Post $post Career update post.
 * @return bool
 */
function tsa_cu_is_homepage_preview_eligible( WP_Post $post ): bool {
	$meta_prefixes = array(
		'tsa_job'         => 'job',
		'tsa_opportunity' => 'opportunity',
	);

	if ( ! isset( $meta_prefixes[ $post->post_type ] ) ) {
		return true;
	}

	$meta_prefix = $meta_prefixes[ $post->post_type ];
	$status      = get_post_meta( $post->ID, '_tsa_' . $meta_prefix . '_status', true );
	$verified_at = get_post_meta( $post->ID, '_tsa_' . $meta_prefix . '_verified_at', true );
	$source_name = get_post_meta( $post->ID, '_tsa_' . $meta_prefix . '_source_name', true );
	$deadline    = get_post_meta( $post->ID, '_tsa_' . $meta_prefix . '_deadline', true );

	if ( 'active' !== $status || empty( $verified_at ) || empty( $source_name ) ) {
		return false;
	}

	if ( ! empty( $deadline ) ) {
		$date_parts = explode( '-', $deadline );

		if ( 3 !== count( $date_parts ) || ! checkdate( (int) $date_parts[1], (int) $date_parts[2], (int) $date_parts[0] ) ) {
			return false;
		}

		if ( $deadline < current_time( 'Y-m-d' ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Enqueue Career & Updates CSS and JS assets conditionally.
 *
 * Loads only on:
 * - Single post views for tsa_job, tsa_opportunity, tsa_news, tsa_article, tsa_announcement
 * - Post type archives for those types
 * - The Career & Updates hub page (page-career-updates.php)
 *
 * Hooked to wp_enqueue_scripts at priority 20.
 */
function tsa_enqueue_career_updates_assets(): void {
	$is_cu_single   = is_singular( array( 'tsa_job', 'tsa_opportunity', 'tsa_news', 'tsa_article', 'tsa_announcement' ) );
	$is_cu_archive  = is_post_type_archive( array( 'tsa_job', 'tsa_opportunity', 'tsa_news', 'tsa_article', 'tsa_announcement' ) );
	$is_cu_hub_page = is_page( 'career-updates' );

	if ( ! ( $is_cu_single || $is_cu_archive || $is_cu_hub_page ) ) {
		return;
	}

	// CSS
	wp_enqueue_style(
		'tsa-cu-style',
		get_template_directory_uri() . '/assets/css/pages/career-updates.css',
		array( 'tsa-theme-style' ),
		filemtime( get_template_directory() . '/assets/css/pages/career-updates.css' )
	);

	// JS
	wp_enqueue_script(
		'tsa-cu-script',
		get_template_directory_uri() . '/assets/js/career-updates.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true // in footer, defer
	);
}
add_action( 'wp_enqueue_scripts', 'tsa_enqueue_career_updates_assets', 20 );