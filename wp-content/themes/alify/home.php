<?php
/** Blog posts index assigned to the Blog Page. */
defined( 'ABSPATH' ) || exit;
get_header();
$blog_page_id = (int) get_option( 'page_for_posts' );
$blog_title = $blog_page_id ? get_the_title( $blog_page_id ) : __( 'Blog', 'alify' );
$blog_kicker = $blog_page_id && function_exists( 'get_field' ) ? get_field( 'alify_page_kicker', $blog_page_id ) : '';
$blog_intro = $blog_page_id && function_exists( 'get_field' ) ? get_field( 'alify_page_intro', $blog_page_id ) : '';
?>
<main id="main-content" class="container content-wrap blog-page">
	<header class="page-heading"><p class="eyebrow"><?php echo esc_html( $blog_kicker ? $blog_kicker : __( 'Ideas, notes & updates', 'alify' ) ); ?></p><h1><?php echo esc_html( $blog_title ? $blog_title : __( 'Blog', 'alify' ) ); ?></h1><?php if ( $blog_intro ) : ?><p class="collection-intro"><?php echo esc_html( $blog_intro ); ?></p><?php endif; ?></header>
	<?php if ( have_posts() ) : ?><div class="row g-4 blog-grid">
		<?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'col-md-6 col-lg-4' ); ?>><a class="post-card" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p><h2><?php the_title(); ?></h2><p><?php echo esc_html( get_the_excerpt() ); ?></p><span class="text-link"><?php esc_html_e( 'Read article', 'alify' ); ?> <?php echo alify_icon( 'arrow-up-right' ); ?></span></a></article><?php endwhile; ?>
	</div><?php the_posts_pagination(); else : ?><p class="empty-state"><?php esc_html_e( 'Articles will appear here soon.', 'alify' ); ?></p><?php endif; ?>
</main>
<?php get_footer();
