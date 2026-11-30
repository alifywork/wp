<?php
/** Enqueue local assets by component and current page. */

defined( 'ABSPATH' ) || exit;

function alify_enqueue_assets() {
	$uri = ALIFY_URI . '/assets';
	$css = $uri . '/css';
	$ver = ALIFY_VERSION;

	wp_enqueue_style( 'alify-bootstrap', $uri . '/vendor/bootstrap/bootstrap.min.css', array(), '5.3.9' );
	wp_enqueue_style( 'alify-fonts', $css . '/fonts.css', array(), $ver );
	wp_enqueue_style( 'alify-base', $css . '/base.css', array( 'alify-bootstrap', 'alify-fonts' ), $ver );
	wp_enqueue_style( 'alify-phosphor', $uri . '/vendor/phosphor/phosphor.css', array(), '2.1.2' );
	wp_enqueue_style( 'alify-icons', $css . '/components/icons.css', array( 'alify-base', 'alify-phosphor' ), $ver );
	wp_enqueue_style( 'alify-header', $css . '/components/header.css', array( 'alify-base', 'alify-icons' ), $ver );
	wp_enqueue_style( 'alify-buttons', $css . '/components/buttons.css', array( 'alify-header' ), $ver );
	wp_enqueue_style( 'alify-footer', $css . '/components/footer.css', array( 'alify-buttons' ), $ver );
	wp_enqueue_style( 'alify-content', $css . '/pages/content.css', array( 'alify-footer' ), $ver );
	wp_enqueue_style( 'alify-site-controls', $css . '/components/site-controls.css', array( 'alify-content' ), $ver );

	wp_enqueue_script( 'alify-header', $uri . '/js/core/header.js', array(), $ver, true );
	wp_enqueue_script( 'alify-navigation', $uri . '/js/core/navigation.js', array(), $ver, true );
	wp_enqueue_script( 'alify-site-controls', $uri . '/js/core/site-controls.js', array( 'alify-navigation' ), $ver, true );

	if ( is_front_page() ) {
		wp_enqueue_style( 'alify-hero', $css . '/sections/hero.css', array( 'alify-buttons' ), $ver );
		wp_enqueue_style( 'alify-home-services', $css . '/sections/services.css', array( 'alify-hero' ), $ver );
		wp_enqueue_style( 'alify-about', $css . '/sections/about.css', array( 'alify-home-services' ), $ver );
		wp_enqueue_style( 'alify-contact', $css . '/sections/contact.css', array( 'alify-about' ), $ver );
		wp_enqueue_style( 'alify-home', $css . '/sections/home.css', array( 'alify-contact' ), $ver );
		wp_enqueue_script( 'alify-gsap', $uri . '/vendor/gsap/gsap.min.js', array(), '3.15.1', true );
		wp_enqueue_script( 'alify-home-hero', $uri . '/js/sections/hero.js', array( 'alify-gsap' ), $ver, true );
		wp_enqueue_script( 'alify-section-reveals', $uri . '/js/sections/reveal.js', array( 'alify-gsap' ), $ver, true );
		wp_enqueue_script( 'alify-home-interactions', $uri . '/js/sections/home.js', array(), $ver, true );
	}

	$collection_pages = array( 'services', 'work', 'industries', 'case-studies' );
	$collection_singles = array( 'alify_service', 'alify_work', 'alify_industry', 'alify_case_study' );
	$collection_taxonomies = array( 'alify_work_category', 'alify_work_tag', 'alify_industry_category', 'alify_case_study_category' );
	if ( is_page( $collection_pages ) || is_singular( $collection_singles ) || is_tax( $collection_taxonomies ) ) {
		wp_enqueue_style( 'alify-collections', $css . '/pages/collections.css', array( 'alify-content' ), $ver );
	}
	if ( is_page( 'services' ) ) {
		wp_enqueue_style( 'alify-page-services', $css . '/pages/services.css', array( 'alify-collections' ), $ver );
	}
	if ( is_page( 'work' ) ) {
		wp_enqueue_style( 'alify-page-work', $css . '/pages/work.css', array( 'alify-collections' ), $ver );
	}
	if ( is_page( 'industries' ) ) {
		wp_enqueue_style( 'alify-page-industries', $css . '/pages/industries.css', array( 'alify-collections' ), $ver );
	}
	if ( is_page( 'case-studies' ) ) {
		wp_enqueue_style( 'alify-page-case-studies', $css . '/pages/case-studies.css', array( 'alify-collections' ), $ver );
	}
	if ( is_singular( $collection_singles ) ) {
		wp_enqueue_style( 'alify-single-content', $css . '/pages/singles.css', array( 'alify-collections' ), $ver );
	}
	if ( is_singular( array( 'alify_service', 'alify_work' ) ) || is_page_template( array( 'page-service.php', 'page-single-project.php' ) ) ) {
		wp_enqueue_style( 'alify-acf-details', $css . '/pages/acf-details.css', array( 'alify-content' ), $ver );
	}
	if ( is_singular( 'alify_service' ) ) {
		wp_enqueue_style( 'alify-single-service', $css . '/pages/services.css', array( 'alify-single-content' ), $ver );
	}
	if ( is_singular( 'alify_work' ) ) {
		wp_enqueue_style( 'alify-single-work', $css . '/pages/work.css', array( 'alify-single-content' ), $ver );
	}
	if ( is_singular( 'alify_industry' ) ) {
		wp_enqueue_style( 'alify-single-industry', $css . '/pages/industries.css', array( 'alify-single-content' ), $ver );
	}
	if ( is_singular( 'alify_case_study' ) ) {
		wp_enqueue_style( 'alify-single-case-study', $css . '/pages/case-studies.css', array( 'alify-single-content' ), $ver );
	}

	if ( is_page( 'testimonials' ) ) {
		wp_enqueue_style( 'alify-testimonials', $css . '/pages/testimonials.css', array( 'alify-content' ), $ver );
	}
	if ( is_page( 'faqs' ) ) {
		wp_enqueue_style( 'alify-faqs', $css . '/pages/faqs.css', array( 'alify-content' ), $ver );
		wp_enqueue_script( 'alify-faqs', $uri . '/js/pages/faqs.js', array(), $ver, true );
	}
	if ( is_page( 'pricing' ) ) {
		wp_enqueue_style( 'alify-pricing', $css . '/pages/pricing.css', array( 'alify-content', 'alify-buttons' ), $ver );
	}
	if ( is_page( array( 'about', 'contact', 'process', 'blog', 'privacy-policy', 'terms-conditions' ) ) || is_home() ) {
		wp_enqueue_style( 'alify-brand-pages', $css . '/pages/brand-pages.css', array( 'alify-content', 'alify-buttons' ), $ver );
	}
	wp_enqueue_style( 'alify-flat-design', $css . '/components/flat-design.css', array( 'alify-content' ), $ver );
}
add_action( 'wp_enqueue_scripts', 'alify_enqueue_assets' );

