<?php
/** Testimonials listing — deliberately no individual testimonial links. */
$query = new WP_Query( array(
	'post_type' => 'alify_testimonial', 'post_status' => 'publish', 'posts_per_page' => 12,
	'paged' => max( 1, get_query_var( 'paged' ) ), 'orderby' => 'menu_order date', 'order' => 'DESC',
) );
?>
<main id="main-content" class="container content-wrap collection-page">
	<?php get_template_part( 'template-parts/collections/page-intro' ); ?>
	<?php if ( $query->have_posts() ) : ?><div class="row testimonial-grid">
		<?php while ( $query->have_posts() ) : $query->the_post(); $portrait = alify_image_url( alify_get_field( 'alify_testimonial_portrait' ), 'thumbnail' ); ?>
			<div class="col testimonial-grid-item"><article class="testimonial-card">
				<span class="testimonial-quote-mark"><?php echo alify_icon( 'quotes' ); ?></span>
				<blockquote><?php echo esc_html( alify_get_field( 'alify_testimonial_quote', '' ) ); ?></blockquote>
				<div class="testimonial-author"><?php if ( $portrait ) : ?><img src="<?php echo esc_url( $portrait ); ?>" alt="" loading="lazy"><?php else : ?><span class="testimonial-avatar" aria-hidden="true"><?php $author_initial = 'A'; preg_match( '/^./us', get_the_title(), $initial_match ); if ( ! empty( $initial_match[0] ) ) $author_initial = $initial_match[0]; echo esc_html( strtoupper( $author_initial ) ); ?></span><?php endif; ?><div><strong><?php the_title(); ?></strong><span><?php echo esc_html( trim( alify_get_field( 'alify_testimonial_role', '' ) . ( alify_get_field( 'alify_testimonial_company' ) ? ' · ' . alify_get_field( 'alify_testimonial_company' ) : '' ) ) ); ?></span></div></div>
			</article></div>
		<?php endwhile; ?>
	</div><?php echo wp_kses_post( paginate_links( array( 'total' => $query->max_num_pages, 'current' => max( 1, get_query_var( 'paged' ) ), 'type' => 'list' ) ) ); else : ?><p class="empty-state"><?php esc_html_e( 'Testimonials will appear here soon.', 'alify' ); ?></p><?php endif; wp_reset_postdata(); ?>
</main>
