<?php
/**
 * Single News Template — /news/{slug}/
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">

	<?php while ( have_posts() ) : the_post(); ?>

		<article <?php post_class( 'tsa-news-detail' ); ?>>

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

				<header class="tsa-news-detail__header">
					<span class="tsa-badge tsa-badge--news"><?php esc_html_e( 'News', 'tsa-theme' ); ?></span>
					<h1 class="tsa-news-detail__title"><?php the_title(); ?></h1>

					<div class="tsa-news-detail__meta">
						<?php
						$source_name = get_post_meta( get_the_ID(), '_tsa_news_source_name', true );
						$source_url = get_post_meta( get_the_ID(), '_tsa_news_source_url', true );
						$original_date = get_post_meta( get_the_ID(), '_tsa_news_original_date', true );
						$verified_at = get_post_meta( get_the_ID(), '_tsa_news_verified_at', true );
						$topic = get_the_terms( get_the_ID(), 'tsa_news_topic' );
						?>

						<?php if ( $original_date ) : ?>
							<dl class="tsa-news-meta">
								<dt><?php esc_html_e( 'Source Date', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $original_date ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $verified_at ) : ?>
							<dl class="tsa-news-meta">
								<dt><?php esc_html_e( 'Last Verified', 'tsa-theme' ); ?></dt>
								<dd><?php echo esc_html( $verified_at ); ?></dd>
							</dl>
						<?php endif; ?>

						<?php if ( $topic && ! is_wp_error( $topic ) ) : ?>
							<dl class="tsa-news-meta">
								<dt><?php esc_html_e( 'Topic', 'tsa-theme' ); ?></dt>
								<dd>
									<?php
									$topic_names = array_map( function( $t ) { return $t->name; }, $topic );
									echo esc_html( implode( ', ', $topic_names ) );
									?>
								</dd>
							</dl>
						<?php endif; ?>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="tsa-news-detail__featured-image">
						<?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
					</div>
				<?php endif; ?>

				<div class="tsa-news-detail__content">

					<?php if ( has_excerpt() ) : ?>
						<div class="tsa-news-detail__excerpt">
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
					get_template_part( 'template-parts/career-updates/source-attribution', null, array( 'source_data' => $source_data, 'label' => 'news' ) );
					?>

				</div>

				<footer class="tsa-news-detail__footer">
					<hr class="tsa-divider" />

					<!-- Share Actions -->
					<?php get_template_part( 'template-parts/career-updates/share-buttons' ); ?>

					<!-- Related News -->
					<?php
					$related = new WP_Query( array(
						'post_type'      => 'tsa_news',
						'post_status'    => 'publish',
						'post__not_in'   => array( get_the_ID() ),
						'posts_per_page' => 3,
						'orderby'        => 'rand',
					) );

					if ( $related->have_posts() ) : ?>
						<section class="tsa-related-news" aria-labelledby="tsa-related-news-title">
							<h2 id="tsa-related-news-title" class="tsa-section-title"><?php esc_html_e( 'Related News', 'tsa-theme' ); ?></h2>
							<div class="tsa-career-grid">
								<?php while ( $related->have_posts() ) : $related->the_post(); ?>
									<article class="tsa-career-card tsa-career-card--news" <?php post_class(); ?>>
										<div class="tsa-career-card__meta">
											<span class="tsa-badge tsa-badge--news"><?php esc_html_e( 'News', 'tsa-theme' ); ?></span>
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