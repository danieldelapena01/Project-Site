<?php
/**
 * The template for displaying all pages
 *
 * @package Project_Site
 */

get_header();
?>

<main id="primary" class="site-main page-template">
	<?php
	while ( have_posts() ) :
		the_post();

		get_template_part( 'template-parts/content', 'page' );

	endwhile; // End of the loop.
	?>
</main><!-- #primary -->

<?php
get_sidebar();
get_footer();


