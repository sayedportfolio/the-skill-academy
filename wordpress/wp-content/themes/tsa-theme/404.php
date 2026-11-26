<?php
/**
 * 404 — Page not found template.
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">
	<div class="tsa-container tsa-404">
		<h1 class="tsa-404__title"><?php esc_html_e( 'Page not found', 'tsa-theme' ); ?></h1>
		<p class="tsa-404__message">
			<?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'tsa-theme' ); ?>
		</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tsa-btn tsa-btn--primary">
			<?php esc_html_e( 'Return to home page', 'tsa-theme' ); ?>
		</a>
	</div>
</main>

<?php get_footer();
