<?php
/** Text written in the WordPress editor for a designed page, if there is any. */
defined( 'ABSPATH' ) || exit;
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
		<div class="wrap prose"><?php the_content(); ?></div>
		<?php
	endif;
endwhile;
