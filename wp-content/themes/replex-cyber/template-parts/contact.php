<?php
defined( 'ABSPATH' ) || exit;
$replex_h = isset( $args['heading'] ) && 'h1' === $args['heading'] ? 'h1' : 'h2';
?>
<section class="contact" id="contact">
	<img class="scene" src="<?php echo esc_url( replex_cyber_asset( 'alley.webp' ) ); ?>" alt="" width="1344" height="1120" loading="lazy">
	<div class="wrap contact__in">
		<div>
			<?php printf( '<%1$s>%2$s</%1$s>', $replex_h, esc_html__( 'Open a channel', 'replex' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="lead"><?php esc_html_e( 'Report a bug, pitch an idea or start a project with us. We reply by email.', 'replex' ); ?></p>
			<p><a class="contact__mail" href="mailto:<?php echo esc_attr( replex_option( 'email' ) ); ?>"><?php echo esc_html( replex_option( 'email' ) ); ?></a></p>
		</div>
		<form class="form" method="post" action="<?php echo esc_url( rest_url( 'replex/v1/contact' ) ); ?>" data-contact data-captcha="<?php echo esc_url( rest_url( 'replex/v1/captcha' ) ); ?>" data-failed="<?php /* translators: %s: email address */ echo esc_attr( sprintf( __( 'The message couldn’t be sent. Please email %s instead.', 'replex' ), replex_option( 'email' ) ) ); ?>">
			<noscript><p class="form__notice form__notice--error"><?php /* translators: %s: email address */ echo esc_html( sprintf( __( 'This form needs JavaScript. Please email %s instead.', 'replex' ), replex_option( 'email' ) ) ); ?></p></noscript>
			<input type="hidden" name="captcha_token">
			<label for="your_name"><?php esc_html_e( 'Your name', 'replex' ); ?></label>
			<input id="your_name" name="your_name" type="text" maxlength="100" autocomplete="name" required>
			<label for="your_email"><?php esc_html_e( 'Your email', 'replex' ); ?></label>
			<input id="your_email" name="your_email" type="email" autocomplete="email" required>
			<label for="message"><?php esc_html_e( 'Your message', 'replex' ); ?></label>
			<textarea id="message" name="message" rows="5" maxlength="5000" required></textarea>
			<label for="captcha"><?php esc_html_e( 'Type the letters and numbers you see', 'replex' ); ?></label>
			<div class="captcha">
				<img class="captcha__img" alt="<?php echo esc_attr( sprintf( /* translators: %s: email address */ __( 'Picture of five letters and numbers. If you can’t see it, email %s instead.', 'replex' ), replex_option( 'email' ) ) ); ?>" width="300" height="96" hidden>
				<p class="captcha__question" hidden></p>
				<button class="captcha__new" type="button"><?php esc_html_e( 'New picture', 'replex' ); ?></button>
			</div>
			<input id="captcha" name="captcha" type="text" maxlength="12" autocomplete="off" autocapitalize="characters" spellcheck="false" required>
			<p class="form__trap" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></p>
			<p class="form__notice" role="status" hidden></p>
			<button class="btn btn--red" type="submit"><?php esc_html_e( 'Send message', 'replex' ); ?></button>
		</form>
	</div>
</section>
