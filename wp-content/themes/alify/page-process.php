<?php
/**
 * Template Name: ALIFY — Process
 * Template Post Type: page
 */
/** Our Process page. */
defined( 'ABSPATH' ) || exit;
get_header();
$steps = alify_get_field( 'alify_process_steps', array(
	array( 'title' => __( 'Discover', 'alify' ), 'text' => __( 'We listen, ask questions, and understand the people and goals behind the project.', 'alify' ) ),
	array( 'title' => __( 'Define', 'alify' ), 'text' => __( 'We find the clearest direction and agree on the outcomes that matter.', 'alify' ) ),
	array( 'title' => __( 'Design', 'alify' ), 'text' => __( 'We explore ideas, make them tangible, and refine the details together.', 'alify' ) ),
	array( 'title' => __( 'Deliver', 'alify' ), 'text' => __( 'We launch with care, learn from the results, and plan what comes next.', 'alify' ) ),
) );
?>
<main id="main-content" class="container content-wrap process-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="page-heading"><p class="eyebrow"><?php echo esc_html( alify_get_field( 'alify_page_kicker', __( 'A clear path, together', 'alify' ) ) ); ?></p><h1><?php the_title(); ?></h1><p class="collection-intro"><?php echo esc_html( alify_get_field( 'alify_page_intro', __( 'Good work is a shared process. Here is how we move from the first conversation to a thoughtful launch.', 'alify' ) ) ); ?></p></header>
		<div class="process-steps"><?php foreach ( $steps as $index => $step ) : ?><article class="process-step" data-reveal><span class="process-number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><div><h2><?php echo esc_html( $step['title'] ?? '' ); ?></h2><p><?php echo esc_html( $step['text'] ?? '' ); ?></p></div></article><?php endforeach; ?></div>
		<?php $body = alify_get_field( 'alify_page_body' ); if ( $body ) : ?><div class="entry-content process-body"><?php echo wp_kses_post( $body ); ?></div><?php endif; ?>
		<div class="single-cta"><h2><?php esc_html_e( 'Have a project in mind?', 'alify' ); ?></h2><a class="button button-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Talk to our team', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a></div>
	<?php endwhile; ?>
</main>
<?php get_footer();
