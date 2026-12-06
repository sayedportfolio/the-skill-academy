<?php
/**
 * Single Institute Announcement Template — /announcements/{slug}/
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">

	<?php while ( have_posts() ) : the_post(); ?>

		<article <?php post_class( 'tsa-announcement-detail' ); ?>>

			<!-- Breadcrumbs -->
			<nav class="tsa-breadcrumbs" aria-label="Breadcrumb">
				<div class="tsa-container">
					<ol class="tsa-breadcrumbs__list">
						<li class="tsa-breadcrumbs__item">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'tsa-theme' ); ?></a>
						</li>
						<li class="tsa-breadcrumbs__item">
							<a href="<?php echo esc_url( home_url( '/career-updates/' ) ); ?>"><?php esc_html_e( 'Career & Updates', 'tsa-theme' ); ?></a>
						</li>
						<li class="tsa-breadcrumbs__item" aria-current="page">
							<span><?php the_title(); ?></span>
						</li>
					</ol>
				</div>
			</nav>

			<div class="tsa-container">

				<header class="tsa-announcement-detail__header">
					<span class="tsa-badge tsa-badge--announcement"><?php esc_html_e( 'Announcement', 'tsa-theme' ); ?></span>
					<h1 class="tsa-announcement-detail__title"><?php the_title(); ?></h1>

					<div class="tsa-announcement-detail__meta">
						<?php
						$course_id = get_post_meta( get_the_ID(), '_tsa_announcement_course_id', true );
						$start_at = get_post_meta( get_the_ID(), '_tsa_announcement_start_at', true );
						$end_at = get_post_meta( get_the_ID(), '_tsa_announcement_end_at', true );
						$display_until = get_post_meta( get_the_ID(), '_tsa_announcement_display_until', true );
						$contact = get_post_meta( get_the_ID(), '_tsa_announcement_contact', true );
						$announcement_type = get_the_terms( get_the_ID(), 'tsa_announcement_type' );
						?>

						<?php if ( $course_id ) : ?>
							<dl class="tsa-announcement-meta">
								<dt><?php esc_html_e( 'Related Course', 'tsa-theme' ); ?></dt>
								<dd>
									<?php
									$course = get_post( $course_id );
									if ( $course ) :
										echo '<a href="' . esc_url( get_permalink( $course ) ) . '">' . esc_html( $course->post_title ) . '</a>';
									endif;
									?>
								</dd>
							</dl>
						<?php endif; ?>

						<?php if ( $announcement_type && ! is_wp_error( $announcement_type ) ) : ?>
							<dl class="tsa-announcement-meta">
								<dt><?php esc_html_e( 'Announcement Type', 'tsa-theme' ); ?></dt>
								<dd>
									<?php
									$type_names = array_map( function( $t ) { return $t->name; }, $announcement_type );
									echo esc_html( implode( ', ', $type_names ) );
									?>
								</dd>
							</dl>
						<?php endif; ?>

						<?php if ( $start_at ) : ?>
							<dl class="tsa-announcement-meta">
								<dt><?php esc_html_e( 'Start Date / Event Date', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $start_at ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $end_at ) : ?>
							<dl class="tsa-announcement-meta">
								<dt><?php esc_html_e( 'End Date', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $end_at ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $display_until ) : ?>
							<dl class="tsa-announcement-meta">
								<dt><?php esc_html_e( 'Display Until', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $display_until ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $contact ) : ?>
							<dl class="tsa-announcement-meta">
								<dt><?php esc_html_e( 'Contact Instruction', 'tsa-theme' ); ?></dt>
								<dd><?php echo wp_kses_post( $contact ); ?></dd>
							</dl>
						<?php endif; ?>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="tsa-announcement-detail__featured-image">
						<?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
					</div>
				<?php endif; ?>

				<div class="tsa-announcement-detail__content">

					<?php if ( has_excerpt() ) : ?>
						<div class="tsa-announcement-detail__excerpt">
							<?php the_excerpt(); ?>
						</div>
					<?php endif; ?>

					<?php the_content(); ?>

				</div>

				<footer class="tsa-announcement-detail__footer">
					<hr class="tsa-divider" />

					<!-- Share Actions -->
					<?php get_template_part( 'template-parts/career-updates/share-buttons' ); ?>

					<!-- Related Announcements -->
					<?php
					$related = new WP_Query( array(
						'post_type'      => 'tsa_announcement',
						'post_status'    => 'publish',
						'post__not_in'   => array( get_the_ID() ),
						'posts_per_page' => 3,
						'orderby'        => 'rand',
					) );

					if ( $related->have_posts() ) : ?>
						<section class="tsa-related-announcements" aria-labelledby="tsa-related-announcements-title">
							<h2 id="tsa-related-announcements-title" class="tsa-section-title"><?php esc_html_e( 'Related Announcements', 'tsa-theme' ); ?></h2>
							<div class="tsa-career-grid">
								<?php while ( $related->have_posts() ) : $related->the_post(); ?>
									<article class="tsa-career-card tsa-career-card--announcement" <?php post_class(); ?>>
										<div class="tsa-career-card__meta">
											<span class="tsa-badge tsa-badge--announcement"><?php esc_html_e( 'Announcement', 'tsa-theme' ); ?></span>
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
						</section>
					<?php endif;
					wp_reset_postdata(); ?>

				</footer>

			</div>

		</article>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>