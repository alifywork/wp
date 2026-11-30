<?php
/** Secure, plugin-free handling for the public inquiry form. */

defined( 'ABSPATH' ) || exit;

function alify_contact_form_redirect( $page_id, $result ) {
	$target = $page_id && 'page' === get_post_type( $page_id ) ? get_permalink( $page_id ) : home_url( '/contact/' );
	wp_safe_redirect( add_query_arg( 'contact', sanitize_key( $result ), $target ) );
	exit;
}

function alify_handle_contact_form() {
	$page_id = isset( $_POST['contact_page_id'] ) ? absint( wp_unslash( $_POST['contact_page_id'] ) ) : 0;
	$nonce   = isset( $_POST['alify_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['alify_contact_nonce'] ) ) : '';

	if ( ! $page_id || 'page' !== get_post_type( $page_id ) || ! wp_verify_nonce( $nonce, 'alify_contact_submit' ) ) {
		alify_contact_form_redirect( $page_id, 'error' );
	}

	// Quietly discard bot submissions caught by the visually-hidden honeypot.
	if ( ! empty( $_POST['website'] ) ) {
		alify_contact_form_redirect( $page_id, 'sent' );
	}

	$name    = isset( $_POST['alify_name'] ) && is_string( $_POST['alify_name'] ) ? sanitize_text_field( wp_unslash( $_POST['alify_name'] ) ) : '';
	$email   = isset( $_POST['alify_email'] ) && is_string( $_POST['alify_email'] ) ? sanitize_email( wp_unslash( $_POST['alify_email'] ) ) : '';
	$company = isset( $_POST['alify_company'] ) && is_string( $_POST['alify_company'] ) ? sanitize_text_field( wp_unslash( $_POST['alify_company'] ) ) : '';
	$message = isset( $_POST['alify_message'] ) && is_string( $_POST['alify_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['alify_message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === $message || strlen( $name ) > 150 || strlen( $company ) > 200 || strlen( $message ) > 10000 ) {
		alify_contact_form_redirect( $page_id, 'error' );
	}

	$recipient = function_exists( 'get_field' ) ? get_field( 'alify_contact_email', $page_id ) : '';
	if ( ! $recipient && function_exists( 'get_field' ) ) {
		$front_page_id = (int) get_option( 'page_on_front' );
		$recipient     = $front_page_id ? get_field( 'alify_cta_email', $front_page_id ) : '';
	}
	$recipient = sanitize_email( $recipient ? $recipient : get_option( 'admin_email' ) );
	if ( ! is_email( $recipient ) ) {
		alify_contact_form_redirect( $page_id, 'error' );
	}

	$subject = sprintf( __( 'New website inquiry from %s', 'alify' ), $name );
	$body    = sprintf( __( "Name: %1$s\nEmail: %2$s\nCompany: %3$s\n\nMessage:\n%4$s", 'alify' ), $name, $email, $company ? $company : __( 'Not provided', 'alify' ), $message );
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	$result  = wp_mail( $recipient, $subject, $body, $headers );

	alify_contact_form_redirect( $page_id, $result ? 'sent' : 'error' );
}
add_action( 'admin_post_alify_contact_submit', 'alify_handle_contact_form' );
add_action( 'admin_post_nopriv_alify_contact_submit', 'alify_handle_contact_form' );
