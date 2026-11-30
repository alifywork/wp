<?php
/** About / Our Studio page. */
defined( 'ABSPATH' ) || exit;
get_header();
$image = alify_image_url( alify_get_field( 'alify_about_page_image' ) );
$stats = alify_get_field( 'alify_about_page_stats', array() );
?>
<main id="main-content" class="container content-wrap about-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="page-heading"><p class="eyebrow"><?php echo esc_html( alify_get_field( 'alify_page_kicker', __( 'A little different, by design', 'alify' ) ) ); ?></p><h1><?php the_title(); ?></h1><p class="collection-intro"><?php echo esc_html( alify_get_field( 'alify_page_intro', __( 'Independent minds, generous collaboration, and thoughtful work built to make a difference.', 'alify' ) ) ); ?></p></header>
		<div class="row align-items-center gy-5 about-page-main">
			<div class="col-lg-6"><div class="about-page-image"><img src="<?php echo esc_url( $image ? $image : ALIFY_URI . '/assets/images/studio-art.svg' ); ?>" alt="<?php echo esc_attr( $image ? ( is_array( alify_get_field( 'alify_about_page_image' ) ) ? alify_get_field( 'alify_about_page_image' )['alt'] : get_the_title() ) : '' ); ?>" loading="lazy"></div></div>
			<div class="col-lg-5 offset-lg-1"><div class="entry-content"><?php echo wp_kses_post( alify_get_field( 'alify_page_body', '<p>We bring clear thinking and care for the craft to every collaboration. The goal is simple: make meaningful work that helps good businesses move forward.</p><p>We work closely with our clients, ask better questions, and make decisions together from first idea to final detail.</p>' ) ); ?></div><?php if ( $stats ) : ?><div class="about-page-stats"><?php foreach ( $stats as $stat ) : ?><div><strong><?php echo esc_html( $stat['value'] ?? '' ); ?></strong><span><?php echo esc_html( $stat['label'] ?? '' ); ?></span></div><?php endforeach; ?></div><?php endif; ?><a class="button button-primary" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Start a conversation', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a></div>
		</div>
	<?php endwhile; ?>
</main>
<?php get_footer();
