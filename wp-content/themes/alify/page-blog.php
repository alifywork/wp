<?php
/**
 * Template Name: ALIFY — Blog
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
$blog_page_id = (int) get_option( 'page_for_posts' );
$blog_page_id = $blog_page_id ? $blog_page_id : get_the_ID();
$hero = function_exists( 'get_field' ) ? get_field( 'inner_hero', $blog_page_id ) : array();
$hero = is_array( $hero ) ? $hero : array();
$posts_page_title = get_the_title( $blog_page_id );
get_header();
?>
<main id="main-content" class="container content-wrap blog-page">
	<header class="page-heading">
		<p class="eyebrow"><?php echo esc_html( $hero['eyebrow'] ?? __( 'Ideas, notes & updates', 'alify' ) ); ?></p>
		<h1><?php echo esc_html( $hero['heading'] ?? $posts_page_title ); ?></h1>
		<?php if ( ! empty( $hero['description'] ) ) : ?><p class="collection-intro"><?php echo esc_html( $hero['description'] ); ?></p><?php endif; ?>
	</header>
	<?php
	$posts = new WP_Query( array(
		'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 9,
		'paged' => max( 1, get_query_var( 'paged' ) ), 'orderby' => 'date', 'order' => 'DESC',
	) );
	if ( $posts->have_posts() ) :
	?>
		<div class="row blog-grid">
			<?php while ( $posts->have_posts() ) : $posts->the_post(); ?>
				<article <?php post_class( 'col blog-grid-item' ); ?>><a class="post-card" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'large' ); ?><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p><h2><?php the_title(); ?></h2><p><?php echo esc_html( get_the_excerpt() ); ?></p></a></article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?><p><?php esc_html_e( 'Articles will appear here soon.', 'alify' ); ?></p><?php endif; wp_reset_postdata(); ?>
</main>
<?php get_footer();
