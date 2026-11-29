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

/**
 * Returns a CSS badge class for the current post type.
 * Used for styling badges in career cards and similar contexts.
 */
function tsa_get_post_type_badge_class(): string {
	$post_type = get_post_type();
	$classes   = [
		'tsa_course'       => 'course',
		'tsa_job'          => 'job',
		'tsa_opportunity'  => 'opportunity',
		'tsa_news'         => 'news',
		'tsa_article'      => 'article',
		'tsa_announcement' => 'announcement',
	];
	return isset( $classes[ $post_type ] ) ? $classes[ $post_type ] : 'default';
}

/**
 * Returns the human-readable label for the current post type.
 */
function tsa_get_post_type_label(): string {
	$post_type = get_post_type();
	$labels    = [
		'tsa_course'       => __( 'Course', 'tsa-theme' ),
		'tsa_job'          => __( 'Job', 'tsa-theme' ),
		'tsa_opportunity'  => __( 'Opportunity', 'tsa-theme' ),
		'tsa_news'         => __( 'News', 'tsa-theme' ),
		'tsa_article'      => __( 'Article', 'tsa-theme' ),
		'tsa_announcement' => __( 'Announcement', 'tsa-theme' ),
	];
	return isset( $labels[ $post_type ] ) ? $labels[ $post_type ] : get_post_type_object( $post_type )->label ?? '';
}
