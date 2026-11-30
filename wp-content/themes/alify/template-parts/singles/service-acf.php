<?php
/** ACF-driven ALIFY service detail page. */
?>
<main id="main-content" class="acf-detail acf-detail--service">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'acf-detail-article' ); ?>>
			<?php alify_render_service_acf_detail(); ?>
		</article>
	<?php endwhile; ?>
</main>
