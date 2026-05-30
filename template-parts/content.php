<?php
/**
 * Default post card.
 *
 * @package WP_Starter
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="entry-thumbnail" href="<?php the_permalink(); ?>">
			<?php the_post_thumbnail( 'wp-starter-card', [ 'loading' => 'lazy' ] ); ?>
		</a>
	<?php endif; ?>

	<header class="entry-header">
		<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
		<div class="entry-meta"><?php wp_starter_posted_on(); ?></div>
	</header>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div>
</article>
