<?php
$footer_tagline = trim( (string) get_theme_mod( 'tsa_footer_tagline', __( 'Empowering learners with industry-relevant skills.', 'tsa-theme' ) ) );
$footer_explore_heading = trim( (string) get_theme_mod( 'tsa_footer_explore_heading', __( 'Explore', 'tsa-theme' ) ) );
$footer_contact_heading = trim( (string) get_theme_mod( 'tsa_footer_contact_heading', __( 'Contact details', 'tsa-theme' ) ) );
$footer_social_heading = trim( (string) get_theme_mod( 'tsa_footer_social_heading', __( 'Get in touch', 'tsa-theme' ) ) );
$footer_address = trim( (string) get_theme_mod( 'tsa_footer_address', '' ) );
$footer_phone = trim( (string) get_theme_mod( 'tsa_footer_phone', '' ) );
$footer_email = trim( (string) get_theme_mod( 'tsa_footer_email', '' ) );

$social_profiles = array(
	'facebook'  => array(
		'label' => __( 'Facebook', 'tsa-theme' ),
		'url'   => get_theme_mod( 'tsa_footer_social_facebook_url', '' ),
	),
	'instagram' => array(
		'label' => __( 'Instagram', 'tsa-theme' ),
		'url'   => get_theme_mod( 'tsa_footer_social_instagram_url', '' ),
	),
	'youtube'   => array(
		'label' => __( 'YouTube', 'tsa-theme' ),
		'url'   => get_theme_mod( 'tsa_footer_social_youtube_url', '' ),
	),
	'linkedin'  => array(
		'label' => __( 'LinkedIn', 'tsa-theme' ),
		'url'   => get_theme_mod( 'tsa_footer_social_linkedin_url', '' ),
	),
	'whatsapp'  => array(
		'label' => __( 'WhatsApp', 'tsa-theme' ),
		'url'   => get_theme_mod( 'tsa_footer_social_whatsapp_url', '' ),
	),
);
$social_profiles = array_filter(
	$social_profiles,
	static function ( $profile ) {
		return is_string( $profile['url'] ) && '' !== trim( $profile['url'] );
	}
);

