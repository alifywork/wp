<?php
/** About section. */
$about_image = alify_get_field( 'alify_about_image' );
$image       = alify_image_url( $about_image );
$image_alt   = is_array( $about_image ) && ! empty( $about_image['alt'] ) ? $about_image['alt'] : __( 'ALIFY creative team at work', 'alify' );
$about = alify_get_field( 'alify_about_text', '<p>We believe the best work comes from bringing sharp thinking and generous collaboration together. No big-agency theatre. Just a curious team, a clear point of view, and the craft to make it real.</p>' );
$stats = alify_get_field( 'alify_about_stats', array() );
?>
<section class="about-section section-pad" id="about">
	<div class="container"><div class="row about-layout">
		<div class="col about-visual-column" data-reveal><div class="about-visual">
			<?php if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="lazy"><?php else : ?><img src="<?php echo esc_url( ALIFY_URI . '/assets/images/about-art.svg' ); ?>" alt="" loading="lazy"><?php endif; ?>
			<div class="about-stamp"><span>ALIFY</span><small><?php esc_html_e( 'Good things<br>take good people', 'alify' ); ?></small></div>
		</div></div>
		<div class="col about-copy-column about-copy" data-reveal>
			<p class="eyebrow"><span class="eyebrow-mark"></span><?php echo esc_html( alify_get_field( 'alify_about_kicker', __( 'A little different, by design', 'alify' ) ) ); ?></p>
			<h2><?php echo nl2br( esc_html( alify_get_field( 'alify_about_title', __( 'Good work starts with a good question.', 'alify' ) ) ) ); ?></h2>
			<div class="about-description"><?php echo wp_kses_post( $about ); ?></div>
			<?php if ( is_array( $stats ) && $stats ) : ?><div class="about-home-stats"><?php foreach ( array_slice( $stats, 0, 3 ) as $stat ) : ?><div class="about-home-stat"><strong data-counter="<?php echo esc_attr( preg_replace( '/[^0-9.]/', '', $stat['value'] ?? '0' ) ); ?>" data-counter-suffix="<?php echo esc_attr( preg_replace( '/[0-9.]/', '', $stat['value'] ?? '' ) ); ?>"><?php echo esc_html( $stat['value'] ?? '' ); ?></strong><span><?php echo esc_html( $stat['label'] ?? '' ); ?></span></div><?php endforeach; ?></div><?php endif; ?>
			<a class="text-link" href="#contact"><?php esc_html_e( 'Come say hello', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a>
		</div>
	</div></div>
</section>
