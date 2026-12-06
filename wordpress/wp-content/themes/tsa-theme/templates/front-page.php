<?php
/**
 * Front page template — Home page
 *
 * @package TSA_Theme
 */

get_header(); ?>

<main id="main-content" class="tsa-main">

	<!-- Hero Section -->
	<?php
	$hero_badge                  = trim( (string) get_theme_mod( 'tsa_hero_badge', get_bloginfo( 'description' ) ) );
	$hero_title                  = trim( (string) get_theme_mod( 'tsa_hero_title', '' ) );
	$hero_title_highlight        = trim( (string) get_theme_mod( 'tsa_hero_title_highlight', '' ) );
	$hero_subtitle               = trim( (string) get_theme_mod( 'tsa_hero_subtitle', '' ) );
	$hero_description            = trim( (string) get_theme_mod( 'tsa_hero_description', '' ) );
	$hero_image_id               = absint( get_theme_mod( 'tsa_hero_image', 0 ) );
	$hero_image_id               = $hero_image_id && wp_attachment_is_image( $hero_image_id ) ? $hero_image_id : 0;
	$hero_background_image_id    = absint( get_theme_mod( 'tsa_hero_background_image', 0 ) );
	$hero_background_image_id    = $hero_background_image_id && wp_attachment_is_image( $hero_background_image_id ) ? $hero_background_image_id : 0;
	$hero_layout                 = sanitize_key( (string) get_theme_mod( 'tsa_hero_layout', 'right' ) );
	$hero_layout_classes         = array(
		'right'      => '',
		'left'       => 'tsa-hero--image-left',
		'background' => $hero_image_id && ! $hero_background_image_id ? 'tsa-hero--image-background' : '',
	);
	$hero_layout_class           = isset( $hero_layout_classes[ $hero_layout ] ) ? $hero_layout_classes[ $hero_layout ] : '';
	$hero_uses_background        = 'background' === $hero_layout && $hero_image_id && ! $hero_background_image_id;
	$hero_background_class       = $hero_background_image_id && ! $hero_uses_background ? 'tsa-hero--has-background-image' : '';
	$hero_image_markup           = $hero_image_id ? wp_get_attachment_image(
		$hero_image_id,
		'large',
		false,
		array( 'class' => 'tsa-hero__image' )
	) : '';
	$hero_background_image_markup = $hero_background_image_id ? wp_get_attachment_image(
		$hero_background_image_id,
		'full',
		false,
		array(
			'class'       => 'tsa-hero__background-photo',
			'alt'         => '',
			'aria-hidden' => 'true',
		)
	) : '';
	$hero_primary_button_label   = trim( (string) get_theme_mod( 'tsa_hero_primary_button_label', __( 'Explore Courses', 'tsa-theme' ) ) );
	$hero_primary_button_url     = trim( (string) get_theme_mod( 'tsa_hero_primary_button_url', home_url( '/courses/' ) ) );
	$hero_secondary_button_label = trim( (string) get_theme_mod( 'tsa_hero_secondary_button_label', __( 'Enquire Now', 'tsa-theme' ) ) );
	$hero_secondary_button_url  = trim( (string) get_theme_mod( 'tsa_hero_secondary_button_url', home_url( '/contact/' ) ) );
	$hero_card_title             = trim( (string) get_theme_mod( 'tsa_hero_card_title', '' ) );
	$hero_card_text              = trim( (string) get_theme_mod( 'tsa_hero_card_text', '' ) );
	$hero_proof_points           = array_filter(
		array(
			trim( (string) get_theme_mod( 'tsa_hero_proof_one', '' ) ),
			trim( (string) get_theme_mod( 'tsa_hero_proof_two', '' ) ),
		),
		'strlen'
	);

	if ( ! $hero_title ) {
		$site_name = trim( (string) get_bloginfo( 'name' ) );
		$title_parts = preg_split( '/\s+/', $site_name, 2 );

		if ( ! $hero_title_highlight && isset( $title_parts[1] ) ) {
			$hero_title           = $title_parts[0];
			$hero_title_highlight = $title_parts[1];
		} else {
			$hero_title = $site_name;
		}
	}
	?>
	<section class="tsa-hero <?php echo esc_attr( trim( $hero_layout_class . ' ' . $hero_background_class ) ); ?>" aria-labelledby="tsa-hero-title">
		<?php if ( $hero_background_image_markup && ! $hero_uses_background ) : ?>
			<div class="tsa-hero__background" aria-hidden="true">
				<?php echo $hero_background_image_markup; ?>
			</div>
			<div class="tsa-hero__background-shade" aria-hidden="true"></div>
			<div class="tsa-hero__mesh-mask" aria-hidden="true"></div>
		<?php endif; ?>
		<?php if ( $hero_uses_background ) : ?>
			<div class="tsa-hero__art tsa-hero__art--has-image tsa-hero__art--background">
				<?php echo $hero_image_markup; ?>
			</div>
		<?php endif; ?>
		<div class="tsa-container tsa-hero__inner">
			<div class="tsa-hero__content">
				<?php if ( $hero_badge ) : ?>
					<p class="tsa-hero__eyebrow">
						<span class="tsa-hero__eyebrow-mark" aria-hidden="true"></span>
						<?php echo esc_html( $hero_badge ); ?>
					</p>
				<?php endif; ?>
				<h1 id="tsa-hero-title" class="tsa-hero__title">
					<span class="tsa-hero__title-main"><?php echo esc_html( $hero_title ); ?></span>
					<?php if ( $hero_title_highlight ) : ?>
						<span class="tsa-hero__title-highlight"><?php echo esc_html( $hero_title_highlight ); ?></span>
					<?php endif; ?>
				</h1>
				<?php if ( $hero_subtitle ) : ?>
					<p class="tsa-hero__subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
				<?php endif; ?>
				<?php if ( $hero_description ) : ?>
					<p class="tsa-hero__description"><?php echo esc_html( $hero_description ); ?></p>
				<?php endif; ?>
				<?php if ( ( $hero_primary_button_label && $hero_primary_button_url ) || ( $hero_secondary_button_label && $hero_secondary_button_url ) ) : ?>
					<div class="tsa-hero__actions">
						<?php if ( $hero_primary_button_label && $hero_primary_button_url ) : ?>
							<a href="<?php echo esc_url( $hero_primary_button_url ); ?>" class="tsa-btn tsa-btn--primary">
								<?php echo esc_html( $hero_primary_button_label ); ?>
							</a>
						<?php endif; ?>
						<?php if ( $hero_secondary_button_label && $hero_secondary_button_url ) : ?>
							<a href="<?php echo esc_url( $hero_secondary_button_url ); ?>" class="tsa-btn tsa-btn--secondary">
								<?php echo esc_html( $hero_secondary_button_label ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $hero_proof_points ) : ?>
					<ul class="tsa-hero__proof-points">
						<?php foreach ( $hero_proof_points as $proof_point ) : ?>
							<li>
								<svg aria-hidden="true" focusable="false" viewBox="0 0 20 20">
									<circle cx="10" cy="10" r="9" />
									<path d="m6 10 2.5 2.5L14 7" />
								</svg>
								<span><?php echo esc_html( $proof_point ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<?php if ( ! $hero_uses_background ) : ?>
				<div class="tsa-hero__art <?php echo $hero_image_id ? 'tsa-hero__art--has-image' : ''; ?>" <?php echo $hero_image_id ? '' : 'aria-hidden="true"'; ?>>
					<?php if ( $hero_image_id ) : ?>
						<span class="tsa-hero__shape tsa-hero__shape--dot" aria-hidden="true"></span>
						<?php echo $hero_image_markup; ?>
						<div class="tsa-hero__floating-card <?php echo ( $hero_card_title || $hero_card_text ) ? '' : 'tsa-hero__floating-card--decorative'; ?>" <?php echo ( $hero_card_title || $hero_card_text ) ? '' : 'aria-hidden="true"'; ?>>
							<span class="tsa-hero__floating-card-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" focusable="false">
									<path d="M4 5.5c2.8-.9 5.5-.5 8 1.2v12c-2.5-1.7-5.2-2.1-8-1.2zM20 5.5c-2.8-.9-5.5-.5-8 1.2v12c2.5-1.7 5.2-2.1 8-1.2z" />
								</svg>
							</span>
							<span class="tsa-hero__floating-card-copy">
								<?php if ( $hero_card_title ) : ?>
									<strong><?php echo esc_html( $hero_card_title ); ?></strong>
								<?php elseif ( ! $hero_card_text ) : ?>
									<span class="tsa-hero__floating-card-line tsa-hero__floating-card-line--primary"></span>
								<?php endif; ?>
								<?php if ( $hero_card_text ) : ?>
									<small><?php echo esc_html( $hero_card_text ); ?></small>
								<?php elseif ( ! $hero_card_title ) : ?>
									<span class="tsa-hero__floating-card-line tsa-hero__floating-card-line--secondary"></span>
								<?php endif; ?>
							</span>
						</div>
					<?php else : ?>
						<span class="tsa-hero__shape tsa-hero__shape--dot"></span>
						<div class="tsa-hero__art-card">
							<div class="tsa-hero__art-card-head">
								<span class="tsa-hero__art-card-mark"></span>
								<span class="tsa-hero__art-line tsa-hero__art-line--long"></span>
							</div>
							<span class="tsa-hero__art-line tsa-hero__art-line--short"></span>
							<div class="tsa-hero__art-tiles">
								<span></span>
								<span></span>
								<span></span>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Institute Introduction -->
	<?php get_template_part( 'template-parts/sections/institute-intro' ); ?>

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
						<?php else : ?>
							<div class="tsa-course-card__art" aria-hidden="true">
								<span></span>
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

	<!-- Skills and Learning Value -->
	<?php $learning_value_content = trim( (string) get_theme_mod( 'tsa_why_choose_content', '' ) ); ?>
	<?php if ( $learning_value_content ) : ?>
	<section class="tsa-why-choose" aria-labelledby="tsa-learning-value-title">
		<div class="tsa-container">
			<h2 id="tsa-learning-value-title" class="tsa-section-title">
				<?php esc_html_e( 'Skills and learning value', 'tsa-theme' ); ?>
			</h2>
			<div class="tsa-why-choose__content">
				<?php echo wpautop( esc_html( $learning_value_content ) ); ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- Career & Updates Preview -->
	<?php
	$career_query = new WP_Query( array(
		'post_type'      => array( 'tsa_job', 'tsa_opportunity', 'tsa_news', 'tsa_article' ),
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );
	$career_posts = array_filter( $career_query->posts, 'tsa_cu_is_homepage_preview_eligible' );
	$career_posts = array_slice( array_values( $career_posts ), 0, 4 );

	if ( $career_posts ) : ?>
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
				<?php foreach ( $career_posts as $career_post ) : ?>
					<?php
					$GLOBALS['post'] = $career_post;
					setup_postdata( $career_post );
					?>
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
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	endif;
	wp_reset_postdata();
	?>

	<!-- Current Institute Announcements -->
	<?php
	$today = current_time( 'Y-m-d' );
	$announcement_query = new WP_Query(
		array(
			'post_type'      => 'tsa_announcement',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => '_tsa_announcement_display_until',
					'value'   => $today,
					'compare' => '>=',
					'type'    => 'DATE',
				),
				array(
					'key'     => '_tsa_announcement_end_at',
					'value'   => $today,
					'compare' => '>=',
					'type'    => 'DATE',
				),
				array(
					'key'     => '_tsa_announcement_start_at',
					'value'   => $today,
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
		)
	);

	if ( $announcement_query->have_posts() ) :
		?>
	<section class="tsa-career-preview tsa-announcements-preview" aria-labelledby="tsa-announcements-title">
		<div class="tsa-container">
			<div class="tsa-section-header">
				<h2 id="tsa-announcements-title" class="tsa-section-title">
					<?php esc_html_e( 'Institute Announcements', 'tsa-theme' ); ?>
				</h2>
				<a href="<?php echo esc_url( home_url( '/career-updates/announcements/' ) ); ?>" class="tsa-link tsa-link--arrow">
					<?php esc_html_e( 'View all', 'tsa-theme' ); ?>
				</a>
			</div>

			<div class="tsa-career-grid">
				<?php while ( $announcement_query->have_posts() ) : $announcement_query->the_post(); ?>
					<article class="tsa-career-card" <?php post_class(); ?>>
						<div class="tsa-career-card__meta">
							<span class="tsa-badge tsa-badge--announcement">
								<?php esc_html_e( 'Institute announcement', 'tsa-theme' ); ?>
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

</main>

<?php get_footer(); ?>