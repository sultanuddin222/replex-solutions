<?php defined( 'ABSPATH' ) || exit; ?>
<section class="toolbox">
	<div class="wrap">
		<h2><?php echo esc_html( replex_copy( 'toolbox' ) ); ?></h2>
		<dl class="kit">
			<?php foreach ( replex_toolbox() as $replex_group => $replex_tools ) : ?>
				<div class="kit__row">
					<dt><?php echo esc_html( $replex_group ); ?></dt>
					<dd>
						<ul>
							<?php foreach ( $replex_tools as $replex_tool ) : ?>
								<li><?php echo esc_html( $replex_tool ); ?></li>
							<?php endforeach; ?>
						</ul>
					</dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
