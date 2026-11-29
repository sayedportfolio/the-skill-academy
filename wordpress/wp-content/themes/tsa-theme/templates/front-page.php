<?php
/**
 * Front page template — Home page
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">

	<!-- Hero Section -->
	<section class="tsa-hero" aria-labelledby="tsa-hero-title">
		<div class="tsa-container">
			<h1 id="tsa-hero-title" class="tsa-hero__title">
				<?php echo esc_html( get_theme_mod( 'tsa_hero_title', 'Learn a Skill. Build Your Future.' ) ); ?>
			</h1>
			<p class="tsa-hero__subtitle">
				<?php echo esc_html( get_theme_mod( 'tsa_hero_subtitle', 'The Skill Academy offers industry-relevant courses to help you become job-ready. Explore our programmes and start your journey today.' ) ); ?>
			</p>
			<div class="tsa-hero__actions">
				<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="tsa-btn tsa-btn--primary">
					<?php esc_html_e( 'Explore Courses', 'tsa-theme' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="tsa-btn tsa-btn--secondary">
					<?php esc_html_e( 'Enquire Now', 'tsa-theme' ); ?>
				</a>
			</div>
		</div>
	</section>

	<!-- Institute Introduction -->
	<?php if ( get_theme_mod( 'tsa_intro_content' ) ) : ?>
	<section class="tsa-intro" aria-labelledby="tsa-intro-title">
		<div class="tsa-container">
			<h2 id="tsa-intro-title" class="tsa-section-title">
				<?php esc_html_e( 'About The Skill Academy', 'tsa-theme' ); ?>
			</h2>
			<div class="tsa-intro__content">
				<?php echo wp_kses_post( get_theme_mod( 'tsa_intro_content' ) ); ?>
			</div>
			<p class="tsa-intro__link">
				<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="tsa-link tsa-link--arrow">
					<?php esc_html_e( 'Read more about us', 'tsa-theme' ); ?>
				</a>
			</p>
		</div>
	</section>
	<?php endif; ?>

	<!-- Course Highlights -->
	<?php
	$featured_courses = new WP_Query( array(
		'post_type'      => 'tsa_course',
		'post_status'    => 'publish',
		'posts_per_page' => 6,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	) );

	if ( $featured_courses->have_posts() ) : ?>
	<section class="tsa-courses-highlights" aria-labelledby="tsa-courses-title">
		<div class="tsa-container">
			<div class="tsa-section-header">
				<h2 id="tsa-courses-title" class="tsa-section-title">
					<?php esc_html_e( 'Our Courses', 'tsa-theme' ); ?>
				</h2>
				<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="tsa-link tsa-link--arrow">
					<?php esc_html_e( 'View all courses', 'tsa-theme' ); ?>
				</a>
			</div>

			<div class="tsa-courses-grid">
				<?php while ( $featured_courses->have_posts() ) : $featured_courses->the_post(); ?>
					<article class="tsa-course-card" <?php post_class(); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="tsa-course-card__image">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'medium', array( 'alt' => '' ) ); ?>
								</a>
							</div>
						<?php endif; ?>
						<div class="tsa-course-card__content">
							<h3 class="tsa-course-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<?php if ( has_excerpt() ) : ?>
								<p class="tsa-course-card__excerpt"><?php echo tsa_get_excerpt( 140 ); ?></p>
							<?php endif; ?>
							<a href="<?php the_permalink(); ?>" class="tsa-btn tsa-btn--secondary tsa-course-card__link">
								<?php esc_html_e( 'View Details', 'tsa-theme' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php
	endif;
	wp_reset_postdata();
	?>

	<!-- Career & Updates Preview -->
	<?php
	$career_query = new WP_Query( array(
		'post_type'      => array( 'tsa_job', 'tsa_opportunity', 'tsa_news', 'tsa_article', 'tsa_announcement' ),
		'post_status'    => 'publish',
		'posts_per_page' => 4,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );

	if ( $career_query->have_posts() ) : ?>
	<section class="tsa-career-preview" aria-labelledby="tsa-career-title">
		<div class="tsa-container">
			<div class="tsa-section-header">
				<h2 id="tsa-career-title" class="tsa-section-title">
					<?php esc_html_e( 'Career & Updates', 'tsa-theme' ); ?>
				</h2>
				<a href="<?php echo esc_url( home_url( '/career-updates/' ) ); ?>" class="tsa-link tsa-link--arrow">
					<?php esc_html_e( 'View all', 'tsa-theme' ); ?>
				</a>
			</div>

			<div class="tsa-career-grid">
				<?php while ( $career_query->have_posts() ) : $career_query->the_post(); ?>
					<article class="tsa-career-card" <?php post_class(); ?>>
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
		</div>
	</section>
	<?php
	endif;
	wp_reset_postdata();
	?>

	<!-- Why Choose Us -->
	<?php if ( get_theme_mod( 'tsa_why_choose_content' ) ) : ?>
	<section class="tsa-why-choose" aria-labelledby="tsa-why-choose-title">
		<div class="tsa-container">
			<h2 id="tsa-why-choose-title" class="tsa-section-title">
				<?php esc_html_e( 'Why Choose The Skill Academy', 'tsa-theme' ); ?>
			</h2>
			<div class="tsa-why-choose__content">
				<?php echo wp_kses_post( get_theme_mod( 'tsa_why_choose_content' ) ); ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- Enquiry CTA -->
	<section class="tsa-enquiry-cta" aria-labelledby="tsa-enquiry-title">
		<div class="tsa-container">
			<h2 id="tsa-enquiry-title" class="tsa-section-title">
				<?php esc_html_e( 'Ready to Start Your Journey?', 'tsa-theme' ); ?>
			</h2>
			<p class="tsa-enquiry-cta__text">
				<?php esc_html_e( 'Have questions about our courses or admission process? We\'re here to help.', 'tsa-theme' ); ?>
			</p>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="tsa-btn tsa-btn--primary">
				<?php esc_html_e( 'Contact Us', 'tsa-theme' ); ?>
			</a>
		</div>
	</section>

	<!-- Contact Preview -->
	<?php if ( get_theme_mod( 'tsa_contact_preview_content' ) ) : ?>
	<section class="tsa-contact-preview" aria-labelledby="tsa-contact-preview-title">
		<div class="tsa-container">
			<h2 id="tsa-contact-preview-title" class="tsa-section-title">
				<?php esc_html_e( 'Get in Touch', 'tsa-theme' ); ?>
			</h2>
			<div class="tsa-contact-preview__content">
				<?php echo wp_kses_post( get_theme_mod( 'tsa_contact_preview_content' ) ); ?>
			</div>
			<p class="tsa-contact-preview__link">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="tsa-link tsa-link--arrow">
					<?php esc_html_e( 'View full contact details', 'tsa-theme' ); ?>
				</a>
			</p>
		</div>
	</section>
	<?php endif; ?>

</main>

<?php get_footer(); ?>