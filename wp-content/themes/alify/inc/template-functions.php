<?php
/** Small template utilities. */

defined( 'ABSPATH' ) || exit;

function alify_get_field( $name, $fallback = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $name );
		if ( null !== $value && false !== $value && '' !== $value && array() !== $value ) {
			return $value;
		}
	}
	return $fallback;
}

function alify_icon( $name, $extra_class = '' ) {
	$name = sanitize_html_class( $name );
	$extra_class = sanitize_html_class( $extra_class );
	if ( ! $name ) {
		return '';
	}
	return sprintf( '<i class="ph ph-%1$s%2$s" aria-hidden="true"></i>', esc_attr( $name ), $extra_class ? ' ' . esc_attr( $extra_class ) : '' );
}

function alify_get_home_field( $name, $fallback = '' ) {
	$front_page_id = (int) get_option( 'page_on_front' );
	if ( $front_page_id && function_exists( 'get_field' ) ) {
		$value = get_field( $name, $front_page_id );
		if ( null !== $value && false !== $value && '' !== $value && array() !== $value ) {
			return $value;
		}
	}
	return $fallback;
}

function alify_image_url( $image, $size = 'large' ) {
	if ( is_array( $image ) && ! empty( $image['sizes'][ $size ] ) ) {
		return $image['sizes'][ $size ];
	}
	if ( is_array( $image ) && ! empty( $image['url'] ) ) {
		return $image['url'];
	}
	if ( is_numeric( $image ) ) {
		$url = wp_get_attachment_image_url( (int) $image, $size );
		return $url ? $url : '';
	}
	return is_string( $image ) ? $image : '';
}

function alify_acf_excerpt( $excerpt, $post ) {
	if ( ! empty( $excerpt ) || ! function_exists( 'get_field' ) || ! ( $post instanceof WP_Post ) ) {
		return $excerpt;
	}
	$intro = get_field( 'alify_article_intro', $post->ID );
	if ( ! $intro ) {
		$intro = get_field( 'alify_article_body', $post->ID );
	}
	return $intro ? wp_trim_words( wp_strip_all_tags( $intro ), 26 ) : $excerpt;
}
add_filter( 'get_the_excerpt', 'alify_acf_excerpt', 10, 2 );

function alify_nav_fallback( $args = null ) {
	$menu_class = is_object( $args ) && ! empty( $args->menu_class ) ? $args->menu_class : 'primary-nav-list';
	$services   = get_posts( array( 'post_type' => 'alify_service', 'post_status' => 'publish', 'numberposts' => 6, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	$industries = get_terms( array( 'taxonomy' => 'alify_industry_category', 'hide_empty' => true, 'number' => 6, 'orderby' => 'name', 'order' => 'ASC' ) );

	echo '<ul class="' . esc_attr( $menu_class ) . '">';
	echo '<li class="primary-nav-item menu-item-has-children"><a class="primary-nav-link" href="' . esc_url( home_url( '/services/' ) ) . '">' . esc_html__( 'Services', 'alify' ) . '</a><ul class="sub-menu"><li><a href="' . esc_url( home_url( '/services/' ) ) . '">' . esc_html__( 'All services', 'alify' ) . '</a></li>';
	foreach ( $services as $service ) {
		echo '<li><a href="' . esc_url( get_permalink( $service ) ) . '">' . esc_html( get_the_title( $service ) ) . '</a></li>';
	}
	echo '</ul></li>';
	echo '<li class="primary-nav-item menu-item-has-children"><a class="primary-nav-link" href="' . esc_url( home_url( '/industries/' ) ) . '">' . esc_html__( 'Industries', 'alify' ) . '</a><ul class="sub-menu"><li><a href="' . esc_url( home_url( '/industries/' ) ) . '">' . esc_html__( 'All industries', 'alify' ) . '</a></li>';
	if ( ! is_wp_error( $industries ) ) {
		foreach ( $industries as $industry ) {
			$term_link = get_term_link( $industry );
			if ( ! is_wp_error( $term_link ) ) {
				echo '<li><a href="' . esc_url( $term_link ) . '">' . esc_html( $industry->name ) . '</a></li>';
			}
		}
	}
	echo '</ul></li>';
	echo '<li class="primary-nav-item"><a class="primary-nav-link" href="' . esc_url( home_url( '/work/' ) ) . '">' . esc_html__( 'Work', 'alify' ) . '</a></li>';
	echo '<li class="primary-nav-item"><a class="primary-nav-link" href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'Blog', 'alify' ) . '</a></li>';
	echo '<li class="primary-nav-item"><a class="primary-nav-link" href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'alify' ) . '</a></li>';
	echo '</ul>';
}

function alify_footer_nav_fallback( $args = null ) {
	$location = is_object( $args ) && ! empty( $args->theme_location ) ? $args->theme_location : '';
	$menu_class = is_object( $args ) && ! empty( $args->menu_class ) ? $args->menu_class : 'footer-link-list';
	$links = array(
		'footer_explore' => array(
			array( 'Services', 'services' ), array( 'Work', 'work' ), array( 'Case Studies', 'case-studies' ), array( 'Blog', 'blog' ),
		),
		'footer_discover' => array(
			array( 'About', 'about' ), array( 'Industries', 'industries' ), array( 'Our Process', 'process' ), array( 'Testimonials', 'testimonials' ), array( 'FAQs', 'faqs' ), array( 'Pricing', 'pricing' ),
		),
		'footer_legal' => array(
			array( 'Privacy Policy', 'privacy-policy' ), array( 'Terms & Conditions', 'terms-conditions' ),
		),
	);
	$items = isset( $links[ $location ] ) ? $links[ $location ] : array();

	echo '<ul class="' . esc_attr( $menu_class ) . '">';
	foreach ( $items as $item ) {
		$page = get_page_by_path( $item[1], OBJECT, 'page' );
		if ( ! $page instanceof WP_Post || 'publish' !== $page->post_status ) {
			continue;
		}
		echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $item[0] ) . '</a></li>';
	}
	echo '</ul>';
}
