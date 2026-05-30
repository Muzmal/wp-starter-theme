<?php
/**
 * Empty state — no posts found.
 *
 * @package WP_Starter
 */
?>
<section class="no-results">
	<h2 class="no-results__title"><?php esc_html_e( 'Nothing found.', 'wp-starter' ); ?></h2>
	<p class="no-results__message">
		<?php esc_html_e( 'Try a different search, or head back to the homepage.', 'wp-starter' ); ?>
	</p>
	<?php get_search_form(); ?>
</section>
