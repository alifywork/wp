<?php
/** Global footer entry point; detailed components remain modular. */
defined( 'ABSPATH' ) || exit;
get_template_part( 'template-parts/global/footer-cta' );
get_template_part( 'template-parts/global/site-footer' );
?>
</div>
<?php
get_template_part( 'template-parts/global/site-panels' );
get_template_part( 'template-parts/global/floating-controls' );
wp_footer();
?>
</body>
</html>
