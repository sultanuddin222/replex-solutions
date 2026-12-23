<?php
/**
 * Contact form handling. Sends the message by email; nothing is stored.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'replex/v1',
			'/contact',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'replex_handle_contact',
			)
		);
	}
);

function replex_contact_error( $message, $field = '' ) {
	return array(
		'ok'      => false,
		'message' => $message,
		'field'   => $field,
	);
}

/**
 * No nonce here: visitors are logged out, a cached page would carry a stale one,
 * and the single-use captcha token already ties each message to a real page view.
 */
function replex_handle_contact( WP_REST_Request $request ) {
	$to   = replex_option( 'email' );
	$sent = __( 'Message sent. We’ll reply by email.', 'replex' );

	// Bots fill in the hidden field. Tell them it worked and send nothing.
	if ( ! empty( $request['website'] ) ) {
		return array(
			'ok'      => true,
			'message' => $sent,
		);
	}

	$field   = function ( $key ) use ( $request ) {
		return is_string( $request[ $key ] ) ? $request[ $key ] : '';
	};
	$name    = mb_substr( sanitize_text_field( $field( 'your_name' ) ), 0, 100 );
	$email   = sanitize_email( $field( 'your_email' ) );
	$message = mb_substr( sanitize_textarea_field( $field( 'message' ) ), 0, 5000 );
	if ( '' === $name ) {
		return replex_contact_error( __( 'Please add your name.', 'replex' ), 'your_name' );
	}
	if ( ! is_email( $email ) ) {
		return replex_contact_error( __( 'Please check your email address.', 'replex' ), 'your_email' );
	}
	if ( '' === $message ) {
		return replex_contact_error( __( 'Please write a message.', 'replex' ), 'message' );
	}
	if ( ! replex_captcha_check( sanitize_text_field( $field( 'captcha_token' ) ), sanitize_text_field( $field( 'captcha' ) ) ) ) {
		return replex_contact_error( __( 'That didn’t match the picture. Here’s a new one to try.', 'replex' ), 'captcha' );
	}

	// One IP can send five messages an hour.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'replex_contact_' . md5( $ip );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		/* translators: %s: email address */
		return replex_contact_error( sprintf( __( 'That’s a lot of messages. Try again in an hour, or email %s.', 'replex' ), $to ) );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$ok = wp_mail(
		$to,
		/* translators: %s: sender name */
		sprintf( __( 'Website message from %s', 'replex' ), $name ),
		$message . "\n\n" . $name . "\n" . $email,
		array( 'Reply-To: ' . $email )
	);
	if ( ! $ok ) {
		/* translators: %s: email address */
		return replex_contact_error( sprintf( __( 'The message couldn’t be sent. Please email %s instead.', 'replex' ), $to ) );
	}
	return array(
		'ok'      => true,
		'message' => $sent,
	);
}
