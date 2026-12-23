<?php
/** Heading of an inner page. Args: title, text, art, tone, play. */
defined( 'ABSPATH' ) || exit;
?>
<section class="banner banner--<?php echo esc_attr( $args['tone'] ); ?>">
	<div class="wrap banner__in">
		<div>
			<h1><?php echo esc_html( $args['title'] ); ?></h1>
			<p class="lead"><?php echo esc_html( $args['text'] ); ?></p>
			<?php
			if ( ! empty( $args['play'] ) ) {
				replex_play_button( 'btn--white' );
			}
			?>
		</div>
		<?php replex_art( $args['art'], 'banner__art' ); ?>
	</div>
</section>
