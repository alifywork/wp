<?php
/**
 * Template Name: ALIFY — Service Detail
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'get_field' ) ) {
	get_template_part( 'template-parts/pages/basic-template' );
	return;
}
get_header();
get_template_part( 'template-parts/singles/service-acf' );
get_footer();
