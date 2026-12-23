<?php
/**
 * Contact form handling. Sends the message by email; nothing is stored.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_replex_contact', 'replex_handle_contact' );
add_action( 'admin_post_nopriv_replex_contact', 'replex_handle_contact' );

function replex_contact_redirect( $status ) {
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'sent', $status, remove_query_arg( 'sent', $back ) ) . '#contact' );
	exit;
}

function replex_handle_contact() {
	if ( ! isset( $_POST['replex_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['replex_nonce'] ) ), 'replex_contact' ) ) {
		replex_contact_redirect( 'expired' );
	}
	// Bots fill in the hidden field. Tell them it worked and send nothing.
	if ( ! empty( $_POST['website'] ) ) {
		replex_contact_redirect( 'yes' );
	}
	$name    = isset( $_POST['your_name'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['your_name'] ) ), 0, 100 ) : '';
	$email   = isset( $_POST['your_email'] ) ? sanitize_email( wp_unslash( $_POST['your_email'] ) ) : '';
	$message = isset( $_POST['message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ), 0, 5000 ) : '';
	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		replex_contact_redirect( 'missing' );
	}

	// One IP can send five messages an hour.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'replex_contact_' . md5( $ip );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		replex_contact_redirect( 'slow' );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$sent = wp_mail(
		replex_option( 'email' ),
		/* translators: %s: sender name */
		sprintf( __( 'Website message from %s', 'replex' ), $name ),
		$message . "\n\n" . $name . "\n" . $email,
		array( 'Reply-To: ' . $email )
	);
	replex_contact_redirect( $sent ? 'yes' : 'no' );
}

/** Notice for the form after a submission. Returns array( type, text ) or null. */
function replex_contact_notice() {
	$status = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$email  = replex_option( 'email' );
	switch ( $status ) {
		case 'yes':
			return array( 'ok', __( 'Message sent. We’ll reply by email.', 'replex' ) );
		case 'missing':
			return array( 'error', __( 'Please add your name, a valid email address and a message.', 'replex' ) );
		case 'expired':
			return array( 'error', __( 'The page was open too long, so the message wasn’t sent. Please send it again.', 'replex' ) );
		case 'slow':
			/* translators: %s: email address */
			return array( 'error', sprintf( __( 'That’s a lot of messages. Try again in an hour, or email %s.', 'replex' ), $email ) );
		case 'no':
			/* translators: %s: email address */
			return array( 'error', sprintf( __( 'The message couldn’t be sent. Please email %s instead.', 'replex' ), $email ) );
	}
	return null;
}
