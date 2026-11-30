<?php
/** Industry detail view. */
?>
<main id="main-content" class="container content-wrap single-content single-content--industry">
	<?php while ( have_posts() ) : the_post(); $image = alify_image_url( alify_get_field( 'alify_industry_image' ) ); $capabilities = alify_get_field( 'alify_industry_capabilities', array() ); $terms = get_the_terms( get_the_ID(), 'alify_industry_category' ); ?>
		<article <?php post_class(); ?>><header class="single-heading"><p class="eyebrow"><?php esc_html_e( 'Industries', 'alify' ); ?></p><h1><?php the_title(); ?></h1><p class="single-intro"><?php echo esc_html( alify_get_field( 'alify_industry_intro', '' ) ); ?></p>
			<?php if ( $terms && ! is_wp_error( $terms ) ) : ?><p class="single-taxonomy"><?php foreach ( $terms as $term ) : ?><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a><?php endforeach; ?></p><?php endif; ?></header>
			<?php if ( $image ) : ?><img class="single-cover" src="<?php echo esc_url( $image ); ?>" alt="" fetchpriority="high"><?php endif; ?>
			<div class="single-body"><div class="entry-content"><?php echo wp_kses_post( alify_get_field( 'alify_industry_body', '' ) ); ?></div>
			<?php if ( $capabilities ) : ?><aside class="single-highlights"><p class="eyebrow"><?php esc_html_e( 'How we help', 'alify' ); ?></p><ul><?php foreach ( $capabilities as $capability ) : ?><li><?php echo esc_html( $capability['text'] ?? '' ); ?></li><?php endforeach; ?></ul></aside><?php endif; ?></div>
			<div class="single-cta"><h2><?php esc_html_e( 'Let’s make something meaningful.', 'alify' ); ?></h2><a class="button button-primary" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Start a conversation', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a></div>
		</article>
	<?php endwhile; ?>
</main>
