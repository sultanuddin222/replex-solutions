<?php defined( 'ABSPATH' ) || exit; ?>
<section class="values">
	<div class="wrap">
		<h2><?php echo esc_html( replex_copy( 'values' ) ); ?></h2>
		<ul class="values__list">
			<?php foreach ( replex_values() as $replex_value ) : ?>
				<li>
					<h3><?php echo esc_html( $replex_value[0] ); ?></h3>
					<p><?php echo esc_html( $replex_value[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
