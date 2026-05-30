<?php
/**
 * Search results template.
 *
 * @package WP_Starter
 */

get_header(); ?>

<div class="container">
	<header class="search-header">
		<h1 class="search-title">
			<?php
			/* translators: %s = search query */
			printf( esc_html__( 'Search results for: %s', 'wp-starter' ), '<span>' . get_search_query() . '</span>' );
			?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="post-list">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/content', 'search' ); ?>
			<?php endwhile; ?>
		</div>

		<?php the_posts_pagination( [ 'mid_size' => 2 ] ); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>

<?php get_footer(); ?>
