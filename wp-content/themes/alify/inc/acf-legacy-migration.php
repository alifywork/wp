<?php
/** Move legacy Service/Work ACF values into the imported detail schemas without overwriting current fields. */

defined( 'ABSPATH' ) || exit;

function alify_migrate_legacy_service_work_fields() {
	if ( ! current_user_can( 'manage_options' ) || ! function_exists( 'get_field' ) || ! function_exists( 'update_field' ) || get_option( 'alify_service_work_schema_migrated' ) ) {
		return;
	}

	$legacy_posts = get_posts( array(
		'post_type' => array( 'alify_service', 'alify_work' ),
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'numberposts' => -1,
		'fields' => 'ids',
		'suppress_filters' => true,
	) );
	$failed = false;

	foreach ( $legacy_posts as $post_id ) {
		$post_id = (int) $post_id;
		if ( 'alify_service' === get_post_type( $post_id ) ) {
			$intro = get_post_meta( $post_id, 'alify_service_intro', true );
			$body = get_post_meta( $post_id, 'alify_service_body', true );
			$image = get_post_meta( $post_id, 'alify_service_image', true );

			if ( ! get_field( 'inner_hero', $post_id ) && ( $intro || $image ) ) {
				$hero = array( 'eyebrow' => __( 'What we do', 'alify' ), 'description' => $intro );
				if ( $image ) { $hero['video_poster'] = $image; }
				if ( ! update_field( 'field_ee2af46e2c835', $hero, $post_id ) ) { $failed = true; }
			}
			if ( ! get_field( 'svc_overview', $post_id ) && ( $intro || $body || get_post_meta( $post_id, 'alify_service_highlights', true ) ) ) {
				$overview = array( 'eyebrow' => __( 'Service overview', 'alify' ), 'lead' => $intro, 'text' => wp_strip_all_tags( $body ) );
				$count = (int) get_post_meta( $post_id, 'alify_service_highlights', true );
				for ( $index = 0; $index < $count; $index++ ) {
					$text = get_post_meta( $post_id, 'alify_service_highlights_' . $index . '_text', true );
					if ( $text ) { $overview['svc_benefits'][] = array( 'title' => $text, 'text' => '' ); }
				}
				if ( ! update_field( 'field_8cdb5768840a4', $overview, $post_id ) ) { $failed = true; }
			}
		} elseif ( 'alify_work' === get_post_type( $post_id ) ) {
			$intro = get_post_meta( $post_id, 'alify_work_intro', true );
			$body = get_post_meta( $post_id, 'alify_work_body', true );
			$image = get_post_meta( $post_id, 'alify_work_image', true );
			if ( ! get_field( 'inner_hero', $post_id ) && ( $intro || $image ) ) {
				$hero = array( 'eyebrow' => __( 'Selected work', 'alify' ), 'description' => $intro );
				if ( $image ) { $hero['video_poster'] = $image; }
				if ( ! update_field( 'field_e555d17965fdb', $hero, $post_id ) ) { $failed = true; }
			}
			if ( ! get_field( 'sproj_meta', $post_id ) ) {
				$definitions = array();
				foreach ( array( array( __( 'Client', 'alify' ), 'alify_work_client' ), array( __( 'Year', 'alify' ), 'alify_work_year' ), array( __( 'Our role', 'alify' ), 'alify_work_role' ) ) as $legacy_field ) {
					$value = get_post_meta( $post_id, $legacy_field[1], true );
					if ( $value ) { $definitions[] = array( 'term' => $legacy_field[0], 'definition' => $value ); }
				}
				$live_url = get_post_meta( $post_id, 'alify_work_url', true );
				if ( $live_url ) { $definitions[] = array( 'term' => __( 'Live project', 'alify' ), 'definition' => '', 'link' => array( 'url' => esc_url_raw( $live_url ), 'title' => __( 'Visit project', 'alify' ), 'target' => '_blank' ) ); }
				if ( $definitions && ! update_field( 'field_8d302ce7e6eae', array( 'definitions' => $definitions ), $post_id ) ) { $failed = true; }
			}
			if ( ! get_field( 'svc_overview', $post_id ) && ( $intro || $body ) ) {
				$overview = array( 'eyebrow' => __( 'Project overview', 'alify' ), 'lead' => $intro, 'text' => wp_strip_all_tags( $body ) );
				if ( ! update_field( 'field_09dd21be99347', $overview, $post_id ) ) { $failed = true; }
			}
			if ( $image && ! get_field( 'sproj_gallery', $post_id ) ) {
				if ( ! update_field( 'field_f288976e24989', array( 'item' => array( array( 'image' => $image, 'caption' => get_the_title( $post_id ) ) ) ), $post_id ) ) { $failed = true; }
			}
		}
	}

	if ( ! $failed ) {
		update_option( 'alify_service_work_schema_migrated', '1.0.0', false );
	}
}
add_action( 'admin_init', 'alify_migrate_legacy_service_work_fields', 20 );
