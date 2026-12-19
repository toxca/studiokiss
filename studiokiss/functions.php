<?php
/**
 * StudioKiss theme functions and definitions.
 *
 * @package StudioKiss
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STUDIOKISS_VERSION', '1.0.0' );
define( 'STUDIOKISS_DIR', get_template_directory() );
define( 'STUDIOKISS_URI', get_template_directory_uri() );

require_once STUDIOKISS_DIR . '/inc/setup.php';
require_once STUDIOKISS_DIR . '/inc/post-types.php';
require_once STUDIOKISS_DIR . '/inc/meta-boxes.php';
require_once STUDIOKISS_DIR . '/inc/template-tags.php';
require_once STUDIOKISS_DIR . '/inc/customizer.php';
require_once STUDIOKISS_DIR . '/inc/ajax.php';
require_once STUDIOKISS_DIR . '/inc/demo-content.php';
