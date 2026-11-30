<?php
/** Services cards. */
$defaults = array(
	array( 'number' => '01', 'title' => __( 'Brand strategy', 'alify' ), 'text' => __( 'Find your difference, sharpen your story, and make every move matter.', 'alify' ) ),
	array( 'number' => '02', 'title' => __( 'Visual identity', 'alify' ), 'text' => __( 'Build a distinctive brand world that feels unmistakably yours.', 'alify' ) ),
	array( 'number' => '03', 'title' => __( 'Digital experiences', 'alify' ), 'text' => __( 'Thoughtful websites and digital products made for real people.', 'alify' ) ),
);
$services = alify_get_field( 'alify_services', $defaults );
?>
<section class="services-section section-pad" id="services">
	<div class="container">
		<div class="section-heading row align-items-end gy-3" data-reveal>
			<div class="col-lg-7"><p class="eyebrow"><span class="eyebrow-mark"></span><?php esc_html_e( 'How we help', 'alify' ); ?></p><h2><?php echo esc_html( alify_get_field( 'alify_services_title', __( 'Ideas into impact.', 'alify' ) ) ); ?></h2></div>
			<div class="col-lg-4 offset-lg-1"><p class="section-intro"><?php echo esc_html( alify_get_field( 'alify_services_intro', __( 'Everything your brand needs to move forward, all under one roof.', 'alify' ) ) ); ?></p></div>
		</div>
		<div class="row g-3 service-grid">
			<?php foreach ( $services as $index => $service ) : ?><div class="col-md-6 col-lg-4" data-reveal><article class="service-card">
				<div class="service-card-top"><span class="service-number"><?php echo esc_html( $service['number'] ?? sprintf( '%02d', $index + 1 ) ); ?></span><span class="service-arrow"><?php echo alify_icon( 'arrow-up-right' ); ?></span></div>
				<h3><?php echo esc_html( $service['title'] ?? '' ); ?></h3><p><?php echo esc_html( $service['text'] ?? '' ); ?></p>
				<div class="service-line" aria-hidden="true"></div>
			</article></div><?php endforeach; ?>
		</div>
	</div>
</section>
