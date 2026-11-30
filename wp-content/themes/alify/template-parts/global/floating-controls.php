<?php
/** Floating scroll controls shared across the theme. */
defined( 'ABSPATH' ) || exit;
?>
<div class="scroll-dock" aria-label="<?php esc_attr_e( 'Page navigation controls', 'alify' ); ?>">
	<button type="button" class="scroll-dock-button" data-scroll-to="top" aria-label="<?php esc_attr_e( 'Scroll to top', 'alify' ); ?>" title="<?php esc_attr_e( 'Scroll to top', 'alify' ); ?>"><?php echo alify_icon( 'arrow-up' ); ?></button>
	<button type="button" class="scroll-dock-button" data-scroll-to="bottom" aria-label="<?php esc_attr_e( 'Scroll to bottom', 'alify' ); ?>" title="<?php esc_attr_e( 'Scroll to bottom', 'alify' ); ?>"><?php echo alify_icon( 'arrow-down' ); ?></button>
</div>
