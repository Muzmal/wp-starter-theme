<?php
/**
 * Register nav menu locations.
 *
 * @package WP_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	register_nav_menus( [
		'primary' => __( 'Primary Menu', 'wp-starter' ),
		'footer'  => __( 'Footer Menu', 'wp-starter' ),
	] );
} );
