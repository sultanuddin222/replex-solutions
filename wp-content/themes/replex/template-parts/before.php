<?php
/** Contact page: what helps us answer faster. */
defined( 'ABSPATH' ) || exit;
$replex_items = array(
	array( __( 'Got a question?', 'replex' ), __( 'Signing, passwords, AI models and saving are all covered on the Help page.', 'replex' ), 'help', __( 'Open Help', 'replex' ) ),
	array( __( 'Found a bug?', 'replex' ), __( 'Tell us your phone model, your Android version, what you tapped and what happened. Please leave out private documents.', 'replex' ), '', '' ),
	array( __( 'Writing about us?', 'replex' ), __( 'Logos, screenshots and a short description are ready to download.', 'replex' ), 'press-kit', __( 'Get the press kit', 'replex' ) ),
);
?>
<section class="before">
	<div class="wrap">
		<h2><?php echo esc_html( replex_copy( 'before' ) ); ?></h2>
		<ul class="uses">
			<?php foreach ( $replex_items as $replex_item ) : ?>
				<li>
					<h3><?php echo esc_html( $replex_item[0] ); ?></h3>
					<p><?php echo esc_html( $replex_item[1] ); ?></p>
					<?php if ( $replex_item[2] ) : ?>
						<p><a href="<?php echo esc_url( replex_page_url( $replex_item[2], '' ) ); ?>"><?php echo esc_html( $replex_item[3] ); ?></a></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
