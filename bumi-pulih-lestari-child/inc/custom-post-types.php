<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bpl_register_custom_post_types() {
	register_post_type(
		'project',
		array(
			'labels' => array(
				'name'          => __( 'Projects', 'bumi-pulih-lestari' ),
				'singular_name'  => __( 'Project', 'bumi-pulih-lestari' ),
				'add_new_item'   => __( 'Add New Project', 'bumi-pulih-lestari' ),
				'edit_item'      => __( 'Edit Project', 'bumi-pulih-lestari' ),
				'new_item'       => __( 'New Project', 'bumi-pulih-lestari' ),
				'view_item'      => __( 'View Project', 'bumi-pulih-lestari' ),
				'search_items'   => __( 'Search Projects', 'bumi-pulih-lestari' ),
			),
			'public'      => true,
			'has_archive' => true,
			'show_in_rest' => true,
			'menu_icon'   => 'dashicons-portfolio',
			'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'rewrite'     => array( 'slug' => 'projects' ),
		)
	);

	register_taxonomy(
		'project_category',
		'project',
		array(
			'labels' => array(
				'name' => __( 'Project Categories', 'bumi-pulih-lestari' ),
			),
			'public'       => true,
			'hierarchical' => false,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'project-category' ),
		)
	);

	register_post_type(
		'insight',
		array(
			'labels' => array(
				'name'          => __( 'Insights', 'bumi-pulih-lestari' ),
				'singular_name'  => __( 'Insight', 'bumi-pulih-lestari' ),
				'add_new_item'   => __( 'Add New Insight', 'bumi-pulih-lestari' ),
				'edit_item'      => __( 'Edit Insight', 'bumi-pulih-lestari' ),
				'new_item'       => __( 'New Insight', 'bumi-pulih-lestari' ),
				'view_item'      => __( 'View Insight', 'bumi-pulih-lestari' ),
				'search_items'   => __( 'Search Insights', 'bumi-pulih-lestari' ),
			),
			'public'      => true,
			'has_archive' => true,
			'show_in_rest' => true,
			'menu_icon'   => 'dashicons-media-document',
			'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'rewrite'     => array( 'slug' => 'insights' ),
		)
	);

	register_taxonomy(
		'insight_topic',
		'insight',
		array(
			'labels' => array(
				'name' => __( 'Insight Topics', 'bumi-pulih-lestari' ),
			),
			'public'       => true,
			'hierarchical' => false,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'insight-topic' ),
		)
	);
}
add_action( 'init', 'bpl_register_custom_post_types' );
