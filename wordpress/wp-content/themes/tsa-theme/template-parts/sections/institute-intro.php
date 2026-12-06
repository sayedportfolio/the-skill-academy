<?php
$intro_title     = trim( (string) get_theme_mod( 'tsa_intro_title', __( 'About the institute', 'tsa-theme' ) ) );
$intro_content   = trim( (string) get_theme_mod( 'tsa_intro_content', '' ) );
$intro_image_id  = absint( get_theme_mod( 'tsa_intro_image', 0 ) );
$intro_image_id  = $intro_image_id && wp_attachment_is_image( $intro_image_id ) ? $intro_image_id : 0;
$intro_image     = $intro_image_id ? wp_get_attachment_image(
	$intro_image_id,
	'large',
	false,
	array( 'class' => 'tsa-intro__image' )
) : '';

if ( '' === $intro_content && ! $intro_image_id ) {
	return;
}

if ( '' === $intro_title ) {
	$intro_title = __( 'About the institute', 'tsa-theme' );
}
?>
<section class="tsa-intro" aria-labelledby="tsa-intro-title">
	<div class="tsa-container tsa-intro__inner">
		<div class="tsa-intro__visual<?php echo $intro_image_id ? ' tsa-intro__visual--has-image' : ''; ?>"<?php echo $intro_image_id ? '' : ' aria-hidden="true"'; ?>>
			<?php if ( $intro_image_id ) : ?>
				<?php echo $intro_image; ?>
			<?php else : ?>
				<span class="tsa-intro__shape tsa-intro__shape--ring"></span>
				<span class="tsa-intro__shape tsa-intro__shape--block"></span>
				<span class="tsa-intro__shape tsa-intro__shape--dot"></span>
			<?php endif; ?>
		</div>
		<div class="tsa-intro__copy">
			<h2 id="tsa-intro-title" class="tsa-section-title"><?php echo esc_html( $intro_title ); ?></h2>
			<?php if ( $intro_content ) : ?>
				<div class="tsa-intro__content">
					<?php echo wpautop( esc_html( $intro_content ) ); ?>
				</div>
			<?php endif; ?>
			<?php if ( is_front_page() ) : ?>
				<p class="tsa-intro__link">
					<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="tsa-link tsa-link--arrow">
						<?php esc_html_e( 'Read more about us', 'tsa-theme' ); ?>
					</a>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
