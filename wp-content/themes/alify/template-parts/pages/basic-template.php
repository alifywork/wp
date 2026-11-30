<?php
/** Lightweight page-template fallback for the imported ACF page schemas. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main-content" class="container content-wrap prose-page">
	<?php while ( have_posts() ) : the_post();
		$page_id = get_the_ID();
		$hero = function_exists( 'get_field' ) ? get_field( 'inner_hero', $page_id ) : array();
		$hero = is_array( $hero ) ? $hero : array();
		$eyebrow = ! empty( $hero['eyebrow'] ) ? $hero['eyebrow'] : alify_get_field( 'alify_page_kicker', '' );
		$heading = ! empty( $hero['heading'] ) ? $hero['heading'] : get_the_title();
		$description = ! empty( $hero['description'] ) ? $hero['description'] : alify_get_field( 'alify_page_intro', '' );
		$body = alify_get_field( 'alify_page_body', get_the_content() );
		$button = ! empty( $hero['btn_link'] ) && is_array( $hero['btn_link'] ) ? $hero['btn_link'] : array();
	?>
		<header class="page-heading">
			<?php if ( $eyebrow ) : ?><p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h1><?php echo esc_html( $heading ); ?></h1>
			<?php if ( $description ) : ?><p class="collection-intro"><?php echo esc_html( $description ); ?></p><?php endif; ?>
			<?php if ( ! empty( $button['url'] ) && ! empty( $button['title'] ) ) : ?><a class="button button-primary" href="<?php echo esc_url( $button['url'] ); ?>"<?php if ( ! empty( $button['target'] ) ) : ?> target="<?php echo esc_attr( $button['target'] ); ?>" rel="noopener noreferrer"<?php endif; ?>><?php echo esc_html( $button['title'] ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a><?php endif; ?>
		</header>
		<?php if ( $body ) : ?><div class="entry-content"><?php echo wp_kses_post( $body ); ?></div><?php elseif ( get_the_content() ) : ?><div class="entry-content"><?php the_content(); ?></div><?php endif; ?>
	<?php endwhile; ?>
</main>
<?php get_footer();
