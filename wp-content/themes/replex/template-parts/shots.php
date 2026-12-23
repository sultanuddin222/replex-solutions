<?php
defined( 'ABSPATH' ) || exit;
$replex_shots = replex_screenshots();
if ( ! $replex_shots ) {
	return;
}
?>
<section class="shots" aria-label="<?php esc_attr_e( 'App screenshots', 'replex' ); ?>">
	<ul class="shots__row" tabindex="0">
		<?php foreach ( array_values( $replex_shots ) as $replex_i => $replex_url ) : ?>
			<li><img src="<?php echo esc_url( $replex_url ); ?>" alt="<?php /* translators: %d: screenshot number */ echo esc_attr( sprintf( __( 'Real PDF Reader screenshot %d', 'replex' ), $replex_i + 1 ) ); ?>" data-hide-on-error></li>
		<?php endforeach; ?>
	</ul>
</section>
