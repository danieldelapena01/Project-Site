<?php
/**
 * The template for displaying the footer
 *
 * @package Project_Site
 */
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer Menu', 'project-site' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_id'        => 'footer-menu',
				)
			);
			?>
		</nav><!-- .footer-navigation -->

		<div class="site-info">
			<?php
			/* translators: %s: current year. */
			printf( esc_html__( '© %s Project Site. All rights reserved.', 'project-site' ), esc_html( gmdate( 'Y' ) ) );
			?>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>


