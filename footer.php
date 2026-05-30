<?php
/**
 * Site footer.
 *
 * @package WP_Starter
 */
?>
</main><!-- #content -->

<footer id="colophon" class="site-footer">
	<div class="container site-footer__inner">
		<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'wp-starter' ); ?>">
			<?php
			wp_nav_menu( [
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'menu menu--footer',
				'fallback_cb'    => false,
				'depth'          => 1,
			] );
			?>
		</nav>

		<p class="site-info">
			&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
			<?php esc_html_e( 'All rights reserved.', 'wp-starter' ); ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
