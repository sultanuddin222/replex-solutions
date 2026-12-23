<?php defined( 'ABSPATH' ) || exit; ?>
<section class="hero">
	<div class="wrap hero__in">
		<div class="hero__copy">
			<h1><?php echo esc_html( replex_option( 'hero_title' ) ); ?></h1>
			<p class="lead"><?php echo esc_html( replex_option( 'hero_text' ) ); ?></p>
			<div class="btns">
				<?php replex_play_button( 'btn--red' ); ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( replex_page_url( 'contact', '#contact' ) ); ?>"><?php esc_html_e( 'Say hello', 'replex' ); ?></a>
			</div>
		</div>
		<div class="hero__art">
			<svg class="hero__mark" viewBox="0 0 700 700" aria-hidden="true">
				<path fill="#ea0105" d="M150 40h230l290 310H440z"/><path fill="#b9ccff" d="M150 660h230l290-310H440z"/>
				<g class="bits"><rect x="60" y="150" width="84" height="84" fill="#ea0105"/><rect x="6" y="290" width="58" height="58" fill="#fff"/><rect x="150" y="270" width="70" height="70" fill="#ea0105"/><rect x="70" y="400" width="92" height="92" fill="#fff"/><rect x="20" y="540" width="50" height="50" fill="#ea0105"/></g>
			</svg>
			<?php get_template_part( 'template-parts/mascot' ); ?>
			<?php
			replex_art( 'pencil', 'float float--a' );
			replex_art( 'paperclip', 'float float--b' );
			?>
		</div>
	</div>
</section>
