<?php
/**
 * Replex theme setup.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/captcha.php';
require get_template_directory() . '/inc/contact.php';
require get_template_directory() . '/inc/app-ads.php';
require get_template_directory() . '/inc/blog.php';
require get_template_directory() . '/inc/starter-pages.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'comment-form', 'comment-list' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 183,
				'width'       => 900,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		register_nav_menus( array( 'primary' => __( 'Main menu', 'replex' ) ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory();
		$uri = get_template_directory_uri();
		wp_enqueue_style( 'replex', $uri . '/assets/css/main.css', array(), filemtime( $dir . '/assets/css/main.css' ) );
		wp_enqueue_script( 'replex', $uri . '/assets/js/main.js', array(), filemtime( $dir . '/assets/js/main.js' ), true );
		if ( is_single() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/** Use the Replex icon and a page description until they are set in WordPress or by an SEO plugin. */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%1$s"><link rel="apple-touch-icon" href="%1$s">' . "\n", esc_url( replex_asset( 'icon.png' ) ) );
		}
		if ( is_front_page() && ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) ) {
			$desc = replex_option( 'hero_text' );
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
			printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( replex_asset( 'app/share.jpg' ) ) );
		}
	}
);

function replex_asset( $file ) {
	return get_template_directory_uri() . '/assets/img/' . $file;
}

/** Print a decorative illustration. */
function replex_art( $name, $class = '' ) {
	printf( '<img class="%s" src="%s" alt="" width="320" height="320" loading="lazy">', esc_attr( trim( 'art ' . $class ) ), esc_url( replex_asset( $name . '.svg' ) ) );
}

/** URL of a page by slug, falling back to a section of the home page. */
function replex_page_url( $slug, $fallback ) {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' . $fallback );
}

function replex_play_button( $class = '' ) {
	printf(
		'<a class="%s" href="%s" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M5 3.6v16.8c0 .9 1 1.5 1.8 1l13.6-8.4c.8-.5.8-1.5 0-2L6.8 2.6C6 2.1 5 2.7 5 3.6z"/></svg>%s</a>',
		esc_attr( trim( 'btn ' . $class ) ),
		esc_url( replex_option( 'play_url' ) ),
		esc_html__( 'Get it on Google Play', 'replex' )
	);
}

/** Menu shown until one is assigned under Appearance > Menus. */
function replex_fallback_menu() {
	$items = array(
		__( 'PDF Reader', 'replex' ) => replex_page_url( 'pdf-reader', '#app' ),
		__( 'Blogs', 'replex' )      => replex_blog_url(),
		__( 'About', 'replex' )      => replex_page_url( 'about', '#about' ),
		__( 'Contact', 'replex' )    => replex_page_url( 'contact', '#contact' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
