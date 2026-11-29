<?php
/**
 * Meta box for tsa_news post type.
 *
 * Provides News & Update Details, Source & Attribution, and SEO meta boxes
 * for editing news article metadata.
 *
 * @package TSA_Core\Admin
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta box handler for tsa_news posts.
 *
 * Extends the shared meta box base to provide:
 * - Source & Attribution box: source_name, source_url, original_date, verified_at
 * - SEO box: SEO title and description
 *
 * Note: Topic is handled by the tsa_news_topic taxonomy (not a meta field),
 * and publication date is handled by WordPress core post_date field.
 */
class TSA_News_Meta_Box extends TSA_Meta_Box_Base {

	/**
	 * Constructor — set post type, nonce action, and nonce name.
	 */
	public function __construct() {
		$this->post_type    = 'tsa_news';
		$this->nonce_action = 'tsa_save_news_meta';
		$this->nonce_name   = 'tsa_news_meta_nonce';
	}

	/**
	 * Static factory method: bind hooks for this CPT.
	 *
	 * @since 1.0.0
	 */
	public static function register(): void {
		$instance = new static();
		add_action( 'add_meta_boxes', [ $instance, 'register_meta_boxes' ] );
		add_action( 'save_post_tsa_news', [ $instance, 'save_meta' ] );
	}

	/**
	 * Register meta boxes for tsa_news.
	 *
	 * @since 1.0.0
	 */
	public function register_meta_boxes(): void {
		add_meta_box(
			'tsa_news_source',
			esc_html__( 'Source & Attribution', 'tsa-core' ),
			[ $this, 'render_news_source_box' ],
			$this->post_type,
			'normal',
			'default'
		);

		add_meta_box(
			'tsa_news_seo',
			esc_html__( 'SEO', 'tsa-core' ),
			[ $this, 'render_seo_box' ],
			$this->post_type,
			'normal',
			'default'
		);
	}

	/**
	 * Render the Source & Attribution meta box.
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Post $post The current post object.
	 */
	public function render_news_source_box( \WP_Post $post ): void {
		$post_id = $post->ID;
		$this->render_nonce_field();

		// Source Name.
		$source_name = $this->get_field_value( $post_id, '_tsa_news_source_name' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_news_source_name">' . esc_html__( 'Source Name', 'tsa-core' ) . '</label>';
		echo '<input type="text" id="_tsa_news_source_name" name="_tsa_news_source_name" value="' . esc_attr( $source_name ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Publisher or organization that produced this news item', 'tsa-core' ) . '</span>';
		echo '</p>';

		// Source URL.
		$source_url = $this->get_field_value( $post_id, '_tsa_news_source_url' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_news_source_url">' . esc_html__( 'Source URL', 'tsa-core' ) . '</label>';
		echo '<input type="url" id="_tsa_news_source_url" name="_tsa_news_source_url" value="' . esc_url( $source_url ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Link to the original source page where available', 'tsa-core' ) . '</span>';
		echo '</p>';

		// Original Publication Date.
		$original_date = $this->get_field_value( $post_id, '_tsa_news_original_date' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_news_original_date">' . esc_html__( 'Original Publication Date', 'tsa-core' ) . '</label>';
		echo '<input type="date" id="_tsa_news_original_date" name="_tsa_news_original_date" value="' . esc_attr( $original_date ) . '" class="widefat" />';
		echo '</p>';

		// Last Verified Date.
		$verified_at = $this->get_field_value( $post_id, '_tsa_news_verified_at' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_news_verified_at">' . esc_html__( 'Last Verified Date', 'tsa-core' ) . '</label>';
		echo '<input type="date" id="_tsa_news_verified_at" name="_tsa_news_verified_at" value="' . esc_attr( $verified_at ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Date when this information was last verified', 'tsa-core' ) . '</span>';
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
	 * Save meta for tsa_news.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id The post ID being saved.
	 */
	public function save_meta( int $post_id ): void {
		if ( ! $this->pre_save_checks( $post_id ) ) {
			return;
		}

		// Source & Attribution fields (per Document 10 Section 5.4).
		$source_fields = [
			'_tsa_news_source_name'   => 'text',
			'_tsa_news_source_url'    => 'url',
			'_tsa_news_original_date' => 'date',
			'_tsa_news_verified_at'   => 'date',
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

	}