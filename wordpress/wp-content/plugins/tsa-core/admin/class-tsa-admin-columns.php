<?php
/**
 * Admin list table columns for TSA custom post types.
 *
 * Provides custom column renderers, sortable column declarations, and
 * status styling for the job and opportunity admin screens.
 *
 * @package TSA_Core\Admin
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin columns handler for TSA custom post types.
 *
 * Implements:
 * - Custom column renderers for Course, Job, Opportunity, News, Article, Announcement
 * - Sortable column support for Job and Opportunity status/deadline columns
 * - Inline status styling for job/opportunity screens
 *
 * @since 1.0.0
 */
class TSA_Admin_Columns {

	/**
	 * Static factory method: instantiate and register all admin hooks.
	 *
	 * @since 1.0.0
	 */
	public static function register(): void {
		$instance = new static();

		add_action( 'init', [ $instance, 'register_columns' ] );
		add_action( 'manage_edit-tsa_course columns', [ $instance, 'columns_course' ] );
		add_action( 'manage_tsa_course_posts_custom_column', [ $instance, 'render_course_column' ], 10, 2 );
		add_filter( 'manage_edit-tsa_job columns', [ $instance, 'columns_job' ] );
		add_action( 'manage_tsa_job_posts_custom_column', [ $instance, 'render_job_column' ], 10, 2 );
		add_filter( 'manage_edit-tsa_jobsortable_columns', [ $instance, 'sortable_job_columns' ] );
		add_filter( 'manage_edit-tsa_opportunity columns', [ $instance, 'columns_opportunity' ] );
		add_action( 'manage_tsa_opportunity_posts_custom_column', [ $instance, 'render_opportunity_column' ], 10, 2 );
		add_filter( 'manage_edit-tsa_opportunitysortable_columns', [ $instance, 'sortable_opportunity_columns' ] );
		add_filter( 'manage_edit-tsa_news columns', [ $instance, 'columns_news' ] );
		add_action( 'manage_tsa_news_posts_custom_column', [ $instance, 'render_news_column' ], 10, 2 );
		add_filter( 'manage_edit-tsa_article columns', [ $instance, 'columns_article' ] );
		add_action( 'manage_tsa_article_posts_custom_column', [ $instance, 'render_article_column' ], 10, 2 );
		add_filter( 'manage_edit-tsa_announcement columns', [ $instance, 'columns_announcement' ] );
		add_action( 'manage_tsa_announcement_posts_custom_column', [ $instance, 'render_announcement_column' ], 10, 2 );
		add_action( 'admin_print_styles', [ $instance, 'print_status_styles' ] );
		add_action( 'pre_get_posts', [ $instance, 'handle_sortable_query' ] );
	}

	/**
	 * Register all custom columns on init.
	 *
	 * @since 1.0.0
	 */
	public function register_columns(): void {
		// Column registration is done via manage_*_columns filters.
	}

	// -------------------------------------------------------------------------
	// Column definition methods.
	// -------------------------------------------------------------------------

	/**
	 * Add columns for tsa_course.
	 *
	 * @since 1.0.0
	 *
	 * @param array $columns Existing columns.
	 * @return array Modified columns.
	 */
	public function columns_course( array $columns ): array {
		$columns['tsa_delivery_mode'] = __( 'Delivery Mode', 'tsa-core' );
		$columns['tsa_duration']      = __( 'Duration', 'tsa-core' );
		$columns['tsa_course_category'] = __( 'Course Category', 'tsa-core' );
		return $columns;
	}

	/**
	 * Add columns for tsa_job.
	 *
	 * @since 1.0.0
	 *
	 * @param array $columns Existing columns.
	 * @return array Modified columns.
	 */
	public function columns_job( array $columns ): array {
		$columns['tsa_status']    = __( 'Status', 'tsa-core' );
		$columns['tsa_deadline']  = __( 'Deadline', 'tsa-core' );
		$columns['tsa_employer']  = __( 'Employer', 'tsa-core' );
		$columns['tsa_verified']  = __( 'Last Verified', 'tsa-core' );
		return $columns;
	}

	/**
	 * Add columns for tsa_opportunity.
	 *
	 * @since 1.0.0
	 *
	 * @param array $columns Existing columns.
	 * @return array Modified columns.
	 */
	public function columns_opportunity( array $columns ): array {
		$columns['tsa_status']     = __( 'Status', 'tsa-core' );
		$columns['tsa_deadline']   = __( 'Deadline', 'tsa-core' );
		$columns['tsa_opp_type']   = __( 'Type', 'tsa-core' );
		$columns['tsa_verified']   = __( 'Last Verified', 'tsa-core' );
		return $columns;
	}

	/**
	 * Add columns for tsa_news.
	 *
	 * @since 1.0.0
	 *
	 * @param array $columns Existing columns.
	 * @return array Modified columns.
	 */
	public function columns_news( array $columns ): array {
		$columns['tsa_source']        = __( 'Source', 'tsa-core' );
		$columns['tsa_original_date'] = __( 'Original Date', 'tsa-core' );
		$columns['tsa_verified']      = __( 'Last Verified', 'tsa-core' );
		return $columns;
	}

