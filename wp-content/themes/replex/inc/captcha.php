<?php
/**
 * A picture captcha that runs on this site, with no outside account or tracking.
 *
 * The answer is never sent to the browser. The browser gets a picture and a signed
 * token, and each token works once.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

const REPLEX_CAPTCHA_LIFE = 1800;

function replex_captcha_sign( $answer, $expires, $id ) {
	return hash_hmac( 'sha256', strtoupper( $answer ) . '|' . $expires . '|' . $id, wp_salt( 'nonce' ) );
}

/** A new challenge: array( token, image, question ). */
function replex_captcha_new() {
	if ( function_exists( 'imagecreatetruecolor' ) && function_exists( 'imagepng' ) ) {
		$letters = 'ACEFHKLPRTUXY347';
		$answer  = '';
		for ( $i = 0; $i < 5; $i++ ) {
			$answer .= $letters[ random_int( 0, strlen( $letters ) - 1 ) ];
		}
		$image    = replex_captcha_image( $answer );
		$question = '';
	} else {
		$a        = random_int( 2, 9 );
		$b        = random_int( 2, 9 );
		$answer   = (string) ( $a + $b );
		$image    = '';
		/* translators: 1: number, 2: number */
		$question = sprintf( __( 'What is %1$d plus %2$d?', 'replex' ), $a, $b );
	}
	$expires = time() + REPLEX_CAPTCHA_LIFE;
	$id      = bin2hex( random_bytes( 12 ) );
	return array(
		'token'    => $expires . '.' . $id . '.' . replex_captcha_sign( $answer, $expires, $id ),
		'image'    => $image,
		'question' => $question,
	);
}

/** True when the answer is right. A token is used up by its first check, right or wrong. */
function replex_captcha_check( $token, $answer ) {
	$parts = explode( '.', $token );
	if ( 3 !== count( $parts ) || (int) $parts[0] < time() || ! ctype_xdigit( $parts[1] ) ) {
		return false;
	}
	$used = 'replex_cap_' . $parts[1];
	if ( strlen( $parts[1] ) !== 24 || get_transient( $used ) ) {
		return false;
	}
	set_transient( $used, 1, REPLEX_CAPTCHA_LIFE );
	return hash_equals( replex_captcha_sign( preg_replace( '/\s+/', '', $answer ), $parts[0], $parts[1] ), $parts[2] );
}

/** Draw the letters as a PNG data URI. */
function replex_captcha_image( $text ) {
	$w      = 300;
	$h      = 96;
	$img    = imagecreatetruecolor( $w, $h );
	$sky    = imagecolorallocate( $img, 219, 230, 255 );
	$inks   = array( array( 0, 18, 148 ), array( 0, 53, 194 ), array( 200, 0, 5 ) );
	imagefill( $img, 0, 0, $sky );

	for ( $i = 0; $i < 26; $i++ ) {
		$size = random_int( 5, 16 );
		$x    = random_int( 0, $w );
		$y    = random_int( 0, $h );
		$c    = random_int( 0, 1 ) ? imagecolorallocate( $img, 185, 204, 255 ) : imagecolorallocate( $img, 255, 196, 196 );
		imagefilledrectangle( $img, $x, $y, $x + $size, $y + $size, $c );
	}

	$length = strlen( $text );
	for ( $i = 0; $i < $length; $i++ ) {
		// Draw one small letter, enlarge it, then tilt it.
		$small = imagecreatetruecolor( 11, 15 );
		imagealphablending( $small, false );
		$none = imagecolorallocatealpha( $small, 0, 0, 0, 127 );
		imagefill( $small, 0, 0, $none );
		$rgb = $inks[ random_int( 0, 2 ) ];
		$ink = imagecolorallocate( $small, $rgb[0], $rgb[1], $rgb[2] );
		imagestring( $small, 5, 0, 0, $text[ $i ], $ink );
		imagestring( $small, 5, 1, 0, $text[ $i ], $ink );
		$scale = random_int( 38, 46 ) / 10;
		$big   = imagecreatetruecolor( (int) ( 11 * $scale ), (int) ( 15 * $scale ) );
		imagealphablending( $big, false );
		imagecopyresized( $big, $small, 0, 0, 0, 0, imagesx( $big ), imagesy( $big ), 11, 15 );
		$turned = imagerotate( $big, random_int( -20, 20 ), imagecolorallocatealpha( $big, 0, 0, 0, 127 ) );
		imagecopy( $img, $turned, 12 + $i * 56 + random_int( -3, 3 ), random_int( 2, 14 ), 0, 0, imagesx( $turned ), imagesy( $turned ) );
	}

	// Bend everything sideways, then cross it with lines.
	$out   = imagecreatetruecolor( $w, $h );
	imagefill( $out, 0, 0, $sky );
	$phase = random_int( 0, 62 ) / 10;
	for ( $y = 0; $y < $h; $y++ ) {
		imagecopy( $out, $img, (int) round( 3 * sin( $y / 13 + $phase ) ), $y, 0, $y, $w, 1 );
	}
	imagesetthickness( $out, 2 );
	for ( $i = 0; $i < 3; $i++ ) {
		$rgb = $inks[ $i ];
		imageline( $out, 0, random_int( 10, $h - 10 ), $w, random_int( 10, $h - 10 ), imagecolorallocatealpha( $out, $rgb[0], $rgb[1], $rgb[2], 70 ) );
	}

	ob_start();
	imagepng( $out );
	return 'data:image/png;base64,' . base64_encode( ob_get_clean() ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
}

/**
 * The picture is fetched separately, so a cached page never hands out an old one.
 * The REST API is used because the host puts a browser check in front of wp-admin,
 * which would block these requests at admin-ajax.php.
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'replex/v1',
			'/captcha',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => function () {
					$response = new WP_REST_Response( replex_captcha_new() );
					$response->header( 'Cache-Control', 'no-store, max-age=0' );
					$response->header( 'X-LiteSpeed-Cache-Control', 'no-cache' );
					return $response;
				},
			)
		);
	}
);
