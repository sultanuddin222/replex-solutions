<?php
/** Page not found. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="banner banner--scene banner--full">
	<?php replex_cyber_scene( 'lights-out', 1440, 810 ); ?>
	<canvas class="rain" aria-hidden="true"></canvas>
	<div class="wrap">
		<h1><?php esc_html_e( 'Signal lost', 'replex' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'This page doesn’t exist. The address may be mistyped, or the page has moved.', 'replex' ); ?></p>
		<a class="btn btn--red" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'replex' ); ?></a>
	</div>
</section>
<?php
get_footer();
