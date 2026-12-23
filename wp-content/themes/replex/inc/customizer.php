<?php
/**
 * Editable content under Appearance > Customize > Replex.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

function replex_defaults() {
	$unsplash = 'https://images.unsplash.com/';
	$crop     = '?auto=format&fit=crop&crop=faces&q=80&w=1200&h=1200';
	return array(
		'hero_title'  => __( 'Apps you’ll love to tap.', 'replex' ),
		'hero_text'   => __( 'Replex Solutions makes cheerful little apps for everyday jobs. First up: a PDF reader that does a whole lot more than read.', 'replex' ),
		'play_url'    => 'https://play.google.com/store/apps/details?id=com.rplx.pdfreader',
		'email'       => 'info@replexsolutions.com',
		// Unsplash License. Photographers: Vitaly Gariev, Brooke Cagle, Seyi Ariyo.
		'photo_1'     => $unsplash . 'photo-1758876018661-41b3c4012df8' . $crop,
		'photo_2'     => $unsplash . 'photo-1522202176988-66273c2fd55f' . $crop,
		'photo_3'     => $unsplash . 'photo-1548025991-cb332f419f05' . $crop,
		'app_icon'    => replex_asset( 'app/icon.png' ),
		'screenshots' => '',
	);
}

function replex_option( $key ) {
	$defaults = replex_defaults();
	$value    = get_theme_mod( 'replex_' . $key, $defaults[ $key ] );
	return '' === $value ? $defaults[ $key ] : $value;
}

/** Screenshots as url => description. Uses the store images unless others are set in the Customizer. */
function replex_screenshots() {
	$custom = array_filter( array_map( 'trim', explode( "\n", replex_option( 'screenshots' ) ) ) );
	if ( $custom ) {
		return array_fill_keys( $custom, __( 'Real PDF Reader screenshot', 'replex' ) );
	}
	$shots = array(
		'01-offline-ai'        => __( 'Your PDFs, now with private AI: summarize, ask and edit, right on your phone', 'replex' ),
		'02-summarize'         => __( 'Get the key points in seconds: one tap turns long reports into clear bullets', 'replex' ),
		'03-ask'               => __( 'Ask anything and get answers straight from your document', 'replex' ),
		'04-edit-with-ai'      => __( 'AI highlights what matters, and you review every suggestion before it is applied', 'replex' ),
		'05-rewrite-translate' => __( 'Select text, then rewrite, shorten or translate it', 'replex' ),
		'06-sign'              => __( 'Draw your signature once and place it anywhere', 'replex' ),
		'07-choose-ai-model'   => __( 'Pick the AI model that fits your phone, download it once and use it offline', 'replex' ),
		'08-all-pdf-tools'     => __( 'Every PDF tool in one place: read, merge, split, lock, convert and print', 'replex' ),
	);
	$out   = array();
	foreach ( $shots as $file => $alt ) {
		$out[ replex_asset( 'app/' . $file . '.webp' ) ] = $alt;
	}
	return $out;
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$defaults = replex_defaults();
		$wp_customize->add_section(
			'replex',
			array(
				'title'    => __( 'Replex', 'replex' ),
				'priority' => 20,
			)
		);
		$fields = array(
			'hero_title'  => array( __( 'Home page headline', 'replex' ), 'text', 'sanitize_text_field' ),
			'hero_text'   => array( __( 'Home page intro', 'replex' ), 'textarea', 'sanitize_textarea_field' ),
			'play_url'    => array( __( 'Google Play link', 'replex' ), 'url', 'esc_url_raw' ),
			'email'       => array( __( 'Email that receives contact messages', 'replex' ), 'email', 'sanitize_email' ),
			'screenshots' => array( __( 'Replace the app screenshots: one image URL per line', 'replex' ), 'textarea', 'sanitize_textarea_field' ),
		);
		foreach ( $fields as $key => $field ) {
			$wp_customize->add_setting(
				'replex_' . $key,
				array(
					'default'           => $defaults[ $key ],
					'sanitize_callback' => $field[2],
				)
			);
			$wp_customize->add_control(
				'replex_' . $key,
				array(
					'label'   => $field[0],
					'type'    => $field[1],
					'section' => 'replex',
				)
			);
		}
		$images = array(
			'photo_1'  => __( 'Photo 1', 'replex' ),
			'photo_2'  => __( 'Photo 2', 'replex' ),
			'photo_3'  => __( 'Photo 3', 'replex' ),
			'app_icon' => __( 'App icon', 'replex' ),
		);
		foreach ( $images as $key => $label ) {
			$wp_customize->add_setting(
				'replex_' . $key,
				array(
					'default'           => $defaults[ $key ],
					'sanitize_callback' => 'esc_url_raw',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					'replex_' . $key,
					array(
						'label'   => $label,
						'section' => 'replex',
					)
				)
			);
		}
	}
);
