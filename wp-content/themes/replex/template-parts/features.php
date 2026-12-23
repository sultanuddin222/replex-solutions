<?php
defined( 'ABSPATH' ) || exit;
$replex_tiles = array(
	array( 'pencil', 'red', __( 'Scribble all over it', 'replex' ), __( 'Highlight, draw, stamp and stick notes on any page.', 'replex' ) ),
	array( 'fountain-pen', 'sky', __( 'Sign here', 'replex' ), __( 'Sign with your finger. No printer needed.', 'replex' ) ),
	array( 'puzzle-piece', 'blush', __( 'Merge and split', 'replex' ), __( 'Join files together, pull pages apart, or turn photos into a PDF.', 'replex' ) ),
	array( 'robot', 'blue', __( 'Ask the robot', 'replex' ), __( 'On-device AI sums up long documents, answers questions and translates. Your documents are never uploaded for it.', 'replex' ) ),
	array( 'locked-with-key', 'navy', __( 'Lock it up', 'replex' ), __( 'Add a password, or take one off.', 'replex' ) ),
	array( 'magnifying-glass-tilted-left', 'sky', __( 'Find that one line', 'replex' ), __( 'Search the text and bookmark your place.', 'replex' ) ),
	array( 'crescent-moon', 'red', __( 'Read at midnight', 'replex' ), __( 'Dark mode is easy on your eyes.', 'replex' ) ),
);
?>
<section class="features" id="features">
	<div class="wrap">
		<h2><?php esc_html_e( 'Much more than reading', 'replex' ); ?></h2>
		<ul class="tiles">
			<?php foreach ( $replex_tiles as $replex_tile ) : ?>
				<li class="tile tile--<?php echo esc_attr( $replex_tile[1] ); ?>">
					<div>
						<h3><?php echo esc_html( $replex_tile[2] ); ?></h3>
						<p><?php echo esc_html( $replex_tile[3] ); ?></p>
					</div>
					<?php replex_art( $replex_tile[0] ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
