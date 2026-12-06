<?php
/**
 * Template helper functions for TSA Theme.
 *
 * @package TSA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Returns the site logo or site name as a fallback.
 */
function tsa_site_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
	} else {
		echo '<span class="tsa-site-name">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
	}
}

function tsa_get_header_cta_label() {
	$label = trim( (string) get_theme_mod( 'tsa_header_cta_label', __( 'Enquire Now', 'tsa-theme' ) ) );
	return '' !== $label ? $label : __( 'Enquire Now', 'tsa-theme' );
}

function tsa_get_header_cta_url() {
	$url = trim( (string) get_theme_mod( 'tsa_header_cta_url', home_url( '/contact/' ) ) );
	return '' !== $url ? $url : home_url( '/contact/' );
}

function tsa_get_header_menu_icon_choices() {
	return array(
		'home'          => __( 'Home', 'tsa-theme' ),
		'about'         => __( 'About', 'tsa-theme' ),
		'courses'       => __( 'Courses', 'tsa-theme' ),
		'career-updates' => __( 'Career & Updates', 'tsa-theme' ),
		'jobs'          => __( 'Jobs', 'tsa-theme' ),
		'opportunities' => __( 'Opportunities', 'tsa-theme' ),
		'news'          => __( 'News', 'tsa-theme' ),
		'articles'      => __( 'Articles', 'tsa-theme' ),
		'announcements' => __( 'Announcements', 'tsa-theme' ),
		'contact'       => __( 'Contact', 'tsa-theme' ),
		'link'          => __( 'Generic link', 'tsa-theme' ),
	);
}

function tsa_get_primary_menu_icon_key( $url ) {
	$url      = (string) $url;
	$is_home  = untrailingslashit( $url ) === untrailingslashit( home_url( '/' ) );
	$path     = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	$home_path = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );

	if ( ! $is_home && '' !== $home_path && 0 === strpos( $path, $home_path . '/' ) ) {
		$path = ltrim( substr( $path, strlen( $home_path ) ), '/' );
	}

	$slug    = $is_home ? 'home' : ( '' === $path ? 'link' : sanitize_title( basename( $path ) ) );
	$aliases = array(
		'about-us'                => 'about',
		'course'                  => 'courses',
		'latest-jobs'             => 'jobs',
		'career-opportunities'    => 'opportunities',
		'news-updates'            => 'news',
		'articles-guidance'       => 'articles',
		'institute-announcements' => 'announcements',
		'contact-us'              => 'contact',
	);
	$slug = isset( $aliases[ $slug ] ) ? $aliases[ $slug ] : $slug;

	$choices = tsa_get_header_menu_icon_choices();
	return isset( $choices[ $slug ] ) ? $slug : 'link';
}

function tsa_get_primary_menu_icon_markup( $url, $icon_key = '' ) {
	$icons = array(
		'home'          => '<path d="m3 10 9-7 9 7M5 9v12h14V9M9 21v-7h6v7" />',
		'about'         => '<circle cx="12" cy="12" r="9" /><path d="M12 11v5M12 8h.01" />',
		'courses'       => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22zM4 5.5v14A2.5 2.5 0 0 1 6.5 17H20M9 7h7" />',
		'career-updates' => '<rect x="3" y="4" width="18" height="17" rx="2" /><path d="M8 2v4M16 2v4M3 9h18M8 13h3M8 17h8" />',
		'jobs'          => '<rect x="3" y="7" width="18" height="14" rx="2" /><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2" />',
		'opportunities' => '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9z" />',
		'news'          => '<path d="M5 4h15v16H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z" /><path d="M7 8h4v4H7zM14 8h3M14 11h3M7 15h10M7 18h10" />',
		'articles'      => '<path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" /><path d="M14 3v5h5M9 13h7M9 17h7" />',
		'announcements' => '<path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" />',
		'contact'       => '<rect x="3" y="5" width="18" height="14" rx="2" /><path d="m4 7 8 6 8-6" />',
		'link'          => '<path d="M10 14 21 3M14 3h7v7M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6" />',
	);

	$icon_key = sanitize_key( (string) $icon_key );
	if ( ! isset( $icons[ $icon_key ] ) ) {
		$icon_key = tsa_get_primary_menu_icon_key( $url );
	}

	$icon = $icons[ $icon_key ];
	return '<svg class="tsa-nav__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $icon . '</svg>';
}

function tsa_add_primary_menu_item_icon( $title, $item, $args, $depth ) {
	if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location || ! isset( $item->url ) ) {
		return $title;
	}

	$icon_key = isset( $item->ID ) ? get_theme_mod( 'tsa_header_menu_icon_' . absint( $item->ID ), '' ) : '';
	return tsa_get_primary_menu_icon_markup( $item->url, $icon_key ) . '<span class="tsa-nav__label">' . $title . '</span>';
}
add_filter( 'nav_menu_item_title', 'tsa_add_primary_menu_item_icon', 10, 4 );

