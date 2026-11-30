<?php
/** Idempotent demo content for every ALIFY custom post type. */

defined( 'ABSPATH' ) || exit;

define( 'ALIFY_DEMO_CONTENT_VERSION', '1.1.0' );

/** Create or find a demo taxonomy term without changing existing terms. */
function alify_demo_term_id( $taxonomy, $name, $slug ) {
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( $term instanceof WP_Term ) {
		return (int) $term->term_id;
	}
	$created = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
	if ( is_wp_error( $created ) ) {
		$term = get_term_by( 'slug', $slug, $taxonomy );
		return $term instanceof WP_Term ? (int) $term->term_id : 0;
	}
	return (int) $created['term_id'];
}

/** Store field values in a format ACF can read, including repeater fields. */
function alify_store_demo_field( $key, $name, $value, $post_id ) {
	if ( function_exists( 'update_field' ) ) {
		update_field( $key, $value, $post_id );
	} else {
		update_post_meta( $post_id, $name, $value );
	}
}

/** Demo values for the imported service detail schema. */
function alify_demo_service_fields( $intro, $benefits ) {
	return array(
		array( 'field_ee2af46e2c835', 'inner_hero', array( 'eyebrow' => __( 'ALIFY service', 'alify' ), 'description' => $intro, 'btn_link' => array( 'url' => home_url( '/contact/' ), 'title' => __( 'Discuss a project', 'alify' ) ) ) ),
		array( 'field_8cdb5768840a4', 'svc_overview', array( 'eyebrow' => __( 'The opportunity', 'alify' ), 'heading' => __( 'Built around your next move.', 'alify' ), 'lead' => $intro, 'text' => __( 'Demo content: a clear, collaborative engagement shaped around your audience and business goals.', 'alify' ), 'svc_benefits' => array_map( function ( $benefit ) { return array( 'icon' => '✳', 'title' => $benefit, 'text' => __( 'Replace this sample with a specific, approved service benefit.', 'alify' ) ); }, $benefits ) ) ),
		array( 'field_8ebbb15bed6d5', 'process_overview', array( 'eyebrow' => __( 'How we work', 'alify' ), 'heading' => __( 'A clear path from brief to progress.', 'alify' ), 'item' => array( array( 'number' => '01', 'title' => __( 'Discover', 'alify' ), 'text' => __( 'We listen, ask questions, and align on the opportunity.', 'alify' ) ), array( 'number' => '02', 'title' => __( 'Make', 'alify' ), 'text' => __( 'The team develops and refines the right solution together.', 'alify' ) ), array( 'number' => '03', 'title' => __( 'Move forward', 'alify' ), 'text' => __( 'We prepare the work to launch and create momentum.', 'alify' ) ) ) ) ),
	);
}

/** Demo values for the imported project detail schema. */
function alify_demo_project_fields( $intro, $client, $year, $role ) {
	return array(
		array( 'field_e555d17965fdb', 'inner_hero', array( 'eyebrow' => __( 'Selected work · Demo', 'alify' ), 'description' => $intro ) ),
		array( 'field_8d302ce7e6eae', 'sproj_meta', array( 'definitions' => array( array( 'term' => __( 'Client', 'alify' ), 'definition' => $client ), array( 'term' => __( 'Year', 'alify' ), 'definition' => $year ), array( 'term' => __( 'Services', 'alify' ), 'definition' => $role ) ) ) ),
		array( 'field_09dd21be99347', 'svc_overview', array( 'eyebrow' => __( 'The project', 'alify' ), 'heading' => __( 'Thoughtful work, made to matter.', 'alify' ), 'lead' => $intro, 'text' => __( 'Demo content: replace this summary with the approved project story and details.', 'alify' ) ) ),
		array( 'field_17474dbb29bd6', 'svc_projects', array( 'eyebrow' => __( 'The outcome', 'alify' ), 'heading' => __( 'Progress worth sharing.', 'alify' ), 'sproj_metrics' => array( array( 'value' => 'Demo', 'label' => __( 'Replace with a verified outcome', 'alify' ), 'note' => __( 'Sample project metric', 'alify' ) ) ) ) ),
	);
}

