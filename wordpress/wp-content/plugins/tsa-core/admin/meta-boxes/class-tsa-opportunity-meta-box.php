<?php
/**
 * Meta box for tsa_opportunity post type.
 *
 * Provides Career Opportunity Details, Source & Verification, and SEO meta boxes
 * for editing opportunity metadata.
 *
 * @package TSA_Core\Admin
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta box handler for tsa_opportunity posts.
 *
 * Extends the shared meta box base to provide:
 * - Career Opportunity Details box: opportunity_type (taxonomy), provider, location, work mode,
 *   eligibility, compensation, original_date, deadline, verified_at, status
 * - Source & Verification box: source name, source URL, action URL, original date, verified at
 * - SEO box: SEO title and description
 */
class TSA_Opportunity_Meta_Box extends TSA_Meta_Box_Base {

	/**
	 * Constructor — set post type, nonce action, and nonce name.
	 */
	public function __construct() {
		$this->post_type    = 'tsa_opportunity';
		$this->nonce_action = 'tsa_save_opportunity_meta';
		$this->nonce_name   = 'tsa_opportunity_meta_nonce';
	}

	/**
	 * Static factory method: bind hooks for this CPT.
	 *
	 * @since 1.0.0
	 */
	public static function register(): void {
		$instance = new static();
		add_action( 'add_meta_boxes', [ $instance, 'register_meta_boxes' ] );
		add_action( 'save_post_tsa_opportunity', [ $instance, 'save_meta' ] );
	}

	/**
	 * Register meta boxes for tsa_opportunity.
	 *
	 * @since 1.0.0
	 */
	public function register_meta_boxes(): void {
		add_meta_box(
			'tsa_opportunity_details',
			esc_html__( 'Career Opportunity Details', 'tsa-core' ),
			[ $this, 'render_opportunity_details_box' ],
			$this->post_type,
			'normal',
			'default'
		);

		add_meta_box(
			'tsa_opportunity_source',
			esc_html__( 'Source & Verification', 'tsa-core' ),
			[ $this, 'render_opportunity_source_box' ],
			$this->post_type,
			'normal',
			'default'
		);

		add_meta_box(
			'tsa_opportunity_seo',
			esc_html__( 'SEO', 'tsa-core' ),
			[ $this, 'render_seo_box' ],
			$this->post_type,
			'normal',
			'default'
		);
	}

