<?php
/** Render the imported ACF detail-page schemas on their real singular content types. */

defined( 'ABSPATH' ) || exit;

function alify_acf_detail_link( $link, $class = 'button button-primary' ) {
	if ( ! is_array( $link ) || empty( $link['url'] ) ) {
		return '';
	}
	$label  = ! empty( $link['title'] ) ? $link['title'] : __( 'Learn more', 'alify' );
	$target = ! empty( $link['target'] ) ? $link['target'] : '_self';
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $link['url'] ) . '" target="' . esc_attr( $target ) . '"' . ( '_blank' === $target ? ' rel="noopener noreferrer"' : '' ) . '>' . esc_html( $label ) . ' ' . alify_icon( 'arrow-up-right' ) . '</a>';
}

function alify_acf_detail_heading( $data, $level = 'h2' ) {
	$data = is_array( $data ) ? $data : array();
	if ( empty( $data['eyebrow'] ) && empty( $data['heading'] ) && empty( $data['heading_accent'] ) && empty( $data['lead'] ) ) {
		return;
	}
	echo '<header class="acf-detail-heading">';
	if ( ! empty( $data['eyebrow'] ) ) {
		echo '<p class="eyebrow"><span class="eyebrow-mark"></span>' . esc_html( $data['eyebrow'] ) . '</p>';
	}
	if ( ! empty( $data['heading'] ) || ! empty( $data['heading_accent'] ) ) {
		echo '<' . tag_escape( $level ) . '>' . esc_html( $data['heading'] ?? '' );
		if ( ! empty( $data['heading_accent'] ) ) {
			echo ' <span>' . esc_html( $data['heading_accent'] ) . '</span>';
		}
		echo '</' . tag_escape( $level ) . '>';
	}
	if ( ! empty( $data['lead'] ) ) {
		echo '<p class="acf-detail-lead">' . nl2br( esc_html( $data['lead'] ) ) . '</p>';
	}
	echo '</header>';
}

function alify_acf_detail_image( $image, $class = 'acf-detail-image' ) {
	$url = alify_image_url( $image );
	if ( ! $url ) {
		return '';
	}
	$alt = is_array( $image ) && ! empty( $image['alt'] ) ? $image['alt'] : '';
	return '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy">';
}

function alify_acf_detail_hero( $hero ) {
	$hero = is_array( $hero ) ? $hero : array();
	$heading = ! empty( $hero['heading'] ) ? $hero['heading'] : get_the_title();
	$video = $hero['background_video'] ?? '';
	$video_url = is_array( $video ) ? ( $video['url'] ?? '' ) : ( is_numeric( $video ) ? wp_get_attachment_url( (int) $video ) : $video );
	$poster = alify_image_url( $hero['video_poster'] ?? '' );
	echo '<section class="acf-detail-hero">';
	if ( $video_url ) {
		echo '<video class="acf-detail-hero-media" autoplay muted loop playsinline preload="metadata"' . ( $poster ? ' poster="' . esc_url( $poster ) . '"' : '' ) . ' aria-hidden="true"><source src="' . esc_url( $video_url ) . '"></video>';
	} elseif ( $poster ) {
		echo '<div class="acf-detail-hero-media" style="background-image:url(' . esc_url( $poster ) . ')" aria-hidden="true"></div>';
	}
	echo '<div class="container acf-detail-hero-copy">';
	if ( ! empty( $hero['eyebrow'] ) ) {
		echo '<p class="eyebrow"><span class="eyebrow-mark"></span>' . esc_html( $hero['eyebrow'] ) . '</p>';
	}
	echo '<h1>' . esc_html( $heading );
	if ( ! empty( $hero['heading_accent'] ) ) {
		echo '<span>' . esc_html( $hero['heading_accent'] ) . '</span>';
	}
	echo '</h1>';
	if ( ! empty( $hero['description'] ) ) {
		echo '<p class="acf-detail-lead">' . nl2br( esc_html( $hero['description'] ) ) . '</p>';
	}
	echo '<div class="acf-detail-actions">' . alify_acf_detail_link( $hero['btn_link'] ?? array() ) . alify_acf_detail_link( $hero['cta'] ?? array(), 'button button-outline' ) . '</div>';
	echo '</div></section>';
}

function alify_acf_detail_section_start( $class, $data, $id = '' ) {
	echo '<section class="acf-detail-section ' . esc_attr( $class ) . '"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '><div class="container">';
	alify_acf_detail_heading( $data );
}

