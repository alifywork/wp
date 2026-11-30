<?php
/** Global site header and page shell. */
defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link visually-hidden-focusable" href="#main-content"><?php esc_html_e( 'Skip to content', 'alify' ); ?></a>
<div class="site-shell" id="alify-site-shell">
	<header class="site-header">
		<nav class="navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Main navigation', 'alify' ); ?>">
			<div class="container">
				<div class="brand-lockup">
					<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
						<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php esc_attr_e( 'ALIFY home', 'alify' ); ?>">
							<img class="site-brand-image site-brand-image-default" src="<?php echo esc_url( ALIFY_URI . '/assets/images/logo/dark-logo.png' ); ?>" alt="" width="469" height="125" fetchpriority="high">
							<img class="site-brand-image site-brand-image-sticky" src="<?php echo esc_url( ALIFY_URI . '/assets/images/logo/sticky-logo.png' ); ?>" alt="" width="469" height="125" aria-hidden="true">
						</a>
					<?php endif; ?>
				</div>
				<div class="desktop-navigation">
					<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_id' => 'alify-main-menu', 'menu_class' => 'navbar-nav align-items-lg-center', 'fallback_cb' => 'alify_nav_fallback', 'depth' => 2 ) ); ?>
				</div>
				<button class="about-drawer-toggle" type="button" data-panel-open="alify-about-drawer" aria-controls="alify-about-drawer" aria-expanded="false">
					<?php esc_html_e( 'About ALIFY', 'alify' ); ?><?php echo alify_icon( 'plus', 'about-toggle-icon' ); ?>
				</button>
				<a class="button button-dark nav-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Let’s get started', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a>
				<button class="push-menu-toggle" type="button" data-panel-open="alify-mobile-menu" aria-controls="alify-mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open navigation menu', 'alify' ); ?>">
					<span class="push-menu-toggle-lines" aria-hidden="true"><span></span><span></span></span>
				</button>
			</div>
		</nav>
	</header>
