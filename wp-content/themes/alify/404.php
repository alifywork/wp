<?php
/** Not-found template; optional copy is configured on the 404 Page Content draft. */
defined( 'ABSPATH' ) || exit;
$not_found_page = get_page_by_path( '404-content', OBJECT, 'page' );
$settings_id = $not_found_page instanceof WP_Post ? $not_found_page->ID : 0;
$hero = $settings_id && function_exists( 'get_field' ) ? get_field( 'inner_hero', $settings_id ) : array();
$search = $settings_id && function_exists( 'get_field' ) ? get_field( 'error_search', $settings_id ) : array();
$links = $settings_id && function_exists( 'get_field' ) ? get_field( 'error_links', $settings_id ) : array();
$cta = $settings_id && function_exists( 'get_field' ) ? get_field( 'error_cta', $settings_id ) : array();
$hero = is_array( $hero ) ? $hero : array();
$search = is_array( $search ) ? $search : array();
$links = is_array( $links ) ? $links : array();
$cta = is_array( $cta ) ? $cta : array();
get_header();
?>
<main id="main-content" class="container error-404">
	<p class="eyebrow"><?php echo esc_html( $hero['eyebrow'] ?? __( 'A little off track', 'alify' ) ); ?></p>
	<h1><?php echo esc_html( $hero['code'] ?? '404' ); ?></h1>
	<h2><?php echo esc_html( $hero['heading'] ?? __( 'This page took a different turn.', 'alify' ) ); ?></h2>
	<p class="error-404-description"><?php echo esc_html( $hero['description'] ?? __( 'Let’s get you back to something good.', 'alify' ) ); ?></p>
	<?php if ( ! empty( $search['heading'] ) ) : ?><h3 class="error-404-search-title"><?php echo esc_html( $search['heading'] ); ?></h3><?php endif; ?>
	<?php get_search_form(); ?>
	<?php if ( ! empty( $search['suggested_searches'] ) && is_array( $search['suggested_searches'] ) ) : ?><ul class="error-404-suggestions"><?php foreach ( $search['suggested_searches'] as $suggestion ) : $term = $suggestion['text'] ?? ''; if ( ! $term ) continue; ?><li><a href="<?php echo esc_url( add_query_arg( 's', $term, home_url( '/' ) ) ); ?>"><?php echo esc_html( $term ); ?></a></li><?php endforeach; ?></ul><?php endif; ?>
	<?php if ( ! empty( $links['error_link'] ) && is_array( $links['error_link'] ) ) : ?><nav class="error-404-links" aria-label="<?php esc_attr_e( 'Helpful pages', 'alify' ); ?>"><?php if ( ! empty( $links['heading'] ) ) : ?><h3><?php echo esc_html( $links['heading'] ); ?></h3><?php endif; ?><ul><?php foreach ( $links['error_link'] as $item ) : $link = $item['link'] ?? array(); if ( empty( $link['url'] ) ) continue; ?><li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $item['label'] ?? ( $link['title'] ?? $link['url'] ) ); ?></a></li><?php endforeach; ?></ul></nav><?php endif; ?>
	<?php $cta_link = ! empty( $cta['btn_link']['url'] ) ? $cta['btn_link'] : ( $cta['cta'] ?? array() ); if ( ! empty( $cta_link['url'] ) ) : ?><a class="button button-primary" href="<?php echo esc_url( $cta_link['url'] ); ?>"><?php echo esc_html( $cta_link['title'] ?? __( 'Back to home', 'alify' ) ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a><?php else : ?><a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'alify' ); ?><?php echo alify_icon( 'arrow-up-right' ); ?></a><?php endif; ?>
</main>
<?php get_footer();