/**
 * Returns a safe excerpt with a character limit.
 *
 * @param int $limit Character limit.
 */
function tsa_get_excerpt( $limit = 160 ) {
	$excerpt = get_the_excerpt();
	if ( mb_strlen( $excerpt ) > $limit ) {
		$excerpt = mb_substr( $excerpt, 0, $limit ) . '…';
	}
	return esc_html( $excerpt );
}

/**
 * Returns the page title for archive and singular views.
 */
function tsa_page_title() {
	if ( is_singular() ) {
		return get_the_title();
	}
	if ( is_archive() ) {
		return get_the_archive_title();
	}
	if ( is_search() ) {
		/* translators: %s: search term */
		return sprintf( __( 'Search results for: %s', 'tsa-theme' ), get_search_query() );
	}
	if ( is_404() ) {
		return __( 'Page not found', 'tsa-theme' );
	}
	return get_bloginfo( 'name' );
}

/**
 * Returns a CSS badge class for the current post type.
 * Used for styling badges in career cards and similar contexts.
 */
function tsa_get_post_type_badge_class(): string {
	$post_type = get_post_type();
	$classes   = [
		'tsa_course'       => 'course',
		'tsa_job'          => 'job',
		'tsa_opportunity'  => 'opportunity',
		'tsa_news'         => 'news',
		'tsa_article'      => 'article',
		'tsa_announcement' => 'announcement',
	];
	return isset( $classes[ $post_type ] ) ? $classes[ $post_type ] : 'default';
}

function tsa_primary_menu_fallback_link( $label, $url ) {
	echo '<a href="' . esc_url( $url ) . '">';
	echo tsa_get_primary_menu_icon_markup( $url );
	echo '<span class="tsa-nav__label">' . esc_html( $label ) . '</span>';
	echo '</a>';
}

/**
 * Returns the human-readable label for the current post type.
 */
function tsa_get_post_type_label(): string {
	$post_type = get_post_type();
	$labels    = [
		'tsa_course'       => __( 'Course', 'tsa-theme' ),
		'tsa_job'          => __( 'Job', 'tsa-theme' ),
		'tsa_opportunity'  => __( 'Opportunity', 'tsa-theme' ),
		'tsa_news'         => __( 'News', 'tsa-theme' ),
		'tsa_article'      => __( 'Article', 'tsa-theme' ),
		'tsa_announcement' => __( 'Announcement', 'tsa-theme' ),
	];
	return isset( $labels[ $post_type ] ) ? $labels[ $post_type ] : get_post_type_object( $post_type )->label ?? '';
}

/**
 * Render approved public navigation links when no WordPress menu is assigned.
 *
 * @param stdClass $args Menu arguments.
 * @return void
 */
function tsa_primary_menu_fallback( $args ) {
	$menu_class = isset( $args->menu_class ) ? $args->menu_class : 'menu';
	$career_url = home_url( '/career-updates/' );
	?>
	<ul class="<?php echo esc_attr( $menu_class ); ?>">
		<li class="menu-item"><?php tsa_primary_menu_fallback_link( __( 'Home', 'tsa-theme' ), home_url( '/' ) ); ?></li>
		<li class="menu-item"><?php tsa_primary_menu_fallback_link( __( 'About', 'tsa-theme' ), home_url( '/about/' ) ); ?></li>
		<li class="menu-item"><?php tsa_primary_menu_fallback_link( __( 'Courses', 'tsa-theme' ), home_url( '/courses/' ) ); ?></li>
		<li class="menu-item menu-item-has-children">
			<?php tsa_primary_menu_fallback_link( __( 'Career & Updates', 'tsa-theme' ), $career_url ); ?>
			<ul class="sub-menu">
				<li class="menu-item"><?php tsa_primary_menu_fallback_link( __( 'Latest Jobs', 'tsa-theme' ), home_url( '/career-updates/jobs/' ) ); ?></li>
				<li class="menu-item"><?php tsa_primary_menu_fallback_link( __( 'Career Opportunities', 'tsa-theme' ), home_url( '/career-updates/opportunities/' ) ); ?></li>
				<li class="menu-item"><?php tsa_primary_menu_fallback_link( __( 'News & Updates', 'tsa-theme' ), home_url( '/career-updates/news/' ) ); ?></li>
				<li class="menu-item"><?php tsa_primary_menu_fallback_link( __( 'Articles & Guidance', 'tsa-theme' ), home_url( '/career-updates/articles/' ) ); ?></li>
				<li class="menu-item"><?php tsa_primary_menu_fallback_link( __( 'Institute Announcements', 'tsa-theme' ), home_url( '/career-updates/announcements/' ) ); ?></li>
			</ul>
		</li>
		<li class="menu-item"><?php tsa_primary_menu_fallback_link( __( 'Contact', 'tsa-theme' ), home_url( '/contact/' ) ); ?></li>
	</ul>
	<?php
}
