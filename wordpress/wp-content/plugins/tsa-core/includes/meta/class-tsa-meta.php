<?php
/**
 * Register and handle custom metadata for all TSA post types.
 *
 * @package TSA_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TSA_Meta {

	public static function register() {
		add_action( 'init', array( __CLASS__, 'register_meta_fields' ) );
	}

	public static function register_meta_fields() {
		// Shared SEO meta — all public post types
		$public_types = array( 'tsa_course', 'tsa_job', 'tsa_opportunity', 'tsa_news', 'tsa_article', 'tsa_announcement' );

		foreach ( $public_types as $post_type ) {
			register_post_meta( $post_type, '_tsa_seo_title', array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
			) );

			register_post_meta( $post_type, '_tsa_seo_description', array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => 'sanitize_textarea_field',
				'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
			) );
		}

		// Course-specific meta
		$course_meta = array(
			'_tsa_course_audience'      => 'string',
			'_tsa_course_eligibility'   => 'string',
			'_tsa_course_prerequisites' => 'string',
			'_tsa_course_duration'      => 'string',
			'_tsa_course_schedule'      => 'string',
			'_tsa_course_delivery_mode' => 'string',
			'_tsa_course_location'      => 'string',
			'_tsa_course_certificate'   => 'string',
			'_tsa_course_modules'       => 'string',
		);
		self::register_meta_group( 'tsa_course', $course_meta );

		// Job-specific meta
		$job_meta = array(
			'_tsa_job_employer'       => 'string',
			'_tsa_job_role'           => 'string',
			'_tsa_job_location'       => 'string',
			'_tsa_job_work_mode'      => 'string',
			'_tsa_job_eligibility'    => 'string',
			'_tsa_job_vacancies'      => 'string',
			'_tsa_job_original_date'  => 'string',
			'_tsa_job_deadline'       => 'string',
			'_tsa_job_verified_at'    => 'string',
			'_tsa_job_source_name'    => 'string',
			'_tsa_job_source_url'     => 'string',
			'_tsa_job_apply_url'      => 'string',
			'_tsa_job_status'         => 'string',
		);
		self::register_meta_group( 'tsa_job', $job_meta );

		// Opportunity-specific meta
		$opportunity_meta = array(
			'_tsa_opportunity_provider'       => 'string',
			'_tsa_opportunity_location'       => 'string',
			'_tsa_opportunity_work_mode'      => 'string',
			'_tsa_opportunity_eligibility'    => 'string',
			'_tsa_opportunity_compensation'   => 'string',
			'_tsa_opportunity_original_date'  => 'string',
			'_tsa_opportunity_deadline'       => 'string',
			'_tsa_opportunity_verified_at'    => 'string',
			'_tsa_opportunity_source_name'    => 'string',
			'_tsa_opportunity_source_url'     => 'string',
			'_tsa_opportunity_action_url'     => 'string',
			'_tsa_opportunity_status'         => 'string',
		);
		self::register_meta_group( 'tsa_opportunity', $opportunity_meta );

		// News-specific meta
		$news_meta = array(
			'_tsa_news_source_name'    => 'string',
			'_tsa_news_source_url'     => 'string',
			'_tsa_news_original_date'  => 'string',
			'_tsa_news_verified_at'    => 'string',
		);
		self::register_meta_group( 'tsa_news', $news_meta );

		// Article-specific meta
		$article_meta = array(
			'_tsa_article_byline'   => 'string',
			'_tsa_article_sources'  => 'string',
		);
		self::register_meta_group( 'tsa_article', $article_meta );

		// Announcement-specific meta
		$announcement_meta = array(
			'_tsa_announcement_course_id'      => 'integer',
			'_tsa_announcement_start_at'       => 'string',
			'_tsa_announcement_end_at'         => 'string',
			'_tsa_announcement_display_until'  => 'string',
			'_tsa_announcement_contact'        => 'string',
		);
		self::register_meta_group( 'tsa_announcement', $announcement_meta );
	}

	/**
	 * Register a group of meta keys for a post type.
	 */
	private static function register_meta_group( $post_type, $meta_keys ) {
		foreach ( $meta_keys as $key => $type ) {
			$sanitize = ( $type === 'integer' ) ? 'absint' : 'sanitize_text_field';

			register_post_meta( $post_type, $key, array(
				'type'              => $type,
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => $sanitize,
				'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
			) );
		}
	}
}

TSA_Meta::register();
