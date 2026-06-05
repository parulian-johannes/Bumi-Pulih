<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bpl_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'bpl_branding',
		array(
			'title'    => __( 'BPL Branding', 'bumi-pulih-lestari' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_section(
		'bpl_contact',
		array(
			'title'    => __( 'BPL Contact', 'bumi-pulih-lestari' ),
			'priority' => 31,
		)
	);

	$wp_customize->add_section(
		'bpl_hero',
		array(
			'title'    => __( 'BPL Hero', 'bumi-pulih-lestari' ),
			'priority' => 32,
		)
	);

	$wp_customize->add_section(
		'bpl_social',
		array(
			'title'    => __( 'BPL Social', 'bumi-pulih-lestari' ),
			'priority' => 33,
		)
	);

	$defaults = bpl_default_settings();
	$fields = array(
		'bpl_company_name'   => array( 'section' => 'bpl_branding', 'label' => __( 'Company Name', 'bumi-pulih-lestari' ), 'default' => $defaults['company_name'] ),
		'bpl_company_tagline' => array( 'section' => 'bpl_branding', 'label' => __( 'Company Tagline', 'bumi-pulih-lestari' ), 'default' => $defaults['company_tagline'] ),
		'bpl_founded_year'   => array( 'section' => 'bpl_branding', 'label' => __( 'Founded Year', 'bumi-pulih-lestari' ), 'default' => $defaults['founded_year'] ),
		'bpl_office_city'    => array( 'section' => 'bpl_branding', 'label' => __( 'Office City', 'bumi-pulih-lestari' ), 'default' => $defaults['office_city'] ),
		'bpl_contact_email'  => array( 'section' => 'bpl_contact', 'label' => __( 'Contact Email', 'bumi-pulih-lestari' ), 'default' => $defaults['contact_email'] ),
		'bpl_whatsapp_number' => array( 'section' => 'bpl_contact', 'label' => __( 'WhatsApp Number', 'bumi-pulih-lestari' ), 'default' => $defaults['whatsapp_number'] ),
		'bpl_whatsapp_message' => array( 'section' => 'bpl_contact', 'label' => __( 'Default WhatsApp Message', 'bumi-pulih-lestari' ), 'default' => $defaults['whatsapp_message'] ),
		'bpl_office_address' => array( 'section' => 'bpl_contact', 'label' => __( 'Office Address', 'bumi-pulih-lestari' ), 'default' => $defaults['office_address'] ),
		'bpl_office_phone'   => array( 'section' => 'bpl_contact', 'label' => __( 'Office Phone', 'bumi-pulih-lestari' ), 'default' => $defaults['office_phone'] ),
		'bpl_office_email'   => array( 'section' => 'bpl_contact', 'label' => __( 'Office Email', 'bumi-pulih-lestari' ), 'default' => $defaults['office_email'] ),
		'bpl_maps_embed_url' => array( 'section' => 'bpl_contact', 'label' => __( 'Google Maps Embed URL', 'bumi-pulih-lestari' ), 'default' => $defaults['maps_embed_url'] ),
		'bpl_hero_image_url' => array( 'section' => 'bpl_hero', 'label' => __( 'Hero Image URL', 'bumi-pulih-lestari' ), 'default' => $defaults['hero_image_url'] ),
		'bpl_hero_video_url' => array( 'section' => 'bpl_hero', 'label' => __( 'Hero Video URL', 'bumi-pulih-lestari' ), 'default' => $defaults['hero_video_url'] ),
		'bpl_year_stats'     => array( 'section' => 'bpl_branding', 'label' => __( 'Years of Experience', 'bumi-pulih-lestari' ), 'default' => $defaults['year_stats'] ),
		'bpl_project_stats'  => array( 'section' => 'bpl_branding', 'label' => __( 'Projects Count', 'bumi-pulih-lestari' ), 'default' => $defaults['project_stats'] ),
		'bpl_city_stats'     => array( 'section' => 'bpl_branding', 'label' => __( 'Cities Count', 'bumi-pulih-lestari' ), 'default' => $defaults['city_stats'] ),
		'bpl_client_stats'   => array( 'section' => 'bpl_branding', 'label' => __( 'Clients Count', 'bumi-pulih-lestari' ), 'default' => $defaults['client_stats'] ),
		'bpl_linkedin_url'   => array( 'section' => 'bpl_social', 'label' => __( 'LinkedIn URL', 'bumi-pulih-lestari' ), 'default' => $defaults['linkedin_url'] ),
		'bpl_instagram_url'  => array( 'section' => 'bpl_social', 'label' => __( 'Instagram URL', 'bumi-pulih-lestari' ), 'default' => $defaults['instagram_url'] ),
		'bpl_youtube_url'    => array( 'section' => 'bpl_social', 'label' => __( 'YouTube URL', 'bumi-pulih-lestari' ), 'default' => $defaults['youtube_url'] ),
	);

	foreach ( $fields as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'type'    => 'text',
				'section' => $field['section'],
				'label'   => $field['label'],
			)
		);
	}
}
add_action( 'customize_register', 'bpl_customize_register' );
