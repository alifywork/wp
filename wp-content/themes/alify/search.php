<?php
/** Search results template. */
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<main id="main-content" class="container content-wrap"><header class="page-heading"><p class="eyebrow"><?php esc_html_e( 'Search', 'alify' ); ?></p><h1><?php printf( esc_html__( 'Results for: %s', 'alify' ), esc_html( get_search_query() ) ); ?></h1><?php get_search_form(); ?></header>
<?php if ( have_posts() ) : ?><div class="row post-grid"><?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'col post-grid-item' ); ?>><a class="post-card" href="<?php the_permalink(); ?>"><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p><h2><?php the_title(); ?></h2><p><?php echo esc_html( get_the_excerpt() ); ?></p></a></article><?php endwhile; ?></div><?php the_posts_pagination(); else : ?><p><?php esc_html_e( 'No results yet. Try a different search.', 'alify' ); ?></p><?php endif; ?></main><?php get_footer();
