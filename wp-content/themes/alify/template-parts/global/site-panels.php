<?php
/** Accessible mobile navigation and About ALIFY drawers. */
defined( 'ABSPATH' ) || exit;
$about_image = alify_image_url( alify_get_home_field( 'alify_about_image', '' ) );
$about_title = alify_get_home_field( 'alify_about_title', __( 'Good work starts with a good question.', 'alify' ) );
$about_copy  = alify_get_home_field( 'alify_about_text', __( 'ALIFY brings clear thinking, thoughtful design, and close collaboration to ambitious ideas.', 'alify' ) );
?>
<div class="panel-backdrop mobile-menu-backdrop" data-panel-close="alify-mobile-menu" hidden></div>
<aside class="mobile-push-menu" id="alify-mobile-menu" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mobile navigation', 'alify' ); ?>" aria-hidden="true" inert>
	<div class="mobile-push-menu-head"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'ALIFY home', 'alify' ); ?>"><img src="<?php echo esc_url( ALIFY_URI . '/assets/images/logo/dark-logo.png' ); ?>" alt="ALIFY" width="469" height="125"></a><button type="button" class="panel-close" data-panel-close="alify-mobile-menu" aria-label="<?php esc_attr_e( 'Close navigation menu', 'alify' ); ?>"><?php echo alify_icon( 'x' ); ?></button></div>
	<nav class="mobile-push-menu-nav" aria-label="<?php esc_attr_e( 'Mobile navigation links', 'alify' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_id' => 'alify-mobile-menu-list', 'menu_class' => 'mobile-nav-list', 'fallback_cb' => 'alify_nav_fallback', 'depth' => 2 ) ); ?></nav>
	<a class="button button-primary mobile-menu-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Let’s get started', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a>
	<button class="mobile-about-link" type="button" data-panel-open="alify-about-drawer" aria-controls="alify-about-drawer"><?php esc_html_e( 'A little about ALIFY', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></button>
</aside>
<div class="panel-backdrop about-drawer-backdrop" data-panel-close="alify-about-drawer" hidden></div>
<aside class="about-drawer" id="alify-about-drawer" role="dialog" aria-modal="true" aria-labelledby="about-drawer-title" aria-hidden="true" inert>
	<div class="about-drawer-top"><p class="eyebrow"><?php esc_html_e( 'Independent minds · Karachi & everywhere', 'alify' ); ?></p><button type="button" class="panel-close" data-panel-close="alify-about-drawer" aria-label="<?php esc_attr_e( 'Close About ALIFY panel', 'alify' ); ?>"><?php echo alify_icon( 'x' ); ?></button></div>
	<?php if ( $about_image ) : ?><img class="about-drawer-image" src="<?php echo esc_url( $about_image ); ?>" alt="" loading="lazy"><?php endif; ?>
	<h2 id="about-drawer-title"><?php echo esc_html( $about_title ); ?></h2><div class="about-drawer-copy"><?php echo wp_kses_post( $about_copy ); ?></div>
	<a class="button button-dark" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Meet ALIFY', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a>
</aside>
