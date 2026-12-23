<?php
/**
 * Replex Cyber: a second look for the Replex theme.
 *
 * This is a child theme. Pages, contact form, captcha, SEO and app-ads.txt all
 * come from the Replex theme, so both looks share one copy of that code.
 *
 * @package replex-cyber
 */

defined( 'ABSPATH' ) || exit;

require get_stylesheet_directory() . '/inc/options.php';
require get_stylesheet_directory() . '/inc/seo.php';
require get_stylesheet_directory() . '/inc/copy.php';

/** Swap the parent's stylesheet for this one. Its script (menu and contact form) is kept. */
add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_stylesheet_directory();
		$uri = get_stylesheet_directory_uri();
		wp_dequeue_style( 'replex' );
		wp_enqueue_style( 'replex-cyber', $uri . '/assets/css/cyber.css', array(), filemtime( $dir . '/assets/css/cyber.css' ) );
		wp_enqueue_script( 'replex-cyber', $uri . '/assets/js/cyber.js', array(), filemtime( $dir . '/assets/js/cyber.js' ), true );
	},
	20
);

/** Clear saved copies of pages after this theme is updated. */
add_action(
	'init',
	function () {
		$version = wp_get_theme()->get( 'Version' );
		if ( get_option( 'replex_cyber_version' ) !== $version ) {
			update_option( 'replex_cyber_version', $version );
			do_action( 'litespeed_purge_all' );
		}
	},
	40
);

function replex_cyber_asset( $file ) {
	return get_stylesheet_directory_uri() . '/assets/img/' . $file;
}

/** A full-width scene behind a page heading. */
function replex_cyber_scene( $name, $width, $height, $phone = '' ) {
	printf( '<picture class="scene scene--%s">', esc_attr( $name ) );
	if ( $phone ) {
		printf( '<source media="(max-width: 760px)" srcset="%s">', esc_url( replex_cyber_asset( $phone . '.webp' ) ) );
	}
	printf(
		'<img src="%1$s" srcset="%2$s 1280w, %1$s %3$dw" sizes="100vw" width="%3$d" height="%4$d" alt="" fetchpriority="high">',
		esc_url( replex_cyber_asset( $name . '.webp' ) ),
		esc_url( replex_cyber_asset( $name . '-1280.webp' ) ),
		(int) $width,
		(int) $height
	);
	echo '</picture>';
}

/** Featured image, or one of six city scenes. A post always gets the same one. */
function replex_cyber_cover( $size ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $size );
		return;
	}
	printf( '<img src="%s" alt="" width="1280" height="960" loading="lazy">', esc_url( replex_cyber_asset( 'cover-' . ( get_the_ID() % 6 + 1 ) . '.webp' ) ) );
}
