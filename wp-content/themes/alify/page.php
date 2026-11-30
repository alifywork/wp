<?php
/** Generic ACF-powered page template. */
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<main id="main-content" class="container content-wrap">
	<?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'prose-page' ); ?>><p class="eyebrow"><?php echo esc_html( alify_get_field( 'alify_page_kicker', __( 'ALIFY', 'alify' ) ) ); ?></p><h1><?php the_title(); ?></h1><?php $page_intro = alify_get_field( 'alify_page_intro' ); if ( $page_intro ) : ?><p class="hero-intro"><?php echo esc_html( $page_intro ); ?></p><?php endif; ?><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'large', array( 'class' => 'img-fluid page-featured-image' ) ); ?><div class="entry-content"><?php echo wp_kses_post( alify_get_field( 'alify_page_body', get_the_content() ) ); ?></div></article><?php endwhile; ?>
</main>
<?php get_footer();
