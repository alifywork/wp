<?php
/** Fallback posts index. */
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<main id="main-content" class="container content-wrap">
	<header class="page-heading"><p class="eyebrow"><?php esc_html_e( 'Journal', 'alify' ); ?></p><h1><?php esc_html_e( 'Notes & ideas', 'alify' ); ?></h1></header>
	<?php if ( have_posts() ) : ?><div class="row g-4">
		<?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'col-md-6 col-lg-4' ); ?>><a class="post-card" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p><h2><?php the_title(); ?></h2><p><?php echo esc_html( get_the_excerpt() ); ?></p><span class="text-link"><?php esc_html_e( 'Read story', 'alify' ); ?> <?php echo alify_icon( 'arrow-up-right' ); ?></span></a></article><?php endwhile; ?>
	</div><?php the_posts_pagination(); else : ?><p><?php esc_html_e( 'Nothing published here yet.', 'alify' ); ?></p><?php endif; ?>
</main>
<?php get_footer();
