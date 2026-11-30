<?php
/** ACF Pro fields for the theme's custom content types. */

defined( 'ABSPATH' ) || exit;

function alify_content_field( $key, $label, $name, $type, $args = array() ) {
	return array_merge(
		array(
			'key' => 'field_alify_' . $key,
			'label' => $label,
			'name' => $name,
			'type' => $type,
		),
		$args
	);
}

function alify_register_content_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$groups = array(
		'alify_service' => array(
			'key' => 'group_alify_service',
			'title' => __( 'ALIFY — Service details', 'alify' ),
			'fields' => array(
				alify_content_field( 'service_image', __( 'Cover image', 'alify' ), 'alify_service_image', 'image', array( 'return_format' => 'array', 'preview_size' => 'large' ) ),
				alify_content_field( 'service_intro', __( 'Short introduction', 'alify' ), 'alify_service_intro', 'textarea', array( 'rows' => 3 ) ),
				alify_content_field( 'service_body', __( 'Service details', 'alify' ), 'alify_service_body', 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 1 ) ),
				alify_content_field( 'service_highlights', __( 'What is included', 'alify' ), 'alify_service_highlights', 'repeater', array( 'layout' => 'table', 'button_label' => __( 'Add highlight', 'alify' ), 'sub_fields' => array(
					alify_content_field( 'service_highlight_text', __( 'Highlight', 'alify' ), 'text', 'text' ),
				) ) ),
			),
		),
		'alify_work' => array(
			'key' => 'group_alify_work',
			'title' => __( 'ALIFY — Work details', 'alify' ),
			'fields' => array(
				alify_content_field( 'work_primary_category', __( 'Primary category — URL segment', 'alify' ), 'alify_work_primary_category', 'taxonomy', array( 'taxonomy' => 'alify_work_category', 'field_type' => 'select', 'return_format' => 'id', 'add_term' => 0, 'save_terms' => 0, 'load_terms' => 0, 'allow_null' => 0, 'required' => 1, 'instructions' => __( 'Select the main category used in this item’s URL.', 'alify' ) ) ),
				alify_content_field( 'work_image', __( 'Project cover image', 'alify' ), 'alify_work_image', 'image', array( 'return_format' => 'array', 'preview_size' => 'large' ) ),
				alify_content_field( 'work_intro', __( 'Project introduction', 'alify' ), 'alify_work_intro', 'textarea', array( 'rows' => 3 ) ),
				alify_content_field( 'work_client', __( 'Client', 'alify' ), 'alify_work_client', 'text' ),
				alify_content_field( 'work_year', __( 'Year', 'alify' ), 'alify_work_year', 'text' ),
				alify_content_field( 'work_role', __( 'Our role', 'alify' ), 'alify_work_role', 'text' ),
				alify_content_field( 'work_body', __( 'Project story', 'alify' ), 'alify_work_body', 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 1 ) ),
				alify_content_field( 'work_url', __( 'Live project URL', 'alify' ), 'alify_work_url', 'url' ),
			),
		),
		'alify_industry' => array(
			'key' => 'group_alify_industry',
			'title' => __( 'ALIFY — Industry details', 'alify' ),
			'fields' => array(
				alify_content_field( 'industry_primary_category', __( 'Primary industry type — URL segment', 'alify' ), 'alify_industry_primary_category', 'taxonomy', array( 'taxonomy' => 'alify_industry_category', 'field_type' => 'select', 'return_format' => 'id', 'add_term' => 0, 'save_terms' => 0, 'load_terms' => 0, 'allow_null' => 0, 'required' => 1, 'instructions' => __( 'Select the main industry type used in this item’s URL.', 'alify' ) ) ),
				alify_content_field( 'industry_image', __( 'Cover image', 'alify' ), 'alify_industry_image', 'image', array( 'return_format' => 'array', 'preview_size' => 'large' ) ),
				alify_content_field( 'industry_intro', __( 'Introduction', 'alify' ), 'alify_industry_intro', 'textarea', array( 'rows' => 3 ) ),
				alify_content_field( 'industry_body', __( 'Industry overview', 'alify' ), 'alify_industry_body', 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 1 ) ),
				alify_content_field( 'industry_capabilities', __( 'Relevant capabilities', 'alify' ), 'alify_industry_capabilities', 'repeater', array( 'layout' => 'table', 'button_label' => __( 'Add capability', 'alify' ), 'sub_fields' => array(
					alify_content_field( 'industry_capability_text', __( 'Capability', 'alify' ), 'text', 'text' ),
				) ) ),
			),
		),
		'alify_case_study' => array(
			'key' => 'group_alify_case_study',
			'title' => __( 'ALIFY — Case study details', 'alify' ),
			'fields' => array(
				alify_content_field( 'case_primary_category', __( 'Primary category — URL segment', 'alify' ), 'alify_case_study_primary_category', 'taxonomy', array( 'taxonomy' => 'alify_case_study_category', 'field_type' => 'select', 'return_format' => 'id', 'add_term' => 0, 'save_terms' => 0, 'load_terms' => 0, 'allow_null' => 0, 'required' => 1, 'instructions' => __( 'Select the main category used in this item’s URL.', 'alify' ) ) ),
				alify_content_field( 'case_image', __( 'Case study cover image', 'alify' ), 'alify_case_image', 'image', array( 'return_format' => 'array', 'preview_size' => 'large' ) ),
				alify_content_field( 'case_intro', __( 'Case study introduction', 'alify' ), 'alify_case_intro', 'textarea', array( 'rows' => 3 ) ),
				alify_content_field( 'case_client', __( 'Client', 'alify' ), 'alify_case_client', 'text' ),
				alify_content_field( 'case_challenge', __( 'The challenge', 'alify' ), 'alify_case_challenge', 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) ),
				alify_content_field( 'case_solution', __( 'The solution', 'alify' ), 'alify_case_solution', 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) ),
				alify_content_field( 'case_outcome', __( 'The outcome', 'alify' ), 'alify_case_outcome', 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) ),
				alify_content_field( 'case_metrics', __( 'Key results', 'alify' ), 'alify_case_metrics', 'repeater', array( 'layout' => 'table', 'button_label' => __( 'Add result', 'alify' ), 'sub_fields' => array(
					alify_content_field( 'case_metric_value', __( 'Value', 'alify' ), 'value', 'text' ),
					alify_content_field( 'case_metric_label', __( 'Description', 'alify' ), 'label', 'text' ),
				) ) ),
			),
		),
		'alify_testimonial' => array(
			'key' => 'group_alify_testimonial',
			'title' => __( 'ALIFY — Testimonial details', 'alify' ),
			'fields' => array(
				alify_content_field( 'testimonial_quote', __( 'Testimonial quote', 'alify' ), 'alify_testimonial_quote', 'textarea', array( 'rows' => 5, 'required' => 1 ) ),
				alify_content_field( 'testimonial_role', __( 'Role / title', 'alify' ), 'alify_testimonial_role', 'text' ),
				alify_content_field( 'testimonial_company', __( 'Company', 'alify' ), 'alify_testimonial_company', 'text' ),
				alify_content_field( 'testimonial_portrait', __( 'Portrait', 'alify' ), 'alify_testimonial_portrait', 'image', array( 'return_format' => 'array', 'preview_size' => 'thumbnail' ) ),
			),
		),
		'alify_faq' => array(
			'key' => 'group_alify_faq',
			'title' => __( 'ALIFY — FAQ answer', 'alify' ),
			'fields' => array(
				alify_content_field( 'faq_answer', __( 'Answer', 'alify' ), 'alify_faq_answer', 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0, 'required' => 1 ) ),
			),
		),
		'alify_pricing' => array(
			'key' => 'group_alify_pricing',
			'title' => __( 'ALIFY — Pricing plan', 'alify' ),
			'fields' => array(
				alify_content_field( 'pricing_amount', __( 'Price', 'alify' ), 'alify_pricing_amount', 'text' ),
				alify_content_field( 'pricing_period', __( 'Billing period', 'alify' ), 'alify_pricing_period', 'text' ),
				alify_content_field( 'pricing_description', __( 'Plan description', 'alify' ), 'alify_pricing_description', 'textarea', array( 'rows' => 3 ) ),
				alify_content_field( 'pricing_featured', __( 'Highlight this plan', 'alify' ), 'alify_pricing_featured', 'true_false', array( 'ui' => 1, 'default_value' => 0 ) ),
				alify_content_field( 'pricing_features', __( 'Included features', 'alify' ), 'alify_pricing_features', 'repeater', array( 'layout' => 'table', 'button_label' => __( 'Add feature', 'alify' ), 'sub_fields' => array(
					alify_content_field( 'pricing_feature_text', __( 'Feature', 'alify' ), 'text', 'text' ),
				) ) ),
				alify_content_field( 'pricing_button_label', __( 'Button label', 'alify' ), 'alify_pricing_button_label', 'text', array( 'default_value' => __( 'Get started', 'alify' ) ) ),
				alify_content_field( 'pricing_button_url', __( 'Button URL', 'alify' ), 'alify_pricing_button_url', 'url' ),
			),
		),
	);

	foreach ( $groups as $post_type => $group ) {
		$group['location'] = array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => $post_type ) ) );
		$group['position'] = 'normal';
		$group['style'] = 'seamless';
		$group['label_placement'] = 'top';
		$group['active'] = true;
		acf_add_local_field_group( $group );
	}
}
add_action( 'acf/init', 'alify_register_content_acf_fields' );
