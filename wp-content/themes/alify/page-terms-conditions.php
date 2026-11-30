<?php
/** Terms and Conditions page. */
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<main id="main-content" class="container content-wrap legal-page">
	<?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'prose-page' ); ?>><p class="eyebrow"><?php echo esc_html( alify_get_field( 'alify_page_kicker', __( 'The details', 'alify' ) ) ); ?></p><h1><?php the_title(); ?></h1><p class="legal-updated"><?php echo esc_html( sprintf( __( 'Last updated: %s', 'alify' ), get_the_modified_date() ) ); ?></p><?php $intro = alify_get_field( 'alify_page_intro' ); if ( $intro ) : ?><p class="hero-intro"><?php echo esc_html( $intro ); ?></p><?php endif; ?><div class="entry-content"><?php echo wp_kses_post( alify_get_field( 'alify_page_body', get_the_content() ) ); ?></div></article><?php endwhile; ?>
</main>
<?php get_footer();
