<?php
/** Enqueue local theme assets. */

defined( 'ABSPATH' ) || exit;

function alify_enqueue_assets() {
	$uri  = ALIFY_URI . '/assets';
	$css  = $uri . '/css';
	$ver  = ALIFY_VERSION;

	wp_enqueue_style( 'alify-bootstrap', $uri . '/vendor/bootstrap/bootstrap.min.css', array(), '5.3.9' );
	wp_enqueue_style( 'alify-fonts', $css . '/fonts.css', array(), $ver );
	wp_enqueue_style( 'alify-base', $css . '/base.css', array( 'alify-bootstrap', 'alify-fonts' ), $ver );
	wp_enqueue_style( 'alify-header', $css . '/header.css', array( 'alify-base' ), $ver );
	wp_enqueue_style( 'alify-home', $css . '/home.css', array( 'alify-header' ), $ver );
	wp_enqueue_style( 'alify-footer', $css . '/footer.css', array( 'alify-home' ), $ver );
	wp_enqueue_style( 'alify-content', $css . '/content.css', array( 'alify-footer' ), $ver );
	wp_enqueue_style( 'alify-collections', $css . '/collections.css', array( 'alify-content' ), $ver );
	wp_enqueue_style( 'alify-singles', $css . '/singles.css', array( 'alify-collections' ), $ver );
	wp_enqueue_style( 'alify-testimonials', $css . '/testimonials.css', array( 'alify-singles' ), $ver );
	wp_enqueue_style( 'alify-faqs', $css . '/faqs.css', array( 'alify-testimonials' ), $ver );
	wp_enqueue_style( 'alify-pricing', $css . '/pricing.css', array( 'alify-faqs' ), $ver );
	wp_enqueue_style( 'alify-responsive', $css . '/responsive.css', array( 'alify-pricing' ), $ver );

	wp_enqueue_script( 'alify-bootstrap', $uri . '/vendor/bootstrap/bootstrap.bundle.min.js', array(), '5.3.9', true );
	wp_enqueue_script( 'alify-gsap', $uri . '/vendor/gsap/gsap.min.js', array(), '3.15.1', true );
	wp_enqueue_script( 'alify-main', $uri . '/js/theme.js', array( 'alify-bootstrap', 'alify-gsap' ), $ver, true );
}
add_action( 'wp_enqueue_scripts', 'alify_enqueue_assets' );

function alify_preload_fonts() {
	$font = ALIFY_URI . '/assets/vendor/fonts';
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>', esc_url( $font . '/manrope/manrope-latin-400-normal.woff2' ) );
	printf( "\n<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n", esc_url( $font . '/montserrat/montserrat-latin-600-normal.woff2' ) );
}
add_action( 'wp_head', 'alify_preload_fonts', 1 );
