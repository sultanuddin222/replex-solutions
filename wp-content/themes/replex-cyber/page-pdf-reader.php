<?php
/** The PDF Reader app page. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="banner banner--scene">
	<?php replex_cyber_scene( 'pdf', 2048, 1040 ); ?>
	<canvas class="rain" aria-hidden="true"></canvas>
	<div class="wrap">
		<h1 class="stack"><?php esc_html_e( 'Read it. Sign it. Lock it.', 'replex' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'Real PDF Reader opens, edits and signs PDFs on your Android phone, with AI that works offline.', 'replex' ); ?></p>
		<?php replex_play_button( 'btn--red' ); ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/features' );
if ( trim( replex_option( 'screenshots' ) ) ) {
	get_template_part( 'template-parts/shots' ); // Only screenshots added in the Customizer: the store's own are in the features above.
}
get_template_part( 'template-parts/toolbox' );
get_template_part( 'template-parts/promises' );
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
		<div class="wrap prose"><?php the_content(); ?></div>
		<?php
	endif;
endwhile;
?>
<section class="langs">
	<div class="wrap langs__in">
		<p class="langs__num">24</p>
		<div>
			<h2><?php esc_html_e( 'languages in one app', 'replex' ); ?></h2>
			<p class="lead"><?php esc_html_e( 'It follows your phone’s language automatically. To change it, open Menu, then Language.', 'replex' ); ?></p>
			<?php replex_play_button( 'btn--red' ); ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/faq' );
get_footer();
