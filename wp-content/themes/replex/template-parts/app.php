<?php defined( 'ABSPATH' ) || exit; ?>
<section class="app" id="app">
	<div class="wrap app__in">
		<img class="app__icon" src="<?php echo esc_url( replex_option( 'app_icon' ) ); ?>" alt="<?php esc_attr_e( 'Real PDF Reader app icon', 'replex' ); ?>" width="480" height="480" loading="lazy" data-hide-on-error>
		<div>
			<h2><?php esc_html_e( 'Meet Real PDF Reader', 'replex' ); ?></h2>
			<p class="lead"><?php esc_html_e( 'Open a PDF, scribble on it, sign it, squash two together, lock it up. All on your phone.', 'replex' ); ?></p>
			<a class="btn btn--blue" href="<?php echo esc_url( replex_page_url( 'pdf-reader', '#features' ) ); ?>"><?php esc_html_e( 'See what it can do', 'replex' ); ?></a>
		</div>
	</div>
</section>
<?php
if ( is_front_page() ) {
	get_template_part( 'template-parts/shots' );
}
