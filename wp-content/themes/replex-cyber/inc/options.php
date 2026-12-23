<?php
/**
 * Customizer values. The fields come from the Replex theme. WordPress stores them
 * per theme, so until one is set here, use what was set for the Replex theme.
 *
 * Priority 5 runs before the Customizer's own live preview.
 *
 * @package replex-cyber
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'play_url', 'email', 'photo_1', 'photo_2', 'photo_3', 'app_icon', 'screenshots' ) as $replex_key ) {
	add_filter(
		'theme_mod_replex_' . $replex_key,
		function ( $value ) use ( $replex_key ) {
			$name   = 'replex_' . $replex_key;
			$own    = (array) get_theme_mods();
			$parent = (array) get_option( 'theme_mods_' . get_template(), array() );
			return empty( $own[ $name ] ) && ! empty( $parent[ $name ] ) ? $parent[ $name ] : $value;
		},
		5
	);
}
unset( $replex_key );

/** The headline and intro have their own wording in this look. */
add_filter(
	'theme_mod_replex_hero_title',
	function ( $value ) {
		$own = (array) get_theme_mods();
		return empty( $own['replex_hero_title'] ) ? __( 'Sharp tools for a wired world.', 'replex' ) : $value;
	},
	5
);
add_filter(
	'theme_mod_replex_hero_text',
	function ( $value ) {
		$own = (array) get_theme_mods();
		return empty( $own['replex_hero_text'] ) ? __( 'Replex Solutions builds Android apps. Our first is Real PDF Reader, with AI that runs on your phone instead of in the cloud.', 'replex' ) : $value;
	},
	5
);
