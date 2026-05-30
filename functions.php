<?php
/**
 * WP Starter Theme — main bootstrap
 *
 * @package WP_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WP_STARTER_VERSION', '1.0.0' );
define( 'WP_STARTER_DIR', get_template_directory() );
define( 'WP_STARTER_URI', get_template_directory_uri() );

require_once WP_STARTER_DIR . '/inc/setup.php';
require_once WP_STARTER_DIR . '/inc/enqueue.php';
require_once WP_STARTER_DIR . '/inc/menus.php';
require_once WP_STARTER_DIR . '/inc/template-functions.php';
require_once WP_STARTER_DIR . '/inc/acf.php';
