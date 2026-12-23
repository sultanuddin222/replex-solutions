<?php
defined( 'ABSPATH' ) || exit;
$replex_shots = replex_screenshots();
if ( ! $replex_shots ) {
	return;
}
?>
<section class="shots" aria-label="<?php esc_attr_e( 'App screenshots', 'replex' ); ?>">
	<ul class="shots__row" tabindex="0">
		<?php foreach ( $replex_shots as $replex_url => $replex_alt ) : ?>
			<li><img src="<?php echo esc_url( $replex_url ); ?>" alt="<?php echo esc_attr( $replex_alt ); ?>" data-hide-on-error></li>
		<?php endforeach; ?>
	</ul>
</section>
