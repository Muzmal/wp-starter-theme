<?php
/**
 * Enqueue scripts & styles — versioned by file mtime to defeat cache.
 *
 * @package WP_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	$css_path = WP_STARTER_DIR . '/assets/css/main.css';
	$js_path  = WP_STARTER_DIR . '/assets/js/main.js';

	wp_enqueue_style(
		'wp-starter-main',
		WP_STARTER_URI . '/assets/css/main.css',
		[],
		file_exists( $css_path ) ? filemtime( $css_path ) : WP_STARTER_VERSION
	);

	wp_enqueue_script(
		'wp-starter-main',
		WP_STARTER_URI . '/assets/js/main.js',
		[],
		file_exists( $js_path ) ? filemtime( $js_path ) : WP_STARTER_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'wp-starter-main' === $handle ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}, 10, 2 );
