<?php
/** Idempotent creation of ALIFY's starter Pages. */

defined( 'ABSPATH' ) || exit;

define( 'ALIFY_PAGE_SETUP_VERSION', '1.2.0' );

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
		array( 'title' => __( 'About', 'alify' ), 'slug' => 'about', 'menu_order' => 8 ),
		array( 'title' => __( 'Contact', 'alify' ), 'slug' => 'contact', 'menu_order' => 9 ),
		array( 'title' => __( 'Our Process', 'alify' ), 'slug' => 'process', 'menu_order' => 10 ),
		array( 'title' => __( 'Blog', 'alify' ), 'slug' => 'blog', 'menu_order' => 11 ),
		array( 'title' => __( 'Privacy Policy', 'alify' ), 'slug' => 'privacy-policy', 'menu_order' => 12, 'post_status' => 'draft' ),
		array( 'title' => __( 'Terms & Conditions', 'alify' ), 'slug' => 'terms-conditions', 'menu_order' => 13, 'post_status' => 'draft' ),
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
			'post_status' => isset( $page_data['post_status'] ) ? $page_data['post_status'] : 'publish',
			'post_title' => $page_data['title'],
			'post_name' => $page_data['slug'],
			'post_content' => '',
			'post_excerpt' => '',
			'post_parent' => 0,
			'menu_order' => $page_data['menu_order'],
			'comment_status' => 'closed',
			'ping_status' => 'closed',
		), true );

		if ( is_wp_error( $new_page ) ) {
			update_option( 'alify_page_setup_error', $new_page->get_error_message(), false );
			return false;
		}
		if ( ! $new_page ) {
			update_option( 'alify_page_setup_error', __( 'WordPress returned no Page ID while creating the ALIFY starter Pages.', 'alify' ), false );
			return false;
		}
		$page_ids[ $page_data['slug'] ] = (int) $new_page;
	}

	$home_id   = isset( $page_ids['home'] ) ? $page_ids['home'] : 0;
	$home_page = $home_id ? get_post( $home_id ) : null;
	if ( $home_page instanceof WP_Post && 'publish' === $home_page->post_status && ! (int) get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	$blog_id   = isset( $page_ids['blog'] ) ? $page_ids['blog'] : 0;
	$blog_page = $blog_id ? get_post( $blog_id ) : null;
	if ( $blog_page instanceof WP_Post && 'publish' === $blog_page->post_status && ! (int) get_option( 'page_for_posts' ) ) {
		update_option( 'page_for_posts', $blog_id );
	}

	return true;
}

function alify_maybe_create_starter_pages( $force = false ) {
	$installed_version = get_option( 'alify_page_setup_version', '' );
	if ( $installed_version && version_compare( $installed_version, ALIFY_PAGE_SETUP_VERSION, '>=' ) ) {
		return true;
	}
	if ( ! $force && ! current_user_can( 'edit_pages' ) && ! current_user_can( 'manage_options' ) ) {
		return false;
	}
	if ( alify_create_starter_pages() ) {
		update_option( 'alify_page_setup_version', ALIFY_PAGE_SETUP_VERSION, false );
		delete_option( 'alify_page_setup_error' );
		return true;
	}
	return false;
}

function alify_create_starter_pages_after_switch( $old_name, $old_theme = null ) {
	alify_maybe_create_starter_pages( true );
}
add_action( 'after_switch_theme', 'alify_create_starter_pages_after_switch', 20, 2 );
add_action( 'admin_init', 'alify_maybe_create_starter_pages', 20 );

function alify_starter_pages_admin_notice() {
	$installed_version = get_option( 'alify_page_setup_version', '' );
	if ( ! current_user_can( 'manage_options' ) || ( $installed_version && version_compare( $installed_version, ALIFY_PAGE_SETUP_VERSION, '>=' ) ) ) {
		return;
	}
	$error = get_option( 'alify_page_setup_error', '' );
	$message = $error ? sprintf( __( 'ALIFY could not finish creating its starter Pages: %s. The setup will retry on a later admin visit.', 'alify' ), $error ) : __( 'ALIFY starter Pages are still pending. They will be created automatically when an administrator with Page permissions visits the dashboard.', 'alify' );
	echo '<div class="notice notice-warning"><p>' . esc_html( $message ) . '</p></div>';
}
add_action( 'admin_notices', 'alify_starter_pages_admin_notice' );
