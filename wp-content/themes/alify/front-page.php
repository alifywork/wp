<?php
/** ACF-powered studio home page. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main-content">
	<?php get_template_part( 'template-parts/sections/hero' ); ?>
	<?php get_template_part( 'template-parts/sections/services' ); ?>
	<?php get_template_part( 'template-parts/sections/about' ); ?>
	<?php get_template_part( 'template-parts/sections/contact' ); ?>
</main>
<?php get_footer();
