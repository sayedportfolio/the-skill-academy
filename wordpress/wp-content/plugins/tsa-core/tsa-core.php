<?php
/**
 * Plugin Name:       TSA Core
 * Plugin URI:        https://github.com/the-skill-academy
 * Description:       Core functionality for The Skill Academy website. Registers custom post types, taxonomies, metadata, and business-critical features that must remain independent of the theme.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Author:            Metubs
 * License:           GPL-2.0-or-later
 * Text Domain:       tsa-core
 * Domain Path:       /languages
 *
 * @package TSA_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Plugin version
define( 'TSA_CORE_VERSION', '1.0.0' );

// Plugin paths
define( 'TSA_CORE_FILE',    __FILE__ );
define( 'TSA_CORE_DIR',     plugin_dir_path( __FILE__ ) );
define( 'TSA_CORE_URL',     plugin_dir_url( __FILE__ ) );

/**
 * Load all plugin includes.
 */
function tsa_core_load() {
	require_once TSA_CORE_DIR . 'includes/post-types/class-tsa-post-types.php';
	require_once TSA_CORE_DIR . 'includes/taxonomies/class-tsa-taxonomies.php';
	require_once TSA_CORE_DIR . 'includes/meta/class-tsa-meta.php';
	require_once TSA_CORE_DIR . 'includes/enquiry/class-tsa-enquiry.php';
}
add_action( 'plugins_loaded', 'tsa_core_load' );

/**
 * Plugin activation: flush rewrite rules.
 */
function tsa_core_activate() {
	tsa_core_load();
	TSA_Post_Types::register();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'tsa_core_activate' );

/**
 * Plugin deactivation: flush rewrite rules.
 */
function tsa_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'tsa_core_deactivate' );
