<?php
/**
 * Frontend SEO metadata.
 *
 * @package TSA_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TSA_SEO {

	/**
	 * Register frontend SEO hooks.
	 *
	 * @return void
	 */
	public static function register() {
		add_filter( 'pre_get_document_title', array( __CLASS__, 'filter_document_title' ) );
		add_action( 'wp_head', array( __CLASS__, 'render_metadata' ), 1 );
		add_action( 'init', array( __CLASS__, 'register_page_meta' ) );
		add_action( 'add_meta_boxes_page', array( __CLASS__, 'add_page_meta_box' ) );
		add_action( 'save_post_page', array( __CLASS__, 'save_page_meta' ) );
	}

	/**
	 * Register SEO metadata for editable WordPress pages.
	 *
	 * @return void
	 */
	public static function register_page_meta() {
		register_post_meta(
			'page',
			'_tsa_seo_title',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => array( __CLASS__, 'authorize_page_meta' ),
			)
		);

		register_post_meta(
			'page',
			'_tsa_seo_description',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => 'sanitize_textarea_field',
				'auth_callback'     => array( __CLASS__, 'authorize_page_meta' ),
			)
		);
	}

	/**
	 * Authorize access to page SEO metadata.
	 *
	 * @param bool   $allowed  Existing authorization result.
	 * @param string $meta_key Metadata key.
	 * @param int    $post_id  Page ID.
	 * @param int    $user_id  User ID.
	 * @return bool
	 */
	public static function authorize_page_meta( $allowed, $meta_key, $post_id, $user_id ) {
		return user_can( $user_id, 'edit_post', $post_id );
	}

	/**
	 * Add an editor box for page SEO metadata.
	 *
	 * @return void
	 */
	public static function add_page_meta_box() {
		add_meta_box(
			'tsa-page-seo',
			__( 'Search appearance', 'tsa-core' ),
			array( __CLASS__, 'render_page_meta_box' ),
			'page',
			'normal',
			'default'
		);
	}

	/**
	 * Render SEO fields on the page editor.
	 *
	 * @param WP_Post $post Current page.
	 * @return void
	 */
	public static function render_page_meta_box( $post ) {
		wp_nonce_field( 'tsa_page_seo_save', 'tsa_page_seo_nonce' );
		$seo_title       = get_post_meta( $post->ID, '_tsa_seo_title', true );
		$seo_description = get_post_meta( $post->ID, '_tsa_seo_description', true );
		?>
		<p>
			<label for="tsa-page-seo-title"><?php esc_html_e( 'SEO title', 'tsa-core' ); ?></label>
			<input id="tsa-page-seo-title" name="_tsa_seo_title" type="text" class="widefat" value="<?php echo esc_attr( $seo_title ); ?>">
		</p>
		<p>
			<label for="tsa-page-seo-description"><?php esc_html_e( 'Meta description', 'tsa-core' ); ?></label>
			<textarea id="tsa-page-seo-description" name="_tsa_seo_description" rows="3" class="widefat"><?php echo esc_textarea( $seo_description ); ?></textarea>
		</p>
		<?php
	}

	/**
	 * Save page SEO metadata.
	 *
	 * @param int $post_id Page ID.
	 * @return void
	 */
	public static function save_page_meta( $post_id ) {
		$nonce = isset( $_POST['tsa_page_seo_nonce'] ) && is_string( $_POST['tsa_page_seo_nonce'] )
			? sanitize_text_field( wp_unslash( $_POST['tsa_page_seo_nonce'] ) )
			: '';

		if (
			'' === $nonce ||
			! wp_verify_nonce( $nonce, 'tsa_page_seo_save' )
		) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$fields = array(
			'_tsa_seo_title'       => 'sanitize_text_field',
			'_tsa_seo_description' => 'sanitize_textarea_field',
		);

		foreach ( $fields as $meta_key => $sanitize_callback ) {
			$value = isset( $_POST[ $meta_key ] ) && is_string( $_POST[ $meta_key ] )
				? call_user_func( $sanitize_callback, wp_unslash( $_POST[ $meta_key ] ) )
				: '';

			if ( '' === $value ) {
				delete_post_meta( $post_id, $meta_key );
			} else {
				update_post_meta( $post_id, $meta_key, $value );
			}
		}
	}

	/**
	 * Use an editor-provided SEO title when available.
	 *
	 * @param string $title WordPress document title.
	 * @return string
	 */
	public static function filter_document_title( $title ) {
		if ( ! is_singular() || is_preview() ) {
			return $title;
		}

		$post_id   = get_queried_object_id();
		$seo_title = trim( (string) get_post_meta( $post_id, '_tsa_seo_title', true ) );

		return '' !== $seo_title ? sanitize_text_field( $seo_title ) : $title;
	}

	/**
	 * Render metadata for public frontend pages.
	 *
	 * @return void
	 */
	public static function render_metadata() {
		if ( is_preview() || is_search() || is_404() ) {
			return;
		}

		$title       = self::get_page_title();
		$description = self::get_page_description();
		$url         = self::get_page_url();

		if ( '' !== $description ) {
			echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
			echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
		}

		if ( '' !== $title ) {
			echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		}

		if ( '' !== $url ) {
			echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";

			if ( ! is_singular() ) {
				echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
			}
		}

		$content_type = is_singular( array( 'tsa_article', 'tsa_news' ) ) ? 'article' : 'website';
		echo '<meta property="og:type" content="' . esc_attr( $content_type ) . '">' . "\n";
		echo '<meta name="twitter:card" content="' . esc_attr( self::has_featured_image() ? 'summary_large_image' : 'summary' ) . '">' . "\n";

		$image_url = self::get_featured_image_url();
		if ( '' !== $image_url ) {
			echo '<meta property="og:image" content="' . esc_url( $image_url ) . '">' . "\n";
		}
	}

	/**
	 * Get a concise title for social metadata.
	 *
	 * @return string
	 */
	private static function get_page_title() {
		if ( is_front_page() ) {
			$seo_title = trim( (string) get_post_meta( get_queried_object_id(), '_tsa_seo_title', true ) );
			return '' !== $seo_title ? sanitize_text_field( $seo_title ) : get_bloginfo( 'name' );
		}

		if ( is_singular() ) {
			$seo_title = trim( (string) get_post_meta( get_queried_object_id(), '_tsa_seo_title', true ) );
			return '' !== $seo_title ? sanitize_text_field( $seo_title ) : get_the_title();
		}

		if ( is_home() ) {
			return get_bloginfo( 'name' );
		}

		if ( is_post_type_archive() ) {
			$post_type = get_query_var( 'post_type' );
			if ( is_array( $post_type ) ) {
				$post_type = reset( $post_type );
			}
			$post_type_object = $post_type ? get_post_type_object( $post_type ) : null;
			if ( $post_type_object ) {
				return $post_type_object->labels->name;
			}
		}

		return is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : '';
	}

	/**
	 * Get a description from approved metadata or the current page content.
	 *
	 * @return string
	 */
	private static function get_page_description() {
		if ( is_singular() ) {
			$post_id     = get_queried_object_id();
			$description = trim( (string) get_post_meta( $post_id, '_tsa_seo_description', true ) );

			if ( '' === $description ) {
				$post        = get_post( $post_id );
				$description = $post ? get_the_excerpt( $post ) : '';
				if ( '' === trim( (string) $description ) && $post ) {
					$description = $post->post_content;
				}
			}
		} elseif ( is_front_page() || is_home() ) {
			$description = get_bloginfo( 'description' );
		} else {
			$description = is_archive() ? get_the_archive_description() : '';
		}

		$description = html_entity_decode( (string) $description, ENT_QUOTES | ENT_HTML5, get_bloginfo( 'charset' ) );
		$description = wp_strip_all_tags( strip_shortcodes( $description ) );
		$description = preg_replace( '/\s+/', ' ', $description );
		$description = trim( (string) $description );

		return '' !== $description ? wp_html_excerpt( $description, 160, '…' ) : '';
	}

	/**
	 * Resolve the current page URL for social and canonical metadata.
	 *
	 * @return string
	 */
	private static function get_page_url() {
		if ( is_front_page() ) {
			return home_url( '/' );
		}

		if ( is_singular() ) {
			return get_permalink( get_queried_object_id() );
		}

		if ( is_home() || is_archive() ) {
			return get_pagenum_link( 1 );
		}

		return '';
	}

	/**
	 * Check whether the current post has a featured image.
	 *
	 * @return bool
	 */
	private static function has_featured_image() {
		return is_singular() && has_post_thumbnail( get_queried_object_id() );
	}

	/**
	 * Get the current post's featured image URL.
	 *
	 * @return string
	 */
	private static function get_featured_image_url() {
		if ( ! self::has_featured_image() ) {
			return '';
		}

		$image_url = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
		return $image_url ? $image_url : '';
	}
}
