<?php
/** About page. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="banner banner--blue">
	<div class="wrap banner__in">
		<div>
			<h1><?php esc_html_e( 'Useful can be fun.', 'replex' ); ?></h1>
			<p class="lead"><?php esc_html_e( 'Replex Solutions is an app company. We take the everyday jobs on your phone and make them quicker, clearer and a bit more cheerful.', 'replex' ); ?></p>
		</div>
		<?php replex_art( 'rocket', 'banner__art' ); ?>
	</div>
</section>
<?php
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
		<div class="wrap prose"><?php the_content(); ?></div>
		<?php
	endif;
endwhile;
get_template_part( 'template-parts/values' );
get_template_part( 'template-parts/people' );
get_template_part( 'template-parts/app' );
get_footer();
