<?php
/** A single blog post. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$replex_tone = replex_post_look()[1];
	?>
	<article <?php post_class( 'post' ); ?>>
		<header class="post__head tone--<?php echo esc_attr( $replex_tone ); ?>">
			<div class="wrap">
				<ul class="pills">
					<li><a href="<?php echo esc_url( replex_blog_url() ); ?>"><?php esc_html_e( 'All blogs', 'replex' ); ?></a></li>
					<?php foreach ( get_the_category() as $replex_cat ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $replex_cat ) ); ?>"><?php echo esc_html( $replex_cat->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
				<h1><?php the_title(); ?></h1>
				<?php replex_post_meta(); ?>
			</div>
		</header>
		<div class="wrap post__cover tone--<?php echo esc_attr( $replex_tone ); ?>"><?php replex_post_cover( 'full' ); ?></div>
		<div class="wrap prose post__body">
			<?php
			the_content();
			wp_link_pages();
			the_tags( '<ul class="pills pills--tags"><li>', '</li><li>', '</li></ul>' );
			?>
		</div>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	$replex_more = new WP_Query(
		array(
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $replex_more->have_posts() ) :
		?>
		<section class="more">
			<div class="wrap">
				<h2><?php esc_html_e( 'Read another', 'replex' ); ?></h2>
				<div class="cards">
					<?php
					while ( $replex_more->have_posts() ) {
						$replex_more->the_post();
						get_template_part( 'template-parts/card' );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_footer();
