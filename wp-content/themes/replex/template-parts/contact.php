<?php
defined( 'ABSPATH' ) || exit;
$replex_h      = isset( $args['heading'] ) && 'h1' === $args['heading'] ? 'h1' : 'h2';
$replex_notice = replex_contact_notice();
?>
<section class="contact" id="contact">
	<div class="wrap contact__in">
		<div>
			<?php
			replex_art( 'waving-hand-default', 'contact__art' );
			printf( '<%1$s>%2$s</%1$s>', $replex_h, esc_html__( 'Say hello!', 'replex' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
			<p class="lead"><?php esc_html_e( 'Found a bug? Got an idea? Want to work together? Tell us.', 'replex' ); ?></p>
			<p><a class="contact__mail" href="mailto:<?php echo esc_attr( replex_option( 'email' ) ); ?>"><?php echo esc_html( replex_option( 'email' ) ); ?></a></p>
		</div>
		<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php if ( $replex_notice ) : ?>
				<p class="form__notice form__notice--<?php echo esc_attr( $replex_notice[0] ); ?>" role="status"><?php echo esc_html( $replex_notice[1] ); ?></p>
			<?php endif; ?>
			<input type="hidden" name="action" value="replex_contact">
			<?php wp_nonce_field( 'replex_contact', 'replex_nonce' ); ?>
			<label for="your_name"><?php esc_html_e( 'Your name', 'replex' ); ?></label>
			<input id="your_name" name="your_name" type="text" maxlength="100" autocomplete="name" required>
			<label for="your_email"><?php esc_html_e( 'Your email', 'replex' ); ?></label>
			<input id="your_email" name="your_email" type="email" autocomplete="email" required>
			<label for="message"><?php esc_html_e( 'Your message', 'replex' ); ?></label>
			<textarea id="message" name="message" rows="5" maxlength="5000" required></textarea>
			<p class="form__trap" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></p>
			<button class="btn btn--red" type="submit"><?php esc_html_e( 'Send message', 'replex' ); ?></button>
		</form>
	</div>
</section>
