<?php
/**
 * Template Name: ALIFY — Services
 * Template Post Type: page
 */
/** Services landing page at /services/. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/collections/collection-page', null, array( 'collection_type' => 'alify_service' ) );
get_footer();