if ( '' === $footer_explore_heading ) {
	$footer_explore_heading = __( 'Explore', 'tsa-theme' );
}
if ( '' === $footer_contact_heading ) {
	$footer_contact_heading = __( 'Contact details', 'tsa-theme' );
}
if ( '' === $footer_social_heading ) {
	$footer_social_heading = __( 'Get in touch', 'tsa-theme' );
}
?>
<footer class="tsa-site-footer" role="contentinfo">
	<div class="tsa-container tsa-site-footer__inner">

		<div class="tsa-site-footer__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php tsa_site_logo(); ?>
			<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php tsa_site_logo(); ?>
			</a>
			<?php endif; ?>
			<?php if ( $footer_tagline ) : ?>
				<p class="tsa-site-footer__tagline"><?php echo esc_html( $footer_tagline ); ?></p>
			<?php endif; ?>
		</div>

		<nav class="tsa-site-footer__nav tsa-site-footer__nav--explore" aria-labelledby="tsa-footer-explore">
			<h2 class="tsa-site-footer__nav-heading" id="tsa-footer-explore"><?php echo esc_html( $footer_explore_heading ); ?></h2>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 'tsa-site-footer__nav-list',
						'container'      => false,
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<ul class="tsa-site-footer__nav-list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'tsa-theme' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'tsa-theme' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>"><?php esc_html_e( 'Courses', 'tsa-theme' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/career-updates/' ) ); ?>"><?php esc_html_e( 'Career & Updates', 'tsa-theme' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/career-updates/jobs/' ) ); ?>"><?php esc_html_e( 'Latest Jobs', 'tsa-theme' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/career-updates/announcements/' ) ); ?>"><?php esc_html_e( 'Institute Announcements', 'tsa-theme' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</nav>

		<section class="tsa-site-footer__contact-details" aria-labelledby="tsa-footer-contact-details">
			<h2 class="tsa-site-footer__nav-heading" id="tsa-footer-contact-details"><?php echo esc_html( $footer_contact_heading ); ?></h2>
			<?php if ( $footer_address ) : ?>
				<address class="tsa-site-footer__address tsa-site-footer__contact-item">
					<svg class="tsa-site-footer__contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
						<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
						<circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.8" />
					</svg>
					<span><?php echo nl2br( esc_html( $footer_address ) ); ?></span>
				</address>
			<?php endif; ?>
			<?php if ( $footer_phone ) : ?>
				<a class="tsa-site-footer__contact-item" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $footer_phone ) ); ?>">
					<svg class="tsa-site-footer__contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
						<path d="M6.6 3.5h2.3l1.2 4.2-1.8 1.6a15 15 0 0 0 6.4 6.4l1.6-1.8 4.2 1.2v2.3c0 .9-.7 1.6-1.6 1.6A15.4 15.4 0 0 1 5 5.1c0-.9.7-1.6 1.6-1.6Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
					</svg>
					<span><?php echo esc_html( $footer_phone ); ?></span>
				</a>
			<?php endif; ?>
			<?php if ( $footer_email ) : ?>
				<a class="tsa-site-footer__contact-item" href="<?php echo esc_url( 'mailto:' . sanitize_email( $footer_email ) ); ?>">
					<svg class="tsa-site-footer__contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
						<rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.8" />
						<path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
					</svg>
					<span><?php echo esc_html( sanitize_email( $footer_email ) ); ?></span>
				</a>
			<?php endif; ?>
		</section>

		<section class="tsa-site-footer__contact" aria-labelledby="tsa-footer-social">
			<h2 class="tsa-site-footer__nav-heading" id="tsa-footer-social"><?php echo esc_html( $footer_social_heading ); ?></h2>
			<?php if ( $social_profiles ) : ?>
				<ul class="tsa-site-footer__social-links">
					<?php foreach ( $social_profiles as $platform => $profile ) : ?>
						<li>
							<a href="<?php echo esc_url( $profile['url'], array( 'http', 'https' ) ); ?>" aria-label="<?php echo esc_attr( $profile['label'] ); ?>">
								<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
									<?php if ( 'facebook' === $platform ) : ?>
										<path d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.6 1.6-1.6h1.7V3.8c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2V10H7.5v3h2.8v8h3.2z" fill="currentColor" />
									<?php elseif ( 'instagram' === $platform ) : ?>
										<rect x="3.5" y="3.5" width="17" height="17" rx="4.5" fill="none" stroke="currentColor" stroke-width="1.8" />
										<circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8" />
										<circle cx="17.5" cy="6.8" r="1" fill="currentColor" />
									<?php elseif ( 'youtube' === $platform ) : ?>
										<rect x="2.5" y="5" width="19" height="14" rx="4" fill="none" stroke="currentColor" stroke-width="1.8" />
										<path d="m10 8.5 5.5 3.5-5.5 3.5z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8" />
									<?php elseif ( 'linkedin' === $platform ) : ?>
										<path d="M5 8.5h3V19H5zM6.5 4.5a1.75 1.75 0 1 0 0 3.5 1.75 1.75 0 0 0 0-3.5ZM10 8.5h2.9v1.4h.1a3.2 3.2 0 0 1 2.9-1.6c3.1 0 3.7 2 3.7 4.6V19h-3v-5.4c0-1.3 0-2.9-1.8-2.9s-2.1 1.4-2.1 2.8V19h-3z" fill="currentColor" />
									<?php elseif ( 'whatsapp' === $platform ) : ?>
										<path d="M20 11.7a8 8 0 0 1-11.8 7l-4.2 1.1 1.1-4.1A8 8 0 1 1 20 11.7Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.7" />
										<path d="M9 8.2c.2-.5.4-.5.7-.5h.5c.2 0 .4.1.5.4l.7 1.7c.1.3.1.5-.1.7l-.5.6c-.2.2-.2.4 0 .7.5.8 1.2 1.5 2 2 .3.2.5.2.7 0l.7-.8c.2-.2.4-.3.7-.2l1.6.8c.3.1.4.3.4.5 0 .3-.2 1.2-.8 1.6-.6.4-1.3.6-2.2.3-1-.3-2.2-.8-3.7-2.1-1.2-1.1-2-2.5-2.2-3.4-.2-.9 0-1.6.4-2.1.3-.4.7-.6 1.1-.7Z" fill="currentColor" />
									<?php endif; ?>
								</svg>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</section>

	</div>

	<div class="tsa-site-footer__bottom">
		<div class="tsa-container tsa-site-footer__bottom-inner">
			<p class="tsa-site-footer__copyright">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<?php echo esc_html( get_bloginfo( 'name' ) ); ?>.
				<?php esc_html_e( 'All rights reserved.', 'tsa-theme' ); ?>
			</p>
			<?php $privacy_url = get_privacy_policy_url(); ?>
			<?php if ( $privacy_url ) : ?>
				<a class="tsa-site-footer__privacy" href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Privacy Notice', 'tsa-theme' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</footer>
