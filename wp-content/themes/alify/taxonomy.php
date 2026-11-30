<?php
/** Custom taxonomy term listings for Work, Industries, and Case Studies. */
defined( 'ABSPATH' ) || exit;
get_header();
$term = get_queried_object();
$configs = array(
	'alify_work_category' => array( 'type' => 'alify_work', 'image' => 'alify_work_image', 'intro' => 'alify_work_intro' ),
	'alify_work_tag' => array( 'type' => 'alify_work', 'image' => 'alify_work_image', 'intro' => 'alify_work_intro' ),
	'alify_industry_category' => array( 'type' => 'alify_industry', 'image' => 'alify_industry_image', 'intro' => 'alify_industry_intro' ),
	'alify_case_study_category' => array( 'type' => 'alify_case_study', 'image' => 'alify_case_image', 'intro' => 'alify_case_intro' ),
);
$config = isset( $configs[ $term->taxonomy ] ) ? $configs[ $term->taxonomy ] : null;
?>
<main id="main-content" class="container content-wrap collection-page">
	<header class="page-heading collection-heading"><p class="eyebrow"><?php esc_html_e( 'Browse by category', 'alify' ); ?></p><h1><?php single_term_title(); ?></h1><?php if ( term_description() ) : ?><div class="collection-description"><?php echo wp_kses_post( term_description() ); ?></div><?php endif; ?></header>
	<?php if ( $config && have_posts() ) : ?><div class="row collection-grid"><?php while ( have_posts() ) : the_post(); $detail_hero = 'alify_work' === $config['type'] ? alify_get_field( 'inner_hero', array() ) : array(); $detail_overview = 'alify_work' === $config['type'] ? alify_get_field( 'svc_overview', array() ) : array(); $image_data = ! empty( $detail_hero['video_poster'] ) ? $detail_hero['video_poster'] : alify_get_field( $config['image'] ); if ( ! $image_data && 'alify_work' === $config['type'] ) { $project_gallery = alify_get_field( 'sproj_gallery', array() ); $image_data = $project_gallery['item'][0]['image'] ?? ''; } $image = alify_image_url( $image_data ); $card_intro = ! empty( $detail_overview['lead'] ) ? $detail_overview['lead'] : ( $detail_hero['description'] ?? '' ); if ( ! $card_intro ) { $card_intro = alify_get_field( $config['intro'], '' ); } ?><article <?php post_class( 'col collection-grid-item' ); ?>><a class="collection-card" href="<?php the_permalink(); ?>"><div class="collection-card-image"><?php if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy"><?php else : ?><span class="collection-card-placeholder" aria-hidden="true">ALIFY<span><?php echo alify_icon( 'arrow-up-right' ); ?></span></span><?php endif; ?></div><p class="card-kicker"><?php echo esc_html( single_term_title( '', false ) ); ?></p><h2><?php the_title(); ?></h2><p class="card-description"><?php echo esc_html( $card_intro ); ?></p><span class="card-link"><?php esc_html_e( 'Explore', 'alify' ); ?> <?php echo alify_icon( 'arrow-up-right' ); ?></span></a></article><?php endwhile; ?></div><?php the_posts_pagination(); else : ?><p class="empty-state"><?php esc_html_e( 'No entries found in this category yet.', 'alify' ); ?></p><?php endif; ?>
</main>
<?php get_footer();
