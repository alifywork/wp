<?php
/** Case study detail view. */
?>
<main id="main-content" class="container content-wrap single-content single-content--case-study">
	<?php while ( have_posts() ) : the_post(); $image = alify_image_url( alify_get_field( 'alify_case_image' ) ); $metrics = alify_get_field( 'alify_case_metrics', array() ); $terms = get_the_terms( get_the_ID(), 'alify_case_study_category' ); ?>
		<article <?php post_class(); ?>><header class="single-heading"><p class="eyebrow"><?php esc_html_e( 'Case study', 'alify' ); ?></p><h1><?php the_title(); ?></h1><p class="single-intro"><?php echo esc_html( alify_get_field( 'alify_case_intro', '' ) ); ?></p>
			<?php if ( alify_get_field( 'alify_case_client' ) ) : ?><p class="case-client"><strong><?php esc_html_e( 'Client', 'alify' ); ?>:</strong> <?php echo esc_html( alify_get_field( 'alify_case_client' ) ); ?></p><?php endif; ?>
			<?php if ( $terms && ! is_wp_error( $terms ) ) : ?><p class="single-taxonomy"><?php foreach ( $terms as $term ) : ?><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a><?php endforeach; ?></p><?php endif; ?></header>
			<?php if ( $image ) : ?><img class="single-cover" src="<?php echo esc_url( $image ); ?>" alt="" fetchpriority="high"><?php endif; ?>
			<?php if ( $metrics ) : ?><div class="case-metrics row"><?php foreach ( $metrics as $metric ) : ?><div class="col case-metric-column"><div class="case-metric"><strong><?php echo esc_html( $metric['value'] ?? '' ); ?></strong><span><?php echo esc_html( $metric['label'] ?? '' ); ?></span></div></div><?php endforeach; ?></div><?php endif; ?>
			<div class="case-sections">
				<?php foreach ( array( 'alify_case_challenge' => __( 'The challenge', 'alify' ), 'alify_case_solution' => __( 'The solution', 'alify' ), 'alify_case_outcome' => __( 'The outcome', 'alify' ) ) as $field => $heading ) : $content = alify_get_field( $field ); if ( $content ) : ?><section class="case-section"><h2><?php echo esc_html( $heading ); ?></h2><div class="entry-content"><?php echo wp_kses_post( $content ); ?></div></section><?php endif; endforeach; ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
