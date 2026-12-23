<?php
/**
 * Creates the site's pages. Each page is only ever created once, so pages that
 * are edited, renamed or deleted in WordPress stay that way.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'replex_create_pages', 20 );

function replex_create_pages() {
	$pages = array(
		'home'                      => __( 'Home', 'replex' ),
		'blogs'                     => __( 'Blogs', 'replex' ),
		'pdf-reader'                => __( 'PDF Reader', 'replex' ),
		'about'                     => __( 'About', 'replex' ),
		'contact'                   => __( 'Contact', 'replex' ),
		'pdf-reader/privacy-policy' => __( 'Privacy Policy', 'replex' ),
	);
	$done  = (array) get_option( 'replex_pages_created', array() );
	$todo  = array_diff( array_keys( $pages ), $done );
	if ( ! $todo ) {
		return;
	}
	update_option( 'replex_pages_created', array_merge( $done, $todo ) );

	foreach ( $todo as $path ) {
		if ( get_page_by_path( $path ) ) {
			continue;
		}
		$parent  = strpos( $path, '/' ) ? get_page_by_path( dirname( $path ) ) : null;
		$file    = get_template_directory() . '/inc/content/' . basename( $path ) . '.html';
		$content = is_readable( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => basename( $path ),
				'post_title'   => $pages[ $path ],
				'post_parent'  => $parent ? $parent->ID : 0,
				'post_content' => wp_slash( $content ),
			)
		);
	}

	// Point WordPress at the Home and Blogs pages, unless a home page was already chosen.
	$home = get_page_by_path( 'home' );
	$blog = get_page_by_path( 'blogs' );
	if ( in_array( 'blogs', $todo, true ) && $home && $blog && 'posts' === get_option( 'show_on_front' ) ) {
		update_option( 'page_on_front', $home->ID );
		update_option( 'page_for_posts', $blog->ID );
		update_option( 'show_on_front', 'page' );
	}
}

/** Readable page addresses, unless the site already uses them. */
add_action(
	'after_switch_theme',
	function () {
		if ( ! get_option( 'permalink_structure' ) ) {
			global $wp_rewrite;
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			flush_rewrite_rules();
		}
	}
);