/** Insert a published demo entry once; never overwrite existing content. */
function alify_insert_demo_entry( $entry ) {
	$existing = get_posts( array(
		'post_type' => $entry['post_type'],
		'name' => $entry['slug'],
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'numberposts' => 1,
		'suppress_filters' => true,
	) );
	if ( $existing ) {
		$existing_id = (int) $existing[0]->ID;
		$demo_version = get_post_meta( $existing_id, '_alify_demo_content', true );
		// Add the new schema to theme-owned demo entries only; never alter ordinary content or existing new-schema edits.
		if ( $demo_version && version_compare( $demo_version, ALIFY_DEMO_CONTENT_VERSION, '<' ) && function_exists( 'get_field' ) && function_exists( 'update_field' ) ) {
			foreach ( $entry['fields'] ?? array() as $field ) {
				if ( in_array( $field[1], array( 'inner_hero', 'svc_overview', 'process_overview', 'sproj_meta', 'svc_projects' ), true ) && ! get_field( $field[1], $existing_id ) ) {
					alify_store_demo_field( $field[0], $field[1], $field[2], $existing_id );
				}
			}
			update_post_meta( $existing_id, '_alify_demo_content', ALIFY_DEMO_CONTENT_VERSION );
		}
		return $existing_id;
	}

	$post_id = wp_insert_post( array(
		'post_type' => $entry['post_type'],
		'post_status' => 'publish',
		'post_title' => $entry['title'],
		'post_name' => $entry['slug'],
		'post_content' => '',
		'post_excerpt' => __( 'Demo content — review and replace with ALIFY-approved content before launch.', 'alify' ),
		'menu_order' => isset( $entry['menu_order'] ) ? $entry['menu_order'] : 0,
		'comment_status' => 'closed',
		'ping_status' => 'closed',
	), true );
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return false;
	}

	update_post_meta( $post_id, '_alify_demo_content', ALIFY_DEMO_CONTENT_VERSION );
	if ( ! empty( $entry['fields'] ) ) {
		foreach ( $entry['fields'] as $field ) {
			alify_store_demo_field( $field[0], $field[1], $field[2], $post_id );
		}
	}
	if ( ! empty( $entry['taxonomy'] ) ) {
		$term_id = alify_demo_term_id( $entry['taxonomy'], $entry['term_name'], $entry['term_slug'] );
		if ( ! $term_id ) {
			return false;
		}
		wp_set_object_terms( $post_id, array( $term_id ), $entry['taxonomy'], false );
		if ( ! empty( $entry['primary_field'] ) ) {
			alify_store_demo_field( $entry['primary_key'], $entry['primary_field'], $term_id, $post_id );
		}
	}
	return (int) $post_id;
}

