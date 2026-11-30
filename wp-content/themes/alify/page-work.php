<?php
/** Work landing page at /work/. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/collections/collection-page', null, array( 'collection_type' => 'alify_work' ) );
get_footer();
