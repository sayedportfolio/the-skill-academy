<?php
/**
 * Admin notices for deadline and display warnings.
 *
 * Provides contextual notices when job deadlines have passed or
 * announcement display dates have expired.
 *
 * @package TSA_Core\Admin
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin notices handler for TSA custom post types.
 *
 * Shows deadline warnings on job/opportunity edit screens and
 * display-until warnings on announcement edit screens.
 *
 * @since 1.0.0
 */
class TSA_Admin_Notices {

	/**
	 * Static factory method: instantiate and register all admin hooks.
	 *
	 * @since 1.0.0
	 */
	public static function register(): void {
		$instance = new static();

		add_action( 'admin_notices', [ $instance, 'maybe_show_job_deadline_notice' ] );
		add_action( 'admin_notices', [ $instance, 'maybe_show_opportunity_deadline_notice' ] );
		add_action( 'admin_notices', [ $instance, 'maybe_show_announcement_display_until_notice' ] );
	}

	/**
	 * Get the current post object from the global scope.
	 *
	 * @since 1.0.0
	 *
	 * @return \WP_Post|null The current post or null.
	 */
	private function get_current_post(): ?\WP_Post {
		return $GLOBALS['post'] ?? null;
	}

	/**
	 * Check if a deadline date has passed.
	 *
	 * @since 1.0.0
	 *
	 * @param string $date_string Date in YYYY-MM-DD format.
	 * @return bool True if the date is in the past.
	 */
	private function deadline_has_passed( string $date_string ): bool {
		if ( empty( $date_string ) ) {
			return false;
		}

		$deadline = \DateTime::createFromFormat( 'Y-m-d', $date_string, wp_timezone() );

		if ( false === $deadline ) {
			return false;
		}

		$deadline->setTime( 23, 59, 59 );

		$now = new \DateTime( 'now', wp_timezone() );

		return $now > $deadline;
	}

	/**
	 * Show deadline notice for tsa_job posts.
	 *
	 * @since 1.0.0
	 */
	public function maybe_show_job_deadline_notice(): void {
		$screen = get_current_screen();

		if ( ! $screen || $screen->post_type !== 'tsa_job' || $screen->base !== 'post' ) {
			return;
		}

		$post = $this->get_current_post();

		if ( ! $post ) {
			return;
		}

		$status   = get_post_meta( $post->ID, '_tsa_job_status', true );
		$deadline = get_post_meta( $post->ID, '_tsa_job_deadline', true );

		if ( $status !== 'active' || empty( $deadline ) ) {
			return;
		}

		if ( $this->deadline_has_passed( $deadline ) ) {
			?>
			<div class="notice notice-warning is-dismissible">
				<p><?php esc_html_e( 'The application deadline for this job has passed. Please update the Status field.', 'tsa-core' ); ?></p>
			</div>
			<?php
		}
	}

	/**
	 * Show deadline notice for tsa_opportunity posts.
	 *
	 * @since 1.0.0
	 */
	public function maybe_show_opportunity_deadline_notice(): void {
		$screen = get_current_screen();

		if ( ! $screen || $screen->post_type !== 'tsa_opportunity' || $screen->base !== 'post' ) {
			return;
		}

		$post = $this->get_current_post();

		if ( ! $post ) {
			return;
		}

		$status   = get_post_meta( $post->ID, '_tsa_opportunity_status', true );
		$deadline = get_post_meta( $post->ID, '_tsa_opportunity_deadline', true );

		if ( $status !== 'active' || empty( $deadline ) ) {
			return;
		}

		if ( $this->deadline_has_passed( $deadline ) ) {
			?>
			<div class="notice notice-warning is-dismissible">
				<p><?php esc_html_e( 'The deadline for this opportunity has passed. Please update the Status field.', 'tsa-core' ); ?></p>
			</div>
			<?php
		}
	}

	/**
	 * Show display-until notice for tsa_announcement posts.
	 *
	 * @since 1.0.0
	 */
	public function maybe_show_announcement_display_until_notice(): void {
		$screen = get_current_screen();

		if ( ! $screen || $screen->post_type !== 'tsa_announcement' || $screen->base !== 'post' ) {
			return;
		}

		$post = $this->get_current_post();

		if ( ! $post ) {
			return;
		}

		if ( $post->post_status !== 'publish' ) {
			return;
		}

		$display_until = get_post_meta( $post->ID, '_tsa_announcement_display_until', true );

		if ( empty( $display_until ) ) {
			return;
		}

		if ( $this->deadline_has_passed( $display_until ) ) {
			?>
			<div class="notice notice-info is-dismissible">
				<p><?php esc_html_e( 'The display-until date for this announcement has passed.', 'tsa-core' ); ?></p>
			</div>
			<?php
		}
	}
}