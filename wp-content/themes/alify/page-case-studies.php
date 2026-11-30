<?php
/**
 * Template Name: ALIFY — Case Studies
 * Template Post Type: page
 */
/** Case studies landing page at /case-studies/. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/collections/collection-page', null, array( 'collection_type' => 'alify_case_study' ) );
get_footer();