	/**
	 * Add columns for tsa_article.
	 *
	 * @since 1.0.0
	 *
	 * @param array $columns Existing columns.
	 * @return array Modified columns.
	 */
	public function columns_article( array $columns ): array {
		$columns['tsa_byline']      = __( 'Byline', 'tsa-core' );
		$columns['tsa_article_topic'] = __( 'Topic', 'tsa-core' );
		return $columns;
	}

	/**
	 * Add columns for tsa_announcement.
	 *
	 * @since 1.0.0
	 *
	 * @param array $columns Existing columns.
	 * @return array Modified columns.
	 */
	public function columns_announcement( array $columns ): array {
		$columns['tsa_ann_type']        = __( 'Type', 'tsa-core' );
		$columns['tsa_start_date']      = __( 'Start Date', 'tsa-core' );
		$columns['tsa_display_until']   = __( 'Display Until', 'tsa-core' );
		return $columns;
	}

	// -------------------------------------------------------------------------
	// Column render methods.
	// -------------------------------------------------------------------------

	/**
	 * Render custom columns for tsa_course.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 */
	public function render_course_column( string $column, int $post_id ): void {
		switch ( $column ) {
			case 'tsa_delivery_mode':
				echo esc_html( $this->meta_cell( $post_id, '_tsa_course_delivery_mode' ) );
				break;
			case 'tsa_duration':
				echo esc_html( $this->meta_cell( $post_id, '_tsa_course_duration' ) );
				break;
			case 'tsa_course_category':
				echo esc_html( $this->taxonomy_cell( $post_id, 'tsa_course_category' ) );
				break;
		}
	}

	/**
	 * Render custom columns for tsa_job.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 */
	public function render_job_column( string $column, int $post_id ): void {
		switch ( $column ) {
			case 'tsa_status':
				echo esc_html( $this->status_cell( get_post_meta( $post_id, '_tsa_job_status', true ) ) );
				break;
			case 'tsa_deadline':
				echo esc_html( $this->format_date( get_post_meta( $post_id, '_tsa_job_deadline', true ) ) );
				break;
			case 'tsa_employer':
				echo esc_html( $this->meta_cell( $post_id, '_tsa_job_employer' ) );
				break;
			case 'tsa_verified':
				echo esc_html( $this->format_date( get_post_meta( $post_id, '_tsa_job_verified_at', true ) ) );
				break;
		}
	}

	/**
	 * Render custom columns for tsa_opportunity.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 */
	public function render_opportunity_column( string $column, int $post_id ): void {
		switch ( $column ) {
			case 'tsa_status':
				echo esc_html( $this->status_cell( get_post_meta( $post_id, '_tsa_opportunity_status', true ) ) );
				break;
			case 'tsa_deadline':
				echo esc_html( $this->format_date( get_post_meta( $post_id, '_tsa_opportunity_deadline', true ) ) );
				break;
			case 'tsa_opp_type':
				echo esc_html( $this->taxonomy_cell( $post_id, 'tsa_opportunity_type' ) );
				break;
			case 'tsa_verified':
				echo esc_html( $this->format_date( get_post_meta( $post_id, '_tsa_opportunity_verified_at', true ) ) );
				break;
		}
	}

	/**
	 * Render custom columns for tsa_news.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 */
	public function render_news_column( string $column, int $post_id ): void {
		switch ( $column ) {
			case 'tsa_source':
				echo esc_html( $this->meta_cell( $post_id, '_tsa_news_source_name' ) );
				break;
			case 'tsa_original_date':
				echo esc_html( $this->format_date( get_post_meta( $post_id, '_tsa_news_original_date', true ) ) );
				break;
			case 'tsa_verified':
				echo esc_html( $this->format_date( get_post_meta( $post_id, '_tsa_news_verified_at', true ) ) );
				break;
		}
	}

	/**
	 * Render custom columns for tsa_article.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 */
	public function render_article_column( string $column, int $post_id ): void {
		switch ( $column ) {
			case 'tsa_byline':
				echo esc_html( $this->meta_cell( $post_id, '_tsa_article_byline' ) );
				break;
			case 'tsa_article_topic':
				echo esc_html( $this->taxonomy_cell( $post_id, 'tsa_article_topic' ) );
				break;
		}
	}

	/**
	 * Render custom columns for tsa_announcement.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 */
	public function render_announcement_column( string $column, int $post_id ): void {
		switch ( $column ) {
			case 'tsa_ann_type':
				echo esc_html( $this->taxonomy_cell( $post_id, 'tsa_announcement_type' ) );
				break;
			case 'tsa_start_date':
				echo esc_html( $this->format_date( get_post_meta( $post_id, '_tsa_announcement_start_at', true ) ) );
				break;
			case 'tsa_display_until':
				echo esc_html( $this->format_date( get_post_meta( $post_id, '_tsa_announcement_display_until', true ) ) );
				break;
		}
	}

