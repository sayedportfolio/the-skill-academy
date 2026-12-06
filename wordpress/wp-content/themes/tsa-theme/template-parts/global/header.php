<header class="tsa-site-header" role="banner">
	<div class="tsa-container tsa-site-header__inner">
		<?php
		$header_cta_label = tsa_get_header_cta_label();
		$header_cta_url   = tsa_get_header_cta_url();
		?>

		<div class="tsa-site-header__logo">
			<?php if ( has_custom_logo() ) : ?>
				<?php tsa_site_logo(); ?>
			<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( sprintf( __( '%s — Home', 'tsa-theme' ), get_bloginfo( 'name' ) ) ); ?>">
				<?php tsa_site_logo(); ?>
			</a>
			<?php endif; ?>
		</div>

		<nav class="tsa-nav tsa-nav--primary" aria-label="<?php esc_attr_e( 'Primary navigation', 'tsa-theme' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_class'     => 'tsa-nav__list',
				'container'      => false,
				'fallback_cb'    => 'tsa_primary_menu_fallback',
			) );
			?>
		</nav>

		<a class="tsa-btn tsa-btn--primary tsa-site-header__cta" href="<?php echo esc_url( $header_cta_url ); ?>">
			<?php echo esc_html( $header_cta_label ); ?>
		</a>

		<button
			class="tsa-nav-toggle"
			type="button"
			aria-expanded="false"
			aria-controls="tsa-mobile-drawer"
			aria-label="<?php esc_attr_e( 'Open navigation menu', 'tsa-theme' ); ?>"
			data-open-label="<?php esc_attr_e( 'Open navigation menu', 'tsa-theme' ); ?>"
			data-close-label="<?php esc_attr_e( 'Close navigation menu', 'tsa-theme' ); ?>"
		>
			<span class="tsa-nav-toggle__bar" aria-hidden="true"></span>
			<span class="tsa-nav-toggle__bar" aria-hidden="true"></span>
			<span class="tsa-nav-toggle__bar" aria-hidden="true"></span>
		</button>

	</div>
</header>
