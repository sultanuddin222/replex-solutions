<?php
/**
 * Creates the PDF Reader, About and Contact pages when the theme is first activated.
 * Pages that already exist are left alone.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_switch_theme',
	function () {
		if ( get_option( 'replex_pages_created' ) ) {
			return;
		}
		$pages = array(
			'pdf-reader' => __( 'PDF Reader', 'replex' ),
			'about'      => __( 'About', 'replex' ),
			'contact'    => __( 'Contact', 'replex' ),
		);
		foreach ( $pages as $slug => $title ) {
			if ( ! get_page_by_path( $slug ) ) {
				wp_insert_post(
					array(
						'post_type'   => 'page',
						'post_status' => 'publish',
						'post_name'   => $slug,
						'post_title'  => $title,
					)
				);
			}
		}
		// Readable page addresses, unless the site already uses them.
		if ( ! get_option( 'permalink_structure' ) ) {
			global $wp_rewrite;
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			flush_rewrite_rules();
		}
		update_option( 'replex_pages_created', 1 );
	}
);
