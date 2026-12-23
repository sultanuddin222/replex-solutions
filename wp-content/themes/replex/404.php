<?php
/** Page not found. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="banner banner--blue">
	<div class="wrap banner__in">
		<div>
			<h1><?php esc_html_e( 'This page got lost.', 'replex' ); ?></h1>
			<p class="lead"><?php esc_html_e( 'The address may be mistyped, or the page has moved.', 'replex' ); ?></p>
			<a class="btn btn--white" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'replex' ); ?></a>
		</div>
		<?php replex_art( 'magnifying-glass-tilted-left', 'banner__art' ); ?>
	</div>
</section>
<?php
get_footer();
