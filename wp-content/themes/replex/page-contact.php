<?php
/** Contact page. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/contact', null, array( 'heading' => 'h1' ) );
get_template_part( 'template-parts/before' );
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
		<div class="wrap prose"><?php the_content(); ?></div>
		<?php
	endif;
endwhile;
get_footer();
