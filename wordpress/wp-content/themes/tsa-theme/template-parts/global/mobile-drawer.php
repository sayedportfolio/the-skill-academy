<!-- Mobile navigation drawer — slide-in from left as per UI/UX Spec v1.1 -->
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
			aria-label="<?php esc_attr_e( 'Close navigation menu', 'tsa-theme' ); ?>"
		>
			<span aria-hidden="true">&times;</span>
		</button>

		<nav aria-label="<?php esc_attr_e( 'Mobile navigation', 'tsa-theme' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_class'     => 'tsa-mobile-drawer__list',
				'container'      => false,
				'fallback_cb'    => false,
			) );
			?>
		</nav>

	</div>
</div>

<div class="tsa-mobile-drawer__overlay" aria-hidden="true" hidden></div>
