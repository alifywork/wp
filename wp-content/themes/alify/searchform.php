<?php
/** Accessible search form. */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label><span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'alify' ); ?></span><input type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search…', 'placeholder', 'alify' ); ?>" value="<?php echo get_search_query(); ?>" name="s"></label>
	<button type="submit" class="search-submit"><?php esc_html_e( 'Search', 'alify' ); ?></button>
</form>
