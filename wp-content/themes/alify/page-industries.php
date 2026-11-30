<?php
/**
 * Template Name: ALIFY — Industries
 * Template Post Type: page
 */
/** Industries landing page at /industries/. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/collections/collection-page', null, array( 'collection_type' => 'alify_industry' ) );
get_footer();
