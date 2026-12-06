<?php
/**
 * Register homepage hero, header, and footer settings.
 *
 * @package TSA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function tsa_customize_register_homepage( $wp_customize ) {
	$wp_customize->add_section(
		'tsa_homepage',
		array(
			'title'       => __( 'Homepage Hero', 'tsa-theme' ),
			'priority'    => 30,
			'description' => __( 'Customize only the homepage hero. Use approved copy and licensed images. Set informative image alternative text in the Media Library. Optional image-card and proof-point text must be approved. Leave a button label or URL blank to hide that button.', 'tsa-theme' ),
		)
	);

	$fields = array(
		'tsa_hero_badge' => array(
			'label'       => __( 'Eyebrow badge', 'tsa-theme' ),
			'type'        => 'text',
			'default'     => get_bloginfo( 'description' ),
			'sanitize'    => 'sanitize_text_field',
			'description' => __( 'Short approved label above the headline. Leave blank to hide it.', 'tsa-theme' ),
		),
		'tsa_hero_title' => array(
			'label'       => __( 'Hero headline', 'tsa-theme' ),
			'type'        => 'text',
			'default'     => '',
			'sanitize'    => 'sanitize_text_field',
			'description' => __( 'Leave blank to use the site name.', 'tsa-theme' ),
		),
		'tsa_hero_title_highlight' => array(
			'label'       => __( 'Headline accent line', 'tsa-theme' ),
			'type'        => 'text',
			'default'     => '',
			'sanitize'    => 'sanitize_text_field',
			'description' => __( 'Optional second line shown in the brand accent colour.', 'tsa-theme' ),
		),
		'tsa_hero_subtitle' => array(
			'label'       => __( 'Accent subheading', 'tsa-theme' ),
			'type'        => 'textarea',
			'default'     => '',
			'sanitize'    => 'sanitize_textarea_field',
			'description' => __( 'Optional short, approved line displayed with a colour accent.', 'tsa-theme' ),
		),
		'tsa_hero_description' => array(
			'label'       => __( 'Supporting paragraph', 'tsa-theme' ),
			'type'        => 'textarea',
			'default'     => '',
			'sanitize'    => 'sanitize_textarea_field',
			'description' => __( 'Optional approved description. Avoid unsupported outcome claims.', 'tsa-theme' ),
		),
		'tsa_hero_image' => array(
			'label'       => __( 'Hero image', 'tsa-theme' ),
			'type'        => 'media',
			'default'     => 0,
			'sanitize'    => 'absint',
			'description' => __( 'Select the approved, licensed foreground image from the Media Library. It stays above the optional background image. Set alternative text for informative images.', 'tsa-theme' ),
		),
		'tsa_hero_background_image' => array(
			'label'       => __( 'Hero background image', 'tsa-theme' ),
			'type'        => 'media',
			'default'     => 0,
			'sanitize'    => 'absint',
			'description' => __( 'Optional licensed image behind the Hero image. A dark translucent blue square-grid overlay is added; the Hero image stays in the foreground.', 'tsa-theme' ),
		),
		'tsa_hero_layout' => array(
			'label'       => __( 'Hero layout', 'tsa-theme' ),
			'type'        => 'select',
			'default'     => 'right',
			'sanitize'    => 'tsa_sanitize_hero_layout',
			'description' => __( 'Choose how the hero image is presented.', 'tsa-theme' ),
			'choices'     => array(
				'right'      => __( 'Image on the right', 'tsa-theme' ),
				'left'       => __( 'Image on the left', 'tsa-theme' ),
				'background' => __( 'Full-width background image', 'tsa-theme' ),
			),
		),
		'tsa_hero_card_title' => array(
			'label'       => __( 'Image card title', 'tsa-theme' ),
			'type'        => 'text',
			'default'     => '',
			'sanitize'    => 'sanitize_text_field',
			'description' => __( 'Optional floating card shown over a split-layout image.', 'tsa-theme' ),
		),
		'tsa_hero_card_text' => array(
			'label'    => __( 'Image card supporting text', 'tsa-theme' ),
			'type'     => 'text',
			'default'  => '',
			'sanitize' => 'sanitize_text_field',
		),
		'tsa_hero_primary_button_label' => array(
			'label'    => __( 'Primary button label', 'tsa-theme' ),
			'type'     => 'text',
			'default'  => __( 'Explore Courses', 'tsa-theme' ),
			'sanitize' => 'sanitize_text_field',
		),
		'tsa_hero_primary_button_url' => array(
			'label'    => __( 'Primary button URL', 'tsa-theme' ),
			'type'     => 'url',
			'default'  => home_url( '/courses/' ),
			'sanitize' => 'tsa_sanitize_hero_url',
		),
		'tsa_hero_secondary_button_label' => array(
			'label'    => __( 'Secondary button label', 'tsa-theme' ),
			'type'     => 'text',
			'default'  => __( 'Enquire Now', 'tsa-theme' ),
			'sanitize' => 'sanitize_text_field',
		),
		'tsa_hero_secondary_button_url' => array(
			'label'    => __( 'Secondary button URL', 'tsa-theme' ),
			'type'     => 'url',
			'default'  => home_url( '/contact/' ),
			'sanitize' => 'tsa_sanitize_hero_url',
		),
		'tsa_hero_proof_one' => array(
			'label'       => __( 'Optional proof point 1', 'tsa-theme' ),
			'type'        => 'text',
			'default'     => '',
			'sanitize'    => 'sanitize_text_field',
			'description' => __( 'Only use approved, verifiable information. Leave blank to hide.', 'tsa-theme' ),
		),
		'tsa_hero_proof_two' => array(
			'label'    => __( 'Optional proof point 2', 'tsa-theme' ),
			'type'     => 'text',
			'default'  => '',
			'sanitize' => 'sanitize_text_field',
		),
	);

	foreach ( $fields as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $field['sanitize'],
			)
		);

		$control_args = array(
			'label'       => $field['label'],
			'description' => isset( $field['description'] ) ? $field['description'] : '',
			'section'     => 'tsa_homepage',
		);

		if ( 'media' === $field['type'] ) {
			$control_args['mime_type'] = 'image';
			$wp_customize->add_control(
				new WP_Customize_Media_Control( $wp_customize, $setting_id, $control_args )
			);
		} else {
			$control_args['type'] = $field['type'];
			if ( isset( $field['choices'] ) ) {
				$control_args['choices'] = $field['choices'];
			}
			$wp_customize->add_control( $setting_id, $control_args );
		}
	}
}
add_action( 'customize_register', 'tsa_customize_register_homepage' );

function tsa_customize_register_about( $wp_customize ) {
	$wp_customize->add_section(
		'tsa_about_section',
		array(
			'title'       => __( 'About Section', 'tsa-theme' ),
			'priority'    => 32,
			'description' => __( 'This shared introduction appears on the homepage and About page. Use approved institute copy and an approved, licensed image. Add meaningful alternative text to the image in the Media Library.', 'tsa-theme' ),
		)
	);

	$fields = array(
		'tsa_intro_title' => array(
			'label'    => __( 'Section heading', 'tsa-theme' ),
			'type'     => 'text',
			'default'  => __( 'About the institute', 'tsa-theme' ),
			'sanitize' => 'sanitize_text_field',
		),
		'tsa_intro_content' => array(
			'label'       => __( 'About text', 'tsa-theme' ),
			'type'        => 'textarea',
			'default'     => '',
			'description' => __( 'Enter the approved institute overview. Do not include unverified claims.', 'tsa-theme' ),
			'sanitize'    => 'sanitize_textarea_field',
		),
		'tsa_intro_image' => array(
			'label'       => __( 'About image', 'tsa-theme' ),
			'type'        => 'media',
			'default'     => 0,
			'description' => __( 'Select an approved, licensed principal portrait or institute image. The image scales responsively without cropping.', 'tsa-theme' ),
			'sanitize'    => 'absint',
		),
	);

	foreach ( $fields as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $field['sanitize'],
			)
		);

		$control_args = array(
			'label'       => $field['label'],
			'description' => isset( $field['description'] ) ? $field['description'] : '',
			'section'     => 'tsa_about_section',
		);

		if ( 'media' === $field['type'] ) {
			$control_args['mime_type'] = 'image';
			$wp_customize->add_control(
				new WP_Customize_Media_Control( $wp_customize, $setting_id, $control_args )
			);
		} else {
			$control_args['type'] = $field['type'];
			$wp_customize->add_control( $setting_id, $control_args );
		}
	}
}
add_action( 'customize_register', 'tsa_customize_register_about' );

function tsa_sanitize_hero_layout( $layout ) {
	$layouts = array( 'right', 'left', 'background' );
	$layout  = sanitize_key( $layout );
	return in_array( $layout, $layouts, true ) ? $layout : 'right';
}

function tsa_sanitize_hero_url( $url ) {
	return esc_url_raw( (string) $url, array( 'http', 'https' ) );
}

function tsa_sanitize_header_cta_url( $url ) {
	return esc_url_raw( (string) $url, array( 'http', 'https' ) );
}

function tsa_sanitize_header_menu_icon( $icon_key ) {
	$icon_key = sanitize_key( $icon_key );
	$choices  = tsa_get_header_menu_icon_choices();
	return isset( $choices[ $icon_key ] ) ? $icon_key : 'link';
}

function tsa_customize_register_header( $wp_customize ) {
	$wp_customize->add_section(
		'tsa_header',
		array(
			'title'       => __( 'Header Settings', 'tsa-theme' ),
			'priority'    => 35,
			'description' => __( 'Edit the enquiry button and choose an icon for each current Primary Navigation item here. Change the logo and site name under Site Identity, and manage menu links under Menus. Reload the Customizer after adding or replacing menu items to refresh their icon controls.', 'tsa-theme' ),
		)
	);

	$fields = array(
		'tsa_header_cta_label' => array(
			'label'    => __( 'Enquiry button label', 'tsa-theme' ),
			'type'     => 'text',
			'default'  => __( 'Enquire Now', 'tsa-theme' ),
			'sanitize' => 'sanitize_text_field',
		),
		'tsa_header_cta_url' => array(
			'label'    => __( 'Enquiry button URL', 'tsa-theme' ),
			'type'     => 'url',
			'default'  => home_url( '/contact/' ),
			'sanitize' => 'tsa_sanitize_header_cta_url',
		),
	);

	foreach ( $fields as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $field['sanitize'],
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $field['label'],
				'section' => 'tsa_header',
				'type'    => $field['type'],
			)
		);
	}

	$locations       = get_nav_menu_locations();
	$primary_menu_id = isset( $locations['primary'] ) ? absint( $locations['primary'] ) : 0;
	$menu_items      = $primary_menu_id ? wp_get_nav_menu_items( $primary_menu_id ) : array();
	$icon_choices    = tsa_get_header_menu_icon_choices();

	foreach ( (array) $menu_items as $menu_item ) {
		$setting_id = 'tsa_header_menu_icon_' . absint( $menu_item->ID );
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => tsa_get_primary_menu_icon_key( $menu_item->url ),
				'sanitize_callback' => 'tsa_sanitize_header_menu_icon',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => sprintf( __( 'Icon for: %s', 'tsa-theme' ), wp_strip_all_tags( $menu_item->title ) ),
				'section' => 'tsa_header',
				'type'    => 'select',
				'choices' => $icon_choices,
			)
		);
	}
}
add_action( 'customize_register', 'tsa_customize_register_header' );

function tsa_sanitize_footer_profile_url( $url ) {
	return esc_url_raw( (string) $url, array( 'http', 'https' ) );
}

function tsa_sanitize_footer_phone( $phone ) {
	return preg_replace( '/[^0-9+().\-\s]/', '', sanitize_text_field( $phone ) );
}

function tsa_customize_register_footer( $wp_customize ) {
	$wp_customize->add_section(
		'tsa_footer',
		array(
			'title'       => __( 'Footer Settings', 'tsa-theme' ),
			'priority'    => 40,
			'description' => __( 'Edit footer copy and verified contact/social links. Manage Explore links by assigning a menu to Footer Navigation. Blank social URLs hide their icons.', 'tsa-theme' ),
		)
	);

	$fields = array(
		'tsa_footer_tagline' => array(
			'label'       => __( 'Footer tagline', 'tsa-theme' ),
			'type'        => 'textarea',
			'default'     => __( 'Empowering learners with industry-relevant skills.', 'tsa-theme' ),
			'sanitize'    => 'sanitize_textarea_field',
		),
		'tsa_footer_explore_heading' => array(
			'label'    => __( 'Explore column heading', 'tsa-theme' ),
			'type'     => 'text',
			'default'  => __( 'Explore', 'tsa-theme' ),
			'sanitize' => 'sanitize_text_field',
		),
		'tsa_footer_contact_heading' => array(
			'label'    => __( 'Contact details column heading', 'tsa-theme' ),
			'type'     => 'text',
			'default'  => __( 'Contact details', 'tsa-theme' ),
			'sanitize' => 'sanitize_text_field',
		),
		'tsa_footer_social_heading' => array(
			'label'    => __( 'Social links column heading', 'tsa-theme' ),
			'type'     => 'text',
			'default'  => __( 'Get in touch', 'tsa-theme' ),
			'sanitize' => 'sanitize_text_field',
		),
		'tsa_footer_address' => array(
			'label'       => __( 'Official address', 'tsa-theme' ),
			'type'        => 'textarea',
			'default'     => '',
			'description' => __( 'Leave blank until an approved address is available.', 'tsa-theme' ),
			'sanitize'    => 'sanitize_textarea_field',
		),
		'tsa_footer_phone' => array(
			'label'       => __( 'Official phone number', 'tsa-theme' ),
			'type'        => 'text',
			'default'     => '',
			'description' => __( 'Leave blank until an approved phone number is available.', 'tsa-theme' ),
			'sanitize'    => 'tsa_sanitize_footer_phone',
		),
		'tsa_footer_email' => array(
			'label'       => __( 'Official email address', 'tsa-theme' ),
			'type'        => 'email',
			'default'     => '',
			'description' => __( 'Leave blank until an approved email address is available.', 'tsa-theme' ),
			'sanitize'    => 'sanitize_email',
		),
	);

	$social_platforms = array(
		'facebook'  => __( 'Facebook profile URL', 'tsa-theme' ),
		'instagram' => __( 'Instagram profile URL', 'tsa-theme' ),
		'youtube'   => __( 'YouTube profile URL', 'tsa-theme' ),
		'linkedin'  => __( 'LinkedIn profile URL', 'tsa-theme' ),
		'whatsapp'  => __( 'WhatsApp profile URL', 'tsa-theme' ),
	);

	foreach ( $social_platforms as $platform => $label ) {
		$fields[ 'tsa_footer_social_' . $platform . '_url' ] = array(
			'label'       => $label,
			'type'        => 'url',
			'default'     => '',
			'description' => __( 'Only official profile URLs are shown publicly.', 'tsa-theme' ),
			'sanitize'    => 'tsa_sanitize_footer_profile_url',
		);
	}

	foreach ( $fields as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $field['sanitize'],
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'       => $field['label'],
				'description' => isset( $field['description'] ) ? $field['description'] : '',
				'section'     => 'tsa_footer',
				'type'        => $field['type'],
			)
		);
	}
}
add_action( 'customize_register', 'tsa_customize_register_footer' );
