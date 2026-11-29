<?php
/**
 * Meta box for tsa_announcement post type.
 *
 * Provides Announcement Details and SEO meta boxes for editing announcement metadata.
 *
 * @package TSA_Core\Admin
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta box handler for tsa_announcement posts.
 *
 * Extends the shared meta box base to provide:
 * - Announcement Details box: announcement_course_id, start_at, end_at, display_until, contact
 * - SEO box: SEO title and description
 *
 * Note: announcement_type is handled by the tsa_announcement_type taxonomy,
 * not as a meta field (per Document 10 Section 5.6).
 */
class TSA_Announcement_Meta_Box extends TSA_Meta_Box_Base {

	/**
	 * Constructor — set post type, nonce action, and nonce name.
	 */
	public function __construct() {
		$this->post_type    = 'tsa_announcement';
		$this->nonce_action = 'tsa_save_announcement_meta';
		$this->nonce_name   = 'tsa_announcement_meta_nonce';
	}

	/**
	 * Static factory method: bind hooks for this CPT.
	 *
	 * @since 1.0.0
	 */
	public static function register(): void {
		$instance = new static();
		add_action( 'add_meta_boxes', [ $instance, 'register_meta_boxes' ] );
		add_action( 'save_post_tsa_announcement', [ $instance, 'save_meta' ] );
	}

	/**
	 * Register meta boxes for tsa_announcement.
	 *
	 * @since 1.0.0
	 */
	public function register_meta_boxes(): void {
		add_meta_box(
			'tsa_announcement_details',
			esc_html__( 'Announcement Details', 'tsa-core' ),
			[ $this, 'render_announcement_details_box' ],
			$this->post_type,
			'normal',
			'default'
		);

		add_meta_box(
			'tsa_announcement_seo',
			esc_html__( 'SEO', 'tsa-core' ),
			[ $this, 'render_seo_box' ],
			$this->post_type,
			'normal',
			'default'
		);
	}

	/**
	 * Render the Announcement Details meta box.
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Post $post The current post object.
	 */
	public function render_announcement_details_box( \WP_Post $post ): void {
		$post_id = $post->ID;
		$this->render_nonce_field();

		// Related Course (optional - selects a published tsa_course).
		$course_id = (int) $this->get_field_value( $post_id, '_tsa_announcement_course_id' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_announcement_course_id">' . esc_html__( 'Related Course', 'tsa-core' ) . '</label>';
		echo '<select id="_tsa_announcement_course_id" name="_tsa_announcement_course_id" class="widefat">';
		echo '<option value="0">— ' . esc_html__( 'None', 'tsa-core' ) . ' —</option>';

		$courses = get_posts( [
			'post_type'      => 'tsa_course',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		] );

		foreach ( $courses as $course ) {
			$selected = selected( $course_id, $course->ID, false );
			echo '<option value="' . esc_attr( $course->ID ) . '" ' . $selected . '>' . esc_html( $course->post_title ) . '</option>';
		}

		echo '</select>';
		echo '<span class="description">' . esc_html__( 'Optional: Link this announcement to a related course', 'tsa-core' ) . '</span>';
		echo '</p>';

		// Start Date (date).
		$start_at = $this->get_field_value( $post_id, '_tsa_announcement_start_at' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_announcement_start_at">' . esc_html__( 'Start Date / Event Date', 'tsa-core' ) . '</label>';
		echo '<input type="date" id="_tsa_announcement_start_at" name="_tsa_announcement_start_at" value="' . esc_attr( $start_at ) . '" class="widefat" />';
		echo '</p>';

		// End Date (date).
		$end_at = $this->get_field_value( $post_id, '_tsa_announcement_end_at' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_announcement_end_at">' . esc_html__( 'End Date', 'tsa-core' ) . '</label>';
		echo '<input type="date" id="_tsa_announcement_end_at" name="_tsa_announcement_end_at" value="' . esc_attr( $end_at ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Optional deadline or end date', 'tsa-core' ) . '</span>';
		echo '</p>';

		// Display Until date.
		$display_until = $this->get_field_value( $post_id, '_tsa_announcement_display_until' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_announcement_display_until">' . esc_html__( 'Display Until Date', 'tsa-core' ) . '</label>';
		echo '<input type="date" id="_tsa_announcement_display_until" name="_tsa_announcement_display_until" value="' . esc_attr( $display_until ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Date until which this announcement is visible on the site', 'tsa-core' ) . '</span>';
		echo '</p>';

		// Contact Instruction (textarea per Kiro spec).
		$contact = $this->get_field_value( $post_id, '_tsa_announcement_contact' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_announcement_contact">' . esc_html__( 'Contact Instruction', 'tsa-core' ) . '</label>';
		echo '<textarea id="_tsa_announcement_contact" name="_tsa_announcement_contact" rows="4" class="widefat">' . esc_textarea( $contact ) . '</textarea>';
		echo '<span class="description">' . esc_html__( 'Contact information or instruction for this announcement (e.g., email, phone, office location)', 'tsa-core' ) . '</span>';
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
	 * Save meta for tsa_announcement.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id The post ID being saved.
	 */
	public function save_meta( int $post_id ): void {
		if ( ! $this->pre_save_checks( $post_id ) ) {
			return;
		}

		// Related Course - validate each course ID references a published tsa_course.
		$course_id = $this->sanitize_course_id( '_tsa_announcement_course_id' );

		if ( $course_id > 0 ) {
			update_post_meta( $post_id, '_tsa_announcement_course_id', $course_id );
		} else {
			delete_post_meta( $post_id, '_tsa_announcement_course_id' );
		}

		// Announcement Details fields.
		$announcement_fields = [
			'_tsa_announcement_start_at'      => 'date',
			'_tsa_announcement_end_at'        => 'date',
			'_tsa_announcement_display_until' => 'date',
			'_tsa_announcement_contact'       => 'textarea',
		];

		foreach ( $announcement_fields as $key => $type ) {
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