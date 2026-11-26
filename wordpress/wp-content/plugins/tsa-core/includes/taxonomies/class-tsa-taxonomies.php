<?php
/**
 * Register taxonomies for The Skill Academy custom post types.
 *
 * @package TSA_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TSA_Taxonomies {

	public static function register() {
		add_action( 'init', array( __CLASS__, 'register_all' ) );
	}

	public static function register_all() {
		self::register_course_category();
		self::register_opportunity_type();
		self::register_news_topic();
		self::register_article_topic();
		self::register_announcement_type();
	}

	// -------------------------------------------------------------------------
	// Course Category
	// -------------------------------------------------------------------------

	private static function register_course_category() {
		register_taxonomy( 'tsa_course_category', 'tsa_course', array(
			'labels'       => array(
				'name'          => __( 'Course Categories', 'tsa-core' ),
				'singular_name' => __( 'Course Category', 'tsa-core' ),
				'edit_item'     => __( 'Edit Course Category', 'tsa-core' ),
				'add_new_item'  => __( 'Add New Course Category', 'tsa-core' ),
			),
			'hierarchical' => true,
			'public'       => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'courses/category' ),
		) );
	}

	// -------------------------------------------------------------------------
	// Opportunity Type
	// -------------------------------------------------------------------------

	private static function register_opportunity_type() {
		register_taxonomy( 'tsa_opportunity_type', 'tsa_opportunity', array(
			'labels'       => array(
				'name'          => __( 'Opportunity Types', 'tsa-core' ),
				'singular_name' => __( 'Opportunity Type', 'tsa-core' ),
				'edit_item'     => __( 'Edit Opportunity Type', 'tsa-core' ),
				'add_new_item'  => __( 'Add New Opportunity Type', 'tsa-core' ),
			),
			'hierarchical' => true,
			'public'       => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'career-updates/opportunities/type' ),
		) );
	}

	// -------------------------------------------------------------------------
	// News Topic
	// -------------------------------------------------------------------------

	private static function register_news_topic() {
		register_taxonomy( 'tsa_news_topic', 'tsa_news', array(
			'labels'       => array(
				'name'          => __( 'News Topics', 'tsa-core' ),
				'singular_name' => __( 'News Topic', 'tsa-core' ),
				'edit_item'     => __( 'Edit News Topic', 'tsa-core' ),
				'add_new_item'  => __( 'Add New News Topic', 'tsa-core' ),
			),
			'hierarchical' => false,
			'public'       => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'career-updates/news/topic' ),
		) );
	}

	// -------------------------------------------------------------------------
	// Article Topic
	// -------------------------------------------------------------------------

	private static function register_article_topic() {
		register_taxonomy( 'tsa_article_topic', 'tsa_article', array(
			'labels'       => array(
				'name'          => __( 'Article Topics', 'tsa-core' ),
				'singular_name' => __( 'Article Topic', 'tsa-core' ),
				'edit_item'     => __( 'Edit Article Topic', 'tsa-core' ),
				'add_new_item'  => __( 'Add New Article Topic', 'tsa-core' ),
			),
			'hierarchical' => false,
			'public'       => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'career-updates/articles/topic' ),
		) );
	}

	// -------------------------------------------------------------------------
	// Announcement Type
	// -------------------------------------------------------------------------

	private static function register_announcement_type() {
		register_taxonomy( 'tsa_announcement_type', 'tsa_announcement', array(
			'labels'       => array(
				'name'          => __( 'Announcement Types', 'tsa-core' ),
				'singular_name' => __( 'Announcement Type', 'tsa-core' ),
				'edit_item'     => __( 'Edit Announcement Type', 'tsa-core' ),
				'add_new_item'  => __( 'Add New Announcement Type', 'tsa-core' ),
			),
			'hierarchical' => true,
			'public'       => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'career-updates/announcements/type' ),
		) );
	}
}

TSA_Taxonomies::register();
