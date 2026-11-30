<?php
/** Custom content models and collision-safe public routes. */

defined( 'ABSPATH' ) || exit;

function alify_register_content_types() {
	$types = array(
		'alify_service' => array(
			'singular' => __( 'Service', 'alify' ), 'plural' => __( 'Services', 'alify' ),
			'slug' => 'services', 'icon' => 'dashicons-admin-tools', 'single' => true,
		),
		'alify_work' => array(
			'singular' => __( 'Work', 'alify' ), 'plural' => __( 'Work', 'alify' ),
			'slug' => 'work', 'icon' => 'dashicons-portfolio', 'single' => true,
		),
		'alify_industry' => array(
			'singular' => __( 'Industry', 'alify' ), 'plural' => __( 'Industries', 'alify' ),
			'slug' => 'industries', 'icon' => 'dashicons-building', 'single' => true,
		),
		'alify_case_study' => array(
			'singular' => __( 'Case Study', 'alify' ), 'plural' => __( 'Case Studies', 'alify' ),
			'slug' => 'case-studies', 'icon' => 'dashicons-analytics', 'single' => true,
		),
		'alify_testimonial' => array(
			'singular' => __( 'Testimonial', 'alify' ), 'plural' => __( 'Testimonials', 'alify' ),
			'slug' => '', 'icon' => 'dashicons-format-quote', 'single' => false,
		),
		'alify_faq' => array(
			'singular' => __( 'FAQ', 'alify' ), 'plural' => __( 'FAQs', 'alify' ),
			'slug' => '', 'icon' => 'dashicons-editor-help', 'single' => false,
		),
		'alify_pricing' => array(
			'singular' => __( 'Pricing plan', 'alify' ), 'plural' => __( 'Pricing', 'alify' ),
			'slug' => '', 'icon' => 'dashicons-money-alt', 'single' => false,
		),
	);

	foreach ( $types as $post_type => $config ) {
		$labels = array(
			'name' => $config['plural'],
			'singular_name' => $config['singular'],
			'menu_name' => $config['plural'],
			'name_admin_bar' => $config['singular'],
			'add_new' => __( 'Add New', 'alify' ),
			'add_new_item' => sprintf( __( 'Add New %s', 'alify' ), $config['singular'] ),
			'edit_item' => sprintf( __( 'Edit %s', 'alify' ), $config['singular'] ),
			'new_item' => sprintf( __( 'New %s', 'alify' ), $config['singular'] ),
			'view_item' => sprintf( __( 'View %s', 'alify' ), $config['singular'] ),
			'view_items' => sprintf( __( 'View %s', 'alify' ), $config['plural'] ),
			'all_items' => sprintf( __( 'All %s', 'alify' ), $config['plural'] ),
			'search_items' => sprintf( __( 'Search %s', 'alify' ), $config['plural'] ),
			'not_found' => sprintf( __( 'No %s found.', 'alify' ), strtolower( $config['plural'] ) ),
			'not_found_in_trash' => sprintf( __( 'No %s found in Trash.', 'alify' ), strtolower( $config['plural'] ) ),
		);

		$public_single = $config['single'];
		$args = array(
			'labels' => $labels,
			'public' => true,
			'publicly_queryable' => $public_single,
			'exclude_from_search' => ! $public_single,
			'show_ui' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => $public_single,
			'show_in_rest' => $public_single,
			'has_archive' => false,
			'rewrite' => $public_single ? array( 'slug' => $config['slug'], 'with_front' => false, 'pages' => false, 'feeds' => false ) : false,
			'query_var' => $public_single,
			'menu_icon' => $config['icon'],
			'menu_position' => 21,
			'hierarchical' => false,
			'supports' => array( 'title', 'page-attributes' ),
			'map_meta_cap' => true,
		);
		register_post_type( $post_type, $args );
	}
}
add_action( 'init', 'alify_register_content_types', 5 );

function alify_register_content_taxonomies() {
	$taxonomies = array(
		'alify_work_category' => array(
			'post_types' => array( 'alify_work' ), 'singular' => __( 'Work Category', 'alify' ), 'plural' => __( 'Work Categories', 'alify' ), 'slug' => 'work-category', 'hierarchical' => true,
		),
		'alify_work_tag' => array(
			'post_types' => array( 'alify_work' ), 'singular' => __( 'Work Tag', 'alify' ), 'plural' => __( 'Work Tags', 'alify' ), 'slug' => 'work-tag', 'hierarchical' => false,
		),
		'alify_industry_category' => array(
			'post_types' => array( 'alify_industry' ), 'singular' => __( 'Industry Type', 'alify' ), 'plural' => __( 'Industry Types', 'alify' ), 'slug' => 'industry-type', 'hierarchical' => true,
		),
		'alify_case_study_category' => array(
			'post_types' => array( 'alify_case_study' ), 'singular' => __( 'Case Study Category', 'alify' ), 'plural' => __( 'Case Study Categories', 'alify' ), 'slug' => 'case-study-category', 'hierarchical' => true,
		),
	);

	foreach ( $taxonomies as $taxonomy => $config ) {
		$labels = array(
			'name' => $config['plural'],
			'singular_name' => $config['singular'],
			'menu_name' => $config['plural'],
			'all_items' => sprintf( __( 'All %s', 'alify' ), $config['plural'] ),
			'edit_item' => sprintf( __( 'Edit %s', 'alify' ), $config['singular'] ),
			'add_new_item' => sprintf( __( 'Add New %s', 'alify' ), $config['singular'] ),
			'new_item_name' => sprintf( __( 'New %s Name', 'alify' ), $config['singular'] ),
			'search_items' => sprintf( __( 'Search %s', 'alify' ), $config['plural'] ),
			'not_found' => sprintf( __( 'No %s found.', 'alify' ), strtolower( $config['plural'] ) ),
		);
		register_taxonomy( $taxonomy, $config['post_types'], array(
			'labels' => $labels,
			'public' => true,
			'publicly_queryable' => true,
			'hierarchical' => $config['hierarchical'],
			'show_ui' => true,
			'show_admin_column' => true,
			'show_in_rest' => true,
			'rewrite' => array( 'slug' => $config['slug'], 'with_front' => false, 'hierarchical' => $config['hierarchical'] ),
		) );
	}
}
add_action( 'init', 'alify_register_content_taxonomies', 6 );

function alify_refresh_content_type_routes() {
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'alify_refresh_content_type_routes' );
