<?php
/**
 * Project Site Theme functions and definitions
 *
 * @package Project_Site
 */

if ( ! defined( 'PROJECT_SITE_VERSION' ) ) {
	// Theme version for cache-busting.
	define( 'PROJECT_SITE_VERSION', '1.0.0' );
}

if ( ! function_exists( 'project_site_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function project_site_setup() {
		// Make theme available for translation.
		load_theme_textdomain( 'project-site', get_template_directory() . '/languages' );

		// Let WordPress manage the document title.
		add_theme_support( 'title-tag' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support( 'post-thumbnails' );

		// Register navigation menus.
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'project-site' ),
				'footer'  => __( 'Footer Menu', 'project-site' ),
			)
		);

		// Switch default core markup for search form, comment form, and comments to output valid HTML5.
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
				'navigation-widgets',
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'project_site_setup' );

/**
 * Register widget areas.
 */
function project_site_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'project-site' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here to appear in your sidebar.', 'project-site' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'project_site_widgets_init' );

/**
 * Disable the default Archives widget since this project does not use archives.
 */
function project_site_disable_archives_widget() {
	unregister_widget( 'WP_Widget_Archives' );
}
add_action( 'widgets_init', 'project_site_disable_archives_widget', 11 );

/**
 * Remove any existing Archives widgets from all sidebars so they never render.
 */
function project_site_strip_archives_from_sidebars( $sidebars_widgets ) {
	if ( empty( $sidebars_widgets ) || ! is_array( $sidebars_widgets ) ) {
		return $sidebars_widgets;
	}

	foreach ( $sidebars_widgets as $sidebar_id => $widgets ) {
		if ( ! is_array( $widgets ) ) {
			continue;
		}

		foreach ( $widgets as $index => $widget_id ) {
			// Archives widgets have IDs like "archives-2".
			if ( 0 === strpos( $widget_id, 'archives-' ) ) {
				unset( $sidebars_widgets[ $sidebar_id ][ $index ] );
			}
		}
	}

	return $sidebars_widgets;
}
add_filter( 'sidebars_widgets', 'project_site_strip_archives_from_sidebars', 20 );

/**
 * Enqueue theme styles and scripts.
 */
function project_site_scripts() {
	wp_enqueue_style(
		'project-site-style',
		get_stylesheet_uri(),
		array(),
		PROJECT_SITE_VERSION
	);

	// Placeholder for future JS enqueue.
	// wp_enqueue_script( 'project-site-script', get_template_directory_uri() . '/assets/js/main.js', array(), PROJECT_SITE_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'project_site_scripts' );


