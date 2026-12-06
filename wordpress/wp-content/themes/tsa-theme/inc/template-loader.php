<?php
/**
 * TSA Theme — Template Loader
 *
 * Routes template requests to the approved templates stored in the
 * `templates/` subdirectory. WordPress's template hierarchy only searches
 * the theme root, so this filter maps front page, CPT singles/archives,
 * and the approved page templates to their subdirectory files.
 *
 * @package TSA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Map a request to a template file inside the theme's templates/ directory.
 *
 * @param string $template The template WordPress resolved.
 * @return string
 */
function tsa_theme_route_template( $template ) {
	$dir = trailingslashit( TSA_THEME_DIR . '/templates' );

	// Front page (static page or latest posts).
	if ( is_front_page() ) {
		$candidate = $dir . 'front-page.php';
		if ( file_exists( $candidate ) ) {
			return $candidate;
		}
	}

	// Custom post type single views.
	if ( is_singular() ) {
		$post_type = get_post_type();
		if ( $post_type ) {
			$candidate = $dir . 'single-' . $post_type . '.php';
			if ( file_exists( $candidate ) ) {
				return $candidate;
			}
		}
	}

	// Custom post type archives.
	if ( is_post_type_archive() ) {
		$post_type = get_query_var( 'post_type' );
		if ( is_array( $post_type ) ) {
			$post_type = reset( $post_type );
		}
		if ( $post_type ) {
			$candidate = $dir . 'archive-' . $post_type . '.php';
			if ( file_exists( $candidate ) ) {
				return $candidate;
			}
		}
	}

	// Career & Updates hub page.
	if ( is_page( 'career-updates' ) ) {
		$candidate = $dir . 'page-career-updates.php';
		if ( file_exists( $candidate ) ) {
			return $candidate;
		}
	}

	// Static pages with approved templates (matched by slug).
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$map  = array(
			'about'          => 'page-about.php',
			'contact'        => 'page-contact.php',
			'career-updates' => 'page-career-updates.php',
			'privacy-policy' => 'page-privacy-policy.php',
		);
		if ( isset( $map[ $slug ] ) ) {
			$candidate = $dir . $map[ $slug ];
			if ( file_exists( $candidate ) ) {
				return $candidate;
			}
		}
	}

	return $template;
}
add_filter( 'template_include', 'tsa_theme_route_template', 99 );