function alify_acf_detail_section_end() {
	echo '</div></section>';
}

function alify_render_service_acf_detail() {
	$hero = get_field( 'inner_hero' );
	$overview = get_field( 'svc_overview' );
	alify_acf_detail_hero( $hero );

	if ( is_array( $overview ) && array_filter( $overview ) ) {
		alify_acf_detail_section_start( 'acf-detail-overview', $overview, 'overview' );
		echo '<div class="acf-detail-copy-grid">';
		foreach ( array( 'text', 'text_2' ) as $key ) {
			if ( ! empty( $overview[ $key ] ) ) {
				echo '<div class="acf-detail-copy"><p>' . nl2br( esc_html( $overview[ $key ] ) ) . '</p></div>';
			}
		}
		echo '</div><div class="acf-detail-actions">' . alify_acf_detail_link( $overview['btn_link'] ?? array() ) . alify_acf_detail_link( $overview['link'] ?? array(), 'text-link' ) . '</div>';
		$benefits = $overview['svc_benefits'] ?? array();
		if ( $benefits ) {
			echo '<div class="acf-detail-grid acf-detail-grid--3">';
			foreach ( $benefits as $benefit ) {
				echo '<article class="acf-detail-card">' . ( ! empty( $benefit['icon'] ) ? '<span class="acf-detail-icon">' . esc_html( $benefit['icon'] ) . '</span>' : '' ) . '<h3>' . esc_html( $benefit['title'] ?? '' ) . '</h3><p>' . esc_html( $benefit['text'] ?? '' ) . '</p></article>';
			}
			echo '</div>';
		}
		alify_acf_detail_section_end();
	}

	$deliverables = get_field( 'process_deliverables' );
	if ( is_array( $deliverables ) && array_filter( $deliverables ) ) {
		alify_acf_detail_section_start( 'acf-detail-deliverables', $deliverables );
		echo '<div class="acf-detail-grid acf-detail-grid--3">';
		foreach ( $deliverables['card'] ?? array() as $index => $card ) {
			echo '<article class="acf-detail-card">' . ( ! empty( $card['icon'] ) ? '<span class="acf-detail-icon">' . esc_html( $card['icon'] ) . '</span>' : '' ) . '<span class="acf-detail-index">' . esc_html( $card['step'] ?? sprintf( '%02d', $index + 1 ) ) . '</span><h3>' . esc_html( $card['title'] ?? '' ) . '</h3>';
			if ( ! empty( $card['list'] ) ) {
				echo '<ul>'; foreach ( $card['list'] as $item ) { echo '<li>' . esc_html( $item['item_text'] ?? '' ) . '</li>'; } echo '</ul>';
			}
			echo '</article>';
		}
		echo '</div>';
		if ( ! empty( $deliverables['foot_text'] ) ) { echo '<p class="acf-detail-note">' . esc_html( $deliverables['foot_text'] ) . '</p>'; }
		alify_acf_detail_section_end();
	}

	$packages = get_field( 'svc_packages' );
	if ( is_array( $packages ) && array_filter( $packages ) ) {
		alify_acf_detail_section_start( 'acf-detail-packages', $packages );
		echo '<div class="acf-detail-grid acf-detail-grid--3">';
		foreach ( $packages['svc_package'] ?? array() as $package ) {
			echo '<article class="acf-detail-card acf-detail-package">';
			if ( ! empty( $package['tag'] ) ) { echo '<p class="eyebrow">' . esc_html( $package['tag'] ) . '</p>'; }
			echo '<h3>' . esc_html( $package['title'] ?? '' ) . '</h3>';
			if ( ! empty( $package['price'] ) ) { echo '<p class="acf-detail-price">' . nl2br( esc_html( $package['price'] ) ) . '</p>'; }
			if ( ! empty( $package['for'] ) ) { echo '<p>' . nl2br( esc_html( $package['for'] ) ) . '</p>'; }
			if ( ! empty( $package['list'] ) ) { echo '<ul>'; foreach ( $package['list'] as $item ) { echo '<li>' . esc_html( $item['item_text'] ?? '' ) . '</li>'; } echo '</ul>'; }
			echo alify_acf_detail_link( $package['link'] ?? array() );
			echo '</article>';
		}
		echo '</div>';
		alify_acf_detail_section_end();
	}

	$process = get_field( 'process_overview' );
	if ( is_array( $process ) && array_filter( $process ) ) {
		alify_acf_detail_section_start( 'acf-detail-process', $process );
		echo '<ol class="acf-detail-grid acf-detail-grid--4 acf-detail-steps">';
		foreach ( $process['item'] ?? array() as $index => $item ) {
			echo '<li class="acf-detail-card"><span class="acf-detail-index">' . esc_html( $item['number'] ?? sprintf( '%02d', $index + 1 ) ) . '</span><h3>' . esc_html( $item['title'] ?? '' ) . '</h3><p>' . esc_html( $item['text'] ?? '' ) . '</p></li>';
		}
		echo '</ol><div class="acf-detail-actions">' . alify_acf_detail_link( $process['cta'] ?? array() ) . '</div>';
		alify_acf_detail_section_end();
	}

	$tools = get_field( 'svc_tools' );
	if ( is_array( $tools ) && array_filter( $tools ) ) {
		alify_acf_detail_section_start( 'acf-detail-tools', $tools );
		echo '<ul class="acf-detail-tools-grid">'; foreach ( $tools['grid'] ?? array() as $tool ) { echo '<li><span>' . esc_html( $tool['mono'] ?? '' ) . '</span><strong>' . esc_html( $tool['name'] ?? '' ) . '</strong></li>'; } echo '</ul>';
		alify_acf_detail_section_end();
	}

	$projects = get_field( 'svc_projects' );
	if ( is_array( $projects ) && array_filter( $projects ) ) {
		alify_acf_detail_section_start( 'acf-detail-projects', $projects, 'projects' );
		if ( ! empty( $projects['svc_project'] ) ) {
			echo '<div class="acf-detail-grid acf-detail-grid--2">';
			foreach ( $projects['svc_project'] as $project ) {
				$link = $project['link'] ?? array(); $href = is_array( $link ) ? ( $link['url'] ?? '' ) : '';
				echo '<article class="acf-detail-card">';
				if ( ! empty( $project['result'] ) ) { echo '<p class="acf-detail-result">' . esc_html( $project['result'] ) . '</p>'; }
				if ( ! empty( $project['label'] ) ) { echo '<p class="eyebrow">' . esc_html( $project['label'] ) . '</p>'; }
				echo '<h3>' . ( $href ? '<a href="' . esc_url( $href ) . '">' . esc_html( $project['name'] ?? '' ) . '</a>' : esc_html( $project['name'] ?? '' ) ) . '</h3><p>' . esc_html( $project['desc'] ?? '' ) . '</p><div class="acf-detail-tags">';
				foreach ( array( 'tag', 'tag_2', 'tag_3' ) as $tag ) { if ( ! empty( $project[ $tag ] ) ) { echo '<span>' . esc_html( $project[ $tag ] ) . '</span>'; } }
				echo '</div></article>';
			}
			echo '</div>';
		}
		echo '<div class="acf-detail-actions">' . alify_acf_detail_link( $projects['cta'] ?? array() ) . '</div>';
		alify_acf_detail_section_end();
	}

	$price = get_field( 'svc_price' );
	if ( is_array( $price ) && array_filter( $price ) ) {
		alify_acf_detail_section_start( 'acf-detail-price-section', $price, 'pricing' );
		echo '<div class="acf-detail-price-panel">';
		if ( ! empty( $price['value'] ) ) { echo '<p class="acf-detail-price">' . nl2br( esc_html( $price['value'] ) ) . '</p>'; }
		if ( ! empty( $price['range'] ) ) { echo '<p>' . nl2br( esc_html( $price['range'] ) ) . '</p>'; }
		if ( ! empty( $price['note'] ) ) { echo '<p class="acf-detail-note">' . nl2br( esc_html( $price['note'] ) ) . '</p>'; }
		if ( ! empty( $price['list'] ) ) { echo '<ul>'; foreach ( $price['list'] as $item ) { echo '<li>' . esc_html( $item['item_text'] ?? '' ) . '</li>'; } echo '</ul>'; }
		echo '<div class="acf-detail-actions">' . alify_acf_detail_link( $price['btn_link'] ?? array() ) . alify_acf_detail_link( $price['link'] ?? array(), 'text-link' ) . '</div></div>';
		alify_acf_detail_section_end();
	}

	$quote = get_field( 'svc_quote' );
	if ( is_array( $quote ) && array_filter( $quote ) ) {
		alify_acf_detail_section_start( 'acf-detail-testimonial', $quote );
		if ( ! empty( $quote['google'] ) || ! empty( $quote['score'] ) || ! empty( $quote['score_text'] ) ) { echo '<p class="acf-detail-rating">' . esc_html( $quote['google'] ?? '' ) . ' ' . esc_html( $quote['score'] ?? '' ) . ' ' . esc_html( $quote['score_text'] ?? '' ) . '</p>'; }
		$tracks = $quote['track'] ?? array();
		if ( $tracks ) { echo '<div class="acf-detail-grid acf-detail-grid--2">'; foreach ( $tracks as $track ) { echo '<blockquote class="acf-detail-card"><p>“' . esc_html( $track['quote'] ?? '' ) . '”</p><footer>' . ( ! empty( $track['avatar'] ) ? '<span class="acf-detail-avatar">' . esc_html( $track['avatar'] ) . '</span>' : '' ) . '<strong>' . esc_html( $track['name'] ?? '' ) . '</strong>' . ( ! empty( $track['role'] ) ? ' <span>' . esc_html( $track['role'] ) . '</span>' : '' ) . ( ! empty( $track['source'] ) ? '<small>' . esc_html( $track['source'] ) . '</small>' : '' ) . '</footer></blockquote>'; } echo '</div>'; }
		if ( ! empty( $quote['quote'] ) ) { echo '<blockquote class="acf-detail-quote"><p>“' . esc_html( $quote['quote'] ) . '”</p><footer>' . ( ! empty( $quote['avatar'] ) ? '<span class="acf-detail-avatar">' . esc_html( $quote['avatar'] ) . '</span>' : '' ) . '<strong>' . esc_html( $quote['name'] ?? '' ) . '</strong>' . ( ! empty( $quote['role'] ) ? ' <span>' . esc_html( $quote['role'] ) . '</span>' : '' ) . ( ! empty( $quote['source'] ) ? '<small>' . esc_html( $quote['source'] ) . '</small>' : '' ) . '</footer></blockquote>'; }
		if ( ! empty( $quote['status'] ) ) { echo '<p class="acf-detail-note">' . nl2br( esc_html( $quote['status'] ) ) . '</p>'; }
		echo '<div class="acf-detail-actions">' . alify_acf_detail_link( $quote['link'] ?? array(), 'text-link' ) . '</div>';
		alify_acf_detail_section_end();
	}

	$faq = get_field( 'home_faq' );
	if ( is_array( $faq ) && array_filter( $faq ) ) {
		alify_acf_detail_section_start( 'acf-detail-faq', $faq, 'faq' );
		if ( ! empty( $faq['panel_title'] ) || ! empty( $faq['panel_text'] ) ) { echo '<div class="acf-detail-faq-panel"><h3>' . esc_html( $faq['panel_title'] ?? '' ) . '</h3><p>' . nl2br( esc_html( $faq['panel_text'] ?? '' ) ) . '</p><div class="acf-detail-actions">' . alify_acf_detail_link( $faq['btn_link'] ?? array() ) . alify_acf_detail_link( $faq['link'] ?? array(), 'text-link' ) . '</div></div>'; }
		if ( ! empty( $faq['row'] ) ) { echo '<div class="acf-detail-faq-list">'; foreach ( $faq['row'] as $row ) { echo '<details><summary>' . ( ! empty( $row['index'] ) ? '<span>' . esc_html( $row['index'] ) . '</span>' : '' ) . esc_html( $row['title'] ?? '' ) . '</summary><p>' . nl2br( esc_html( $row['text'] ?? '' ) ) . '</p></details>'; } echo '</div>'; }
		alify_acf_detail_section_end();
	}

	$related = get_field( 'svc_related' );
	if ( is_array( $related ) && array_filter( $related ) ) {
		alify_acf_detail_section_start( 'acf-detail-related', $related, 'related-services' );
		$slides = $related['service_slide'] ?? array(); $cards = $related['services_card'] ?? array();
		if ( $slides || $cards ) { echo '<div class="acf-detail-grid acf-detail-grid--3">'; }
		foreach ( $slides as $slide ) { $url = alify_image_url( $slide['image'] ?? '' ); $link = $slide['arrow'] ?? array(); echo '<article class="acf-detail-card">' . alify_acf_detail_image( $slide['image'] ?? '' ) . '<h3>' . esc_html( $slide['title'] ?? '' ) . '</h3><p>' . esc_html( $slide['excerpt'] ?? '' ) . '</p>' . alify_acf_detail_link( $link, 'text-link' ) . '</article>'; }
		foreach ( $cards as $card ) { echo '<article class="acf-detail-card"><h3>' . esc_html( $card['title'] ?? '' ) . '</h3><p>' . esc_html( $card['text'] ?? '' ) . '</p>' . alify_acf_detail_link( $card['link'] ?? array(), 'text-link' ) . ( ! empty( $card['foot_text'] ) ? '<small class="acf-detail-note">' . esc_html( $card['foot_text'] ) . '</small>' : '' ) . '</article>'; }
		if ( $slides || $cards ) { echo '</div>'; }
		alify_acf_detail_section_end();
	}
}

