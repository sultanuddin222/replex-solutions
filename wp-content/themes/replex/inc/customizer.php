<?php
/**
 * Editable content under Appearance > Customize > Replex.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

function replex_defaults() {
	$play     = 'https://play-lh.googleusercontent.com/';
	$unsplash = 'https://images.unsplash.com/';
	$crop     = '?auto=format&fit=crop&crop=faces&q=80&w=1200&h=1200';
	return array(
		'hero_title'  => __( 'Apps you’ll love to tap.', 'replex' ),
		'hero_text'   => __( 'Replex Solutions makes cheerful little apps for everyday jobs. First up: a PDF reader that does a whole lot more than read.', 'replex' ),
		'play_url'    => 'https://play.google.com/store/apps/details?id=com.rplx.pdfreader',
		'email'       => 'replex.sol@gmail.com',
		'policy_url'  => 'https://docs.google.com/document/d/1AV5jx_Ppt_eKM7cGjlvKOdyKs5KDqFBvWOsZ3RFY58I/edit?tab=t.0',
		// Unsplash License. Photographers: Vitaly Gariev, Brooke Cagle, Seyi Ariyo.
		'photo_1'     => $unsplash . 'photo-1758876018661-41b3c4012df8' . $crop,
		'photo_2'     => $unsplash . 'photo-1522202176988-66273c2fd55f' . $crop,
		'photo_3'     => $unsplash . 'photo-1548025991-cb332f419f05' . $crop,
		'app_icon'    => $play . 'sTfsdUgd4d35tO6gPOi-I-AtXZMIP4qOtB0DeSxC1VDb9h6Bz6bSKwKBojql00OYmeImGDbg7R5i_i8TmuSudQ=w480-h480',
		'screenshots' => implode(
			"\n",
			array(
				$play . 'XdfxcBYdIJOSOlbq1SPfPI4-5M8RwRtwXMXtqkZGBobPdF16w185CcNhI6amL034IwCJinwNwmSY_b8aEoNb-Q=w1052-h1200',
				$play . 'Q5laYVPdMTZGiuBHMaV6RMX6mrYdyQbehBfBQ5StDzufzP6ozmcJPJJIiV6wHdI2_eSwRazxwLyZpihTZn68-Q=w1052-h1200',
				$play . 'GFn6eUfFbecswiMgZ_8KnH24-FOjtK46jUt8eEktdsp--JeZf1hnCPSqFUIlRt5w92gUCo9icRghgRrp4kg3Wy8=w1052-h1200',
				$play . 'Uq6KD3pXAx-E_NdFbeK8PKQq01AYRXsPUgiTf9wYsXFd2FCz5oRCLUX0bJ5CUG7W7t679plhSSMeHyiMJYkET40=w1052-h1200',
				$play . 'rkMYPEhIZzscgu0CVS13b-SjPYA4aUdphx1P028BzgItIfBxKicLuAm2jpfn5kUgwk3ydrt1CGfWsqQf5yVp=w1052-h1200',
				$play . 'wLvupYhU6otUL3X64sKPbwMUs1ezWddk4zO5MDNzBLNRgv6ZKdPbiLcedXjeNs6Kh-5FFrmr3ud78nb_OWb5Co8=w1052-h1200',
				$play . '95hWH_28Kh9pQctrjtZSZ-YS9uPq6tjLOps7Z-fqbUIx98QI1Rt0snFwGCERhQAycYMmBUkM7dYimlYbeg8M3tA=w1052-h1200',
				$play . '993K5pE3jDnnX_LWc2dGgCisnMpoOAODNLuCjumjepEXn1yr6lhT74mjcmBqh6BrKko6ku-mG8z77IN2vQ5T3FI=w1052-h1200',
			)
		),
	);
}

function replex_option( $key ) {
	$defaults = replex_defaults();
	$value    = get_theme_mod( 'replex_' . $key, $defaults[ $key ] );
	return '' === $value ? $defaults[ $key ] : $value;
}

function replex_screenshots() {
	return array_filter( array_map( 'trim', explode( "\n", replex_option( 'screenshots' ) ) ) );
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
			'policy_url'  => array( __( 'App privacy policy link', 'replex' ), 'url', 'esc_url_raw' ),
			'screenshots' => array( __( 'App screenshots, one image URL per line', 'replex' ), 'textarea', 'sanitize_textarea_field' ),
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
