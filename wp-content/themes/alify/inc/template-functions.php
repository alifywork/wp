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

function alify_nav_fallback() {
	echo '<ul class="navbar-nav ms-lg-auto align-items-lg-center gap-lg-4">';
	echo '<li class="nav-item"><a class="nav-link" href="' . esc_url( home_url( '/services/' ) ) . '">' . esc_html__( 'Services', 'alify' ) . '</a></li>';
	echo '<li class="nav-item"><a class="nav-link" href="' . esc_url( home_url( '/work/' ) ) . '">' . esc_html__( 'Work', 'alify' ) . '</a></li>';
	echo '<li class="nav-item"><a class="nav-link" href="' . esc_url( home_url( '/#about' ) ) . '">' . esc_html__( 'About', 'alify' ) . '</a></li>';
	echo '<li class="nav-item"><a class="nav-link" href="' . esc_url( home_url( '/#contact' ) ) . '">' . esc_html__( 'Contact', 'alify' ) . '</a></li>';
	echo '</ul>';
}
