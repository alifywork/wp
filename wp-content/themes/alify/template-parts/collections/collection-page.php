<?php
/** Shared listing layout for public single-item content types. */
$collection_type = isset( $args['collection_type'] ) ? $args['collection_type'] : '';
$configs = array(
	'alify_service' => array( 'image' => 'alify_service_image', 'intro' => 'alify_service_intro', 'taxonomy' => '' ),
	'alify_work' => array( 'image' => 'alify_work_image', 'intro' => 'alify_work_intro', 'taxonomy' => 'alify_work_category' ),
	'alify_industry' => array( 'image' => 'alify_industry_image', 'intro' => 'alify_industry_intro', 'taxonomy' => 'alify_industry_category' ),
	'alify_case_study' => array( 'image' => 'alify_case_image', 'intro' => 'alify_case_intro', 'taxonomy' => 'alify_case_study_category' ),
);
if ( ! isset( $configs[ $collection_type ] ) ) return;
$config = $configs[ $collection_type ];
$collection_modifier = sanitize_html_class( str_replace( '_', '-', preg_replace( '/^alify_/', '', $collection_type ) ) );
$page_intro = alify_get_field( 'alify_page_intro' );
$page_body  = alify_get_field( 'alify_page_body' );
$terms = $config['taxonomy'] ? get_terms( array( 'taxonomy' => $config['taxonomy'], 'hide_empty' => true ) ) : array();
$query = new WP_Query( array(
	'post_type' => $collection_type,
	'post_status' => 'publish',
	'posts_per_page' => 9,
	'paged' => max( 1, get_query_var( 'paged' ) ),
	'orderby' => 'menu_order title',
	'order' => 'ASC',
) );
?>
<main id="main-content" class="container content-wrap collection-page collection-page--<?php echo esc_attr( $collection_modifier ); ?>">
	<header class="page-heading collection-heading">
		<p class="eyebrow"><?php echo esc_html( alify_get_field( 'alify_page_kicker', get_bloginfo( 'name' ) ) ); ?></p>
		<h1><?php the_title(); ?></h1>
		<?php if ( $page_intro ) : ?><p class="collection-intro"><?php echo esc_html( $page_intro ); ?></p><?php endif; ?>
		<?php if ( $page_body ) : ?><div class="collection-description"><?php echo wp_kses_post( $page_body ); ?></div><?php endif; ?>
	</header>
	<?php if ( ! is_wp_error( $terms ) && $terms ) : ?><nav class="term-filters" aria-label="<?php esc_attr_e( 'Browse by category', 'alify' ); ?>"><a class="term-filter" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'All', 'alify' ); ?></a><?php foreach ( $terms as $term ) : ?><a class="term-filter" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a><?php endforeach; ?></nav><?php endif; ?>
	<?php if ( $query->have_posts() ) : ?><div class="row collection-grid">
		<?php while ( $query->have_posts() ) : $query->the_post(); $legacy_image = $config['image'] ? alify_get_field( $config['image'] ) : ''; $detail_hero = in_array( $collection_type, array( 'alify_service', 'alify_work' ), true ) ? alify_get_field( 'inner_hero', array() ) : array(); $detail_overview = in_array( $collection_type, array( 'alify_service', 'alify_work' ), true ) ? alify_get_field( 'svc_overview', array() ) : array(); $image_data = ! empty( $detail_hero['video_poster'] ) ? $detail_hero['video_poster'] : $legacy_image; if ( ! $image_data && 'alify_work' === $collection_type ) { $project_gallery = alify_get_field( 'sproj_gallery', array() ); $image_data = $project_gallery['item'][0]['image'] ?? ''; } $image = alify_image_url( $image_data ); $card_intro = ! empty( $detail_overview['lead'] ) ? $detail_overview['lead'] : ( $detail_hero['description'] ?? '' ); if ( ! $card_intro && $config['intro'] ) { $card_intro = alify_get_field( $config['intro'], '' ); } ?>
			<article <?php post_class( 'col collection-grid-item' ); ?>><a class="collection-card" href="<?php the_permalink(); ?>">
				<div class="collection-card-image"><?php if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy"><?php else : ?><span class="collection-card-placeholder" aria-hidden="true">ALIFY<span><?php echo alify_icon( 'arrow-up-right' ); ?></span></span><?php endif; ?></div>
				<?php if ( $config['taxonomy'] ) : $post_terms = get_the_terms( get_the_ID(), $config['taxonomy'] ); if ( $post_terms && ! is_wp_error( $post_terms ) ) : ?><p class="card-kicker"><?php echo esc_html( implode( ' · ', wp_list_pluck( $post_terms, 'name' ) ) ); ?></p><?php endif; endif; ?>
				<h2><?php the_title(); ?></h2><p class="card-description"><?php echo esc_html( $card_intro ); ?></p>
				<span class="card-link"><?php esc_html_e( 'Explore', 'alify' ); ?> <?php echo alify_icon( 'arrow-up-right' ); ?></span>
			</a></article>
		<?php endwhile; ?>
	</div><?php if ( $query->max_num_pages > 1 ) : ?><nav class="pagination" aria-label="<?php esc_attr_e( 'Collection pages', 'alify' ); ?>"><?php echo wp_kses_post( paginate_links( array( 'total' => $query->max_num_pages, 'current' => max( 1, get_query_var( 'paged' ) ), 'prev_text' => __( 'Previous', 'alify' ), 'next_text' => __( 'Next', 'alify' ) ) ) ); ?></nav><?php endif; else : ?><p class="empty-state"><?php esc_html_e( 'More details are coming soon. Please check back shortly.', 'alify' ); ?></p><?php endif; wp_reset_postdata(); ?>
</main>
