<?php defined( 'ABSPATH' ) || exit; ?>
<section class="promises">
	<div class="wrap promises__in">
		<div class="promises__say">
			<h2><?php echo esc_html( replex_copy( 'promises' ) ); ?></h2>
			<p class="lead"><?php echo esc_html( replex_copy( 'promises_in' ) ); ?></p>
			<p class="promises__links">
				<a href="<?php echo esc_url( replex_page_url( 'pdf-reader/offline-ai', '#features' ) ); ?>"><?php esc_html_e( 'How offline AI works', 'replex' ); ?></a>
				<a href="<?php echo esc_url( replex_page_url( 'pdf-reader/privacy-policy', '#app' ) ); ?>"><?php esc_html_e( 'Read the privacy policy', 'replex' ); ?></a>
			</p>
		</div>
		<ul class="promises__list">
			<?php foreach ( replex_promises() as $replex_item ) : ?>
				<li>
					<h3><?php echo esc_html( $replex_item[0] ); ?></h3>
					<p><?php echo esc_html( $replex_item[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
