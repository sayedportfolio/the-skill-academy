<!-- Mobile navigation drawer — slide-in from the right. -->
<div
	id="tsa-mobile-drawer"
	class="tsa-mobile-drawer"
	role="dialog"
	aria-modal="true"
	aria-label="<?php esc_attr_e( 'Navigation menu', 'tsa-theme' ); ?>"
	hidden
>
	<div class="tsa-mobile-drawer__inner">

		<button
			class="tsa-mobile-drawer__close"
			type="button"
			aria-label="<?php esc_attr_e( 'Close navigation menu', 'tsa-theme' ); ?>"
		>
			<svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
				<path d="M4 4l12 12M16 4L4 16"></path>
			</svg>
		</button>

		<nav aria-label="<?php esc_attr_e( 'Mobile navigation', 'tsa-theme' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_class'     => 'tsa-mobile-drawer__list',
				'container'      => false,
				'fallback_cb'    => 'tsa_primary_menu_fallback',
			) );
			?>
		</nav>

		<a class="tsa-btn tsa-btn--primary tsa-mobile-drawer__cta" href="<?php echo esc_url( tsa_get_header_cta_url() ); ?>">
			<?php echo esc_html( tsa_get_header_cta_label() ); ?>
		</a>

	</div>
</div>

<div class="tsa-mobile-drawer__overlay" aria-hidden="true" hidden></div>
