<?php
/** Minimal not-found output. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main-content"><h1><?php esc_html_e( 'Page not found', 'alify' ); ?></h1><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return home', 'alify' ); ?></a></p></main>
<?php get_footer();
