<?php
/** Site header. */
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
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#alify-navigation" aria-controls="alify-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'alify' ); ?>">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="alify-navigation">
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'navbar-nav ms-lg-auto align-items-lg-center gap-lg-4', 'fallback_cb' => 'alify_nav_fallback', 'depth' => 1 ) ); ?>
				<a class="button button-dark nav-cta" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Let’s talk', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a>
			</div>
		</div>
	</nav>
</header>