function alify_add_theme_favicons() {
	$favicons = ALIFY_URI . '/assets/favicons/';
	printf( "\n<link rel=\"icon\" type=\"image/png\" sizes=\"32x32\" href=\"%s\">\n", esc_url( $favicons . 'favicon-32x32.png' ) );
	printf( "<link rel=\"icon\" type=\"image/png\" sizes=\"192x192\" href=\"%s\">\n", esc_url( $favicons . 'favicon-192x192.png' ) );
	printf( "<link rel=\"icon\" type=\"image/png\" sizes=\"512x512\" href=\"%s\">\n", esc_url( $favicons . 'favicon-512x512.png' ) );
	printf( "<link rel=\"apple-touch-icon\" sizes=\"180x180\" href=\"%s\">\n", esc_url( $favicons . 'apple-touch-icon.png' ) );
}
add_action( 'wp_head', 'alify_add_theme_favicons', 2 );

function alify_preload_fonts() {
	$font = ALIFY_URI . '/assets/vendor/fonts';
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>', esc_url( $font . '/manrope/manrope-latin-400-normal.woff2' ) );
	printf( "\n<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n", esc_url( $font . '/montserrat/montserrat-latin-600-normal.woff2' ) );
}
add_action( 'wp_head', 'alify_preload_fonts', 1 );
