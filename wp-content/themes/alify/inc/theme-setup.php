<?php
/** Theme support and editor configuration. */

defined( 'ABSPATH' ) || exit;

function alify_setup() {
	load_theme_textdomain( 'alify', ALIFY_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 64, 'width' => 220, 'flex-height' => true, 'flex-width' => true ) );
	register_nav_menus( array(
		'primary'         => esc_html__( 'Primary navigation', 'alify' ),
		'footer'          => esc_html__( 'Legacy footer navigation', 'alify' ),
		'footer_explore'  => esc_html__( 'Footer — Explore', 'alify' ),
		'footer_discover' => esc_html__( 'Footer — Discover', 'alify' ),
		'footer_legal'    => esc_html__( 'Footer — Legal', 'alify' ),
	) );
}
add_action( 'after_setup_theme', 'alify_setup' );

function alify_nav_item_class( $classes, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$classes[] = 'primary-nav-item';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'alify_nav_item_class', 10, 3 );

function alify_nav_link_attributes( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' primary-nav-link' : 'primary-nav-link';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'alify_nav_link_attributes', 10, 3 );

function alify_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'alify_content_width', 1200 );
}
add_action( 'after_setup_theme', 'alify_content_width', 0 );

// The site is authored with ACF Pro field groups, not Gutenberg blocks.
add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
add_filter( 'use_widgets_block_editor', '__return_false' );
add_action( 'init', function () {
	remove_post_type_support( 'post', 'editor' );
	remove_post_type_support( 'page', 'editor' );
}, 20 );

function alify_admin_notice_acf() {
	if ( ! current_user_can( 'activate_plugins' ) || function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>' . esc_html__( 'ALIFY uses ACF Pro for editable site content. Please install and activate ACF Pro to manage the theme fields.', 'alify' ) . '</p></div>';
}
add_action( 'admin_notices', 'alify_admin_notice_acf' );
