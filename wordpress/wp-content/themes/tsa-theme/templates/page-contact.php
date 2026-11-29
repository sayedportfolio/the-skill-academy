<?php
/**
 * Template Name: Contact Page
 * Template for the Contact page
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">
	<div class="tsa-container">

		<header class="tsa-page-header">
			<h1 class="tsa-page-title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="tsa-page-subtitle"><?php echo tsa_get_excerpt( 200 ); ?></p>
			<?php endif; ?>
		</header>

		<div class="tsa-contact-page">

			<!-- Contact Information -->
			<section class="tsa-contact-info" aria-labelledby="tsa-contact-info-title">
				<h2 id="tsa-contact-info-title" class="tsa-section-title"><?php esc_html_e( 'Contact Information', 'tsa-theme' ); ?></h2>
				<div class="tsa-contact-grid">
					<?php if ( get_theme_mod( 'tsa_contact_address' ) ) : ?>
						<div class="tsa-contact-item">
							<div class="tsa-contact-item__icon" aria-hidden="true">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
									<circle cx="12" cy="10" r="3"></circle>
								</svg>
							</div>
							<h3><?php esc_html_e( 'Address', 'tsa-theme' ); ?></h3>
							<address><?php echo wp_kses_post( get_theme_mod( 'tsa_contact_address' ) ); ?></address>
						</div>
					<?php endif; ?>

					<?php if ( get_theme_mod( 'tsa_contact_phone' ) ) : ?>
						<div class="tsa-contact-item">
							<div class="tsa-contact-item__icon" aria-hidden="true">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
								</svg>
							</div>
							<h3><?php esc_html_e( 'Phone', 'tsa-theme' ); ?></h3>
							<a href="tel:<?php echo esc_attr( get_theme_mod( 'tsa_contact_phone' ) ); ?>"><?php echo esc_html( get_theme_mod( 'tsa_contact_phone' ) ); ?></a>
						</div>
					<?php endif; ?>

					<?php if ( get_theme_mod( 'tsa_contact_email' ) ) : ?>
						<div class="tsa-contact-item">
							<div class="tsa-contact-item__icon" aria-hidden="true">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
									<polyline points="22,6 12,13 2,6"></polyline>
								</svg>
							</div>
							<h3><?php esc_html_e( 'Email', 'tsa-theme' ); ?></h3>
							<a href="mailto:<?php echo esc_attr( get_theme_mod( 'tsa_contact_email' ) ); ?>"><?php echo esc_html( get_theme_mod( 'tsa_contact_email' ) ); ?></a>
						</div>
					<?php endif; ?>

					<?php if ( get_theme_mod( 'tsa_contact_hours' ) ) : ?>
						<div class="tsa-contact-item">
							<div class="tsa-contact-item__icon" aria-hidden="true">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<circle cx="12" cy="12" r="10"></circle>
									<polyline points="12 6 12 12 16 14"></polyline>
								</svg>
							</div>
							<h3><?php esc_html_e( 'Office Hours', 'tsa-theme' ); ?></h3>
							<div><?php echo wp_kses_post( get_theme_mod( 'tsa_contact_hours' ) ); ?></div>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<!-- Enquiry Form -->
			<?php if ( get_theme_mod( 'tsa_contact_form_content' ) || get_theme_mod( 'tsa_contact_form_shortcode' ) ) : ?>
				<section class="tsa-contact-form-section" aria-labelledby="tsa-contact-form-title">
					<h2 id="tsa-contact-form-title" class="tsa-section-title"><?php esc_html_e( 'Send Us a Message', 'tsa-theme' ); ?></h2>
					<div class="tsa-contact-form">
						<?php
						$form_shortcode = get_theme_mod( 'tsa_contact_form_shortcode' );
						if ( $form_shortcode ) :
							echo do_shortcode( $form_shortcode );
						else :
							echo wp_kses_post( get_theme_mod( 'tsa_contact_form_content' ) );
						endif;
						?>
					</div>
				</section>
			<?php endif; ?>

			<!-- Map -->
			<?php if ( get_theme_mod( 'tsa_contact_map_embed' ) ) : ?>
				<section class="tsa-contact-map" aria-labelledby="tsa-contact-map-title">
					<h2 id="tsa-contact-map-title" class="tsa-section-title"><?php esc_html_e( 'Find Us', 'tsa-theme' ); ?></h2>
					<div class="tsa-contact-map__embed">
						<?php echo wp_kses_post( get_theme_mod( 'tsa_contact_map_embed' ) ); ?>
					</div>
				</section>
			<?php endif; ?>

		</div>

	</div>
</main>

<?php get_footer(); ?>