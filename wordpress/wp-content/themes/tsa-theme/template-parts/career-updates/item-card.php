<?php
/**
 * Template Part: Career & Updates — Item Card
 *
 * Renders a card for a career update item in archives and hub previews.
 * Accepts $args['post'] (WP_Post), $args['type'] (post type key), and optional $args['heading_level'].
 *
 * @package TSA_Theme
 * @var WP_Post $post        The post object (via setup_postdata)
 * @var string  $type        Post type key (e.g., 'tsa_job')
 * @var string  $heading_level HTML heading level (default: 'h3')
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post          = isset( $args['post'] ) ? $args['post'] : null;
$type          = isset( $args['type'] ) ? $args['type'] : '';
$heading_level = isset( $args['heading_level'] ) ? $args['heading_level'] : 'h3';

if ( ! $post instanceof WP_Post || empty( $type ) ) {
	return;
}

// Set up postdata for template tags
setup_postdata( $post );

// Get post type suffix for meta keys
$type_suffix = '';
switch ( $type ) {
	case 'tsa_job':
		$type_suffix = 'job';
		break;
	case 'tsa_opportunity':
		$type_suffix = 'opportunity';
		break;
	case 'tsa_news':
		$type_suffix = 'news';
		break;
	case 'tsa_article':
		$type_suffix = 'article';
		break;
	case 'tsa_announcement':
		$type_suffix = 'announcement';
		break;
}

// Type label
$type_label = tsa_get_career_updates_label( $type );

// Excerpt: try excerpt first, fallback to content, trim to 160 chars
$excerpt = get_post_field( 'post_excerpt', $post->ID );
if ( empty( $excerpt ) ) {
	$excerpt = get_post_field( 'post_content', $post->ID );
	$excerpt = wp_strip_all_tags( $excerpt );
}
$excerpt = mb_substr( $excerpt, 0, 160 );
if ( mb_strlen( get_post_field( 'post_excerpt', $post->ID ) ?: get_post_field( 'post_content', $post->ID ) ) > 160 ) {
	$excerpt .= '…';
}

// Publication date
$pub_date      = get_the_date( 'c', $post );
$pub_date_text = get_the_date( 'j F Y', $post );

// Deadline (conditional)
$deadline      = get_post_meta( $post->ID, '_tsa_' . $type_suffix . '_deadline', true );
$status        = get_post_meta( $post->ID, '_tsa_' . $type_suffix . '_status', true );
$show_deadline = ! empty( $deadline );

// Source name (conditional)
$source_name = get_post_meta( $post->ID, '_tsa_' . $type_suffix . '_source_name', true );
$show_source = ! empty( $source_name );

// Card CSS modifier class based on post type
$card_modifier = 'tsa-cu-card--' . $type_suffix;

// Deadline overdue check
$deadline_overdue = false;
if ( $show_deadline && $status === 'active' ) {
	$deadline_ts = strtotime( $deadline );
	if ( $deadline_ts !== false && $deadline_ts < time() ) {
		$deadline_overdue = true;
	}
}
?>

<article class="tsa-cu-card <?php echo esc_attr( $card_modifier ); ?>" data-post-type="<?php echo esc_attr( $type ); ?>">
	<div class="tsa-cu-card__meta">
		<?php if ( $type_label ) : ?>
			<span class="tsa-badge tsa-badge--<?php echo esc_attr( $type_suffix ); ?>">
				<?php echo esc_html( $type_label ); ?>
			</span>
		<?php endif; ?>
		<time class="tsa-cu-card__date" datetime="<?php echo esc_attr( $pub_date ); ?>">
			<?php echo esc_html( $pub_date_text ); ?>
		</time>
		<?php if ( $show_deadline ) : ?>
			<span class="tsa-cu-card__deadline<?php echo $deadline_overdue ? ' tsa-cu-card__deadline--overdue' : ''; ?>">
				<?php esc_html_e( 'Deadline:', 'tsa-theme' ); ?>
				<?php echo esc_html( $deadline ); ?>
			</span>
		<?php endif; ?>
		<?php if ( $show_source ) : ?>
			<span class="tsa-cu-card__source"><?php echo esc_html( $source_name ); ?></span>
		<?php endif; ?>
	</div>

	<<?php echo esc_attr( $heading_level ); ?> class="tsa-cu-card__title">
		<a class="tsa-cu-card__title-link" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
			<?php echo esc_html( get_the_title( $post ) ); ?>
		</a>
	</<?php echo esc_attr( $heading_level ); ?>>

	<?php if ( $excerpt ) : ?>
		<p class="tsa-cu-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
	<?php endif; ?>

	<a class="tsa-cu-card__read-more"
	   href="<?php echo esc_url( get_permalink( $post ) ); ?>"
	   aria-label="<?php echo esc_attr( sprintf( __( 'Read more about %s', 'tsa-theme' ), get_the_title( $post ) ) ); ?>">
		<?php esc_html_e( 'Read more', 'tsa-theme' ); ?>
		<svg class="tsa-icon" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
			<path d="M5 12h14M12 5l7 7-7 7"></path>
		</svg>
	</a>
</article>

<?php
// Reset postdata
wp_reset_postdata();