	/**
	 * Render the Career Opportunity Details meta box.
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Post $post The current post object.
	 */
	public function render_opportunity_details_box( \WP_Post $post ): void {
		$post_id = $post->ID;
		$this->render_nonce_field();

		// Text fields.
		$text_fields = [
			'_tsa_opportunity_provider'  => esc_html__( 'Provider / Organisation', 'tsa-core' ),
			'_tsa_opportunity_location'  => esc_html__( 'Location', 'tsa-core' ),
			'_tsa_opportunity_work_mode' => esc_html__( 'Work Arrangement', 'tsa-core' ),
		];

		foreach ( $text_fields as $key => $label ) {
			$value = $this->get_field_value( $post_id, $key );

			echo '<p class="field-spacing">';
			echo '<label for="' . esc_attr( $key ) . '">' . $label . '</label>';
			echo '<input type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" class="widefat" />';
			echo '</p>';
		}

		// Textarea fields.
		$textarea_fields = [
			'_tsa_opportunity_eligibility' => esc_html__( 'Eligibility / Prerequisites', 'tsa-core' ),
		];

		foreach ( $textarea_fields as $key => $label ) {
			$value = $this->get_field_value( $post_id, $key );

			echo '<p class="field-spacing">';
			echo '<label for="' . esc_attr( $key ) . '">' . $label . '</label>';
			echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="4" class="widefat">' . esc_textarea( $value ) . '</textarea>';
			echo '</p>';
		}

		// Compensation / stipend.
		$compensation = $this->get_field_value( $post_id, '_tsa_opportunity_compensation' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_opportunity_compensation">' . esc_html__( 'Compensation / Stipend', 'tsa-core' ) . '</label>';
		echo '<input type="text" id="_tsa_opportunity_compensation" name="_tsa_opportunity_compensation" value="' . esc_attr( $compensation ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Only where source confirms compensation or stipend details', 'tsa-core' ) . '</span>';
		echo '</p>';

		// Deadline (date).
		$deadline = $this->get_field_value( $post_id, '_tsa_opportunity_deadline' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_opportunity_deadline">' . esc_html__( 'Deadline', 'tsa-core' ) . '</label>';
		echo '<input type="date" id="_tsa_opportunity_deadline" name="_tsa_opportunity_deadline" value="' . esc_attr( $deadline ) . '" class="widefat" />';
		echo '</p>';

		// Status (select).
		echo '<p class="field-spacing">';
		echo '<label for="_tsa_opportunity_status">' . esc_html__( 'Status', 'tsa-core' ) . '</label>';
		echo '<select id="_tsa_opportunity_status" name="_tsa_opportunity_status" class="widefat">';
		echo '<option value="">— ' . esc_html__( 'Select', 'tsa-core' ) . ' —</option>';

		$statuses = TSA_Admin_Constants::JOB_OPPORTUNITY_STATUSES;
		$current_status = $this->get_field_value( $post_id, '_tsa_opportunity_status' );

		foreach ( $statuses as $status ) {
			$selected = selected( $current_status, $status, false );
			echo '<option value="' . esc_attr( $status ) . '" ' . $selected . '>' . esc_html( ucfirst( $status ) ) . '<span class="screen-reader-text">(' . esc_html( $status ) . ')</span></option>';
		}

		echo '</select>';
		echo '</p>';
	}

	/**
	 * Render the Source & Verification meta box.
	 *
	 * Note: the nonce field is emitted in render_opportunity_details_box();
	 * it must not be repeated here (one nonce per post-save cycle is sufficient
	 * and duplicate hidden fields would add unnecessary page weight).
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Post $post The current post object.
	 */
	public function render_opportunity_source_box( \WP_Post $post ): void {
		$post_id = $post->ID;

		// Source Name.
		$source_name = $this->get_field_value( $post_id, '_tsa_opportunity_source_name' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_opportunity_source_name">' . esc_html__( 'Source Organisation', 'tsa-core' ) . '</label>';
		echo '<input type="text" id="_tsa_opportunity_source_name" name="_tsa_opportunity_source_name" value="' . esc_attr( $source_name ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Required for external items', 'tsa-core' ) . '</span>';
		echo '</p>';

		// Source URL.
		$source_url = $this->get_field_value( $post_id, '_tsa_opportunity_source_url' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_opportunity_source_url">' . esc_html__( 'Source URL', 'tsa-core' ) . '</label>';
		echo '<input type="url" id="_tsa_opportunity_source_url" name="_tsa_opportunity_source_url" value="' . esc_url( $source_url ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Required where external source exists', 'tsa-core' ) . '</span>';
		echo '</p>';

		// Application / Information URL.
		$action_url = $this->get_field_value( $post_id, '_tsa_opportunity_action_url' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_opportunity_action_url">' . esc_html__( 'Application / Information URL', 'tsa-core' ) . '</label>';
		echo '<input type="url" id="_tsa_opportunity_action_url" name="_tsa_opportunity_action_url" value="' . esc_url( $action_url ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Verified link for more information or application', 'tsa-core' ) . '</span>';
		echo '</p>';

		// Original Publication Date.
		$original_date = $this->get_field_value( $post_id, '_tsa_opportunity_original_date' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_opportunity_original_date">' . esc_html__( 'Original Publication Date', 'tsa-core' ) . '</label>';
		echo '<input type="date" id="_tsa_opportunity_original_date" name="_tsa_opportunity_original_date" value="' . esc_attr( $original_date ) . '" class="widefat" />';
		echo '</p>';

		// Last Verified Date.
		$verified_at = $this->get_field_value( $post_id, '_tsa_opportunity_verified_at' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_opportunity_verified_at">' . esc_html__( 'Last Verified Date', 'tsa-core' ) . '</label>';
		echo '<input type="date" id="_tsa_opportunity_verified_at" name="_tsa_opportunity_verified_at" value="' . esc_attr( $verified_at ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Required before marking an item active', 'tsa-core' ) . '</span>';
		echo '</p>';
	}

	/**
	 * Render the SEO meta box.
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Post $post The current post object.
	 */
	public function render_seo_box( \WP_Post $post ): void {
		$post_id = $post->ID;
		$this->render_nonce_field();

		// SEO Title.
		$seo_title = $this->get_field_value( $post_id, '_tsa_seo_title' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_seo_title">' . esc_html__( 'SEO Title', 'tsa-core' ) . '</label>';
		echo '<input type="text" id="_tsa_seo_title" name="_tsa_seo_title" value="' . esc_attr( $seo_title ) . '" class="widefat" />';
		echo '</p>';

		// SEO Description.
		$seo_description = $this->get_field_value( $post_id, '_tsa_seo_description' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_seo_description">' . esc_html__( 'SEO Description', 'tsa-core' ) . '</label>';
		echo '<textarea id="_tsa_seo_description" name="_tsa_seo_description" rows="4" class="widefat">' . esc_textarea( $seo_description ) . '</textarea>';
		echo '</p>';
	}

	/**
	 * Save meta for tsa_opportunity.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id The post ID being saved.
	 */
	public function save_meta( int $post_id ): void {
		if ( ! $this->pre_save_checks( $post_id ) ) {
			return;
		}

		// Opportunity Details fields.
		$opportunity_details = [
			'_tsa_opportunity_provider'    => 'text',
			'_tsa_opportunity_location'    => 'text',
			'_tsa_opportunity_work_mode'   => 'text',
			'_tsa_opportunity_eligibility' => 'textarea',
			'_tsa_opportunity_compensation' => 'text',
			'_tsa_opportunity_deadline'    => 'date',
			'_tsa_opportunity_status'      => 'status',
		];

		foreach ( $opportunity_details as $key => $type ) {
			$value = $this->save_field_by_type( $key, $type );
			$this->update_meta( $post_id, $key, $value );
		}

		// Source & Verification fields.
		$source_fields = [
			'_tsa_opportunity_source_name'   => 'text',
			'_tsa_opportunity_source_url'    => 'url',
			'_tsa_opportunity_action_url'    => 'url',
			'_tsa_opportunity_original_date' => 'date',
			'_tsa_opportunity_verified_at'   => 'date',
		];

		foreach ( $source_fields as $key => $type ) {
			$value = $this->save_field_by_type( $key, $type );
			$this->update_meta( $post_id, $key, $value );
		}

		// SEO fields (shared across all CPTs per Document 10).
		$seo_title = $this->sanitize_text( '_tsa_seo_title' );
		if ( '' === $seo_title ) {
			delete_post_meta( $post_id, '_tsa_seo_title' );
		} else {
			update_post_meta( $post_id, '_tsa_seo_title', $seo_title );
		}

		$seo_description = $this->sanitize_textarea( '_tsa_seo_description' );
		if ( '' === $seo_description ) {
			delete_post_meta( $post_id, '_tsa_seo_description' );
		} else {
			update_post_meta( $post_id, '_tsa_seo_description', $seo_description );
		}
	}

	/**
	 * Sanitize and return a field value by its type.
	 *
	 * @since 1.0.0
	 *
	 * @param string $key   Field key.
	 * @param string $type Field type (text, textarea, url, date, status).
	 * @return string Sanitized value.
	 */
	private function save_field_by_type( string $key, string $type ): string {
		switch ( $type ) {
			case 'textarea':
				return $this->sanitize_textarea( $key );
			case 'url':
				return $this->sanitize_url( $key );
			case 'date':
				return $this->sanitize_date( $key );
			case 'status':
				return $this->sanitize_status( $key );
			case 'text':
			default:
				return $this->sanitize_text( $key );
		}
	}

	/**
	 * Update or delete post meta based on value.
	 *
	 * @since 1.0.0
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Meta key.
	 * @param string $value   Value to store.
	 */
	private function update_meta( int $post_id, string $key, string $value ): void {
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}