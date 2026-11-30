<?php
/** ACF-driven ALIFY project / case-study detail page. */
?>
<main id="main-content" class="acf-detail acf-detail--project">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'acf-detail-article' ); ?>>
			<?php alify_render_project_acf_detail(); ?>
		</article>
	<?php endwhile; ?>
</main>
