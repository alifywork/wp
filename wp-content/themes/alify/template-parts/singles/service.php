<?php
/** Service detail view. */
if ( function_exists( 'get_field' ) && ( get_field( 'inner_hero' ) || get_field( 'svc_overview' ) || get_field( 'process_deliverables' ) || get_field( 'svc_packages' ) || get_field( 'process_overview' ) || get_field( 'svc_tools' ) || get_field( 'svc_projects' ) || get_field( 'svc_price' ) || get_field( 'svc_quote' ) || get_field( 'home_faq' ) || get_field( 'svc_related' ) ) ) {
	get_template_part( 'template-parts/singles/service-acf' );
	return;
}
?>
<main id="main-content" class="container content-wrap single-content single-content--service">
	<?php while ( have_posts() ) : the_post(); $image = alify_image_url( alify_get_field( 'alify_service_image' ) ); $highlights = alify_get_field( 'alify_service_highlights', array() ); ?>
		<article <?php post_class(); ?>><header class="single-heading"><p class="eyebrow"><?php esc_html_e( 'What we do', 'alify' ); ?></p><h1><?php the_title(); ?></h1><p class="single-intro"><?php echo esc_html( alify_get_field( 'alify_service_intro', '' ) ); ?></p></header>
			<?php if ( $image ) : ?><img class="single-cover" src="<?php echo esc_url( $image ); ?>" alt="" fetchpriority="high"><?php endif; ?>
			<div class="single-body<?php echo $image ? '' : ' no-cover'; ?>">
				<div class="entry-content"><?php echo wp_kses_post( alify_get_field( 'alify_service_body', '' ) ); ?></div>
				<?php if ( $highlights ) : ?><aside class="single-highlights"><p class="eyebrow"><?php esc_html_e( 'What’s included', 'alify' ); ?></p><ul><?php foreach ( $highlights as $highlight ) : ?><li><?php echo esc_html( $highlight['text'] ?? '' ); ?></li><?php endforeach; ?></ul></aside><?php endif; ?>
			</div>
			<div class="single-cta"><h2><?php esc_html_e( 'Ready to make a move?', 'alify' ); ?></h2><a class="button button-primary" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Let’s talk', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a></div>
		</article>
	<?php endwhile; ?>
</main>
