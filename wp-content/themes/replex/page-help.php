<?php
/** Help page. The questions are edited in WordPress. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part(
	'template-parts/banner',
	null,
	array(
		'title' => replex_copy( 'help' ),
		'text'  => replex_copy( 'help_in' ),
		'art'   => 'magnifying-glass-tilted-left',
		'tone'  => 'sky',
	)
);

// Links to the headings that have an HTML anchor.
preg_match_all( '#<h2[^>]*\sid="([^"]+)"[^>]*>(.*?)</h2>#s', get_queried_object()->post_content, $replex_heads, PREG_SET_ORDER );
if ( $replex_heads ) :
	?>
	<nav class="wrap jump" aria-label="<?php esc_attr_e( 'Topics', 'replex' ); ?>">
		<ul class="pills">
			<?php foreach ( $replex_heads as $replex_head ) : ?>
				<li><a href="#<?php echo esc_attr( $replex_head[1] ); ?>"><?php echo esc_html( wp_strip_all_tags( $replex_head[2] ) ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
endif;
get_template_part( 'template-parts/content' );
get_template_part( 'template-parts/contact' );
get_footer();
