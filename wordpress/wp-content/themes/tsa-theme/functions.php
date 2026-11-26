<?php
/**
 * TSA Theme — functions.php
 *
 * Sets up theme supports, enqueues assets, and loads template functions.
 *
 * @package TSA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TSA_THEME_VERSION', '1.0.0' );
define( 'TSA_THEME_DIR',     get_template_directory() );
define( 'TSA_THEME_URL',     get_template_directory_uri() );

// =============================================================================
// Theme setup
// =============================================================================

function tsa_theme_setup() {
	// Allow WordPress to manage the page title
	add_theme_support( 'title-tag' );

	// Featured images
	add_theme_support( 'post-thumbnails' );

	// HTML5 markup
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Responsive embeds
	add_theme_support( 'responsive-embeds' );

	// Custom logo
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// Nav menus
	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'tsa-theme' ),
		'footer'  => __( 'Footer Navigation', 'tsa-theme' ),
	) );

	// Translations
	load_theme_textdomain( 'tsa-theme', TSA_THEME_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'tsa_theme_setup' );

// =============================================================================
// Enqueue styles and scripts
// =============================================================================

function tsa_enqueue_assets() {
	// Main stylesheet
	wp_enqueue_style(
		'tsa-theme-style',
		get_stylesheet_uri(),
		array(),
		TSA_THEME_VERSION
	);

	// Main JavaScript (defer)
	wp_enqueue_script(
		'tsa-theme-main',
		TSA_THEME_URL . '/assets/js/main.js',
		array(),
		TSA_THEME_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'tsa_enqueue_assets' );

// =============================================================================
// Load template helpers
// =============================================================================

require_once TSA_THEME_DIR . '/inc/template-functions.php';
require_once TSA_THEME_DIR . '/inc/template-tags.php';
