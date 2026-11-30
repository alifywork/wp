<?php
/** ALIFY home page. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main-content" class="home-page">
	<?php get_template_part( 'template-parts/sections/hero' ); ?>
	<?php get_template_part( 'template-parts/home/logos' ); ?>
	<?php get_template_part( 'template-parts/sections/services' ); ?>
	<?php get_template_part( 'template-parts/sections/about' ); ?>
	<?php get_template_part( 'template-parts/home/featured-work' ); ?>
	<?php get_template_part( 'template-parts/home/process' ); ?>
	<?php get_template_part( 'template-parts/home/industries' ); ?>
	<?php get_template_part( 'template-parts/home/why-us' ); ?>
	<?php get_template_part( 'template-parts/home/case-highlight' ); ?>
	<?php get_template_part( 'template-parts/home/testimonials' ); ?>
	<?php get_template_part( 'template-parts/home/pricing' ); ?>
	<?php get_template_part( 'template-parts/home/blog' ); ?>
	<?php get_template_part( 'template-parts/home/faqs' ); ?>
</main>
<?php get_footer();
