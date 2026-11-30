<?php
/** Idempotent creation of ALIFY's starter Pages. */

defined( 'ABSPATH' ) || exit;

define( 'ALIFY_PAGE_SETUP_VERSION', '1.0.0' );

function alify_create_starter_pages() {
	$pages = array(
		array( 'title' => __( 'Home', 'alify' ), 'slug' => 'home', 'menu_order' => 0 ),
		array( 'title' => __( 'Services', 'alify' ), 'slug' => 'services', 'menu_order' => 1 ),
		array( 'title' => __( 'Work', 'alify' ), 'slug' => 'work', 'menu_order' => 2 ),
		array( 'title' => __( 'Industries', 'alify' ), 'slug' => 'industries', 'menu_order' => 3 ),
		array( 'title' => __( 'Case Studies', 'alify' ), 'slug' => 'case-studies', 'menu_order' => 4 ),
		array( 'title' => __( 'Testimonials', 'alify' ), 'slug' => 'testimonials', 'menu_order' => 5 ),
		array( 'title' => __( 'FAQs', 'alify' ), 'slug' => 'faqs', 'menu_order' => 6 ),
		array( 'title' => __( 'Pricing', 'alify' ), 'slug' => 'pricing', 'menu_order' => 7 ),
	);
	$page_ids = array();

	foreach ( $pages as $page_data ) {
		$existing_page = get_page_by_path( $page_data['slug'], OBJECT, 'page' );
		if ( $existing_page instanceof WP_Post ) {
			$page_ids[ $page_data['slug'] ] = (int) $existing_page->ID;
			continue;
		}

		$new_page = wp_insert_post( array(
			'post_type' => 'page',
			'post_status' => 'publish',
			'post_title' => $page_data['title'],
			'post_name' => $page_data['slug'],
			'post_content' => '',
			'post_excerpt' => '',
			'post_parent' => 0,
			'menu_order' => $page_data['menu_order'],
			'comment_status' => 'closed',
			'ping_status' => 'closed',
		), true );

		if ( is_wp_error( $new_page ) || ! $new_page ) {
			return false;
		}
		$page_ids[ $page_data['slug'] ] = (int) $new_page;
	}

	$home_id = isset( $page_ids['home'] ) ? $page_ids['home'] : 0;
	$home_page = $home_id ? get_post( $home_id ) : null;
	if ( $home_page instanceof WP_Post && 'publish' === $home_page->post_status && ! (int) get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	return true;
}

function alify_maybe_create_starter_pages() {
	$installed_version = get_option( 'alify_page_setup_version', '' );
	if ( version_compare( $installed_version, ALIFY_PAGE_SETUP_VERSION, '>=' ) || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	if ( alify_create_starter_pages() ) {
		update_option( 'alify_page_setup_version', ALIFY_PAGE_SETUP_VERSION, false );
	}
}
add_action( 'after_switch_theme', 'alify_maybe_create_starter_pages', 20 );
add_action( 'admin_init', 'alify_maybe_create_starter_pages', 20 );
