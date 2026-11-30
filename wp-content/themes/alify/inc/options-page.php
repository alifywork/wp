<?php
/** ACF Pro options page for the imported global theme fields. */
defined( 'ABSPATH' ) || exit;

function alify_register_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( array(
		'page_title' => __( 'ALIFY Theme Options', 'alify' ),
		'menu_title' => __( 'ALIFY Options', 'alify' ),
		'menu_slug' => 'alify-options',
		'capability' => 'edit_theme_options',
		'position' => 59,
		'icon_url' => 'dashicons-admin-customizer',
		'redirect' => false,
	) );
}
add_action( 'acf/init', 'alify_register_options_page' );
