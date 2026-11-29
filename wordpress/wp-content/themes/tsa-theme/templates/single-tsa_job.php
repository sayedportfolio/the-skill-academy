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
						$company = get_post_meta( get_the_ID(), '_tsa_job_company', true );
						$location = get_post_meta( get_the_ID(), '_tsa_job_location', true );
						$employment_type = get_post_meta( get_the_ID(), '_tsa_job_employment_type', true );
						$experience = get_post_meta( get_the_ID(), '_tsa_job_experience', true );
						$salary = get_post_meta( get_the_ID(), '_tsa_job_salary', true );
						$deadline = get_post_meta( get_the_ID(), '_tsa_job_deadline', true );
						$status = get_post_meta( get_the_ID(), '_tsa_job_status', true );
						$source_type = get_post_meta( get_the_ID(), '_tsa_job_source_type', true );
						$source_name = get_post_meta( get_the_ID(), '_tsa_job_source_name', true );
						$source_url = get_post_meta( get_the_ID(), '_tsa_job_source_url', true );
						$verified_at = get_post_meta( get_the_ID(), '_tsa_job_verified_at', true );
						$verified_by = get_post_meta( get_the_ID(), '_tsa_job_verified_by', true );
						?>

						<?php if ( $company ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Company', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $company ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $location ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Location', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $location ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $employment_type ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Employment Type', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $employment_type ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $experience ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Experience', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $experience ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $salary ) : ?>
							<dl class="tsa-job-meta">
								<dt><?php esc_html_e( 'Salary', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $salary ); ?></dd>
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

					<!-- Source & Verification -->
					<?php if ( $source_type || $source_name || $source_url || $verified_at || $verified_by ) : ?>
						<section class="tsa-job-detail__source" aria-labelledby="tsa-job-source-title">
							<h2 id="tsa-job-source-title" class="tsa-section-title">
								<?php esc_html_e( 'Source & Verification', 'tsa-theme' ); ?>
							</h2>
							<dl class="tsa-job-source">
								<?php if ( $source_type ) : ?>
									<dt><?php esc_html_e( 'Source Type', 'tsa-theme' ); ?></dt>
									<dd><?php echo esc_html( $source_type ); ?></dd>
								<?php endif; ?>
								<?php if ( $source_name ) : ?>
									<dt><?php esc_html_e( 'Source Name', 'tsa-theme' ); ?></dt>
									<dd><?php echo esc_html( $source_name ); ?></dd>
								<?php endif; ?>
								<?php if ( $source_url ) : ?>
									<dt><?php esc_html_e( 'Source URL', 'tsa-theme' ); ?></dt>
									<dd><a href="<?php echo esc_url( $source_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $source_url ); ?></a></dd>
								<?php endif; ?>
								<?php if ( $verified_at ) : ?>
									<dt><?php esc_html_e( 'Verified On', 'tsa-theme' ); ?></dt>
									<dd><?php echo esc_html( $verified_at ); ?></dd>
								<?php endif; ?>
								<?php if ( $verified_by ) : ?>
									<dt><?php esc_html_e( 'Verified By', 'tsa-theme' ); ?></dt>
									<dd><?php echo esc_html( $verified_by ); ?></dd>
								<?php endif; ?>
							</dl>
						</section>
					<?php endif; ?>

				</div>

				<!-- Apply/Contact CTA -->
				<footer class="tsa-job-detail__footer">
					<hr class="tsa-divider" />
					<div class="tsa-job-cta">
						<?php
						$apply_url = get_post_meta( get_the_ID(), '_tsa_job_apply_url', true );
						$apply_email = get_post_meta( get_the_ID(), '_tsa_job_apply_email', true );
						?>
						<h2 class="tsa-job-cta__title"><?php esc_html_e( 'Apply for this Position', 'tsa-theme' ); ?></h2>
						<p class="tsa-job-cta__text"><?php esc_html_e( 'Click below to apply or get more information about this opportunity.', 'tsa-theme' ); ?></p>
						<div class="tsa-job-cta__actions">
							<?php if ( $apply_url ) : ?>
								<a href="<?php echo esc_url( $apply_url ); ?>" target="_blank" rel="noopener noreferrer" class="tsa-btn tsa-btn--primary">
									<?php esc_html_e( 'Apply Online', 'tsa-theme' ); ?>
								</a>
							<?php endif; ?>
							<?php if ( $apply_email ) : ?>
								<a href="mailto:<?php echo esc_attr( $apply_email ); ?>" class="tsa-btn tsa-btn--secondary">
									<?php esc_html_e( 'Email Application', 'tsa-theme' ); ?>
								</a>
							<?php endif; ?>
							<?php if ( ! $apply_url && ! $apply_email ) : ?>
								<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="tsa-btn tsa-btn--primary">
									<?php esc_html_e( 'Contact Us for Details', 'tsa-theme' ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<!-- Share Actions -->
					<div class="tsa-share" aria-label="<?php esc_attr_e( 'Share this job', 'tsa-theme' ); ?>">
						<span class="tsa-share__label"><?php esc_html_e( 'Share:', 'tsa-theme' ); ?></span>
						<div class="tsa-share__actions">
							<a href="https://api.whatsapp.com/send?text=<?php echo esc_url( get_the_title() . ' ' . get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="tsa-share__btn tsa-share__btn--whatsapp" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'tsa-theme' ); ?>">
								<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.466-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.454.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.085 2.875 1.253 3.174.149.298.198.422.296.641.098.223.148.645.049.791-.098.149-.248.198-.47.248-.443.075-.766.173-1.163.197-.222.024-.871.173-1.762.322-.69.124-1.206.024-1.481-.074-.274-.098-.523-.198-.644-.397l-.741-.742c-.422-.422-1.015-1.04-1.364-1.612-.322-.52-.397-1.015-.397-1.139 0-.148.272-.223.47-.223.148 0 .247.123.222.223-.074.222-.198.618-.322 1.162-.248 1.085-1.58 3.399-1.604 3.523-.049.322-.174.445-.224.544-.148.297-.445.84-.816 1.162-.791.69-1.762 1.414-2.367 1.834-.605.422-.976.544-1.224.52-.247-.024-.494-.224-.742-.446-.297-.198-.643-.397-.965-.52-.322-.123-.669-.173-.992-.149-.347.024-.767.222-1.266.57-.446.322-.69.643-.79.84-.098.198-.197.397-.222.52-.024.099-.024.198 0 .296.024.123.198.397.544.643 2.273 1.643 4.13 3.774 4.525 4.044.272.198.618.248.865.149.297-.149.94-.915 1.582-1.943.52-.816 1.015-1.84 1.113-2.217.148-.223.346-.544.247-.766-.098-.297-.544-.717-.94-.791-.397-.074-.892.025-1.24.248-.371.173-.69.397-.892.546-.173.149-.247.223-.346.323-.198.099-.445.173-.69.098-.223-.049-.618-.272-.94-.544z"></path></svg>
							</a>
							<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="tsa-share__btn tsa-share__btn--facebook" aria-label="<?php esc_attr_e( 'Share on Facebook', 'tsa-theme' ); ?>">
								<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
							</a>
							<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_url( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="tsa-share__btn tsa-share__btn--linkedin" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'tsa-theme' ); ?>">
								<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg>
							</a>
							<button type="button" class="tsa-share__btn tsa-share__btn--copy" aria-label="<?php esc_attr_e( 'Copy link', 'tsa-theme' ); ?>" data-url="<?php echo esc_url( get_permalink() ); ?>">
								<svg class="tsa-icon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
							</button>
						</div>
					</div>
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