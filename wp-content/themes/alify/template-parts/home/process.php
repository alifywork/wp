<?php
/** Process overview. */
$steps = alify_get_home_field( 'alify_process_steps', array() );
if ( ! is_array( $steps ) || ! $steps ) {
	$steps = array(
		array( 'title' => __( 'Get curious', 'alify' ), 'text' => __( 'We listen closely, ask better questions, and get to the heart of what matters.', 'alify' ) ),
		array( 'title' => __( 'Find the focus', 'alify' ), 'text' => __( 'Together, we set a clear direction and make a plan with purpose.', 'alify' ) ),
		array( 'title' => __( 'Make it real', 'alify' ), 'text' => __( 'Our team brings the right people and craft to turn the plan into progress.', 'alify' ) ),
		array( 'title' => __( 'Keep it moving', 'alify' ), 'text' => __( 'We launch, learn, and help your next chapter keep getting better.', 'alify' ) ),
	);
}
?>
<section class="home-section home-process" id="process" aria-labelledby="home-process-title"><div class="container"><div class="home-section-heading"><div><p class="eyebrow"><span class="eyebrow-mark"></span><?php esc_html_e( 'A good way of working', 'alify' ); ?></p><h2 id="home-process-title"><?php esc_html_e( 'Clear steps. Good momentum.', 'alify' ); ?></h2></div><p><?php esc_html_e( 'No mystery, no unnecessary theatre. Just a thoughtful process that gets the right work out into the world.', 'alify' ); ?></p></div><ol class="process-grid">
	<?php foreach ( array_slice( $steps, 0, 5 ) as $index => $step ) : ?><li class="process-card"><span class="process-count"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><h3><?php echo esc_html( $step['title'] ?? '' ); ?></h3><p><?php echo esc_html( $step['text'] ?? '' ); ?></p></li><?php endforeach; ?>
</ol></div></section>
