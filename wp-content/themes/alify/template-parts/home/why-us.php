<?php
/** ALIFY differentiators. */
$reasons = array(
	array( 'sparkle', __( 'Senior minds, close by', 'alify' ), __( 'Work directly with the people shaping the thinking and making the work.', 'alify' ) ),
	array( 'handshake', __( 'Collaboration without ego', 'alify' ), __( 'We make room for honest conversations, shared ownership, and better ideas.', 'alify' ) ),
	array( 'compass', __( 'Clarity before noise', 'alify' ), __( 'Every decision has a reason, every detail has a job, and the work stays focused.', 'alify' ) ),
	array( 'infinity', __( 'Built for the long run', 'alify' ), __( 'We create flexible foundations that can grow with your team and ambition.', 'alify' ) ),
);
?>
<section class="home-section home-why" aria-labelledby="home-why-title"><div class="container home-why-layout"><div class="home-why-intro"><p class="eyebrow"><span class="eyebrow-mark"></span><?php esc_html_e( 'Why ALIFY', 'alify' ); ?></p><h2 id="home-why-title"><?php esc_html_e( 'Good people make better work.', 'alify' ); ?></h2><p><?php esc_html_e( 'A small, thoughtful team with the range to think big and the care to get every detail right.', 'alify' ); ?></p><a class="text-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Get to know us', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a></div><div class="why-grid">
	<?php foreach ( $reasons as $index => $reason ) : ?><article class="why-card"><span class="why-card-icon"><?php echo alify_icon( $reason[0] ); ?></span><span class="why-card-number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><h3><?php echo esc_html( $reason[1] ); ?></h3><p><?php echo esc_html( $reason[2] ); ?></p></article><?php endforeach; ?>
</div></div></section>