function alify_render_project_acf_detail() {
	$hero = get_field( 'inner_hero' );
	$meta = get_field( 'sproj_meta' );
	$overview = get_field( 'svc_overview' );
	alify_acf_detail_hero( $hero );

	if ( is_array( $meta ) && ! empty( $meta['definitions'] ) ) {
		echo '<section class="acf-detail-section acf-detail-meta"><div class="container"><dl class="acf-detail-definitions">';
		foreach ( $meta['definitions'] as $definition ) {
			echo '<div><dt>' . esc_html( $definition['term'] ?? '' ) . '</dt><dd>' . nl2br( esc_html( $definition['definition'] ?? '' ) ) . ( ! empty( $definition['link'] ) ? '<span>' . alify_acf_detail_link( $definition['link'], 'text-link' ) . '</span>' : '' ) . '</dd></div>';
		}
		echo '</dl></div></section>';
	}
	if ( is_array( $overview ) && array_filter( $overview ) ) {
		alify_acf_detail_section_start( 'acf-detail-overview', $overview, 'overview' );
		echo '<div class="acf-detail-copy-grid">'; foreach ( array( 'text', 'text_2' ) as $key ) { if ( ! empty( $overview[ $key ] ) ) { echo '<div class="acf-detail-copy"><p>' . nl2br( esc_html( $overview[ $key ] ) ) . '</p></div>'; } } echo '</div><div class="acf-detail-actions">' . alify_acf_detail_link( $overview['btn_link'] ?? array() ) . alify_acf_detail_link( $overview['link'] ?? array(), 'text-link' ) . '</div>';
		if ( ! empty( $overview['svc_benefits'] ) ) { echo '<div class="acf-detail-grid acf-detail-grid--3">'; foreach ( $overview['svc_benefits'] as $benefit ) { echo '<article class="acf-detail-card">' . ( ! empty( $benefit['icon'] ) ? '<span class="acf-detail-icon">' . esc_html( $benefit['icon'] ) . '</span>' : '' ) . '<h3>' . esc_html( $benefit['title'] ?? '' ) . '</h3><p>' . esc_html( $benefit['text'] ?? '' ) . '</p></article>'; } echo '</div>'; }
		alify_acf_detail_section_end();
	}

	$process = get_field( 'process_overview' );
	if ( is_array( $process ) && array_filter( $process ) ) {
		alify_acf_detail_section_start( 'acf-detail-process', $process );
		echo '<ol class="acf-detail-grid acf-detail-grid--4 acf-detail-steps">'; foreach ( $process['item'] ?? array() as $index => $item ) { echo '<li class="acf-detail-card"><span class="acf-detail-index">' . esc_html( $item['number'] ?? sprintf( '%02d', $index + 1 ) ) . '</span><h3>' . esc_html( $item['title'] ?? '' ) . '</h3><p>' . esc_html( $item['text'] ?? '' ) . '</p></li>'; } echo '</ol><div class="acf-detail-actions">' . alify_acf_detail_link( $process['cta'] ?? array() ) . '</div>';
		alify_acf_detail_section_end();
	}

	$gallery = get_field( 'sproj_gallery' );
	if ( is_array( $gallery ) && array_filter( $gallery ) ) {
		alify_acf_detail_section_start( 'acf-detail-gallery', $gallery, 'gallery' );
		if ( ! empty( $gallery['item'] ) ) { echo '<div class="acf-detail-gallery-grid">'; foreach ( $gallery['item'] as $item ) { echo '<figure class="acf-detail-gallery-item">' . alify_acf_detail_image( $item['image'] ?? '', 'acf-detail-image' ) . ( ! empty( $item['caption'] ) ? '<figcaption>' . esc_html( $item['caption'] ) . '</figcaption>' : '' ) . '</figure>'; } echo '</div>'; }
		if ( ! empty( $gallery['hint_text'] ) ) { echo '<p class="acf-detail-note">' . esc_html( $gallery['hint_text'] ) . '</p>'; }
		alify_acf_detail_section_end();
	}

	$metrics = get_field( 'svc_projects' );
	if ( is_array( $metrics ) && array_filter( $metrics ) ) {
		alify_acf_detail_section_start( 'acf-detail-metrics', $metrics, 'results' );
		if ( ! empty( $metrics['sproj_metrics'] ) ) { echo '<div class="acf-detail-grid acf-detail-grid--3">'; foreach ( $metrics['sproj_metrics'] as $metric ) { echo '<article class="acf-detail-metric"><strong>' . esc_html( $metric['value'] ?? '' ) . '</strong><span>' . esc_html( $metric['label'] ?? '' ) . '</span>' . ( ! empty( $metric['note'] ) ? '<small>' . esc_html( $metric['note'] ) . '</small>' : '' ) . '</article>'; } echo '</div>'; }
		alify_acf_detail_section_end();
	}

	$quote = get_field( 'svc_quote' );
	if ( is_array( $quote ) && array_filter( $quote ) ) {
		alify_acf_detail_section_start( 'acf-detail-testimonial', $quote );
		if ( ! empty( $quote['quote'] ) ) { echo '<blockquote class="acf-detail-quote"><p>“' . esc_html( $quote['quote'] ) . '”</p><footer>' . ( ! empty( $quote['avatar'] ) ? '<span class="acf-detail-avatar">' . esc_html( $quote['avatar'] ) . '</span>' : '' ) . '<strong>' . esc_html( $quote['name'] ?? '' ) . '</strong>' . ( ! empty( $quote['role'] ) ? ' <span>' . esc_html( $quote['role'] ) . '</span>' : '' ) . ( ! empty( $quote['source'] ) ? '<small>' . esc_html( $quote['source'] ) . '</small>' : '' ) . '</footer></blockquote>'; }
		echo '<div class="acf-detail-actions">' . alify_acf_detail_link( $quote['link'] ?? array(), 'text-link' ) . '</div>';
		alify_acf_detail_section_end();
	}

	$pager = get_field( 'sproj_pager' );
	if ( is_array( $pager ) && array_filter( $pager ) ) {
		echo '<nav class="acf-detail-pager container" aria-label="' . esc_attr__( 'Project navigation', 'alify' ) . '">';
		foreach ( $pager['link'] ?? array() as $item ) { $link = $item['link'] ?? array(); $title = is_array( $link ) && ! empty( $link['url'] ); if ( $title ) { echo '<a class="acf-detail-pager-link" href="' . esc_url( $link['url'] ) . '"><span>' . esc_html( $item['dir'] ?? '' ) . '</span><strong>' . esc_html( $item['name'] ?? $link['title'] ?? '' ) . '</strong><small>' . esc_html( $item['meta'] ?? '' ) . '</small></a>'; } }
		if ( ! empty( $pager['all'] ) ) { echo '<p>' . alify_acf_detail_link( array( 'url' => home_url( '/work/' ), 'title' => $pager['all'] ), 'text-link' ) . '</p>'; }
		echo '</nav>';
	}

	$related = get_field( 'sproj_related' );
	if ( is_array( $related ) && array_filter( $related ) ) {
		alify_acf_detail_section_start( 'acf-detail-related', $related, 'related-projects' );
		if ( ! empty( $related['featured_project_card'] ) ) { echo '<div class="acf-detail-grid acf-detail-grid--3">'; foreach ( $related['featured_project_card'] as $card ) { $link = $card['link'] ?? array(); echo '<article class="acf-detail-card">' . alify_acf_detail_image( $card['image'] ?? '' ) . ( ! empty( $card['index'] ) ? '<span class="acf-detail-index">' . esc_html( $card['index'] ) . '</span>' : '' ) . ( ! empty( $card['category'] ) ? '<p class="eyebrow">' . esc_html( $card['category'] ) . '</p>' : '' ) . '<h3>' . esc_html( $card['title'] ?? '' ) . '</h3><p>' . esc_html( $card['text'] ?? '' ) . '</p>' . alify_acf_detail_link( $link, 'text-link' ) . '</article>'; } echo '</div>'; }
		alify_acf_detail_section_end();
	}
}
