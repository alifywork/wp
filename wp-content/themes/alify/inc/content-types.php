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
			'slug' => 'work', 'icon' => 'dashicons-portfolio', 'single' => true, 'route_taxonomy' => 'alify_work_category',
		),
		'alify_industry' => array(
			'singular' => __( 'Industry', 'alify' ), 'plural' => __( 'Industries', 'alify' ),
			'slug' => 'industries', 'icon' => 'dashicons-building', 'single' => true, 'route_taxonomy' => 'alify_industry_category',
		),
		'alify_case_study' => array(
			'singular' => __( 'Case Study', 'alify' ), 'plural' => __( 'Case Studies', 'alify' ),
			'slug' => 'case-studies', 'icon' => 'dashicons-analytics', 'single' => true, 'route_taxonomy' => 'alify_case_study_category',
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
		$rewrite_slug  = $config['slug'];
		if ( $public_single && ! empty( $config['route_taxonomy'] ) ) {
			$taxonomy_tag = '%' . $config['route_taxonomy'] . '%';
			add_rewrite_tag( $taxonomy_tag, '([^/]+)', $config['route_taxonomy'] . '=' );
			$rewrite_slug .= '/' . $taxonomy_tag;
		}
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
			'rewrite' => $public_single ? array( 'slug' => $rewrite_slug, 'with_front' => false, 'pages' => false, 'feeds' => false ) : false,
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

		if ( in_array( $taxonomy, array( 'alify_work_category', 'alify_industry_category', 'alify_case_study_category' ), true ) && ! term_exists( 'general', $taxonomy ) ) {
			wp_insert_term( __( 'General', 'alify' ), $taxonomy, array( 'slug' => 'general' ) );
		}
	}
}
add_action( 'init', 'alify_register_content_taxonomies', 6 );

function alify_routed_taxonomy_map() {
	return array(
		'alify_work' => array( 'taxonomy' => 'alify_work_category', 'field' => 'alify_work_primary_category' ),
		'alify_industry' => array( 'taxonomy' => 'alify_industry_category', 'field' => 'alify_industry_primary_category' ),
		'alify_case_study' => array( 'taxonomy' => 'alify_case_study_category', 'field' => 'alify_case_study_primary_category' ),
	);
}

function alify_get_primary_route_term( $post_id ) {
	$post_type = get_post_type( $post_id );
	$routes = alify_routed_taxonomy_map();
	if ( ! isset( $routes[ $post_type ] ) ) {
		return false;
	}
	$route = $routes[ $post_type ];
	$primary = function_exists( 'get_field' ) ? get_field( $route['field'], $post_id ) : 0;
	if ( is_array( $primary ) && isset( $primary['term_id'] ) ) {
		$primary = $primary['term_id'];
	}
	if ( $primary instanceof WP_Term ) {
		$term = $primary;
	} elseif ( is_numeric( $primary ) && (int) $primary > 0 ) {
		$term = get_term( (int) $primary, $route['taxonomy'] );
	} else {
		$term = false;
	}
	if ( $term instanceof WP_Term && $route['taxonomy'] === $term->taxonomy ) {
		return $term;
	}

	$terms = wp_get_object_terms( $post_id, $route['taxonomy'], array( 'orderby' => 'term_id', 'order' => 'ASC' ) );
	if ( ! is_wp_error( $terms ) && $terms ) {
		foreach ( $terms as $assigned_term ) {
			if ( 'general' !== $assigned_term->slug ) {
				return $assigned_term;
			}
		}
		return $terms[0];
	}
	$default_term = get_term_by( 'slug', 'general', $route['taxonomy'] );
	return $default_term instanceof WP_Term ? $default_term : false;
}

function alify_filter_routed_post_permalink( $post_link, $post, $leavename, $sample ) {
	$routes = alify_routed_taxonomy_map();
	if ( ! ( $post instanceof WP_Post ) || ! isset( $routes[ $post->post_type ] ) ) {
		return $post_link;
	}
	$route = $routes[ $post->post_type ];
	$term = alify_get_primary_route_term( $post->ID );
	$term_slug = $term instanceof WP_Term ? $term->slug : 'general';
	return str_replace( '%' . $route['taxonomy'] . '%', $term_slug, $post_link );
}
add_filter( 'post_type_link', 'alify_filter_routed_post_permalink', 10, 4 );

function alify_sync_primary_route_term( $post_id, $post, $update ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! ( $post instanceof WP_Post ) ) {
		return;
	}
	$routes = alify_routed_taxonomy_map();
	if ( ! isset( $routes[ $post->post_type ] ) ) {
		return;
	}
	$term = alify_get_primary_route_term( $post_id );
	if ( $term instanceof WP_Term ) {
		wp_set_object_terms( $post_id, array( (int) $term->term_id ), $routes[ $post->post_type ]['taxonomy'], true );
	}
}
add_action( 'save_post', 'alify_sync_primary_route_term', 20, 3 );

function alify_refresh_content_type_routes() {
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'alify_refresh_content_type_routes' );
