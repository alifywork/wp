<?php
/** Single post template. */
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<main id="main-content" class="container content-wrap"><div class="prose-page">
	<?php while ( have_posts() ) : the_post(); ?><article <?php post_class(); ?>><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( get_the_author() ); ?></p><h1><?php the_title(); ?></h1><?php $article_intro = alify_get_field( 'alify_article_intro' ); if ( $article_intro ) : ?><p class="hero-intro"><?php echo esc_html( $article_intro ); ?></p><?php endif; ?><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'large', array( 'class' => 'img-fluid page-featured-image' ) ); ?><div class="entry-content"><?php echo wp_kses_post( alify_get_field( 'alify_article_body', get_the_content() ) ); ?></div><?php wp_link_pages(); ?></article><?php if ( comments_open() || get_comments_number() ) comments_template(); endwhile; ?>
</div></main><?php get_footer();
