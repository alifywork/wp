<?php
/** ACF Pro field groups that power the home page. */

defined( 'ABSPATH' ) || exit;

function alify_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key' => 'group_alify_home',
		'title' => __( 'ALIFY — Home page', 'alify' ),
		'fields' => array(
			array( 'key' => 'field_alify_home_tab_hero', 'label' => __( 'Hero', 'alify' ), 'type' => 'tab', 'placement' => 'top' ),
			array( 'key' => 'field_alify_eyebrow', 'label' => __( 'Eyebrow', 'alify' ), 'name' => 'alify_hero_eyebrow', 'type' => 'text', 'default_value' => 'ALIFY · Karachi & everywhere' ),
			array( 'key' => 'field_alify_title', 'label' => __( 'Headline', 'alify' ), 'name' => 'alify_hero_title', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Make your next big idea impossible to ignore.' ),
			array( 'key' => 'field_alify_lead', 'label' => __( 'Intro', 'alify' ), 'name' => 'alify_hero_intro', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'We turn ambitious brands into digital experiences people remember — and businesses people choose.' ),
			array( 'key' => 'field_alify_hero_cta', 'label' => __( 'Primary button label', 'alify' ), 'name' => 'alify_hero_cta_label', 'type' => 'text', 'default_value' => 'Start a project' ),
			array( 'key' => 'field_alify_hero_link', 'label' => __( 'Primary button link', 'alify' ), 'name' => 'alify_hero_cta_url', 'type' => 'url', 'default_value' => '#contact' ),
			array( 'key' => 'field_alify_hero_visual', 'label' => __( 'Hero poster / image', 'alify' ), 'name' => 'alify_hero_image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'large' ),
			array( 'key' => 'field_alify_hero_video', 'label' => __( 'Hero background video (optional)', 'alify' ), 'name' => 'alify_hero_video', 'type' => 'file', 'return_format' => 'url', 'mime_types' => 'mp4,webm', 'instructions' => __( 'Use a short, compressed, muted-loop video. The poster image appears before playback.', 'alify' ) ),
			array( 'key' => 'field_alify_hero_secondary_label', 'label' => __( 'Second button label', 'alify' ), 'name' => 'alify_hero_secondary_label', 'type' => 'text', 'default_value' => 'See our work' ),
			array( 'key' => 'field_alify_hero_secondary_url', 'label' => __( 'Second button link', 'alify' ), 'name' => 'alify_hero_secondary_url', 'type' => 'text', 'default_value' => '#work' ),
			array( 'key' => 'field_alify_client_logos', 'label' => __( 'Trusted-by logos', 'alify' ), 'name' => 'alify_client_logos', 'type' => 'repeater', 'layout' => 'table', 'button_label' => __( 'Add client', 'alify' ), 'sub_fields' => array(
				array( 'key' => 'field_alify_client_logo_name', 'label' => __( 'Client name', 'alify' ), 'name' => 'name', 'type' => 'text', 'required' => 1 ),
				array( 'key' => 'field_alify_client_logo_image', 'label' => __( 'Logo image (optional)', 'alify' ), 'name' => 'logo', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'thumbnail' ),
			) ),
			array( 'key' => 'field_alify_services_tab', 'label' => __( 'Services', 'alify' ), 'type' => 'tab', 'placement' => 'top' ),
			array( 'key' => 'field_alify_services_title', 'label' => __( 'Section title', 'alify' ), 'name' => 'alify_services_title', 'type' => 'text', 'default_value' => 'Ideas into impact.' ),
			array( 'key' => 'field_alify_services_intro', 'label' => __( 'Section intro', 'alify' ), 'name' => 'alify_services_intro', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Everything your brand needs to move forward, all under one roof.' ),
			array( 'key' => 'field_alify_services', 'label' => __( 'Service cards', 'alify' ), 'name' => 'alify_services', 'type' => 'repeater', 'layout' => 'row', 'button_label' => __( 'Add service', 'alify' ), 'sub_fields' => array(
				array( 'key' => 'field_alify_service_title', 'label' => __( 'Title', 'alify' ), 'name' => 'title', 'type' => 'text', 'required' => 1 ),
				array( 'key' => 'field_alify_service_text', 'label' => __( 'Description', 'alify' ), 'name' => 'text', 'type' => 'textarea', 'rows' => 2 ),
				array( 'key' => 'field_alify_service_number', 'label' => __( 'Number', 'alify' ), 'name' => 'number', 'type' => 'text' ),
				array( 'key' => 'field_alify_service_cta_url', 'label' => __( 'Service link', 'alify' ), 'name' => 'url', 'type' => 'url' ),
			) ),
			array( 'key' => 'field_alify_about_tab', 'label' => __( 'About', 'alify' ), 'type' => 'tab', 'placement' => 'top' ),
			array( 'key' => 'field_alify_about_kicker', 'label' => __( 'Kicker', 'alify' ), 'name' => 'alify_about_kicker', 'type' => 'text', 'default_value' => 'A little different, by design' ),
			array( 'key' => 'field_alify_about_title', 'label' => __( 'Title', 'alify' ), 'name' => 'alify_about_title', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Good work starts with a good question.' ),
			array( 'key' => 'field_alify_about_text', 'label' => __( 'Description', 'alify' ), 'name' => 'alify_about_text', 'type' => 'wysiwyg', 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ),
			array( 'key' => 'field_alify_about_image', 'label' => __( 'About image', 'alify' ), 'name' => 'alify_about_image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'large' ),
			array( 'key' => 'field_alify_about_stats', 'label' => __( 'Snapshot stats', 'alify' ), 'name' => 'alify_about_stats', 'type' => 'repeater', 'layout' => 'table', 'button_label' => __( 'Add stat', 'alify' ), 'sub_fields' => array(
				array( 'key' => 'field_alify_home_stat_value', 'label' => __( 'Value', 'alify' ), 'name' => 'value', 'type' => 'text' ),
				array( 'key' => 'field_alify_home_stat_label', 'label' => __( 'Label', 'alify' ), 'name' => 'label', 'type' => 'text' ),
			) ),
			array( 'key' => 'field_alify_process_steps', 'label' => __( 'Process steps', 'alify' ), 'name' => 'alify_process_steps', 'type' => 'repeater', 'layout' => 'row', 'button_label' => __( 'Add step', 'alify' ), 'sub_fields' => array(
				array( 'key' => 'field_alify_home_process_title', 'label' => __( 'Step title', 'alify' ), 'name' => 'title', 'type' => 'text', 'required' => 1 ),
				array( 'key' => 'field_alify_home_process_text', 'label' => __( 'Description', 'alify' ), 'name' => 'text', 'type' => 'textarea', 'rows' => 2 ),
			) ),
			array( 'key' => 'field_alify_cta_tab', 'label' => __( 'Contact call-to-action', 'alify' ), 'type' => 'tab', 'placement' => 'top' ),
			array( 'key' => 'field_alify_cta_title', 'label' => __( 'Title', 'alify' ), 'name' => 'alify_cta_title', 'type' => 'text', 'default_value' => 'Have a good one in mind?' ),
			array( 'key' => 'field_alify_cta_text', 'label' => __( 'Description', 'alify' ), 'name' => 'alify_cta_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Tell us what you are building. We would love to hear about it.' ),
			array( 'key' => 'field_alify_cta_email', 'label' => __( 'Email address', 'alify' ), 'name' => 'alify_cta_email', 'type' => 'email', 'default_value' => 'hello@alify.work' ),
			array( 'key' => 'field_alify_footer_cta_video', 'label' => __( 'Footer CTA background video (optional)', 'alify' ), 'name' => 'alify_footer_cta_video', 'type' => 'file', 'return_format' => 'url', 'library' => 'all', 'mime_types' => 'mp4,webm', 'instructions' => __( 'Upload a lightweight, muted-loop MP4 or WebM. If empty, a branded animated gradient is used.', 'alify' ) ),
		),
		'location' => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ),
		'menu_order' => 0,
		'position' => 'normal',
		'style' => 'seamless',
		'label_placement' => 'top',
		'instruction_placement' => 'label',
		'active' => true,
		'show_in_rest' => 0,
	) );

	acf_add_local_field_group( array(
		'key' => 'group_alify_pages',
		'title' => __( 'ALIFY — Page content', 'alify' ),
		'fields' => array(
			array( 'key' => 'field_alify_page_kicker', 'label' => __( 'Eyebrow', 'alify' ), 'name' => 'alify_page_kicker', 'type' => 'text' ),
			array( 'key' => 'field_alify_page_intro', 'label' => __( 'Intro', 'alify' ), 'name' => 'alify_page_intro', 'type' => 'textarea', 'rows' => 3 ),
			array( 'key' => 'field_alify_page_body', 'label' => __( 'Page content', 'alify' ), 'name' => 'alify_page_body', 'type' => 'wysiwyg', 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 1 ),
		),
		'location' => array( array(
			array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
			array( 'param' => 'page_type', 'operator' => '!=', 'value' => 'front_page' ),
		) ),
		'position' => 'normal', 'style' => 'seamless', 'active' => true,
	) );

	acf_add_local_field_group( array(
		'key' => 'group_alify_article',
		'title' => __( 'ALIFY — Article content', 'alify' ),
		'fields' => array(
			array( 'key' => 'field_alify_article_intro', 'label' => __( 'Article introduction', 'alify' ), 'name' => 'alify_article_intro', 'type' => 'textarea', 'rows' => 3 ),
			array( 'key' => 'field_alify_article_body', 'label' => __( 'Article body', 'alify' ), 'name' => 'alify_article_body', 'type' => 'wysiwyg', 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 1 ),
		),
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ) ),
		'position' => 'normal', 'style' => 'seamless', 'active' => true,
	) );
}
add_action( 'acf/init', 'alify_register_acf_fields' );
