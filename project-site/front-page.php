<?php
/**
 * Front page template
 *
 * Used when a static front page is set.
 * Displays page content plus a latest posts section as required in the spec.
 *
 * @package Project_Site
 */

get_header();
?>

<main id="primary" class="site-main front-page">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();

			// Hero section: can use custom fields for title/text/button, with sensible fallbacks.
			$project_site_hero_title  = get_post_meta( get_the_ID(), '_project_site_hero_title', true );
			$project_site_hero_text   = get_post_meta( get_the_ID(), '_project_site_hero_text', true );
			$project_site_hero_button = get_post_meta( get_the_ID(), '_project_site_hero_button_label', true );
			$project_site_hero_url    = get_post_meta( get_the_ID(), '_project_site_hero_button_url', true );

			if ( ! $project_site_hero_title ) {
				$project_site_hero_title = get_the_title();
			}

			if ( ! $project_site_hero_text ) {
				$project_site_hero_text = get_the_excerpt();
			}

			?>
			<section class="hero">
				<div class="hero__inner">
					<h1 class="hero__title">
						<?php echo esc_html( $project_site_hero_title ); ?>
					</h1>
					<?php if ( $project_site_hero_text ) : ?>
						<p class="hero__text">
							<?php echo esc_html( $project_site_hero_text ); ?>
						</p>
					<?php endif; ?>

					<?php if ( $project_site_hero_button && $project_site_hero_url ) : ?>
						<p class="hero__actions">
							<a class="hero__button" href="<?php echo esc_url( $project_site_hero_url ); ?>">
								<?php echo esc_html( $project_site_hero_button ); ?>
							</a>
						</p>
					<?php endif; ?>
				</div>
			</section>

			<?php
			// Main home content (intro, services, etc.) is still controlled entirely via the editor.
			get_template_part( 'template-parts/content', 'page' );

		endwhile;
	endif;
	?>

	<section class="front-latest-posts">
		<header class="section-header">
			<h2><?php esc_html_e( 'Latest from the Blog', 'project-site' ); ?></h2>
		</header>

		<?php
		$project_site_latest = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 3,
			)
		);

		if ( $project_site_latest->have_posts() ) :
			?>
			<div class="latest-posts-grid">
				<?php
				while ( $project_site_latest->have_posts() ) :
					$project_site_latest->the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'latest-post-item' ); ?>>
						<h3 class="entry-title">
							<a href="<?php the_permalink(); ?>">
								<?php the_title(); ?>
							</a>
						</h3>
						<div class="entry-excerpt">
							<?php the_excerpt(); ?>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No blog posts yet. Add some posts to see them here.', 'project-site' ); ?></p>
		<?php endif; ?>
	</section>
</main><!-- #primary -->

<?php
get_sidebar();
get_footer();


