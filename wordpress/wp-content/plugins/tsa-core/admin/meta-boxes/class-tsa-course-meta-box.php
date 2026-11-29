<?php
/**
 * Meta box for tsa_course post type.
 *
 * Provides Course Details and SEO meta boxes for editing course metadata.
 *
 * @package TSA_Core\Admin
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta box handler for tsa_course posts.
 *
 * Extends the shared meta box base to provide:
 * - Course Details box: audience, eligibility, prerequisites, duration, schedule,
 *   delivery mode, location, certificate, modules, related_courses
 * - SEO box: SEO title and description
 */
class TSA_Course_Meta_Box extends TSA_Meta_Box_Base {

	/**
	 * Constructor — set post type, nonce action, and nonce name.
	 */
	public function __construct() {
		$this->post_type  = 'tsa_course';
		$this->nonce_action = 'tsa_save_course_meta';
		$this->nonce_name   = 'tsa_course_meta_nonce';
	}

	/**
	 * Static factory method: bind hooks for this CPT.
	 *
	 * @since 1.0.0
	 */
	public static function register(): void {
		$instance = new static();
		add_action( 'add_meta_boxes', [ $instance, 'register_meta_boxes' ] );
		add_action( 'save_post_tsa_course', [ $instance, 'save_meta' ] );
	}

	/**
	 * Register meta boxes for tsa_course.
	 *
	 * @since 1.0.0
	 */
	public function register_meta_boxes(): void {
		add_meta_box(
			'tsa_course_details',
			esc_html__( 'Course Details', 'tsa-core' ),
			[ $this, 'render_course_details_box' ],
			$this->post_type,
			'normal',
			'default'
		);

		add_meta_box(
			'tsa_course_seo',
			esc_html__( 'SEO', 'tsa-core' ),
			[ $this, 'render_seo_box' ],
			$this->post_type,
			'normal',
			'default'
		);
	}

	/**
	 * Render the Course Details meta box.
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Post $post The current post object.
	 */
	public function render_course_details_box( \WP_Post $post ): void {
		$post_id = $post->ID;
		$this->render_nonce_field();

		// Text fields.
		$text_fields = [
			'_tsa_course_audience'      => esc_html__( 'Intended Audience', 'tsa-core' ),
			'_tsa_course_eligibility'   => esc_html__( 'Eligibility', 'tsa-core' ),
			'_tsa_course_prerequisites' => esc_html__( 'Prerequisites', 'tsa-core' ),
			'_tsa_course_duration'      => esc_html__( 'Duration', 'tsa-core' ),
			'_tsa_course_schedule'      => esc_html__( 'Schedule / Batch', 'tsa-core' ),
			'_tsa_course_delivery_mode' => esc_html__( 'Delivery Mode', 'tsa-core' ),
			'_tsa_course_location'      => esc_html__( 'Location', 'tsa-core' ),
			'_tsa_course_certificate'   => esc_html__( 'Certificate Details', 'tsa-core' ),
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
			'_tsa_course_modules' => esc_html__( 'Syllabus / Modules', 'tsa-core' ),
		];

		foreach ( $textarea_fields as $key => $label ) {
			$value = $this->get_field_value( $post_id, $key );

			echo '<p class="field-spacing">';
			echo '<label for="' . esc_attr( $key ) . '">' . $label . '</label>';
			echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="4" class="widefat">' . esc_textarea( $value ) . '</textarea>';
			echo '</p>';
		}

		// Related courses (course post IDs, one per line).
		$related = get_post_meta( $post_id, '_tsa_related_courses', true );
		$related_ids = is_array( $related ) ? $related : ( $related ? explode( "\n", $related ) : [] );
		$related_values = array_map( 'trim', array_filter( $related_ids ) );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_related_courses">' . esc_html__( 'Related Courses', 'tsa-core' ) . '</label>';
		echo '<textarea id="_tsa_related_courses" name="_tsa_related_courses" rows="4" class="widefat">' . esc_textarea( implode( "\n", $related_values ) ) . '</textarea>';
		echo '<span class="description">' . esc_html__( 'Enter one published course ID per line', 'tsa-core' ) . '</span>';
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
	 * Save meta for tsa_course.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id The post ID being saved.
	 */
	public function save_meta( int $post_id ): void {
		if ( ! $this->pre_save_checks( $post_id ) ) {
			return;
		}

		// Course Details fields.
		$course_fields = [
			'_tsa_course_audience'      => 'text',
			'_tsa_course_eligibility'   => 'textarea',
			'_tsa_course_prerequisites' => 'textarea',
			'_tsa_course_duration'      => 'text',
			'_tsa_course_schedule'      => 'textarea',
			'_tsa_course_delivery_mode' => 'text',
			'_tsa_course_location'      => 'text',
			'_tsa_course_certificate'   => 'textarea',
			'_tsa_course_modules'       => 'textarea',
		];

		foreach ( $course_fields as $key => $type ) {
			$value = ( 'textarea' === $type )
				? $this->sanitize_textarea( $key )
				: $this->sanitize_text( $key );

			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}

		// Related courses - validate each course ID references a published tsa_course.
		$related_input = $this->sanitize_textarea( '_tsa_related_courses' );
		$valid_course_ids = [];

		if ( '' !== $related_input ) {
			$lines   = explode( "\n", $related_input );
			$ids     = array_map( 'trim', array_filter( $lines ) );
			$ids     = array_filter( $ids, 'is_numeric' );

			foreach ( $ids as $raw_id ) {
				$course_id = (int) $raw_id;
				$course    = get_post( $course_id );

				if (
					null !== $course
					&& 'tsa_course' === get_post_type( $course_id )
					&& 'publish' === get_post_status( $course_id )
					&& $course_id !== $post_id
				) {
					$valid_course_ids[] = $course_id;
				}
			}
		}

		if ( empty( $valid_course_ids ) ) {
			delete_post_meta( $post_id, '_tsa_related_courses' );
		} else {
			update_post_meta( $post_id, '_tsa_related_courses', $valid_course_ids );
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
}