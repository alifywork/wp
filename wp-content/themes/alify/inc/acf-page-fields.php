<?php
/** ACF Pro fields for the ALIFY About, Contact, and Process Pages. */

defined( 'ABSPATH' ) || exit;

function alify_register_page_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$page_groups = array(
		'about' => array(
			'key' => 'group_alify_about_page',
			'title' => __( 'ALIFY — About page details', 'alify' ),
			'fields' => array(
				alify_content_field( 'about_page_image', __( 'About image', 'alify' ), 'alify_about_page_image', 'image', array( 'return_format' => 'array', 'preview_size' => 'large' ) ),
				alify_content_field( 'about_page_stats', __( 'About details', 'alify' ), 'alify_about_page_stats', 'repeater', array( 'layout' => 'table', 'button_label' => __( 'Add fact', 'alify' ), 'sub_fields' => array(
					alify_content_field( 'about_stat_value', __( 'Value', 'alify' ), 'value', 'text' ),
					alify_content_field( 'about_stat_label', __( 'Description', 'alify' ), 'label', 'text' ),
				) ) ),
			),
		),
		'contact' => array(
			'key' => 'group_alify_contact_page',
			'title' => __( 'ALIFY — Contact page details', 'alify' ),
			'fields' => array(
				alify_content_field( 'contact_email', __( 'Contact email', 'alify' ), 'alify_contact_email', 'email', array( 'default_value' => 'hello@alify.work' ) ),
				alify_content_field( 'contact_phone', __( 'Phone / WhatsApp', 'alify' ), 'alify_contact_phone', 'text' ),
				alify_content_field( 'contact_address', __( 'Location', 'alify' ), 'alify_contact_address', 'text' ),
				alify_content_field( 'contact_form_heading', __( 'Form heading', 'alify' ), 'alify_contact_form_heading', 'text', array( 'default_value' => __( 'Tell us about your project', 'alify' ) ) ),
				alify_content_field( 'contact_form_button', __( 'Form button label', 'alify' ), 'alify_contact_form_button', 'text', array( 'default_value' => __( 'Send inquiry', 'alify' ) ) ),
			),
		),
		'process' => array(
			'key' => 'group_alify_process_page',
			'title' => __( 'ALIFY — Process page details', 'alify' ),
			'fields' => array(
				alify_content_field( 'process_steps', __( 'Project steps', 'alify' ), 'alify_process_steps', 'repeater', array( 'layout' => 'row', 'button_label' => __( 'Add step', 'alify' ), 'sub_fields' => array(
					alify_content_field( 'process_step_title', __( 'Step title', 'alify' ), 'title', 'text', array( 'required' => 1 ) ),
					alify_content_field( 'process_step_text', __( 'Step description', 'alify' ), 'text', 'textarea', array( 'rows' => 2 ) ),
				) ) ),
			),
		),
	);

	foreach ( $page_groups as $slug => $group ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $page instanceof WP_Post ) {
			continue;
		}
		$group['location'] = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $page->ID ) ) );
		$group['position'] = 'normal';
		$group['style'] = 'seamless';
		$group['label_placement'] = 'top';
		$group['active'] = true;
		acf_add_local_field_group( $group );
	}
}
add_action( 'acf/init', 'alify_register_page_acf_fields' );
