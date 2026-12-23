<?php defined( 'ABSPATH' ) || exit; ?>
<section class="hero">
	<?php replex_cyber_scene( 'city', 2560, 1440, 'city-phone' ); ?>
	<canvas class="rain" aria-hidden="true"></canvas>
	<div class="wrap hero__copy">
		<h1><?php echo esc_html( replex_option( 'hero_title' ) ); ?></h1>
		<p class="lead"><?php echo esc_html( replex_option( 'hero_text' ) ); ?></p>
		<div class="btns">
			<?php replex_play_button( 'btn--red' ); ?>
			<a class="btn btn--line" href="<?php echo esc_url( replex_page_url( 'contact', '#contact' ) ); ?>"><?php esc_html_e( 'Contact us', 'replex' ); ?></a>
		</div>
	</div>
</section>
