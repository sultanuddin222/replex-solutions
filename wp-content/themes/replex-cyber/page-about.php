<?php
/** About page. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="banner banner--scene">
	<?php replex_cyber_scene( 'skyline', 1920, 975 ); ?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Small apps, serious tools', 'replex' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'Replex Solutions is an app company. We take the everyday jobs on your phone and make them quicker and clearer.', 'replex' ); ?></p>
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
