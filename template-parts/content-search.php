<?php
/**
 * Search result card.
 *
 * @package WP_Starter
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--search-result' ); ?>>
	<header class="entry-header">
		<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
	</header>
	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div>
</article>
