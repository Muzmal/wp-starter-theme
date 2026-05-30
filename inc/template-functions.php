<?php
/**
 * Small template helpers used across the theme.
 *
 * @package WP_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'body_class', function ( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}
	if ( is_page_template() ) {
		$classes[] = 'has-custom-template';
	}
	return $classes;
} );

add_filter( 'excerpt_length', function () {
	return 28;
} );

add_filter( 'excerpt_more', function () {
	return '&hellip;';
} );

function wp_starter_posted_on() {
	printf(
		'<time class="entry-date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() )
	);
}