function alify_seed_demo_content() {
	$entries = array(
		// Services use the imported detail schema (not the retired legacy fields).
		array( 'post_type' => 'alify_service', 'slug' => 'demo-brand-strategy', 'title' => __( 'Demo — Brand strategy', 'alify' ), 'fields' => alify_demo_service_fields( __( 'Find a clear point of difference and turn it into a confident direction for your brand.', 'alify' ), array( __( 'Audience and category discovery', 'alify' ), __( 'Positioning and message framework', 'alify' ), __( 'Practical brand roadmap', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_service', 'slug' => 'demo-visual-identity', 'title' => __( 'Demo — Visual identity', 'alify' ), 'fields' => alify_demo_service_fields( __( 'Create a distinctive visual language that feels coherent, ownable, and ready to grow.', 'alify' ), array( __( 'Logo and identity system', 'alify' ), __( 'Color, type, and image direction', 'alify' ), __( 'Brand guidelines and rollout assets', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_service', 'slug' => 'demo-digital-experiences', 'title' => __( 'Demo — Digital experiences', 'alify' ), 'fields' => alify_demo_service_fields( __( 'Build a thoughtful website experience around the needs of your audience and business.', 'alify' ), array( __( 'Experience strategy and structure', 'alify' ), __( 'Responsive interface design', 'alify' ), __( 'Accessible, maintainable build', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_service', 'slug' => 'demo-campaigns-and-content', 'title' => __( 'Demo — Campaigns and content', 'alify' ), 'fields' => alify_demo_service_fields( __( 'Bring a clear idea to life through considered campaigns and useful content.', 'alify' ), array( __( 'Campaign platform and creative', 'alify' ), __( 'Content planning and production', 'alify' ), __( 'Launch-ready creative toolkit', 'alify' ) ) ) ),
		// Work entries retain the required route taxonomy and use imported project fields.
		array( 'post_type' => 'alify_work', 'slug' => 'demo-common-ground-identity', 'title' => __( 'Demo — Common Ground identity', 'alify' ), 'taxonomy' => 'alify_work_category', 'term_name' => __( 'Brand identity', 'alify' ), 'term_slug' => 'brand-identity', 'primary_field' => 'alify_work_primary_category', 'primary_key' => 'field_alify_work_primary_category', 'fields' => alify_demo_project_fields( __( 'A warm, flexible identity concept for an independent neighbourhood café.', 'alify' ), __( 'Demo client — Common Ground', 'alify' ), '2025', __( 'Strategy, identity, art direction', 'alify' ) ) ),
		array( 'post_type' => 'alify_work', 'slug' => 'demo-northstar-digital', 'title' => __( 'Demo — Northstar digital experience', 'alify' ), 'taxonomy' => 'alify_work_category', 'term_name' => __( 'Digital experiences', 'alify' ), 'term_slug' => 'digital-experiences', 'primary_field' => 'alify_work_primary_category', 'primary_key' => 'field_alify_work_primary_category', 'fields' => alify_demo_project_fields( __( 'An accessible digital home concept for a growing technology team.', 'alify' ), __( 'Demo client — Northstar', 'alify' ), '2025', __( 'Experience strategy, UX/UI design', 'alify' ) ) ),
		array( 'post_type' => 'alify_work', 'slug' => 'demo-morrow-campaign', 'title' => __( 'Demo — Morrow campaign', 'alify' ), 'taxonomy' => 'alify_work_category', 'term_name' => __( 'Campaigns', 'alify' ), 'term_slug' => 'campaigns', 'primary_field' => 'alify_work_primary_category', 'primary_key' => 'field_alify_work_primary_category', 'fields' => alify_demo_project_fields( __( 'A launch campaign concept built around a simple, memorable brand idea.', 'alify' ), __( 'Demo client — Morrow', 'alify' ), '2024', __( 'Campaign concept, creative direction', 'alify' ) ) ),
		// Industries.
		array( 'post_type' => 'alify_industry', 'slug' => 'demo-food-hospitality', 'title' => __( 'Demo — Food and hospitality', 'alify' ), 'taxonomy' => 'alify_industry_category', 'term_name' => __( 'Hospitality', 'alify' ), 'term_slug' => 'hospitality', 'primary_field' => 'alify_industry_primary_category', 'primary_key' => 'field_alify_industry_primary_category', 'fields' => array( array( 'field_alify_industry_intro', 'alify_industry_intro', __( 'Demo overview of brand and digital opportunities for food, drink, and hospitality teams.', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_industry', 'slug' => 'demo-technology', 'title' => __( 'Demo — Technology', 'alify' ), 'taxonomy' => 'alify_industry_category', 'term_name' => __( 'Technology', 'alify' ), 'term_slug' => 'technology', 'primary_field' => 'alify_industry_primary_category', 'primary_key' => 'field_alify_industry_primary_category', 'fields' => array( array( 'field_alify_industry_intro', 'alify_industry_intro', __( 'Demo overview of positioning and digital experience opportunities for technology teams.', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_industry', 'slug' => 'demo-health-wellbeing', 'title' => __( 'Demo — Health and wellbeing', 'alify' ), 'taxonomy' => 'alify_industry_category', 'term_name' => __( 'Health and wellbeing', 'alify' ), 'term_slug' => 'health-wellbeing', 'primary_field' => 'alify_industry_primary_category', 'primary_key' => 'field_alify_industry_primary_category', 'fields' => array( array( 'field_alify_industry_intro', 'alify_industry_intro', __( 'Demo overview of trust-led identity and accessible digital services in wellbeing.', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_industry', 'slug' => 'demo-arts-culture', 'title' => __( 'Demo — Arts and culture', 'alify' ), 'taxonomy' => 'alify_industry_category', 'term_name' => __( 'Arts and culture', 'alify' ), 'term_slug' => 'arts-culture', 'primary_field' => 'alify_industry_primary_category', 'primary_key' => 'field_alify_industry_primary_category', 'fields' => array( array( 'field_alify_industry_intro', 'alify_industry_intro', __( 'Demo overview of audience engagement and distinctive identities for cultural organisations.', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_industry', 'slug' => 'demo-education', 'title' => __( 'Demo — Education', 'alify' ), 'taxonomy' => 'alify_industry_category', 'term_name' => __( 'Education', 'alify' ), 'term_slug' => 'education', 'primary_field' => 'alify_industry_primary_category', 'primary_key' => 'field_alify_industry_primary_category', 'fields' => array( array( 'field_alify_industry_intro', 'alify_industry_intro', __( 'Demo overview of clearer communications and more useful learning experiences.', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_industry', 'slug' => 'demo-purpose-led-business', 'title' => __( 'Demo — Purpose-led business', 'alify' ), 'taxonomy' => 'alify_industry_category', 'term_name' => __( 'Purpose-led', 'alify' ), 'term_slug' => 'purpose-led', 'primary_field' => 'alify_industry_primary_category', 'primary_key' => 'field_alify_industry_primary_category', 'fields' => array( array( 'field_alify_industry_intro', 'alify_industry_intro', __( 'Demo overview of communicating a clear purpose through brand and digital touchpoints.', 'alify' ) ) ) ),
		// Case studies with explicit demo context and measurable sample metrics.
		array( 'post_type' => 'alify_case_study', 'slug' => 'demo-common-ground-case-study', 'title' => __( 'Demo — Common Ground: a clearer brand story', 'alify' ), 'taxonomy' => 'alify_case_study_category', 'term_name' => __( 'Brand transformation', 'alify' ), 'term_slug' => 'brand-transformation', 'primary_field' => 'alify_case_study_primary_category', 'primary_key' => 'field_alify_case_primary_category', 'fields' => array(
			array( 'field_alify_case_intro', 'alify_case_intro', __( 'Demo case study: a sample narrative showing how a brand strategy and identity project can be presented.', 'alify' ) ), array( 'field_alify_case_client', 'alify_case_client', __( 'Demo client — Common Ground', 'alify' ) ),
			array( 'field_alify_case_challenge', 'alify_case_challenge', '<p>Demo content: the fictional business needed a clearer story and a more consistent identity.</p>' ), array( 'field_alify_case_solution', 'alify_case_solution', '<p>Demo content: the sample solution pairs a focused positioning idea with a flexible visual system.</p>' ), array( 'field_alify_case_outcome', 'alify_case_outcome', '<p>Demo content: replace this section with verified outcomes from a real project.</p>' ),
			array( 'field_alify_case_metrics', 'alify_case_metrics', array( array( 'value' => 'Demo', 'label' => __( 'Replace with verified result', 'alify' ) ), array( 'value' => 'Demo', 'label' => __( 'Replace with verified result', 'alify' ) ) ) ),
		) ),
		array( 'post_type' => 'alify_case_study', 'slug' => 'demo-northstar-case-study', 'title' => __( 'Demo — Northstar: a more useful digital home', 'alify' ), 'taxonomy' => 'alify_case_study_category', 'term_name' => __( 'Digital growth', 'alify' ), 'term_slug' => 'digital-growth', 'primary_field' => 'alify_case_study_primary_category', 'primary_key' => 'field_alify_case_primary_category', 'fields' => array(
			array( 'field_alify_case_intro', 'alify_case_intro', __( 'Demo case study: a sample digital experience project for a fictional technology business.', 'alify' ) ), array( 'field_alify_case_client', 'alify_case_client', __( 'Demo client — Northstar', 'alify' ) ),
			array( 'field_alify_case_challenge', 'alify_case_challenge', '<p>Demo content: the product story needed to be easier to understand and navigate.</p>' ), array( 'field_alify_case_solution', 'alify_case_solution', '<p>Demo content: a clearer structure and responsive interface concept bring the story together.</p>' ), array( 'field_alify_case_outcome', 'alify_case_outcome', '<p>Demo content: replace this section with verified outcomes from a real project.</p>' ),
			array( 'field_alify_case_metrics', 'alify_case_metrics', array( array( 'value' => 'Demo', 'label' => __( 'Replace with verified result', 'alify' ) ) ) ),
		) ),
		// Testimonials are unmistakably marked as sample copy until real approval is supplied.
		array( 'post_type' => 'alify_testimonial', 'slug' => 'demo-review-maya', 'title' => __( 'Demo review — Maya R.', 'alify' ), 'fields' => array( array( 'field_alify_testimonial_quote', 'alify_testimonial_quote', __( 'DEMO COPY — Replace this sample with a client-approved testimonial before launch. This entry exists to preview the testimonials layout only.', 'alify' ) ), array( 'field_alify_testimonial_role', 'alify_testimonial_role', __( 'Sample role', 'alify' ) ), array( 'field_alify_testimonial_company', 'alify_testimonial_company', __( 'Demo profile', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_testimonial', 'slug' => 'demo-review-omar', 'title' => __( 'Demo review — Omar N.', 'alify' ), 'fields' => array( array( 'field_alify_testimonial_quote', 'alify_testimonial_quote', __( 'DEMO COPY — Replace this sample with a client-approved testimonial before launch. This entry exists to preview the testimonials layout only.', 'alify' ) ), array( 'field_alify_testimonial_role', 'alify_testimonial_role', __( 'Sample role', 'alify' ) ), array( 'field_alify_testimonial_company', 'alify_testimonial_company', __( 'Demo profile', 'alify' ) ) ) ),
		array( 'post_type' => 'alify_testimonial', 'slug' => 'demo-review-sana', 'title' => __( 'Demo review — Sana K.', 'alify' ), 'fields' => array( array( 'field_alify_testimonial_quote', 'alify_testimonial_quote', __( 'DEMO COPY — Replace this sample with a client-approved testimonial before launch. This entry exists to preview the testimonials layout only.', 'alify' ) ), array( 'field_alify_testimonial_role', 'alify_testimonial_role', __( 'Sample role', 'alify' ) ), array( 'field_alify_testimonial_company', 'alify_testimonial_company', __( 'Demo profile', 'alify' ) ) ) ),
		// FAQs.
		array( 'post_type' => 'alify_faq', 'slug' => 'demo-faq-project-types', 'title' => __( 'What kind of projects does ALIFY take on?', 'alify' ), 'fields' => array( array( 'field_alify_faq_answer', 'alify_faq_answer', '<p>We work across brand strategy, visual identity, digital experiences, campaigns, and content. This demo answer should be tailored to ALIFY’s actual services and ideal projects.</p>' ) ) ),
		array( 'post_type' => 'alify_faq', 'slug' => 'demo-faq-start', 'title' => __( 'How does a project get started?', 'alify' ), 'fields' => array( array( 'field_alify_faq_answer', 'alify_faq_answer', '<p>Start with a conversation about your goals, audience, timing, and what success should look like. We will then recommend a scope and next steps.</p>' ) ) ),
		array( 'post_type' => 'alify_faq', 'slug' => 'demo-faq-timeline', 'title' => __( 'How long does a project usually take?', 'alify' ), 'fields' => array( array( 'field_alify_faq_answer', 'alify_faq_answer', '<p>Timing depends on the scope and the decisions involved. We agree a clear schedule together before work begins.</p>' ) ) ),
		array( 'post_type' => 'alify_faq', 'slug' => 'demo-faq-team', 'title' => __( 'Who will I work with?', 'alify' ), 'fields' => array( array( 'field_alify_faq_answer', 'alify_faq_answer', '<p>You will meet the people responsible for the thinking and making, and know who to contact at each stage.</p>' ) ) ),
		array( 'post_type' => 'alify_faq', 'slug' => 'demo-faq-location', 'title' => __( 'Do you work with clients outside Karachi?', 'alify' ), 'fields' => array( array( 'field_alify_faq_answer', 'alify_faq_answer', '<p>Yes. ALIFY can collaborate remotely with teams in other cities and countries, with in-person sessions arranged where useful.</p>' ) ) ),
		array( 'post_type' => 'alify_faq', 'slug' => 'demo-faq-budget', 'title' => __( 'How do you price projects?', 'alify' ), 'fields' => array( array( 'field_alify_faq_answer', 'alify_faq_answer', '<p>Fees depend on the goals, deliverables, and timeline. We discuss the available investment and agree a scope before starting.</p>' ) ) ),
		// Pricing plans; amounts deliberately avoid invented figures.
		array( 'post_type' => 'alify_pricing', 'slug' => 'demo-brand-foundations', 'title' => __( 'Demo — Brand foundations', 'alify' ), 'fields' => array( array( 'field_alify_pricing_amount', 'alify_pricing_amount', __( 'Let’s scope it', 'alify' ) ), array( 'field_alify_pricing_period', 'alify_pricing_period', '' ), array( 'field_alify_pricing_description', 'alify_pricing_description', __( 'A focused start for teams ready to sharpen their positioning and story.', 'alify' ) ), array( 'field_alify_pricing_features', 'alify_pricing_features', array( array( 'text' => __( 'Discovery and direction', 'alify' ) ), array( 'text' => __( 'Positioning framework', 'alify' ) ), array( 'text' => __( 'Practical recommendations', 'alify' ) ) ) ), array( 'field_alify_pricing_button_label', 'alify_pricing_button_label', __( 'Start a conversation', 'alify' ) ), array( 'field_alify_pricing_button_url', 'alify_pricing_button_url', home_url( '/contact/' ) ) ) ),
		array( 'post_type' => 'alify_pricing', 'slug' => 'demo-digital-launchpad', 'title' => __( 'Demo — Digital launchpad', 'alify' ), 'fields' => array( array( 'field_alify_pricing_amount', 'alify_pricing_amount', __( 'Let’s scope it', 'alify' ) ), array( 'field_alify_pricing_period', 'alify_pricing_period', '' ), array( 'field_alify_pricing_description', 'alify_pricing_description', __( 'A considered digital presence, designed around your audience and goals.', 'alify' ) ), array( 'field_alify_pricing_features', 'alify_pricing_features', array( array( 'text' => __( 'Experience planning', 'alify' ) ), array( 'text' => __( 'Responsive design', 'alify' ) ), array( 'text' => __( 'Build and launch support', 'alify' ) ) ) ), array( 'field_alify_pricing_button_label', 'alify_pricing_button_label', __( 'Start a conversation', 'alify' ) ), array( 'field_alify_pricing_button_url', 'alify_pricing_button_url', home_url( '/contact/' ) ) ) ),
		array( 'post_type' => 'alify_pricing', 'slug' => 'demo-ongoing-partner', 'title' => __( 'Demo — Ongoing creative partner', 'alify' ), 'fields' => array( array( 'field_alify_pricing_amount', 'alify_pricing_amount', __( 'Let’s scope it', 'alify' ) ), array( 'field_alify_pricing_period', 'alify_pricing_period', '' ), array( 'field_alify_pricing_description', 'alify_pricing_description', __( 'Flexible support for teams with an ongoing stream of ideas and needs.', 'alify' ) ), array( 'field_alify_pricing_features', 'alify_pricing_features', array( array( 'text' => __( 'Agreed monthly priorities', 'alify' ) ), array( 'text' => __( 'Access to a joined-up team', 'alify' ) ), array( 'text' => __( 'Regular review and planning', 'alify' ) ) ) ), array( 'field_alify_pricing_button_label', 'alify_pricing_button_label', __( 'Start a conversation', 'alify' ) ), array( 'field_alify_pricing_button_url', 'alify_pricing_button_url', home_url( '/contact/' ) ) ) ),
	);

	$failed = false;
	foreach ( $entries as $entry ) {
		if ( ! post_type_exists( $entry['post_type'] ) || ! alify_insert_demo_entry( $entry ) ) {
			$failed = true;
		}
	}
	return ! $failed;
}

function alify_maybe_seed_demo_content() {
	$installed = get_option( 'alify_demo_content_version', '' );
	if ( $installed && version_compare( $installed, ALIFY_DEMO_CONTENT_VERSION, '>=' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	if ( alify_seed_demo_content() ) {
		update_option( 'alify_demo_content_version', ALIFY_DEMO_CONTENT_VERSION, false );
		update_option( 'alify_demo_content_seeded_at', current_time( 'mysql' ), false );
	}
}
add_action( 'admin_init', 'alify_maybe_seed_demo_content', 30 );

function alify_demo_content_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! get_option( 'alify_demo_content_seeded_at' ) || get_option( 'alify_demo_content_notice_seen' ) ) {
		return;
	}
	echo '<div class="notice notice-info is-dismissible"><p>' . esc_html__( 'ALIFY added published demo entries to the Services, Work, Industries, Case Studies, Testimonials, FAQs, and Pricing collections. Replace the marked demo copy and remove sample testimonials/results before launch.', 'alify' ) . '</p></div>';
	update_option( 'alify_demo_content_notice_seen', 1, false );
}
add_action( 'admin_notices', 'alify_demo_content_admin_notice' );
