<?php
/** Minimal case-study output; ACF editing remains available in admin. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main-content">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer();
