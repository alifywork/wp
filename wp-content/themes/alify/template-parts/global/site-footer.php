<?php
/** Branded footer, navigation groups, and contact card. */
defined( 'ABSPATH' ) || exit;
$email         = sanitize_email( alify_get_home_field( 'alify_cta_email', 'hello@alify.work' ) );
$contact_page  = get_page_by_path( 'contact', OBJECT, 'page' );
$contact_id    = $contact_page instanceof WP_Post ? (int) $contact_page->ID : 0;
$contact_phone = $contact_id && function_exists( 'get_field' ) ? get_field( 'alify_contact_phone', $contact_id ) : '';
$contact_address = $contact_id && function_exists( 'get_field' ) ? get_field( 'alify_contact_address', $contact_id ) : '';
$discover_location = has_nav_menu( 'footer_discover' ) ? 'footer_discover' : ( has_nav_menu( 'footer' ) ? 'footer' : 'footer_discover' );
?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand-column">
				<a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'ALIFY home', 'alify' ); ?>"><img src="<?php echo esc_url( ALIFY_URI . '/assets/images/logo/dark-logo.png' ); ?>" alt="ALIFY" width="469" height="125" loading="lazy"></a>
				<p class="footer-note"><?php esc_html_e( 'Independent minds. Improbable ideas. Impact that lasts.', 'alify' ); ?></p>
				<span class="footer-location"><?php echo alify_icon( 'map-pin' ); ?><?php esc_html_e( 'Karachi · Working everywhere', 'alify' ); ?></span>
			</div>
			<div class="footer-link-column"><h2><?php esc_html_e( 'Explore', 'alify' ); ?></h2><nav aria-label="<?php esc_attr_e( 'Explore links', 'alify' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'footer_explore', 'container' => false, 'menu_class' => 'footer-link-list', 'fallback_cb' => 'alify_footer_nav_fallback', 'depth' => 1 ) ); ?></nav></div>
			<div class="footer-link-column"><h2><?php esc_html_e( 'Discover', 'alify' ); ?></h2><nav aria-label="<?php esc_attr_e( 'Discover links', 'alify' ); ?>"><?php wp_nav_menu( array( 'theme_location' => $discover_location, 'container' => false, 'menu_class' => 'footer-link-list', 'fallback_cb' => 'alify_footer_nav_fallback', 'depth' => 1 ) ); ?></nav></div>
			<div class="footer-contact-column"><h2><?php esc_html_e( 'Say hello', 'alify' ); ?></h2><div class="footer-contact-card">
				<?php if ( $email ) : ?><a class="footer-contact-email" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a><?php endif; ?>
				<?php if ( $contact_phone ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', $contact_phone ) ); ?>"><?php echo alify_icon( 'phone' ); ?><?php echo esc_html( $contact_phone ); ?></a><?php endif; ?>
				<?php if ( $contact_address ) : ?><span><?php echo alify_icon( 'map-pin' ); ?><?php echo esc_html( $contact_address ); ?></span><?php endif; ?>
				<a class="footer-contact-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact ALIFY', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a>
			</div></div>
		</div>
		<div class="footer-bottom">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> ALIFY. <?php esc_html_e( 'Made with intention.', 'alify' ); ?></span>
			<nav class="footer-legal" aria-label="<?php esc_attr_e( 'Legal links', 'alify' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'footer_legal', 'container' => false, 'menu_class' => 'footer-legal-list', 'fallback_cb' => 'alify_footer_nav_fallback', 'depth' => 1 ) ); ?></nav>
			<button class="footer-back-top" type="button" data-scroll-to="top"><?php esc_html_e( 'Back to top', 'alify' ); ?><?php echo alify_icon( 'arrow-up' ); ?></button>
		</div>
	</div>
</footer>
