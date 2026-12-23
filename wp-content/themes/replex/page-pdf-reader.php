<?php
/** The PDF Reader app page. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="banner banner--red">
	<div class="wrap banner__in">
		<div>
			<h1><?php esc_html_e( 'Read it. Sign it. Send it.', 'replex' ); ?></h1>
			<p class="lead"><?php esc_html_e( 'Real PDF Reader opens, edits and signs PDFs on your Android phone.', 'replex' ); ?></p>
			<?php replex_play_button( 'btn--white' ); ?>
		</div>
		<?php get_template_part( 'template-parts/mascot' ); ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/shots' );
get_template_part( 'template-parts/features' );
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
			<h2><?php esc_html_e( 'languages, one friendly app', 'replex' ); ?></h2>
			<p class="lead"><?php esc_html_e( 'It follows your phone’s language on its own. Want a different one? Pick it under Menu, then Language.', 'replex' ); ?></p>
			<?php replex_play_button( 'btn--red' ); ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/faq' );
get_footer();
