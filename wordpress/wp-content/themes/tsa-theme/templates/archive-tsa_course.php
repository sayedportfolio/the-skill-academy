<?php
/**
 * Course Archive Template — /courses/
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">
	<div class="tsa-container">

		<header class="tsa-archive-header">
			<h1 class="tsa-archive-title"><?php post_type_archive_title(); ?></h1>
			<?php
			$description = get_the_archive_description();
			if ( $description ) :
			?>
				<p class="tsa-archive-description"><?php echo wp_kses_post( $description ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="tsa-courses-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article class="tsa-course-card" <?php post_class(); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="tsa-course-card__image">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'medium', array( 'alt' => '' ) ); ?>
								</a>
							</div>
						<?php endif; ?>
						<div class="tsa-course-card__content">
							<h2 class="tsa-course-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<?php if ( has_excerpt() ) : ?>
								<p class="tsa-course-card__excerpt"><?php echo tsa_get_excerpt( 160 ); ?></p>
							<?php endif; ?>
							<div class="tsa-course-card__meta">
								<?php
								$duration = get_post_meta( get_the_ID(), '_tsa_course_duration', true );
								$delivery_mode = get_post_meta( get_the_ID(), '_tsa_course_delivery_mode', true );
								$eligibility = get_post_meta( get_the_ID(), '_tsa_course_eligibility', true );
								?>

								<?php if ( $duration ) : ?>
									<span class="tsa-course-card__detail">
										<svg class="tsa-icon" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
											<circle cx="12" cy="12" r="10"></circle>
											<polyline points="12 6 12 12 16 14"></polyline>
										</svg>
										<?php echo esc_html( $duration ); ?>
									</span>
								<?php endif; ?>

								<?php if ( $delivery_mode ) : ?>
									<span class="tsa-course-card__detail">
										<svg class="tsa-icon" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
											<rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
											<line x1="8" y1="21" x2="16" y2="21"></line>
											<line x1="12" y1="17" x2="12" y2="21"></line>
										</svg>
										<?php echo esc_html( $delivery_mode ); ?>
									</span>
								<?php endif; ?>
							</div>
							<a href="<?php the_permalink(); ?>" class="tsa-btn tsa-btn--secondary tsa-course-card__link">
								<?php esc_html_e( 'View Details', 'tsa-theme' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php the_posts_pagination( array(
				'prev_text' => __( 'Previous', 'tsa-theme' ),
				'next_text' => __( 'Next', 'tsa-theme' ),
				'screen_reader_text' => __( 'Courses navigation', 'tsa-theme' ),
			) ); ?>

		<?php else : ?>
			<div class="tsa-no-results">
				<p><?php esc_html_e( 'No courses are currently available for publication. Please check back later.', 'tsa-theme' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="tsa-btn tsa-btn--primary">
					<?php esc_html_e( 'Enquire About Upcoming Courses', 'tsa-theme' ); ?>
				</a>
			</div>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'tsa_courses_cta_content' ) ) : ?>
		<section class="tsa-archive-cta">
			<div class="tsa-archive-cta__content">
				<?php echo wp_kses_post( get_theme_mod( 'tsa_courses_cta_content' ) ); ?>
			</div>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="tsa-btn tsa-btn--primary">
				<?php esc_html_e( 'Enquire Now', 'tsa-theme' ); ?>
			</a>
		</section>
		<?php endif; ?>

	</div>
</main>

<?php get_footer(); ?>