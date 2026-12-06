<?php
/**
 * Template Name: About Page
 * Template for the About page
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

	</div>

	<?php get_template_part( 'template-parts/sections/institute-intro' ); ?>

	<div class="tsa-container">
		<div class="tsa-page-content">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php the_content(); ?>
			<?php endwhile; ?>
		</div>

		<?php if ( get_theme_mod( 'tsa_about_cta_content' ) ) : ?>
		<section class="tsa-page-cta">
			<div class="tsa-page-cta__content">
				<?php echo wp_kses_post( get_theme_mod( 'tsa_about_cta_content' ) ); ?>
			</div>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="tsa-btn tsa-btn--primary">
				<?php esc_html_e( 'Contact Us', 'tsa-theme' ); ?>
			</a>
		</section>
		<?php endif; ?>

	</div>
</main>

<?php get_footer(); ?>