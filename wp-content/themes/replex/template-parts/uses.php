<?php defined( 'ABSPATH' ) || exit; ?>
<ul class="uses">
	<?php foreach ( replex_uses() as $replex_use ) : ?>
		<li>
			<h3><?php echo esc_html( $replex_use[0] ); ?></h3>
			<p><?php echo esc_html( $replex_use[1] ); ?></p>
		</li>
	<?php endforeach; ?>
</ul>
