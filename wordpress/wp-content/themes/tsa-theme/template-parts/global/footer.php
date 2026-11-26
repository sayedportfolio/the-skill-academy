<footer class="tsa-site-footer" role="contentinfo">
	<div class="tsa-container tsa-site-footer__inner">

		<div class="tsa-site-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php tsa_site_logo(); ?>
			</a>
			<p class="tsa-site-footer__tagline">
				<?php esc_html_e( 'Learn a skill. Become job-ready.', 'tsa-theme' ); ?>
			</p>
		</div>

		<nav class="tsa-site-footer__nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'tsa-theme' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'menu_class'     => 'tsa-site-footer__nav-list',
				'container'      => false,
				'fallback_cb'    => false,
			) );
			?>
		</nav>

		<!-- Social profile links: only official, client-confirmed URLs will appear here -->
		<!-- Pending: OD-08 / social profile URLs from project owner -->

		<div class="tsa-site-footer__legal">
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<?php echo esc_html( get_bloginfo( 'name' ) ); ?>.
				<?php esc_html_e( 'All rights reserved.', 'tsa-theme' ); ?>
			</p>
			<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">
				<?php esc_html_e( 'Privacy Notice', 'tsa-theme' ); ?>
			</a>
		</div>

	</div>
</footer>
