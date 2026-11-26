<header class="tsa-site-header" role="banner">
	<div class="tsa-container tsa-site-header__inner">

		<div class="tsa-site-header__logo">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php tsa_site_logo(); ?>
			</a>
		</div>

		<nav class="tsa-nav tsa-nav--primary" aria-label="<?php esc_attr_e( 'Primary navigation', 'tsa-theme' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_class'     => 'tsa-nav__list',
				'container'      => false,
				'fallback_cb'    => false,
			) );
			?>
		</nav>

		<button
			class="tsa-nav-toggle"
			aria-expanded="false"
			aria-controls="tsa-mobile-drawer"
			aria-label="<?php esc_attr_e( 'Open navigation menu', 'tsa-theme' ); ?>"
		>
			<span class="tsa-nav-toggle__bar"></span>
			<span class="tsa-nav-toggle__bar"></span>
			<span class="tsa-nav-toggle__bar"></span>
		</button>

	</div>
</header>
