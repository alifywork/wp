<?php
/** Homepage hero. */
$eyebrow = alify_get_field( 'alify_hero_eyebrow', __( 'ALIFY · Karachi & everywhere', 'alify' ) );
$title   = alify_get_field( 'alify_hero_title', __( 'Make your next big idea impossible to ignore.', 'alify' ) );
$intro   = alify_get_field( 'alify_hero_intro', __( 'We turn ambitious brands into digital experiences people remember — and businesses people choose.', 'alify' ) );
$label   = alify_get_field( 'alify_hero_cta_label', __( 'Start a project', 'alify' ) );
$link    = alify_get_field( 'alify_hero_cta_url', '#contact' );
$secondary_label = alify_get_field( 'alify_hero_secondary_label', __( 'See our work', 'alify' ) );
$secondary_link = alify_get_field( 'alify_hero_secondary_url', '#work' );
$hero_video = alify_get_field( 'alify_hero_video' );
$hero_image = alify_get_field( 'alify_hero_image' );
$image      = alify_image_url( $hero_image );
$image_alt  = is_array( $hero_image ) && ! empty( $hero_image['alt'] ) ? $hero_image['alt'] : get_bloginfo( 'name' );
?>
<section class="hero-section">
	<div class="container hero-container">
		<div class="row hero-layout">
			<div class="col hero-copy">
				<p class="eyebrow"><span class="eyebrow-mark"></span><?php echo esc_html( $eyebrow ); ?></p>
				<h1><?php echo nl2br( esc_html( $title ) ); ?></h1>
				<p class="hero-intro"><?php echo esc_html( $intro ); ?></p>
				<div class="hero-actions"><a class="button button-primary" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $label ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a><a class="button button-outline" href="<?php echo esc_url( $secondary_link ); ?>"><?php echo esc_html( $secondary_label ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a></div>
				<div class="hero-proof"><div class="proof-avatars" aria-hidden="true"><span>A</span><span>W</span><span><?php echo alify_icon( 'plus' ); ?></span></div><p><strong><?php esc_html_e( 'Small team. Big energy.', 'alify' ); ?></strong><br><?php esc_html_e( 'Good people, doing thoughtful work.', 'alify' ); ?></p></div>
			</div>
			<div class="col hero-art-column"><div class="hero-art" aria-label="<?php esc_attr_e( 'ALIFY brand film', 'alify' ); ?>">
				<div class="hero-media-frame<?php echo ( ! $hero_video && ! $image ) ? ' hero-media-frame--workspace' : ''; ?>">
					<?php if ( $hero_video ) : ?><video class="hero-video" autoplay muted loop playsinline preload="metadata"<?php if ( $image ) : ?> poster="<?php echo esc_url( $image ); ?>"<?php endif; ?> aria-hidden="true"><source src="<?php echo esc_url( $hero_video ); ?>"></video><?php elseif ( $image ) : ?><img class="hero-custom-image" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" fetchpriority="high"><?php else : ?><img class="hero-artwork" src="<?php echo esc_url( ALIFY_URI . '/assets/images/hero-art.svg' ); ?>" alt="" fetchpriority="high"><?php endif; ?>
					<div class="hero-media-stamp"><span>ALIFY</span><small><?php esc_html_e( 'Strategy · Identity · Digital', 'alify' ); ?></small></div>
				</div>
				<div class="floating-note"><span class="note-spark"><?php echo alify_icon( 'sparkle' ); ?></span><span><?php esc_html_e( 'Built to move<br>your business forward', 'alify' ); ?></span><b><?php echo alify_icon( 'arrow-up-right' ); ?></b></div>
				<div class="art-caption"><span class="caption-dot"></span><?php esc_html_e( 'Strategy meets imagination', 'alify' ); ?></div>
			</div></div>
		</div>
		<div class="hero-bottomline"><span><?php esc_html_e( 'Strategy · Identity · Digital', 'alify' ); ?></span><span><?php esc_html_e( 'Scroll to explore', 'alify' ); ?> <?php echo alify_icon( 'arrow-down' ); ?></span></div>
	</div>
</section>
