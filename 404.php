<?php
/**
 * 404 template.
 *
 * @package WP_Starter
 */

get_header(); ?>

<div class="container error-404">
	<h1 class="error-404__title"><?php esc_html_e( '404 — Page not found', 'wp-starter' ); ?></h1>
	<p class="error-404__message">
		<?php esc_html_e( "The page you're looking for doesn't exist. Try a search instead?", 'wp-starter' ); ?>
	</p>
	<?php get_search_form(); ?>
</div>

<?php get_footer(); ?>
