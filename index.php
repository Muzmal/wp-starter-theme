<?php
/**
 * Main fallback template.
 *
 * @package WP_Starter
 */

get_header(); ?>

<div class="container">
	<?php if ( have_posts() ) : ?>
		<div class="post-list">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
			<?php endwhile; ?>
		</div>

		<?php the_posts_pagination( [ 'mid_size' => 2 ] ); ?>

	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>

<?php get_footer(); ?>
