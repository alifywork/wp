<?php
/** Pricing listing — pricing entries are non-singular content records. */
$query = new WP_Query( array(
	'post_type' => 'alify_pricing', 'post_status' => 'publish', 'posts_per_page' => 30,
	'orderby' => 'menu_order title', 'order' => 'ASC', 'no_found_rows' => true,
) );
?>
<main id="main-content" class="container content-wrap collection-page">
	<?php get_template_part( 'template-parts/collections/page-intro' ); ?>
	<?php if ( $query->have_posts() ) : ?><div class="row g-4 pricing-grid">
		<?php while ( $query->have_posts() ) : $query->the_post(); $featured = (bool) alify_get_field( 'alify_pricing_featured' ); $features = alify_get_field( 'alify_pricing_features', array() ); $button_url = alify_get_field( 'alify_pricing_button_url', home_url( '/#contact' ) ); ?>
			<div class="col-md-6 col-lg-4"><article class="pricing-card<?php echo $featured ? ' is-featured' : ''; ?>">
				<?php if ( $featured ) : ?><p class="pricing-featured-label"><?php esc_html_e( 'Most popular', 'alify' ); ?></p><?php endif; ?>
				<h2><?php the_title(); ?></h2><p class="pricing-description"><?php echo esc_html( alify_get_field( 'alify_pricing_description', '' ) ); ?></p>
				<p class="pricing-amount"><?php echo esc_html( alify_get_field( 'alify_pricing_amount', __( 'Let’s talk', 'alify' ) ) ); ?><?php $period = alify_get_field( 'alify_pricing_period' ); if ( $period ) : ?><span><?php echo esc_html( $period ); ?></span><?php endif; ?></p>
				<?php if ( $features ) : ?><ul class="pricing-features"><?php foreach ( $features as $feature ) : ?><li><?php echo alify_icon( 'check' ); ?><span><?php echo esc_html( $feature['text'] ?? '' ); ?></span></li><?php endforeach; ?></ul><?php endif; ?>
				<a class="button <?php echo $featured ? 'button-primary' : 'button-dark'; ?> pricing-button" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( alify_get_field( 'alify_pricing_button_label', __( 'Get started', 'alify' ) ) ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a>
			</article></div>
		<?php endwhile; ?>
	</div><?php else : ?><p class="empty-state"><?php esc_html_e( 'Pricing options will appear here soon.', 'alify' ); ?></p><?php endif; wp_reset_postdata(); ?>
</main>
