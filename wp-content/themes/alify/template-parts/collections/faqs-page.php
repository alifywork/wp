<?php
/** FAQ listing — intentionally has no public single routes. */
$query = new WP_Query( array(
	'post_type' => 'alify_faq', 'post_status' => 'publish', 'posts_per_page' => 100,
	'orderby' => 'menu_order title', 'order' => 'ASC', 'no_found_rows' => true,
) );
?>
<main id="main-content" class="container content-wrap collection-page">
	<?php get_template_part( 'template-parts/collections/page-intro' ); ?>
	<?php if ( $query->have_posts() ) : ?><div class="faq-list">
		<?php while ( $query->have_posts() ) : $query->the_post(); ?><details class="faq-item"><summary><?php the_title(); ?><span class="faq-toggle"><?php echo alify_icon( 'plus' ); ?></span></summary><div class="faq-answer"><?php echo wp_kses_post( alify_get_field( 'alify_faq_answer', '' ) ); ?></div></details><?php endwhile; ?>
	</div><?php else : ?><p class="empty-state"><?php esc_html_e( 'Frequently asked questions will appear here soon.', 'alify' ); ?></p><?php endif; wp_reset_postdata(); ?>
</main>
