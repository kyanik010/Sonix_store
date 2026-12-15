<?php
/**
 * SONIX Theme Functions and Definitions
 *
 * @package SONIX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SONIX_THEME_VERSION', '2.0.0' );
define( 'SONIX_THEME_DIR', get_template_directory() );
define( 'SONIX_THEME_URI', get_template_directory_uri() );

require_once SONIX_THEME_DIR . '/inc/setup.php';
require_once SONIX_THEME_DIR . '/inc/enqueue.php';
require_once SONIX_THEME_DIR . '/inc/customizer.php';
require_once SONIX_THEME_DIR . '/inc/woocommerce.php';
require_once SONIX_THEME_DIR . '/inc/page-setup.php';
require_once SONIX_THEME_DIR . '/inc/contact-handler.php';
require_once SONIX_THEME_DIR . '/inc/seo.php';
