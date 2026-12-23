<?php defined( 'ABSPATH' ) || exit; ?>
<section class="faq">
	<div class="wrap faq__in">
		<div class="faq__say">
			<h2><?php echo esc_html( replex_copy( 'faq' ) ); ?></h2>
			<a class="btn btn--blue btn--line" href="<?php echo esc_url( replex_page_url( 'help', '#contact' ) ); ?>"><?php esc_html_e( 'See all help', 'replex' ); ?></a>
		</div>
		<div class="qa">
			<?php foreach ( replex_quick_faq() as $replex_item ) : ?>
				<details>
					<summary><?php echo esc_html( $replex_item[0] ); ?></summary>
					<p><?php echo esc_html( $replex_item[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
