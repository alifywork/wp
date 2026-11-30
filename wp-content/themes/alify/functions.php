<?php
/**
 * ALIFY theme bootstrap.
 *
 * @package ALIFY
 */

defined( 'ABSPATH' ) || exit;

define( 'ALIFY_VERSION', '1.11.0' );
define( 'ALIFY_DIR', get_template_directory() );
define( 'ALIFY_URI', get_template_directory_uri() );

require_once ALIFY_DIR . '/inc/theme-setup.php';
require_once ALIFY_DIR . '/inc/assets.php';
require_once ALIFY_DIR . '/inc/template-functions.php';
require_once ALIFY_DIR . '/inc/acf-single-renderers.php';
require_once ALIFY_DIR . '/inc/acf-fields.php';
require_once ALIFY_DIR . '/inc/options-page.php';
require_once ALIFY_DIR . '/inc/content-types.php';
require_once ALIFY_DIR . '/inc/acf-content-types.php';
require_once ALIFY_DIR . '/inc/acf-page-fields.php';
require_once ALIFY_DIR . '/inc/acf-legacy-migration.php';
require_once ALIFY_DIR . '/inc/contact-form.php';
require_once ALIFY_DIR . '/inc/page-setup.php';
require_once ALIFY_DIR . '/inc/demo-content.php';
