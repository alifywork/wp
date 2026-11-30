<?php
/** Minimal taxonomy listing. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main-content"><h1><?php single_term_title(); ?></h1>
	<?php while ( have_posts() ) : the_post(); ?><article <?php post_class(); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2></article><?php endwhile; ?>
</main>
<?php get_footer();
