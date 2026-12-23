<?php
/**
 * Helpers for the blog pages.
 *
 * @package replex
 */

defined( 'ABSPATH' ) || exit;

function replex_blog_url() {
	$url = get_post_type_archive_link( 'post' );
	return $url ? $url : home_url( '/' );
}

/** Illustration and color for a post without a featured image. Stays the same for each post. */
function replex_post_look() {
	$looks = array(
		array( 'rocket', 'navy' ),
		array( 'books', 'blush' ),
		array( 'party-popper', 'blue' ),
		array( 'globe-showing-asia-australia', 'blush' ),
		array( 'puzzle-piece', 'blue' ),
		array( 'fountain-pen', 'red' ),
	);
	return $looks[ get_the_ID() % count( $looks ) ];
}

function replex_post_cover( $size ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $size );
	} else {
		replex_art( replex_post_look()[0] );
	}
}

function replex_post_meta() {
	$words   = count( preg_split( '/\s+/u', wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content' ) ) ), -1, PREG_SPLIT_NO_EMPTY ) );
	$minutes = max( 1, (int) round( $words / 220 ) );
	printf(
		'<p class="meta"><time datetime="%s">%s</time><span>%s</span></p>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		/* translators: %d: minutes */
		esc_html( sprintf( _n( '%d minute read', '%d minute read', $minutes, 'replex' ), $minutes ) )
	);
}
