<?php
/**
 * Template tags — reusable HTML output functions for TSA Theme.
 *
 * @package TSA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output the global site header.
 * Includes logo, primary navigation, and mobile drawer trigger.
 */
function tsa_header() {
	get_template_part( 'template-parts/global/header' );
}

/**
 * Output the global site footer.
 */
function tsa_footer() {
	get_template_part( 'template-parts/global/footer' );
}

/**
 * Output the mobile navigation drawer.
 */
function tsa_mobile_drawer() {
	get_template_part( 'template-parts/global/mobile-drawer' );
}
