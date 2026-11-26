<?php
/**
 * Template helper functions for TSA Theme.
 *
 * @package TSA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the site logo or site name as a fallback.
 */
function tsa_site_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
	} else {
		echo '<span class="tsa-site-name">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
	}
}

/**
 * Returns a safe excerpt with a character limit.
 *
 * @param int $limit Character limit.
 */
function tsa_get_excerpt( $limit = 160 ) {
	$excerpt = get_the_excerpt();
	if ( mb_strlen( $excerpt ) > $limit ) {
		$excerpt = mb_substr( $excerpt, 0, $limit ) . '…';
	}
	return esc_html( $excerpt );
}

/**
 * Returns the page title for archive and singular views.
 */
function tsa_page_title() {
	if ( is_singular() ) {
		return get_the_title();
	}
	if ( is_archive() ) {
		return get_the_archive_title();
	}
	if ( is_search() ) {
		/* translators: %s: search term */
		return sprintf( __( 'Search results for: %s', 'tsa-theme' ), get_search_query() );
	}
	if ( is_404() ) {
		return __( 'Page not found', 'tsa-theme' );
	}
	return get_bloginfo( 'name' );
}
