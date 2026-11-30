<?php
/** ACF field access helpers retained for the minimal WordPress templates. */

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
