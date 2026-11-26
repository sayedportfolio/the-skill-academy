<?php
/**
 * Register all custom post types for The Skill Academy.
 *
 * Post types registered here:
 *   - tsa_course       /courses/{slug}/
 *   - tsa_job          /career-updates/jobs/{slug}/
 *   - tsa_opportunity  /career-updates/opportunities/{slug}/
 *   - tsa_news         /career-updates/news/{slug}/
 *   - tsa_article      /career-updates/articles/{slug}/
 *   - tsa_announcement /career-updates/announcements/{slug}/
 *
 * @package TSA_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TSA_Post_Types {

	/**
	 * Hook into WordPress to register post types.
	 */
	public static function register() {
		add_action( 'init', array( __CLASS__, 'register_all' ) );
	}

	/**
	 * Register all custom post types.
	 */
	public static function register_all() {
		self::register_course();
		self::register_job();
		self::register_opportunity();
		self::register_news();
		self::register_article();
		self::register_announcement();
	}

	// -------------------------------------------------------------------------
	// Course
	// -------------------------------------------------------------------------

	private static function register_course() {
		$labels = array(
			'name'               => __( 'Courses', 'tsa-core' ),
			'singular_name'      => __( 'Course', 'tsa-core' ),
			'add_new_item'       => __( 'Add New Course', 'tsa-core' ),
			'edit_item'          => __( 'Edit Course', 'tsa-core' ),
			'view_item'          => __( 'View Course', 'tsa-core' ),
			'all_items'          => __( 'All Courses', 'tsa-core' ),
			'search_items'       => __( 'Search Courses', 'tsa-core' ),
			'not_found'          => __( 'No courses found.', 'tsa-core' ),
			'not_found_in_trash' => __( 'No courses found in Trash.', 'tsa-core' ),
		);

		register_post_type( 'tsa_course', array(
			'labels'       => $labels,
			'public'       => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
			'has_archive'  => 'courses',
			'rewrite'      => array( 'slug' => 'courses', 'with_front' => false ),
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'menu_position' => 5,
		) );
	}

	// -------------------------------------------------------------------------
	// Job
	// -------------------------------------------------------------------------

	private static function register_job() {
		$labels = array(
			'name'               => __( 'Latest Jobs', 'tsa-core' ),
			'singular_name'      => __( 'Job', 'tsa-core' ),
			'add_new_item'       => __( 'Add New Job', 'tsa-core' ),
			'edit_item'          => __( 'Edit Job', 'tsa-core' ),
			'view_item'          => __( 'View Job', 'tsa-core' ),
			'all_items'          => __( 'All Jobs', 'tsa-core' ),
			'not_found'          => __( 'No jobs found.', 'tsa-core' ),
			'not_found_in_trash' => __( 'No jobs found in Trash.', 'tsa-core' ),
		);

		register_post_type( 'tsa_job', array(
			'labels'       => $labels,
			'public'       => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'has_archive'  => 'career-updates/jobs',
			'rewrite'      => array( 'slug' => 'career-updates/jobs', 'with_front' => false ),
			'menu_icon'    => 'dashicons-businessman',
			'menu_position' => 6,
		) );
	}

	// -------------------------------------------------------------------------
	// Career Opportunity
	// -------------------------------------------------------------------------

	private static function register_opportunity() {
		$labels = array(
			'name'               => __( 'Career Opportunities', 'tsa-core' ),
			'singular_name'      => __( 'Career Opportunity', 'tsa-core' ),
			'add_new_item'       => __( 'Add New Opportunity', 'tsa-core' ),
			'edit_item'          => __( 'Edit Opportunity', 'tsa-core' ),
			'view_item'          => __( 'View Opportunity', 'tsa-core' ),
			'all_items'          => __( 'All Opportunities', 'tsa-core' ),
			'not_found'          => __( 'No opportunities found.', 'tsa-core' ),
			'not_found_in_trash' => __( 'No opportunities found in Trash.', 'tsa-core' ),
		);

		register_post_type( 'tsa_opportunity', array(
			'labels'       => $labels,
			'public'       => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'has_archive'  => 'career-updates/opportunities',
			'rewrite'      => array( 'slug' => 'career-updates/opportunities', 'with_front' => false ),
			'menu_icon'    => 'dashicons-awards',
			'menu_position' => 7,
		) );
	}

	// -------------------------------------------------------------------------
	// News & Update
	// -------------------------------------------------------------------------

	private static function register_news() {
		$labels = array(
			'name'               => __( 'News & Updates', 'tsa-core' ),
			'singular_name'      => __( 'News & Update', 'tsa-core' ),
			'add_new_item'       => __( 'Add New News Item', 'tsa-core' ),
			'edit_item'          => __( 'Edit News Item', 'tsa-core' ),
			'view_item'          => __( 'View News Item', 'tsa-core' ),
			'all_items'          => __( 'All News & Updates', 'tsa-core' ),
			'not_found'          => __( 'No news found.', 'tsa-core' ),
			'not_found_in_trash' => __( 'No news found in Trash.', 'tsa-core' ),
		);

		register_post_type( 'tsa_news', array(
			'labels'       => $labels,
			'public'       => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'has_archive'  => 'career-updates/news',
			'rewrite'      => array( 'slug' => 'career-updates/news', 'with_front' => false ),
			'menu_icon'    => 'dashicons-megaphone',
			'menu_position' => 8,
		) );
	}

	// -------------------------------------------------------------------------
	// Article & Guidance
	// -------------------------------------------------------------------------

	private static function register_article() {
		$labels = array(
			'name'               => __( 'Articles & Guidance', 'tsa-core' ),
			'singular_name'      => __( 'Article & Guidance', 'tsa-core' ),
			'add_new_item'       => __( 'Add New Article', 'tsa-core' ),
			'edit_item'          => __( 'Edit Article', 'tsa-core' ),
			'view_item'          => __( 'View Article', 'tsa-core' ),
			'all_items'          => __( 'All Articles', 'tsa-core' ),
			'not_found'          => __( 'No articles found.', 'tsa-core' ),
			'not_found_in_trash' => __( 'No articles found in Trash.', 'tsa-core' ),
		);

		register_post_type( 'tsa_article', array(
			'labels'       => $labels,
			'public'       => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'author' ),
			'has_archive'  => 'career-updates/articles',
			'rewrite'      => array( 'slug' => 'career-updates/articles', 'with_front' => false ),
			'menu_icon'    => 'dashicons-book-alt',
			'menu_position' => 9,
		) );
	}

	// -------------------------------------------------------------------------
	// Institute Announcement
	// -------------------------------------------------------------------------

	private static function register_announcement() {
		$labels = array(
			'name'               => __( 'Institute Announcements', 'tsa-core' ),
			'singular_name'      => __( 'Institute Announcement', 'tsa-core' ),
			'add_new_item'       => __( 'Add New Announcement', 'tsa-core' ),
			'edit_item'          => __( 'Edit Announcement', 'tsa-core' ),
			'view_item'          => __( 'View Announcement', 'tsa-core' ),
			'all_items'          => __( 'All Announcements', 'tsa-core' ),
			'not_found'          => __( 'No announcements found.', 'tsa-core' ),
			'not_found_in_trash' => __( 'No announcements found in Trash.', 'tsa-core' ),
		);

		register_post_type( 'tsa_announcement', array(
			'labels'       => $labels,
			'public'       => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
			'has_archive'  => 'career-updates/announcements',
			'rewrite'      => array( 'slug' => 'career-updates/announcements', 'with_front' => false ),
			'menu_icon'    => 'dashicons-bell',
			'menu_position' => 10,
		) );
	}
}

TSA_Post_Types::register();