	// -------------------------------------------------------------------------
	// Sortable column declarations.
	// -------------------------------------------------------------------------

	/**
	 * Declare sortable columns for tsa_job.
	 *
	 * @since 1.0.0
	 *
	 * @param array $columns Existing sortable columns.
	 * @return array Modified sortable columns.
	 */
	public function sortable_job_columns( array $columns ): array {
		$columns['tsa_status']   = 'tsa_status';
		$columns['tsa_deadline'] = 'tsa_deadline';
		return $columns;
	}

	/**
	 * Declare sortable columns for tsa_opportunity.
	 *
	 * @since 1.0.0
	 *
	 * @param array $columns Existing sortable columns.
	 * @return array Modified sortable columns.
	 */
	public function sortable_opportunity_columns( array $columns ): array {
		$columns['tsa_status']   = 'tsa_status';
		$columns['tsa_deadline'] = 'tsa_deadline';
		return $columns;
	}

	// -------------------------------------------------------------------------
	// Query handle-able sortable columns.
	// -------------------------------------------------------------------------

	/**
	 * Handle sortable column queries for job and opportunity post types.
	 *
	 * Maps tsa_status and tsa_deadline sort requests to meta_key/meta_value
	 * ordering for WP_Query.
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Query $query The current query object.
	 */
	public function handle_sortable_query( \WP_Query $query ): void {
		if ( ! is_admin() || ! $query->is_main_query() ) {
			return;
		}

		$post_type = $query->get( 'post_type' );

		if ( ! in_array( $post_type, [ 'tsa_job', 'tsa_opportunity' ], true ) ) {
			return;
		}

		$orderby = $query->get( 'orderby' );

		// Map orderby to meta_key.
		if ( 'tsa_status' === $orderby ) {
			$query->set( 'meta_key', sprintf( '_tsa_%s_status', $post_type ) );
			$query->set( 'orderby', 'meta_value' );
		} elseif ( 'tsa_deadline' === $orderby ) {
			$query->set( 'meta_key', sprintf( '_tsa_%s_deadline', $post_type ) );
			$query->set( 'orderby', 'meta_value' );
		}
	}

	// -------------------------------------------------------------------------
	// Private helper methods.
	// -------------------------------------------------------------------------

	/**
	 * Format a date string for display.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value Date in YYYY-MM-DD format.
	 * @return string Formatted date (d M Y) or em dash if invalid.
	 */
	private function format_date( string $value ): string {
		$date = \DateTime::createFromFormat( 'Y-m-d', $value );

		if ( false === $date || empty( $value ) ) {
			return '—';
		}

		return $date->format( 'd M Y' );
	}

	/**
	 * Render a status cell with appropriate styling.
	 *
	 * @since 1.0.0
	 *
	 * @param string $status Status value.
	 * @return string HTML span with status styling.
	 */
	private function status_cell( string $status ): string {
		if ( empty( $status ) ) {
			return '—';
		}

		return sprintf(
			'<span class="tsa-status tsa-status--%s">%s<span class="screen-reader-text">(%s)</span></span>',
			esc_attr( $status ),
			esc_html( ucfirst( $status ) ),
			esc_html( $status )
		);
	}

	/**
	 * Get the first term name from a taxonomy for a post.
	 *
	 * @since 1.0.0
	 *
	 * @param int    $post_id   Post ID.
	 * @param string $taxonomy  Taxonomy name.
	 * @return string Term name or em dash if none.
	 */
	private function taxonomy_cell( int $post_id, string $taxonomy ): string {
		$terms = get_the_terms( $post_id, $taxonomy );

		if ( ! $terms || is_wp_error( $terms ) ) {
			return '—';
		}

		return esc_html( $terms[0]->name );
	}

	/**
	 * Get a meta value for display, or em dash if empty.
	 *
	 * @since 1.0.0
	 *
	 * @param int    $post_id   Post ID.
	 * @param string $meta_key  Meta key.
	 * @return string Meta value or em dash.
	 */
	private function meta_cell( int $post_id, string $meta_key ): string {
		$value = get_post_meta( $post_id, $meta_key, true );

		if ( empty( $value ) ) {
			return '—';
		}

		return esc_html( $value );
	}

	/**
	 * Print inline CSS for status column styling.
	 *
	 * @since 1.0.0
	 */
	public function print_status_styles(): void {
		$screen = get_current_screen();

		if ( ! $screen ) {
			return;
		}

		// Only print on job and opportunity edit screens.
		if ( ! in_array( $screen->id, [ 'edit-tsa_job', 'edit-tsa_opportunity' ], true ) ) {
			return;
		}

		?>
		<style>
			.tsa-status--active {
				background-color: #d4edda;
				color: #155724;
				padding: 2px 8px;
				border-radius: 3px;
				font-weight: bold;
			}
			.tsa-status--closed,
			.tsa-status--expired,
			.tsa-status--withdrawn,
			.tsa-status--archived {
				background-color: #f8d7da;
				color: #721c24;
				padding: 2px 8px;
				border-radius: 3px;
				font-weight: bold;
			}
		</style>
		<?php
	}
}