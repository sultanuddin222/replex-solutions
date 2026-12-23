<?php
/** Posts, pages, archives and search results. */
defined( 'ABSPATH' ) || exit;
get_header();
$replex_single = is_singular();
?>
<section class="banner banner--sky banner--slim">
	<div class="wrap">
		<h1>
			<?php
			if ( $replex_single ) {
				single_post_title();
			} elseif ( is_search() ) {
				/* translators: %s: search words */
				echo esc_html( sprintf( __( 'Results for “%s”', 'replex' ), get_search_query( false ) ) );
			} elseif ( is_archive() ) {
				echo wp_kses_post( get_the_archive_title() );
			} else {
				esc_html_e( 'News', 'replex' );
			}
			?>
		</h1>
	</div>
</section>
<div class="wrap prose">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			if ( $replex_single ) {
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large' );
				}
				the_content();
				wp_link_pages();
			} else {
				?>
				<article <?php post_class( 'post-row' ); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
				<?php
			}
		endwhile;
		the_posts_pagination();
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing here yet.', 'replex' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
