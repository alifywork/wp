<?php
/** Site-wide closing CTA with optional background video. */
defined( 'ABSPATH' ) || exit;
$footer_video = alify_get_home_field( 'alify_footer_cta_video', '' );
?>
<section class="footer-cta" id="contact" aria-labelledby="footer-cta-title">
	<div class="footer-cta-media" aria-hidden="true">
		<?php if ( $footer_video ) : ?><video class="footer-cta-video" autoplay muted loop playsinline preload="metadata" tabindex="-1"><source src="<?php echo esc_url( $footer_video ); ?>"></video><?php endif; ?>
		<span class="footer-cta-glow footer-cta-glow-one"></span><span class="footer-cta-glow footer-cta-glow-two"></span>
	</div>
	<div class="container footer-cta-inner" id="final-cta">
		<div class="footer-cta-copy"><p class="eyebrow eyebrow-light"><?php esc_html_e( 'ALIFY · LET’S MAKE IT MATTER', 'alify' ); ?></p><h2 id="footer-cta-title"><?php echo esc_html( alify_get_home_field( 'alify_cta_title', __( 'Have a bold idea?', 'alify' ) ) ); ?></h2><p><?php echo esc_html( alify_get_home_field( 'alify_cta_text', __( 'Tell us what you are building. We would love to hear about it.', 'alify' ) ) ); ?></p><a class="button button-light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Let’s get started', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a></div>
		<span class="footer-cta-mark" aria-hidden="true"><?php echo alify_icon( 'arrow-up-right' ); ?></span>
	</div>
</section>
