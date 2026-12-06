<?php
/**
 * Template Name: Career & Updates Hub
 * Template for the Career & Updates hub page
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">

	<div class="tsa-container">

		<!-- Breadcrumbs -->
		<nav class="tsa-breadcrumbs" aria-label="Breadcrumb">
			<ol class="tsa-breadcrumbs__list">
				<li class="tsa-breadcrumbs__item">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'tsa-theme' ); ?></a>
				</li>
				<li class="tsa-breadcrumbs__item" aria-current="page">
					<span><?php esc_html_e( 'Career & Updates', 'tsa-theme' ); ?></span>
				</li>
			</ol>
		</nav>

		<header class="tsa-page-header tsa-cu-hub__header">
			<h1 class="tsa-page-title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="tsa-page-subtitle"><?php the_excerpt(); ?></p>
			<?php else : ?>
				<p class="tsa-page-subtitle"><?php esc_html_e( 'Explore job opportunities, career guidance, latest news, articles, and institute announcements.', 'tsa-theme' ); ?></p>
			<?php endif; ?>
		</header>

		<!-- Category Navigation -->
		<nav class="tsa-cu-hub__category-nav" aria-label="<?php esc_attr_e( 'Filter by content type', 'tsa-theme' ); ?>">
			<a class="tsa-cu-hub__category-link" href="<?php echo esc_url( home_url( '/career-updates/jobs/' ) ); ?>">
				<?php esc_html_e( 'Latest Jobs', 'tsa-theme' ); ?>
			</a>
			<a class="tsa-cu-hub__category-link" href="<?php echo esc_url( home_url( '/career-updates/opportunities/' ) ); ?>">
				<?php esc_html_e( 'Career Opportunities', 'tsa-theme' ); ?>
			</a>
			<a class="tsa-cu-hub__category-link" href="<?php echo esc_url( home_url( '/career-updates/news/' ) ); ?>">
				<?php esc_html_e( 'News & Updates', 'tsa-theme' ); ?>
			</a>
			<a class="tsa-cu-hub__category-link" href="<?php echo esc_url( home_url( '/career-updates/articles/' ) ); ?>">
				<?php esc_html_e( 'Articles & Guidance', 'tsa-theme' ); ?>
			</a>
			<a class="tsa-cu-hub__category-link" href="<?php echo esc_url( home_url( '/career-updates/announcements/' ) ); ?>">
				<?php esc_html_e( 'Institute Announcements', 'tsa-theme' ); ?>
			</a>
		</nav>

		<?php
		$post_types = array(
			'tsa_job'          => array(
				'title'       => __( 'Latest Jobs', 'tsa-theme' ),
				'slug'        => 'jobs',
				'status_meta' => '_tsa_job_status',
			),
			'tsa_opportunity'  => array(
				'title'       => __( 'Career Opportunities', 'tsa-theme' ),
				'slug'        => 'opportunities',
				'status_meta' => '_tsa_opportunity_status',
			),
			'tsa_news'         => array(
				'title'       => __( 'News & Updates', 'tsa-theme' ),
				'slug'        => 'news',
				'status_meta' => '',
			),
			'tsa_article'      => array(
				'title'       => __( 'Articles & Guidance', 'tsa-theme' ),
				'slug'        => 'articles',
				'status_meta' => '',
			),
			'tsa_announcement' => array(
				'title'       => __( 'Institute Announcements', 'tsa-theme' ),
				'slug'        => 'announcements',
				'status_meta' => '',
			),
		);

		foreach ( $post_types as $post_type => $config ) : ?>
			<section id="<?php echo esc_attr( $config['slug'] ); ?>" class="tsa-cu-hub__section">
				<header class="tsa-cu-hub__section-header">
					<h2 class="tsa-cu-hub__section-title"><?php echo esc_html( $config['title'] ); ?></h2>
					<a class="tsa-cu-hub__view-all" href="<?php echo esc_url( home_url( '/career-updates/' . $config['slug'] . '/' ) ); ?>">
						<?php esc_html_e( 'View all', 'tsa-theme' ); ?>
						<svg class="tsa-icon" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M5 12h14M12 5l7 7-7 7"></path>
						</svg>
					</a>
				</header>

				<?php
				$query_args = array(
					'post_type'      => $post_type,
					'post_status'    => 'publish',
					'posts_per_page' => TSA_CU_POSTS_PER_PAGE,
					'orderby'        => 'date',
					'order'          => 'DESC',
				);

				// Add status meta_query for jobs and opportunities
				if ( ! empty( $config['status_meta'] ) ) {
					$query_args['meta_query'] = array(
						array(
							'key'     => $config['status_meta'],
							'value'   => 'active',
							'compare' => '=',
							'type'    => 'CHAR',
						),
					);
				}

				$section_query = new WP_Query( $query_args );

				if ( $section_query->have_posts() ) : ?>
					<div class="tsa-career-grid">
						<?php while ( $section_query->have_posts() ) : $section_query->the_post(); ?>
							<?php
							get_template_part(
								'template-parts/career-updates/item-card',
								null,
								array(
									'post' => $post,
									'type' => $post_type,
								)
							);
							?>
						<?php endwhile; ?>
					</div>
				<?php else : ?>
					<p class="tsa-cu-hub__empty"><?php esc_html_e( 'No items available at this time.', 'tsa-theme' ); ?></p>
				<?php endif;

				wp_reset_postdata(); ?>
			</section>
		<?php endforeach; ?>

	</div>

</main>

<?php get_footer(); ?>