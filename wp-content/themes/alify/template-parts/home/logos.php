<?php
/** Trusted-by logo strip. */
$logos = alify_get_home_field( 'alify_client_logos', array() );
if ( ! is_array( $logos ) ) {
	$logos = array();
}
?>
<section class="home-logos" aria-label="<?php esc_attr_e( 'Selected clients', 'alify' ); ?>">
	<div class="container home-logos-inner"><p class="home-logos-label"><?php esc_html_e( 'Good company we keep', 'alify' ); ?></p><ul class="home-logo-list">
		<?php foreach ( $logos as $logo ) : $name = is_array( $logo ) ? ( $logo['name'] ?? '' ) : $logo; $logo_image = is_array( $logo ) ? ( $logo['logo'] ?? '' ) : ''; if ( ! $name ) continue; ?>
			<li><?php if ( $logo_image ) : $image = alify_image_url( $logo_image, 'medium' ); ?><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy"><?php else : ?><span><?php echo esc_html( $name ); ?></span><?php endif; ?></li>
		<?php endforeach; ?>
		<?php if ( ! $logos ) : ?><li class="home-logo-placeholder"><?php esc_html_e( 'Trusted partnerships start here', 'alify' ); ?></li><?php endif; ?>
	</ul></div>
</section>
