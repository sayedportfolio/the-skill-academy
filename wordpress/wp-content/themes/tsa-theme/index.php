<?php
/**
 * Main template fallback.
 *
 * WordPress uses this as the last resort template.
 * Specific page templates in /templates/ handle most views.
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">
	<div class="tsa-container">

		<?php if ( have_posts() ) : ?>

			<h1 class="tsa-archive-title"><?php echo esc_html( tsa_page_title() ); ?></h1>

			<div class="tsa-loop">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'tsa-card' ); ?>>
						<h2 class="tsa-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<div class="tsa-card__excerpt">
							<?php echo tsa_get_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php the_posts_pagination(); ?>

		<?php else : ?>

			<p class="tsa-no-results"><?php esc_html_e( 'No content found.', 'tsa-theme' ); ?></p>

		<?php endif; ?>

	</div>
</main>

<?php get_footer();
