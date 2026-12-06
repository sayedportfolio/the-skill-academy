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
		filemtime( TSA_THEME_DIR . '/style.css' )
	);

	wp_enqueue_style(
		'tsa-theme-layout',
		TSA_THEME_URL . '/assets/css/layout.css',
		array( 'tsa-theme-style' ),
		filemtime( TSA_THEME_DIR . '/assets/css/layout.css' )
	);

	wp_enqueue_style(
		'tsa-theme-components',
		TSA_THEME_URL . '/assets/css/components.css',
		array( 'tsa-theme-layout' ),
		filemtime( TSA_THEME_DIR . '/assets/css/components.css' )
	);

	wp_enqueue_style(
		'tsa-theme-accessibility',
		TSA_THEME_URL . '/assets/css/utilities/accessibility.css',
		array( 'tsa-theme-components' ),
		filemtime( TSA_THEME_DIR . '/assets/css/utilities/accessibility.css' )
	);

	// Main JavaScript (defer)
	wp_enqueue_script(
		'tsa-theme-main',
		TSA_THEME_URL . '/assets/js/main.js',
		array(),
		filemtime( TSA_THEME_DIR . '/assets/js/main.js' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
	// English interface font (Inter) — approved design system
	wp_enqueue_style(
		'tsa-inter-font',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
		array(),
		'1.0.0'
	);

	// Bengali font for bilingual support
	wp_enqueue_style(
		'tsa-bengali-font',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap',
		array( 'tsa-inter-font' ),
		'1.0.0'
	);

	// Conditional form stylesheet for pages with enquiry forms
	if ( is_page('contact') || is_singular( array( 'tsa_course', 'tsa_article' ) ) ) {
		wp_enqueue_style(
			'tsa-form-style',
			get_template_directory_uri() . '/assets/css/components/form.css',
			array( 'tsa-theme-style' ),
			filemtime( TSA_THEME_DIR . '/assets/css/components/form.css' )
		);

		// Enquiry form AJAX handler
		wp_enqueue_script(
			'tsa-enquiry-form',
			get_template_directory_uri() . '/assets/js/enquiry-form.js',
			array(),
			TSA_THEME_VERSION,
			array( 'strategy' => 'defer', 'in_footer' => true )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'tsa_enqueue_assets' );

// =============================================================================
// Load template helpers
// =============================================================================

require_once TSA_THEME_DIR . '/inc/template-functions.php';
require_once TSA_THEME_DIR . '/inc/template-tags.php';
require_once TSA_THEME_DIR . '/inc/career-updates.php';
require_once TSA_THEME_DIR . '/inc/customizer.php';
require_once TSA_THEME_DIR . '/inc/template-loader.php';
