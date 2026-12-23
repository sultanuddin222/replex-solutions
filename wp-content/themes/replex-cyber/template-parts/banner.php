<?php
/** Heading of an inner page. Args: title, text, scene, play. */
defined( 'ABSPATH' ) || exit;
$replex_scene = ! empty( $args['scene'] );
?>
<section class="banner <?php echo $replex_scene ? 'banner--scene' : 'banner--sky banner--slim'; ?>">
	<?php
	if ( $replex_scene ) {
		replex_cyber_scene( $args['scene'], 1440, 810 );
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( $args['title'] ); ?></h1>
		<p class="lead"><?php echo esc_html( $args['text'] ); ?></p>
		<?php
		if ( ! empty( $args['play'] ) ) {
			replex_play_button( 'btn--red' );
		}
		?>
	</div>
</section>
