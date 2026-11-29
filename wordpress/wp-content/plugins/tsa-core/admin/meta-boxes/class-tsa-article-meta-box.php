<?php
/**
 * Meta box for tsa_article post type.
 *
 * Provides Article Authorship and SEO meta boxes for editing article metadata.
 *
 * @package TSA_Core\Admin
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta box handler for tsa_article posts.
 *
 * Extends the shared meta box base to provide:
 * - Authorship box: byline, sources
 * - SEO box: SEO title and description
 *
 * Note: Topic/category is handled by the tsa_article_topic taxonomy (not a meta field),
 * and publication date is handled by WordPress core post_date field.
 */
class TSA_Article_Meta_Box extends TSA_Meta_Box_Base {

	/**
	 * Constructor — set post type, nonce action, and nonce name.
	 */
	public function __construct() {
		$this->post_type    = 'tsa_article';
		$this->nonce_action = 'tsa_save_article_meta';
		$this->nonce_name   = 'tsa_article_meta_nonce';
	}

	/**
	 * Static factory method: bind hooks for this CPT.
	 *
	 * @since 1.0.0
	 */
	public static function register(): void {
		$instance = new static();
		add_action( 'add_meta_boxes', [ $instance, 'register_meta_boxes' ] );
		add_action( 'save_post_tsa_article', [ $instance, 'save_meta' ] );
	}

	/**
	 * Register meta boxes for tsa_article.
	 *
	 * @since 1.0.0
	 */
	public function register_meta_boxes(): void {
		add_meta_box(
			'tsa_article_authorship',
			esc_html__( 'Authorship', 'tsa-core' ),
			[ $this, 'render_article_authorship_box' ],
			$this->post_type,
			'normal',
			'default'
		);

		add_meta_box(
			'tsa_article_seo',
			esc_html__( 'SEO', 'tsa-core' ),
			[ $this, 'render_seo_box' ],
			$this->post_type,
			'normal',
			'default'
		);
	}

	/**
	 * Render the Authorship meta box.
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Post $post The current post object.
	 */
	public function render_article_authorship_box( \WP_Post $post ): void {
		$post_id = $post->ID;
		$this->render_nonce_field();

		// Byline (text input).
		$byline = $this->get_field_value( $post_id, '_tsa_article_byline' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_article_byline">' . esc_html__( 'Byline', 'tsa-core' ) . '</label>';
		echo '<input type="text" id="_tsa_article_byline" name="_tsa_article_byline" value="' . esc_attr( $byline ) . '" class="widefat" />';
		echo '<span class="description">' . esc_html__( 'Author name, byline, or byline credit', 'tsa-core' ) . '</span>';
		echo '</p>';

		// References / Sources (textarea).
		$sources = $this->get_field_value( $post_id, '_tsa_article_sources' );

		echo '<p class="field-spacing">';
		echo '<label for="_tsa_article_sources">' . esc_html__( 'References / Sources', 'tsa-core' ) . '</label>';
		echo '<textarea id="_tsa_article_sources" name="_tsa_article_sources" rows="4" class="widefat">' . esc_textarea( $sources ) . '</textarea>';
		echo '<span class="description">' . esc_html__( 'List sources that informed this article, one per line or comma-separated', 'tsa-core' ) . '</span>';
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
	 * Save meta for tsa_article.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id The post ID being saved.
	 */
	public function save_meta( int $post_id ): void {
		if ( ! $this->pre_save_checks( $post_id ) ) {
			return;
		}

		// Byline field (per Document 10 Section 5.3).
		$byline = $this->sanitize_text( '_tsa_article_byline' );
		if ( '' === $byline ) {
			delete_post_meta( $post_id, '_tsa_article_byline' );
		} else {
			update_post_meta( $post_id, '_tsa_article_byline', $byline );
		}

		// Sources field (per Document 10 Section 5.5).
		$sources = $this->sanitize_textarea( '_tsa_article_sources' );
		if ( '' === $sources ) {
			delete_post_meta( $post_id, '_tsa_article_sources' );
		} else {
			update_post_meta( $post_id, '_tsa_article_sources', $sources );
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