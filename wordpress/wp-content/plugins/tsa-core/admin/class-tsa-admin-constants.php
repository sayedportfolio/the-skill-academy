<?php
/**
 * Shared admin constants for the TSA Core plugin.
 *
 * Provides a single source of truth for controlled-value lists consumed by
 * meta box renderers and save handlers. No other class in the admin layer
 * should duplicate these values.
 *
 * @package TSA_Core\Admin
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Non-instantiable class that holds shared constants for the admin layer.
 *
 * Usage:
 *   TSA_Admin_Constants::JOB_OPPORTUNITY_STATUSES
 *
 * @since 1.0.0
 */
final class TSA_Admin_Constants {

	/**
	 * Allowed status values for `tsa_job` and `tsa_opportunity` records.
	 *
	 * These are the only values accepted by the status select fields and by the
	 * `sanitize_status()` method in {@see TSA_Meta_Box_Base}. The order here
	 * matches the order presented to editors in every admin dropdown.
	 *
	 * @since 1.0.0
	 * @var string[]
	 */
	const JOB_OPPORTUNITY_STATUSES = array(
		'active',
		'closed',
		'expired',
		'withdrawn',
		'archived',
	);

	/**
	 * Prevent instantiation — this class is a constants container only.
	 *
	 * @since 1.0.0
	 */
	private function __construct() {}
}