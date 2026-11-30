<?php
/** Shared ACF-driven heading for a collection landing page. */
$page_intro = alify_get_field( 'alify_page_intro' );
$page_body  = alify_get_field( 'alify_page_body' );
?>
<header class="page-heading collection-heading">
	<p class="eyebrow"><?php echo esc_html( alify_get_field( 'alify_page_kicker', get_bloginfo( 'name' ) ) ); ?></p>
	<h1><?php the_title(); ?></h1>
	<?php if ( $page_intro ) : ?><p class="collection-intro"><?php echo esc_html( $page_intro ); ?></p><?php endif; ?>
	<?php if ( $page_body ) : ?><div class="collection-description"><?php echo wp_kses_post( $page_body ); ?></div><?php endif; ?>
</header>
