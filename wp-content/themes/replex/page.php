<?php
/** Ordinary pages, such as the privacy policy. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="banner banner--sky banner--slim">
		<div class="wrap"><h1><?php the_title(); ?></h1></div>
	</section>
	<div class="wrap prose">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'large' );
		}
		the_content();
		wp_link_pages();
		?>
	</div>
	<?php
endwhile;
get_footer();
