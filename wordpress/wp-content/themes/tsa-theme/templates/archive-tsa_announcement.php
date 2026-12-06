<?php
/**
 * Institute Announcements Archive Template — /career-updates/announcements/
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
				<li class="tsa-breadcrumbs__item">
					<a href="<?php echo esc_url( home_url( '/career-updates/' ) ); ?>"><?php esc_html_e( 'Career & Updates', 'tsa-theme' ); ?></a>
				</li>
				<li class="tsa-breadcrumbs__item" aria-current="page">
					<span><?php esc_html_e( 'Institute Announcements', 'tsa-theme' ); ?></span>
				</li>
			</ol>
		</nav>

		<header class="tsa-archive-header tsa-cu-archive__header">
			<h1 class="tsa-archive-title tsa-cu-archive__title"><?php esc_html_e( 'Institute Announcements', 'tsa-theme' ); ?></h1>
			<p class="tsa-archive-description tsa-cu-archive__description"><?php esc_html_e( 'Official announcements and notifications from the institute.', 'tsa-theme' ); ?></p>
		</header>

		<?php
		$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;

		$ann_query = new WP_Query( array(
			'post_type'      => 'tsa_announcement',
			'post_status'    => 'publish',
			'posts_per_page' => TSA_CU_POSTS_PER_PAGE,
			'paged'          => $paged,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => false,
		) );

		if ( $ann_query->have_posts() ) : ?>
			<div class="tsa-career-grid tsa-cu-archive__grid">
				<?php while ( $ann_query->have_posts() ) : $ann_query->the_post(); ?>
					<?php
					get_template_part(
						'template-parts/career-updates/item-card',
						null,
						array(
							'post' => $post,
							'type' => 'tsa_announcement',
						)
					);
					?>
				<?php endwhile; ?>
			</div>

			<?php
			// Pagination
			$pagination = paginate_links( array(
				'total'              => $ann_query->max_num_pages,
				'current'            => $paged,
				'format'             => '?paged=%#%',
				'prev_text'          => __( 'Previous', 'tsa-theme' ),
				'next_text'          => __( 'Next', 'tsa-theme' ),
				'type'               => 'list',
				'screen_reader_text' => __( 'Announcements navigation', 'tsa-theme' ),
			) );

			if ( $pagination ) :
				echo '<nav class="tsa-pagination" aria-label="' . esc_attr__( 'Announcements navigation', 'tsa-theme' ) . '">';
				echo $pagination;
				echo '</nav>';
			endif;
			?>

		<?php else : ?>
			<p class="tsa-cu-archive__empty"><?php esc_html_e( 'No institute announcements are currently available. Please check back later.', 'tsa-theme' ); ?></p>
		<?php endif;

		wp_reset_postdata(); ?>

	</div>

</main>

<?php get_footer(); ?>