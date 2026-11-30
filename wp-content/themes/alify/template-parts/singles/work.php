<?php
/** Work detail view. */
if ( function_exists( 'get_field' ) && ( get_field( 'inner_hero' ) || get_field( 'sproj_meta' ) || get_field( 'svc_overview' ) || get_field( 'process_overview' ) || get_field( 'sproj_gallery' ) || get_field( 'svc_projects' ) || get_field( 'svc_quote' ) || get_field( 'sproj_pager' ) || get_field( 'sproj_related' ) ) ) {
	get_template_part( 'template-parts/singles/work-acf' );
	return;
}
?>
<main id="main-content" class="container content-wrap single-content single-content--work">
	<?php while ( have_posts() ) : the_post(); $image = alify_image_url( alify_get_field( 'alify_work_image' ) ); $terms = get_the_terms( get_the_ID(), 'alify_work_category' ); $tags = get_the_terms( get_the_ID(), 'alify_work_tag' ); ?>
		<article <?php post_class(); ?>><header class="single-heading"><p class="eyebrow"><?php esc_html_e( 'Selected work', 'alify' ); ?></p><h1><?php the_title(); ?></h1><p class="single-intro"><?php echo esc_html( alify_get_field( 'alify_work_intro', '' ) ); ?></p>
			<div class="single-facts"><?php foreach ( array( __( 'Client', 'alify' ) => alify_get_field( 'alify_work_client' ), __( 'Year', 'alify' ) => alify_get_field( 'alify_work_year' ), __( 'Our role', 'alify' ) => alify_get_field( 'alify_work_role' ) ) as $label => $value ) : if ( $value ) : ?><span><small><?php echo esc_html( $label ); ?></small><?php echo esc_html( $value ); ?></span><?php endif; endforeach; ?></div>
			<?php if ( ( $terms && ! is_wp_error( $terms ) ) || ( $tags && ! is_wp_error( $tags ) ) ) : ?><p class="single-taxonomy"><?php foreach ( array_merge( is_array( $terms ) ? $terms : array(), is_array( $tags ) ? $tags : array() ) as $term ) : ?><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a><?php endforeach; ?></p><?php endif; ?></header>
			<?php if ( $image ) : ?><img class="single-cover" src="<?php echo esc_url( $image ); ?>" alt="" fetchpriority="high"><?php endif; ?>
			<div class="entry-content single-body"><?php echo wp_kses_post( alify_get_field( 'alify_work_body', '' ) ); ?><?php $url = alify_get_field( 'alify_work_url' ); if ( $url ) : ?><p><a class="text-link" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Visit live project', 'alify' ); ?> <?php echo alify_icon( 'arrow-up-right' ); ?></a></p><?php endif; ?></div>
		</article>
	<?php endwhile; ?>
</main>
