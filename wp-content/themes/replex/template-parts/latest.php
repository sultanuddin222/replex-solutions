<?php
/** The three newest blog posts. */
defined( 'ABSPATH' ) || exit;
$replex_latest = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $replex_latest->have_posts() ) {
	return;
}
?>
<section class="latest">
	<div class="wrap">
		<div class="latest__head">
			<h2><?php echo esc_html( replex_copy( 'latest' ) ); ?></h2>
			<a class="btn btn--blue btn--line" href="<?php echo esc_url( replex_blog_url() ); ?>"><?php esc_html_e( 'All blogs', 'replex' ); ?></a>
		</div>
		<div class="cards">
			<?php
			while ( $replex_latest->have_posts() ) {
				$replex_latest->the_post();
				get_template_part( 'template-parts/card' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
