<?php
/**
 * Single Job Template — /jobs/{slug}/
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">

	<?php while ( have_posts() ) : the_post(); ?>

		<article <?php post_class( 'tsa-job-detail' ); ?>>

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

				<header class="tsa-job-detail__header">
					<span class="tsa-badge tsa-badge--job"><?php esc_html_e( 'Job', 'tsa-theme' ); ?></span>
					<h1 class="tsa-job-detail__title"><?php the_title(); ?></h1>

					<div class="tsa-job-detail__meta">
						<?php
						$employer = get_post_meta( get_the_ID(), '_tsa_job_employer', true );
						$role = get_post_meta( get_the_ID(), '_tsa_job_role', true );
						$location = get_post_meta( get_the_ID(), '_tsa_job_location', true );
						$work_mode = get_post_meta( get_the_ID(), '_tsa_job_work_mode', true );
						$eligibility = get_post_meta( get_the_ID(), '_tsa_job_eligibility', true );
						$vacancies = get_post_meta( get_the_ID(), '_tsa_job_vacancies', true );
						$deadline = get_post_meta( get_the_ID(), '_tsa_job_deadline', true );
						$status = get_post_meta( get_the_ID(), '_tsa_job_status', true );
						$source_name = get_post_meta( get_the_ID(), '_tsa_job_source_name', true );
						$source_url = get_post_meta( get_the_ID(), '_tsa_job_source_url', true );
						$apply_url = get_post_meta( get_the_ID(), '_tsa_job_apply_url', true );
						$verified_at = get_post_meta( get_the_ID(), '_tsa_job_verified_at', true );
						?>

						<?php if ( $employer ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Employer', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $employer ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $role ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Role', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $role ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $location ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Location', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $location ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $work_mode ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Work Mode', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $work_mode ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $eligibility ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Eligibility', 'tsa-theme' ); ?></dt>
								<dd><?php echo wp_kses_post( $eligibility ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $vacancies ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Vacancies', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $vacancies ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $deadline ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Application Deadline', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $deadline ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $status ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Status', 'tsa-theme' ); ?></dt>
								<dd><span class="tsa-badge tsa-badge--status-<?php echo esc_attr( strtolower( $status ) ); ?>"><?php echo esc_html( $status ); ?></span></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $verified_at ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Last Verified', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $verified_at ); ?></dd>
							</dl>
						<?php endif; ?>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="tsa-job-detail__featured-image">
						<?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
					</div>
				<?php endif; ?>

				<div class="tsa-job-detail__content">

					<?php if ( has_excerpt() ) : ?>
						<div class="tsa-job-detail__excerpt">
							<?php the_excerpt(); ?>
						</div>
					<?php endif; ?>

					<?php the_content(); ?>

					<!-- Source Attribution -->
					<?php
					$source_data = array(
						'source_name' => $source_name,
						'source_url'  => $source_url,
					);
					get_template_part( 'template-parts/career-updates/source-attribution', null, array( 'source_data' => $source_data, 'label' => 'job' ) );
					?>

				</div>

				<!-- Apply/Contact CTA -->
				<footer class="tsa-job-detail__footer">
					<hr class="tsa-divider" />
					<div class="tsa-job-cta">
						<h2 class="tsa-job-cta__title"><?php esc_html_e( 'Apply for this Position', 'tsa-theme' ); ?></h2>
						<p class="tsa-job-cta__text"><?php esc_html_e( 'Click below to apply or get more information about this opportunity.', 'tsa-theme' ); ?></p>
						<div class="tsa-job-cta__actions">
							<?php if ( $apply_url ) : ?>
								<a href="<?php echo esc_url( $apply_url ); ?>" target="_blank" rel="noopener noreferrer" class="tsa-btn tsa-btn--primary">
									<?php esc_html_e( 'Apply Online', 'tsa-theme' ); ?>
								</a>
							<?php endif; ?>
							<?php if ( ! $apply_url ) : ?>
								<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="tsa-btn tsa-btn--primary">
									<?php esc_html_e( 'Contact Us for Details', 'tsa-theme' ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<!-- Share Actions -->
					<?php get_template_part( 'template-parts/career-updates/share-buttons' ); ?>
				</footer>

				<!-- Related Jobs -->
				<?php
				$related = new WP_Query( array(
					'post_type'      => 'tsa_job',
					'post_status'    => 'publish',
					'post__not_in'   => array( get_the_ID() ),
					'posts_per_page' => 3,
					'orderby'        => 'rand',
				) );

				if ( $related->have_posts() ) : ?>
					<section class="tsa-related-jobs" aria-labelledby="tsa-related-jobs-title">
						<h2 id="tsa-related-jobs-title" class="tsa-section-title"><?php esc_html_e( 'Related Jobs', 'tsa-theme' ); ?></h2>
						<div class="tsa-career-grid">
							<?php while ( $related->have_posts() ) : $related->the_post(); ?>
								<article class="tsa-career-card tsa-career-card--job" <?php post_class(); ?>>
									<div class="tsa-career-card__meta">
										<span class="tsa-badge tsa-badge--job"><?php esc_html_e( 'Job', 'tsa-theme' ); ?></span>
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

			</div>

		</article>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>