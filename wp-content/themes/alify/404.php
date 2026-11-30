<?php
/** Not-found template. */
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<main id="main-content" class="container error-404"><p class="eyebrow justify-content-center"><?php esc_html_e( 'A little off track', 'alify' ); ?></p><h1>404</h1><h2><?php esc_html_e( 'This page took a different turn.', 'alify' ); ?></h2><p class="mb-4"><?php esc_html_e( 'Let’s get you back to something good.', 'alify' ); ?></p><a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a></main><?php get_footer();
