<?php
/**
 * Serves the theme's app-ads.txt at the site root, where Google AdMob looks for it.
 * A real app-ads.txt file in the WordPress folder takes priority over this one.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
		if ( '/app-ads.txt' !== $path ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		readfile( get_template_directory() . '/app-ads.txt' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);
