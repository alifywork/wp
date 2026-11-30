<?php
/** Contact call to action. */
$email = sanitize_email( alify_get_field( 'alify_cta_email', 'hello@alify.work' ) );
?>
<section class="contact-section section-pad" id="contact">
	<div class="container"><div class="contact-panel" data-reveal>
		<div class="contact-orbit orbit-one" aria-hidden="true"></div><div class="contact-orbit orbit-two" aria-hidden="true"></div>
		<div class="contact-content"><p class="eyebrow eyebrow-light"><span class="eyebrow-mark"></span><?php esc_html_e( 'The next move is yours', 'alify' ); ?></p>
		<h2><?php echo esc_html( alify_get_field( 'alify_cta_title', __( 'Have a good one in mind?', 'alify' ) ) ); ?></h2>
		<p><?php echo esc_html( alify_get_field( 'alify_cta_text', __( 'Tell us what you are building. We would love to hear about it.', 'alify' ) ) ); ?></p>
		<a class="button button-light" href="mailto:<?php echo esc_attr( $email ); ?>"><?php esc_html_e( 'Let’s make it happen', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a></div>
		<img class="contact-logo" src="<?php echo esc_url( ALIFY_URI . '/assets/images/logo/light-logo.png' ); ?>" alt="" width="469" height="125" loading="lazy" aria-hidden="true">
		<div class="contact-side-note" aria-hidden="true">STUDIO · KARACHI · EVERYWHERE</div>
	</div></div>
</section>
