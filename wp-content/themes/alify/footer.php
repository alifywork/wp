<?php
/** Site footer. */
defined( 'ABSPATH' ) || exit;
$email = sanitize_email( alify_get_home_field( 'alify_cta_email', 'hello@alify.work' ) );
?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-main row align-items-end gy-4">
			<div class="col-lg-7">
				<a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'ALIFY home', 'alify' ); ?>"><img src="<?php echo esc_url( ALIFY_URI . '/assets/images/logo/dark-logo.png' ); ?>" alt="ALIFY" width="469" height="125" loading="lazy"></a>
				<p class="footer-note"><?php esc_html_e( 'Independent minds. Improbable ideas. Impact that lasts.', 'alify' ); ?></p>
			</div>
			<div class="col-lg-5 text-lg-end">
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => 'nav', 'container_aria_label' => __( 'Footer navigation', 'alify' ), 'menu_class' => 'footer-nav', 'fallback_cb' => false, 'depth' => 1 ) ); ?>
				<a class="footer-email" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
			</div>
		</div>
		<div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> ALIFY. <?php esc_html_e( 'Made with intention.', 'alify' ); ?></span>
			<span><?php esc_html_e( 'Karachi · Working everywhere', 'alify' ); ?></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
