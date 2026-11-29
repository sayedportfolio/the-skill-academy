<?php
/**
 * Career & Updates Hub Template — /career-updates/
 * Combined archive for tsa_job, tsa_opportunity, tsa_news, tsa_article, tsa_announcement
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">
	<div class="tsa-container">

		<header class="tsa-archive-header">
			<h1 class="tsa-archive-title"><?php esc_html_e( 'Career & Updates', 'tsa-theme' ); ?></h1>
			<p class="tsa-archive-description">
				<?php esc_html_e( 'Explore job opportunities, career guidance, latest news, articles, and institute announcements.', 'tsa-theme' ); ?>
			</p>
		</header>

		<!-- Filter Tabs -->
		<nav class="tsa-career-tabs" aria-label="<?php esc_attr_e( 'Filter by content type', 'tsa-theme' ); ?>">
			<button type="button" class="tsa-career-tab is-active" data-filter="all" aria-pressed="true">
				<?php esc_html_e( 'All', 'tsa-theme' ); ?>
			</button>
			<button type="button" class="tsa-career-tab" data-filter="tsa_job" aria-pressed="false">
				<?php esc_html_e( 'Jobs', 'tsa-theme' ); ?>
			</button>
			<button type="button" class="tsa-career-tab" data-filter="tsa_opportunity" aria-pressed="false">
				<?php esc_html_e( 'Opportunities', 'tsa-theme' ); ?>
			</button>
			<button type="button" class="tsa-career-tab" data-filter="tsa_news" aria-pressed="false">
				<?php esc_html_e( 'News', 'tsa-theme' ); ?>
			</button>
			<button type="button" class="tsa-career-tab" data-filter="tsa_article" aria-pressed="false">
				<?php esc_html_e( 'Articles', 'tsa-theme' ); ?>
			</button>
			<button type="button" class="tsa-career-tab" data-filter="tsa_announcement" aria-pressed="false">
				<?php esc_html_e( 'Announcements', 'tsa-theme' ); ?>
			</button>
		</nav>

		<?php
		$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;

		$career_query = new WP_Query( array(
			'post_type'      => array( 'tsa_job', 'tsa_opportunity', 'tsa_news', 'tsa_article', 'tsa_announcement' ),
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'paged'          => $paged,
			'orderby'        => 'date',
			'order'          => 'DESC',
		) );

		if ( $career_query->have_posts() ) : ?>
			<div class="tsa-career-grid" id="tsa-career-grid">
				<?php while ( $career_query->have_posts() ) : $career_query->the_post(); ?>
					<article class="tsa-career-card" <?php post_class( 'tsa-career-card--' . get_post_type() ); ?> data-post-type="<?php echo esc_attr( get_post_type() ); ?>">
						<div class="tsa-career-card__meta">
							<span class="tsa-badge tsa-badge--<?php echo esc_attr( tsa_get_post_type_badge_class() ); ?>">
								<?php echo esc_html( tsa_get_post_type_label() ); ?>
							</span>
							<time class="tsa-career-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</div>
						<h3 class="tsa-career-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>
						<?php if ( has_excerpt() ) : ?>
							<p class="tsa-career-card__excerpt"><?php echo tsa_get_excerpt( 120 ); ?></p>
						<?php endif; ?>
						<a href="<?php the_permalink(); ?>" class="tsa-link tsa-link--arrow">
							<?php esc_html_e( 'Read more', 'tsa-theme' ); ?>
						</a>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			// Pagination
			$pagination = paginate_links( array(
				'total'         => $career_query->max_num_pages,
				'current'       => $paged,
				'format'        => '?paged=%#%',
				'prev_text'     => __( 'Previous', 'tsa-theme' ),
				'next_text'     => __( 'Next', 'tsa-theme' ),
				'type'          => 'list',
				'screen_reader_text' => __( 'Career updates navigation', 'tsa-theme' ),
			) );

			if ( $pagination ) :
				echo '<nav class="tsa-pagination" aria-label="' . esc_attr__( 'Career updates navigation', 'tsa-theme' ) . '">';
				echo $pagination;
				echo '</nav>';
			endif;
			?>

		<?php else : ?>
			<div class="tsa-no-results">
				<p><?php esc_html_e( 'No career updates or opportunities are currently available. Please check back later.', 'tsa-theme' ); ?></p>
			</div>
		<?php endif;
		wp_reset_postdata(); ?>

	</div>
</main>

<?php get_footer(); ?>