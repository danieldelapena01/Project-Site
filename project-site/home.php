<?php
/**
 * Blog posts index template
 *
 * Used for the posts page when a static front page is set,
 * or as the main blog listing when appropriate.
 *
 * @package Project_Site
 */

get_header();
?>

<main id="primary" class="site-main blog-index">
	<?php if ( have_posts() ) : ?>
		<header class="page-header">
			<h1 class="page-title">
				<?php single_post_title(); ?>
			</h1>
		</header>

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );

		endwhile;

		the_posts_pagination(
			array(
				'prev_text' => esc_html__( 'Previous', 'project-site' ),
				'next_text' => esc_html__( 'Next', 'project-site' ),
			)
		);
	else :

		get_template_part( 'template-parts/content', 'none' );

	endif;
	?>
</main><!-- #primary -->

<?php
get_sidebar();
get_footer();


