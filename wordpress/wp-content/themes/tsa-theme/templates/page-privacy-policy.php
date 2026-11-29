<?php
/**
 * Template Name: Privacy Policy Page
 * Template for the Privacy Policy page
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

		<div class="tsa-page-content tsa-legal-content">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php the_content(); ?>
			<?php endwhile; ?>
		</div>

	</div>
</main>

<?php get_footer(); ?>