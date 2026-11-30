<?php
/** Services cards. */
$defaults = array(
	array( 'number' => '01', 'title' => __( 'Brand strategy', 'alify' ), 'text' => __( 'Find your difference, sharpen your story, and make every move matter.', 'alify' ), 'url' => home_url( '/services/' ) ),
	array( 'number' => '02', 'title' => __( 'Visual identity', 'alify' ), 'text' => __( 'Build a distinctive brand world that feels unmistakably yours.', 'alify' ), 'url' => home_url( '/services/' ) ),
	array( 'number' => '03', 'title' => __( 'Digital experiences', 'alify' ), 'text' => __( 'Thoughtful websites and digital products made for real people.', 'alify' ), 'url' => home_url( '/services/' ) ),
);
$services = alify_get_field( 'alify_services', array() );
if ( ! is_array( $services ) || ! $services ) {
	$service_query = new WP_Query( array( 'post_type' => 'alify_service', 'post_status' => 'publish', 'posts_per_page' => 6, 'orderby' => 'menu_order title', 'order' => 'ASC', 'no_found_rows' => true ) );
	$services = array();
	if ( $service_query->have_posts() ) {
		while ( $service_query->have_posts() ) {
			$service_query->the_post();
			$service_hero = alify_get_field( 'inner_hero', array() ); $service_overview = alify_get_field( 'svc_overview', array() ); $services[] = array( 'number' => sprintf( '%02d', count( $services ) + 1 ), 'title' => get_the_title(), 'text' => $service_overview['lead'] ?? ( $service_hero['description'] ?? alify_get_field( 'alify_service_intro', get_the_excerpt() ) ), 'url' => get_permalink() );
		}
		wp_reset_postdata();
	} else {
		$services = $defaults;
	}
}
?>
<section class="services-section section-pad" id="services">
	<div class="container">
		<div class="section-heading row" data-reveal>
			<div class="col section-heading-main"><p class="eyebrow"><span class="eyebrow-mark"></span><?php esc_html_e( 'How we help', 'alify' ); ?></p><h2><?php echo esc_html( alify_get_field( 'alify_services_title', __( 'Ideas into impact.', 'alify' ) ) ); ?></h2></div>
			<div class="col section-heading-aside"><p class="section-intro"><?php echo esc_html( alify_get_field( 'alify_services_intro', __( 'Everything your brand needs to move forward, all under one roof.', 'alify' ) ) ); ?></p></div>
		</div>
		<div class="row service-grid">
			<?php foreach ( $services as $index => $service ) : $service_url = ! empty( $service['url'] ) ? $service['url'] : home_url( '/services/' ); ?><div class="col service-grid-item service-grid-item-<?php echo esc_attr( $index + 1 ); ?>" data-reveal><article class="service-card">
				<div class="service-card-top"><span class="service-number"><?php echo esc_html( $service['number'] ?? sprintf( '%02d', $index + 1 ) ); ?></span><span class="service-arrow"><?php echo alify_icon( 'arrow-up-right' ); ?></span></div>
				<h3><?php echo esc_html( $service['title'] ?? '' ); ?></h3><p><?php echo esc_html( $service['text'] ?? '' ); ?></p>
				<a class="service-card-cta" href="<?php echo esc_url( $service_url ); ?>"><?php esc_html_e( 'Explore service', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a>
				<div class="service-line" aria-hidden="true"></div>
			</article></div><?php endforeach; ?>
		</div>
	</div>
</section>
