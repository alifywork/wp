<?php
/** Idempotent creation of ALIFY's starter Pages. */

defined( 'ABSPATH' ) || exit;

define( 'ALIFY_PAGE_SETUP_VERSION', '1.4.0' );

function alify_create_starter_pages() {
	$pages = array(
		array( 'title' => __( 'Home', 'alify' ), 'slug' => 'home', 'menu_order' => 0, 'template' => 'page-home.php' ),
		array( 'title' => __( 'Services', 'alify' ), 'slug' => 'services', 'menu_order' => 1, 'template' => 'page-services.php' ),
		array( 'title' => __( 'Work', 'alify' ), 'slug' => 'work', 'menu_order' => 2 ),
		array( 'title' => __( 'Industries', 'alify' ), 'slug' => 'industries', 'menu_order' => 3, 'template' => 'page-industries.php' ),
		array( 'title' => __( 'Case Studies', 'alify' ), 'slug' => 'case-studies', 'menu_order' => 4, 'template' => 'page-case-studies.php' ),
		array( 'title' => __( 'Testimonials', 'alify' ), 'slug' => 'testimonials', 'menu_order' => 5, 'template' => 'page-testimonials.php' ),
		array( 'title' => __( 'FAQs', 'alify' ), 'slug' => 'faqs', 'menu_order' => 6, 'template' => 'page-faq.php' ),
		array( 'title' => __( 'Pricing', 'alify' ), 'slug' => 'pricing', 'menu_order' => 7, 'template' => 'page-pricing.php' ),
		array( 'title' => __( 'About', 'alify' ), 'slug' => 'about', 'menu_order' => 8, 'template' => 'page-about-us.php' ),
		array( 'title' => __( 'Contact', 'alify' ), 'slug' => 'contact', 'menu_order' => 9, 'template' => 'page-contact-us.php' ),
		array( 'title' => __( 'Our Process', 'alify' ), 'slug' => 'process', 'menu_order' => 10, 'template' => 'page-process.php' ),
		array( 'title' => __( 'Blog', 'alify' ), 'slug' => 'blog', 'menu_order' => 11, 'template' => 'page-blog.php' ),
		array( 'title' => __( 'Book a Call', 'alify' ), 'slug' => 'book-a-call', 'menu_order' => 14, 'template' => 'page-book-a-call.php' ),
		array( 'title' => __( 'Get a Quote', 'alify' ), 'slug' => 'get-a-quote', 'menu_order' => 15, 'template' => 'page-get-a-quote.php' ),
		array( 'title' => __( 'Let’s Get Started', 'alify' ), 'slug' => 'lets-get-started', 'menu_order' => 16, 'template' => 'page-lets-get-started.php' ),
		array( 'title' => __( 'Portfolio', 'alify' ), 'slug' => 'portfolio', 'menu_order' => 17, 'template' => 'page-portfolio.php' ),
		array( 'title' => __( 'Industry Detail', 'alify' ), 'slug' => 'industry-detail', 'menu_order' => 18, 'template' => 'page-industry.php' ),
		array( 'title' => __( 'Legal', 'alify' ), 'slug' => 'legal', 'menu_order' => 19, 'template' => 'page-legal.php' ),
		array( 'title' => __( '404 Page Content', 'alify' ), 'slug' => '404-content', 'menu_order' => 20, 'post_status' => 'draft', 'template' => 'page-404.php' ),
		array( 'title' => __( 'Thank You', 'alify' ), 'slug' => 'thank-you', 'menu_order' => 21, 'template' => 'page-thank-you.php' ),
		array( 'title' => __( 'Service Detail Fields', 'alify' ), 'slug' => 'service-detail', 'menu_order' => 22, 'post_status' => 'draft', 'template' => 'page-service.php' ),
		array( 'title' => __( 'Single Blog Post Fields', 'alify' ), 'slug' => 'single-blog-post', 'menu_order' => 23, 'post_status' => 'draft', 'template' => 'page-single-blog-post.php' ),
		array( 'title' => __( 'Single Case Study Fields', 'alify' ), 'slug' => 'single-case-study', 'menu_order' => 24, 'post_status' => 'draft', 'template' => 'page-single-case-study.php' ),
		array( 'title' => __( 'Single Project Fields', 'alify' ), 'slug' => 'single-project', 'menu_order' => 25, 'post_status' => 'draft', 'template' => 'page-single-project.php' ),
		array( 'title' => __( 'Privacy Policy', 'alify' ), 'slug' => 'privacy-policy', 'menu_order' => 12, 'post_status' => 'draft' ),
		array( 'title' => __( 'Terms & Conditions', 'alify' ), 'slug' => 'terms-conditions', 'menu_order' => 13, 'post_status' => 'draft' ),
	);
	$page_ids = array();

	foreach ( $pages as $page_data ) {
		$existing_page = get_page_by_path( $page_data['slug'], OBJECT, 'page' );
		if ( $existing_page instanceof WP_Post ) {
			$page_ids[ $page_data['slug'] ] = (int) $existing_page->ID;
			if ( ! empty( $page_data['template'] ) ) {
				$current_template = get_post_meta( $existing_page->ID, '_wp_page_template', true );
				if ( ! $current_template || 'default' === $current_template ) {
					update_post_meta( $existing_page->ID, '_wp_page_template', $page_data['template'] );
				}
			}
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
		if ( ! empty( $page_data['template'] ) ) {
			update_post_meta( (int) $new_page, '_wp_page_template', $page_data['template'] );
		}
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
