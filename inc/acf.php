<?php
/**
 * ACF integration — graceful no-op if ACF is not active.
 *
 * @package WP_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'get_field' ) ) {
	return;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( [
		'page_title' => __( 'Theme Settings', 'wp-starter' ),
		'menu_title' => __( 'Theme Settings', 'wp-starter' ),
		'menu_slug'  => 'theme-settings',
		'capability' => 'edit_theme_options',
		'redirect'   => false,
	] );
} );

function wp_starter_field( $name, $fallback = '' ) {
	$value = function_exists( 'get_field' ) ? get_field( $name ) : null;
	return $value !== null && $value !== '' ? $value : $fallback;
}
