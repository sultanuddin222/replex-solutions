<?php
/** Blogs page, plus category, tag, date and search listings. */
defined( 'ABSPATH' ) || exit;
get_header();

$replex_blog = (int) get_option( 'page_for_posts' );
if ( is_search() ) {
	/* translators: %s: search words */
	$replex_title = sprintf( __( 'Results for “%s”', 'replex' ), get_search_query( false ) );
} elseif ( is_category() || is_tag() || is_tax() ) {
	$replex_title = single_term_title( '', false );
} elseif ( is_archive() ) {
	$replex_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$replex_title = $replex_blog ? get_the_title( $replex_blog ) : __( 'Blogs', 'replex' );
}
$replex_cats = get_categories( array( 'number' => 12 ) );
$replex_lead = is_home() && ! is_paged();
?>
<section class="banner banner--sky blog-head">
	<div class="wrap">
		<h1><?php echo esc_html( $replex_title ); ?></h1>
		<?php if ( term_description() ) : ?>
			<div class="lead"><?php echo wp_kses_post( term_description() ); ?></div>
		<?php endif; ?>
		<?php if ( ! is_search() && count( $replex_cats ) > 1 ) : ?>
			<ul class="pills" aria-label="<?php esc_attr_e( 'Categories', 'replex' ); ?>">
				<li><a href="<?php echo esc_url( replex_blog_url() ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All', 'replex' ); ?></a></li>
				<?php foreach ( $replex_cats as $replex_cat ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $replex_cat ) ); ?>"<?php echo is_category( $replex_cat->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $replex_cat->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
<section class="wrap blog-list">
	<?php if ( have_posts() ) : ?>
		<div class="cards<?php echo $replex_lead ? ' cards--lead' : ''; ?>">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/card' );
			}
			?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'prev_text' => __( 'Newer', 'replex' ),
				'next_text' => __( 'Older', 'replex' ),
			)
		);
		?>
	<?php else : ?>
		<div class="empty">
			<?php replex_art( 'open-file-folder' ); ?>
			<h2><?php echo esc_html( is_search() ? __( 'No matches', 'replex' ) : __( 'No posts yet', 'replex' ) ); ?></h2>
			<p class="lead"><?php echo esc_html( is_search() ? __( 'Try a different word.', 'replex' ) : __( 'The first one is on its way.', 'replex' ) ); ?></p>
		</div>
	<?php endif; ?>
</section>
<?php
get_footer();
